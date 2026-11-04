# ========================================
# ECS Cluster
# ========================================

#checkov:skip=CKV_TF_1:Version constraint provides better balance between reproducibility and maintainability
module "ecs" {
  source  = "terraform-aws-modules/ecs/aws"
  version = "~> 6.0"

  cluster_name = "${var.app_name}-${var.environment}"

  create_cloudwatch_log_group = false

  cluster_setting = var.enable_container_insights ? [
    { name = "containerInsights", value = "enhanced" }
  ] : []

  cluster_configuration = {
    execute_command_configuration = {
      logging = "OVERRIDE"
      log_configuration = {
        cloud_watch_log_group_name = var.log_group_name
      }
    }
  }

  default_capacity_provider_strategy = {
    FARGATE = {
      weight = 50
    }
    FARGATE_SPOT = {
      weight = 50
    }
  }

  autoscaling_capacity_providers = local.ec2_enabled ? {
    (local.ec2_capacity_name) = {
      auto_scaling_group_arn         = aws_autoscaling_group.ecs[0].arn
      managed_draining               = "ENABLED"
      managed_termination_protection = "ENABLED"
      managed_scaling = {
        status                    = "ENABLED"
        target_capacity           = 100
        minimum_scaling_step_size = 1
        maximum_scaling_step_size = 2
        instance_warmup_period    = 300
      }
    }
  } : {}

  tags = var.common_tags
}