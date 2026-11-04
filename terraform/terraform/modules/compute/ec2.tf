locals {
  ec2_enabled       = var.ec2_capacity != null
  ec2_capacity_name = "${var.app_name}-${var.environment}-ec2"
  task_launch_type  = local.ec2_enabled ? "EC2" : "FARGATE"
}

data "aws_ssm_parameter" "ecs_ami" {
  count = local.ec2_enabled ? 1 : 0
  name  = "/aws/service/ecs/optimized-ami/amazon-linux-2023/recommended/image_id"
}

resource "aws_iam_role" "ecs_instance" {
  count = local.ec2_enabled ? 1 : 0
  name  = local.ec2_capacity_name
  assume_role_policy = jsonencode({
    Version = "2012-10-17"
    Statement = [{
      Effect    = "Allow"
      Principal = { Service = "ec2.amazonaws.com" }
      Action    = "sts:AssumeRole"
    }]
  })
  tags = var.common_tags
}

resource "aws_iam_role_policy_attachment" "ecs_instance" {
  for_each = local.ec2_enabled ? toset([
    "arn:aws:iam::aws:policy/service-role/AmazonEC2ContainerServiceforEC2Role",
    "arn:aws:iam::aws:policy/AmazonSSMManagedInstanceCore"
  ]) : toset([])
  role       = aws_iam_role.ecs_instance[0].name
  policy_arn = each.value
}

resource "aws_iam_instance_profile" "ecs" {
  count = local.ec2_enabled ? 1 : 0
  name  = local.ec2_capacity_name
  role  = aws_iam_role.ecs_instance[0].name
}

resource "aws_security_group" "ecs_host" {
  count       = local.ec2_enabled ? 1 : 0
  name        = local.ec2_capacity_name
  description = "ECS hosts: no inbound access; administration through SSM"
  vpc_id      = var.vpc_id
  egress {
    from_port   = 0
    to_port     = 0
    protocol    = "-1"
    cidr_blocks = ["0.0.0.0/0"]
  }
  tags = var.common_tags
}

resource "aws_launch_template" "ecs" {
  count         = local.ec2_enabled ? 1 : 0
  name_prefix   = "${local.ec2_capacity_name}-"
  image_id      = nonsensitive(data.aws_ssm_parameter.ecs_ami[0].value)
  instance_type = var.ec2_capacity.instance_type
  iam_instance_profile {
    name = aws_iam_instance_profile.ecs[0].name
  }
  network_interfaces {
    associate_public_ip_address = false
    security_groups             = [aws_security_group.ecs_host[0].id]
  }
  metadata_options {
    http_endpoint               = "enabled"
    http_tokens                 = "required"
    http_put_response_hop_limit = 1
  }
  block_device_mappings {
    device_name = "/dev/xvda"
    ebs {
      volume_size           = 40
      volume_type           = "gp3"
      encrypted             = true
      delete_on_termination = true
    }
  }
  # Use the cluster name directly to avoid a cluster/capacity-provider dependency cycle.
  user_data = base64encode(<<-EOF
    #!/bin/bash
    set -eu
    cat >> /etc/ecs/ecs.config <<'CONFIG'
    ECS_CLUSTER=${var.app_name}-${var.environment}
    ECS_ENABLE_AWSLOGS_EXECUTIONROLE_OVERRIDE=true
    ECS_AWSVPC_BLOCK_IMDS=true
    ECS_RESERVED_MEMORY=256
    CONFIG
  EOF
  )
  tag_specifications {
    resource_type = "instance"
    tags          = merge(var.common_tags, { Name = local.ec2_capacity_name })
  }
  tags = var.common_tags
}

resource "aws_autoscaling_group" "ecs" {
  count                 = local.ec2_enabled ? 1 : 0
  name                  = local.ec2_capacity_name
  min_size              = var.ec2_capacity.min_size
  max_size              = var.ec2_capacity.max_size
  desired_capacity      = var.ec2_capacity.min_size
  vpc_zone_identifier   = var.private_subnets
  protect_from_scale_in = true
  launch_template {
    id      = aws_launch_template.ecs[0].id
    version = aws_launch_template.ecs[0].latest_version
  }
  dynamic "tag" {
    for_each = merge(var.common_tags, { AmazonECSManaged = "true" })
    content {
      key                 = tag.key
      value               = tag.value
      propagate_at_launch = true
    }
  }
  lifecycle {
    ignore_changes = [desired_capacity]
  }
  depends_on = [aws_iam_role_policy_attachment.ecs_instance]
}

# A platform switch must use the new task revision despite CI-owned task_definition.
resource "terraform_data" "compute_platform" {
  input = local.task_launch_type
}
