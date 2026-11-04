mock_provider "aws" {}

variables {
  app_name                   = "test"
  environment                = "staging"
  aws_region                 = "us-east-1"
  domain_name                = "example.com"
  db_connection              = "mysql"
  db_port                    = 3306
  vpc_id                     = "vpc-12345678"
  private_subnets            = ["subnet-12345678", "subnet-87654321"]
  ecs_security_group_id      = "sg-12345678"
  target_group_arn           = "arn:aws:elasticloadbalancing:us-east-1:123456789012:targetgroup/test/1234567890123456"
  ecr_repository_url         = "123456789012.dkr.ecr.us-east-1.amazonaws.com/test"
  ecs_execution_role_arn     = "arn:aws:iam::123456789012:role/execution"
  ecs_task_role_arn          = "arn:aws:iam::123456789012:role/task"
  log_group_name             = "/ecs/test"
  s3_filesystem_bucket_name  = "test-files"
  sqs_suffix                 = "-test"
  sqs_queue_names_csv        = "default-test"
  caller_identity_account_id = "123456789012"
  meilisearch_host           = ""
  meilisearch_master_key     = ""
  redis_endpoint             = "redis.example.com"
  redis_port                 = 6379
  common_tags                = {}
}

run "fargate_unchanged" {
  command = plan
  assert {
    condition     = aws_ecs_service.main.launch_type == "FARGATE" && length(aws_autoscaling_group.ecs) == 0
    error_message = "Default deployments must remain on Fargate without EC2 resources."
  }
  assert {
    condition     = jsondecode(aws_ecs_task_definition.main.container_definitions)[0].portMappings[0].containerPort == 80
    error_message = "The existing infrastructure image must retain port 80."
  }
}

run "ec2_backend" {
  command = plan
  variables {
    ec2_capacity       = {}
    app_container_port = 8080
    worker_commands = {
      queue-worker = ["php", "artisan", "queue:work", "--timeout=90"]
      scheduler    = ["php", "artisan", "schedule:work"]
    }
  }
  assert {
    condition     = contains(aws_ecs_task_definition.main.requires_compatibilities, "EC2") && alltrue([for task in aws_ecs_task_definition.worker : contains(task.requires_compatibilities, "EC2")])
    error_message = "Web and every worker must use EC2-compatible task definitions."
  }
  assert {
    condition     = one(aws_ecs_service.main.capacity_provider_strategy).capacity_provider == "test-staging-ec2" && alltrue([for service in aws_ecs_service.worker : one(service.capacity_provider_strategy).capacity_provider == "test-staging-ec2"])
    error_message = "All Laravel services must use the EC2 capacity provider."
  }
  assert {
    condition     = jsondecode(aws_ecs_task_definition.main.container_definitions)[0].portMappings[0].containerPort == 8080 && one(aws_ecs_service.main.load_balancer).container_port == 8080
    error_message = "The task and service must route to the backend image's HTTP port."
  }
  assert {
    condition     = jsonencode(jsondecode(aws_ecs_task_definition.worker["queue-worker"].container_definitions)[0].command) == jsonencode(["php", "artisan", "queue:work", "--timeout=90"])
    error_message = "The backend worker must run Artisan rather than Apache."
  }
  assert {
    condition     = aws_autoscaling_group.ecs[0].protect_from_scale_in && aws_autoscaling_group.ecs[0].min_size == 2 && one(aws_launch_template.ecs[0].metadata_options).http_tokens == "required"
    error_message = "EC2 hosts require scale-in protection, minimum capacity and IMDSv2."
  }
}

run "invalid_capacity" {
  command = plan
  variables {
    ec2_capacity = { min_size = 3, max_size = 2 }
  }
  expect_failures = [var.ec2_capacity]
}

run "invalid_port" {
  command = plan
  variables {
    app_container_port = 0
  }
  expect_failures = [var.app_container_port]
}
