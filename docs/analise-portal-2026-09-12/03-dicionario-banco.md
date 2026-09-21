# Dicionário do banco local

Banco `ms_tecnologia`, MySQL `8.4.11-0ubuntu0.26.04.1`. Fotografado em 12/09/2026. Contagens podem mudar com o uso. Nenhum conteúdo de cadastro, senha ou token foi exportado.

A estrutura abaixo vem do `information_schema` do MySQL em uso, e não apenas das migrations. `NULL` em padrão indica ausência de padrão explícito ou padrão nulo, conforme metadados do MySQL. Relações polimórficas e IDs sem FK não são garantidos pelo banco.

| Tabela | Registros | Colunas | FKs |
|---|---:|---:|---:|
| `announcements` | 1 | 10 | 1 |
| `appointments` | 0 | 15 | 4 |
| `audit_logs` | 89 | 13 | 1 |
| `automation_logs` | 0 | 9 | 1 |
| `automation_rules` | 0 | 9 | 1 |
| `backup_logs` | 2 | 11 | 1 |
| `cache` | 2 | 3 | 0 |
| `cache_locks` | 0 | 3 | 0 |
| `cash_flows` | 0 | 15 | 5 |
| `checkout_sessions` | 0 | 10 | 2 |
| `client_activities` | 3 | 9 | 2 |
| `client_equipments` | 0 | 14 | 2 |
| `client_messages` | 0 | 10 | 2 |
| `client_pipeline` | 1 | 11 | 2 |
| `clients` | 2 | 16 | 2 |
| `commissions` | 1 | 12 | 1 |
| `contracts` | 3 | 18 | 3 |
| `cost_centers` | 1 | 9 | 2 |
| `digital_acceptances` | 0 | 12 | 2 |
| `document_templates` | 0 | 9 | 1 |
| `documents` | 3 | 15 | 3 |
| `email_logs` | 0 | 10 | 0 |
| `employee_benefits` | 0 | 10 | 1 |
| `employee_documents` | 0 | 9 | 1 |
| `employee_offboardings` | 0 | 9 | 1 |
| `employee_onboardings` | 0 | 8 | 1 |
| `employee_task_attachments` | 0 | 9 | 2 |
| `employee_task_comments` | 0 | 6 | 2 |
| `employee_tasks` | 1 | 10 | 2 |
| `employees` | 1 | 13 | 2 |
| `equipment_maintenance_histories` | 0 | 10 | 4 |
| `expenses` | 0 | 15 | 5 |
| `failed_jobs` | 0 | 7 | 0 |
| `financial_categories` | 1 | 6 | 0 |
| `financial_histories` | 2 | 9 | 3 |
| `generated_documents` | 0 | 10 | 2 |
| `global_settings` | 0 | 8 | 0 |
| `goals` | 0 | 11 | 1 |
| `help_articles` | 0 | 9 | 0 |
| `internal_notes` | 1 | 7 | 1 |
| `invoices` | 4 | 17 | 6 |
| `job_applications` | 1 | 11 | 1 |
| `job_batches` | 0 | 10 | 0 |
| `jobs` | 0 | 7 | 0 |
| `knowledge_article_support_ticket` | 0 | 5 | 0 |
| `knowledge_base_articles` | 1 | 11 | 1 |
| `leads` | 2 | 14 | 2 |
| `login_attempts` | 10 | 8 | 0 |
| `maintenance_settings` | 0 | 8 | 0 |
| `migrations` | 17 | 3 | 0 |
| `notifications` | 13 | 12 | 2 |
| `password_reset_tokens` | 1 | 4 | 0 |
| `payment_methods` | 1 | 6 | 0 |
| `payments` | 1 | 13 | 5 |
| `payrolls` | 0 | 12 | 1 |
| `permissions` | 21 | 6 | 0 |
| `personal_access_tokens` | 23 | 10 | 0 |
| `plans` | 2 | 15 | 0 |
| `privacy_requests` | 0 | 10 | 2 |
| `proposals` | 1 | 15 | 3 |
| `public_support_requests` | 0 | 11 | 1 |
| `quote_items` | 1 | 8 | 1 |
| `quotes` | 2 | 16 | 3 |
| `recurring_services` | 2 | 15 | 2 |
| `reminder_logs` | 0 | 10 | 0 |
| `role_permissions` | 42 | 5 | 1 |
| `saas_payments` | 0 | 11 | 2 |
| `security_events` | 12 | 8 | 1 |
| `service_order_items` | 0 | 8 | 2 |
| `service_orders` | 0 | 19 | 6 |
| `service_ratings` | 0 | 8 | 3 |
| `services_projects` | 2 | 14 | 3 |
| `sessions` | 5 | 6 | 0 |
| `stock_items` | 0 | 12 | 1 |
| `stock_movements` | 0 | 10 | 2 |
| `subscriptions` | 0 | 10 | 2 |
| `support_queues` | 0 | 12 | 3 |
| `support_slas` | 1 | 8 | 0 |
| `support_ticket_attachments` | 1 | 10 | 3 |
| `support_ticket_messages` | 1 | 7 | 2 |
| `support_ticket_status_histories` | 4 | 7 | 2 |
| `support_tickets` | 5 | 20 | 6 |
| `system_settings` | 40 | 8 | 0 |
| `system_updates` | 0 | 9 | 0 |
| `tenant_registrations` | 0 | 13 | 1 |
| `tenants` | 1 | 7 | 0 |
| `time_entries` | 0 | 10 | 1 |
| `user_consents` | 0 | 10 | 1 |
| `user_permissions` | 0 | 6 | 2 |
| `user_sessions` | 12 | 10 | 1 |
| `users` | 10 | 15 | 2 |
| `vacations` | 1 | 11 | 2 |
| `whatsapp_clicks` | 4 | 8 | 0 |
| `whatsapp_messages` | 1 | 12 | 2 |
| `work_shifts` | 0 | 10 | 1 |

## announcements

Registros: **1**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `title` | `varchar(255)` | NO | `NULL` |   |
| `message` | `text` | NO | `NULL` |   |
| `target_role` | `varchar(255)` | YES | `NULL` | MUL  |
| `created_by` | `bigint unsigned` | YES | `NULL` | MUL  |
| `starts_at` | `timestamp` | YES | `NULL` |   |
| `ends_at` | `timestamp` | YES | `NULL` |   |
| `status` | `varchar(255)` | NO | `active` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `created_by` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `announcements_created_by_foreign` (created_by); `announcements_status_index` (status); `announcements_target_role_index` (target_role); `PRIMARY` (id) — único.

## appointments

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `tenant_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `client_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `employee_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `title` | `varchar(255)` | NO | `NULL` |   |
| `description` | `text` | YES | `NULL` |   |
| `type` | `varchar(255)` | NO | `meeting` | MUL  |
| `status` | `varchar(255)` | NO | `scheduled` | MUL  |
| `scheduled_at` | `timestamp` | NO | `NULL` | MUL  |
| `started_at` | `timestamp` | YES | `NULL` |   |
| `finished_at` | `timestamp` | YES | `NULL` |   |
| `location` | `varchar(255)` | YES | `NULL` |   |
| `created_by` | `bigint unsigned` | YES | `NULL` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `client_id` → `clients.id`; exclusão: SET NULL; atualização: NO ACTION.
- `created_by` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.
- `employee_id` → `employees.id`; exclusão: SET NULL; atualização: NO ACTION.
- `tenant_id` → `tenants.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `appointments_client_id_foreign` (client_id); `appointments_created_by_foreign` (created_by); `appointments_employee_id_foreign` (employee_id); `appointments_scheduled_at_index` (scheduled_at); `appointments_status_index` (status); `appointments_tenant_id_foreign` (tenant_id); `appointments_type_index` (type); `PRIMARY` (id) — único.

## audit_logs

Registros: **89**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `user_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `action` | `varchar(255)` | NO | `NULL` | MUL  |
| `module` | `varchar(255)` | NO | `NULL` | MUL  |
| `description` | `text` | YES | `NULL` |   |
| `old_values` | `json` | YES | `NULL` |   |
| `new_values` | `json` | YES | `NULL` |   |
| `related_type` | `varchar(255)` | YES | `NULL` | MUL  |
| `related_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `severity` | `varchar(255)` | NO | `info` | MUL  |
| `ip_address` | `varchar(255)` | YES | `NULL` |   |
| `user_agent` | `text` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `user_id` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `audit_logs_action_index` (action); `audit_logs_module_index` (module); `audit_logs_related_id_index` (related_id); `audit_logs_related_type_index` (related_type); `audit_logs_severity_index` (severity); `audit_logs_user_id_foreign` (user_id); `PRIMARY` (id) — único.

## automation_logs

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `automation_rule_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `related_type` | `varchar(255)` | YES | `NULL` | MUL  |
| `related_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `status` | `varchar(255)` | NO | `success` | MUL  |
| `message` | `text` | YES | `NULL` |   |
| `executed_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `automation_rule_id` → `automation_rules.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `automation_logs_automation_rule_id_foreign` (automation_rule_id); `automation_logs_related_id_index` (related_id); `automation_logs_related_type_index` (related_type); `automation_logs_status_index` (status); `PRIMARY` (id) — único.

## automation_rules

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `name` | `varchar(255)` | NO | `NULL` |   |
| `trigger` | `varchar(255)` | NO | `NULL` | MUL  |
| `conditions` | `json` | YES | `NULL` |   |
| `actions` | `json` | NO | `NULL` |   |
| `status` | `varchar(255)` | NO | `active` | MUL  |
| `created_by` | `bigint unsigned` | YES | `NULL` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `created_by` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `automation_rules_created_by_foreign` (created_by); `automation_rules_status_index` (status); `automation_rules_trigger_index` (trigger); `PRIMARY` (id) — único.

## backup_logs

Registros: **2**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `type` | `varchar(255)` | NO | `database` | MUL  |
| `status` | `varchar(255)` | NO | `running` | MUL  |
| `file_path` | `varchar(255)` | YES | `NULL` |   |
| `file_size` | `bigint unsigned` | YES | `NULL` |   |
| `message` | `text` | YES | `NULL` |   |
| `started_at` | `timestamp` | YES | `NULL` |   |
| `finished_at` | `timestamp` | YES | `NULL` |   |
| `created_by` | `bigint unsigned` | YES | `NULL` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `created_by` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `backup_logs_created_by_foreign` (created_by); `backup_logs_status_index` (status); `backup_logs_type_index` (type); `PRIMARY` (id) — único.

## cache

Registros: **2**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `key` | `varchar(255)` | NO | `NULL` | PRI  |
| `value` | `mediumtext` | NO | `NULL` |   |
| `expiration` | `bigint` | NO | `NULL` | MUL  |

Índices: `cache_expiration_index` (expiration); `PRIMARY` (key) — único.

## cache_locks

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `key` | `varchar(255)` | NO | `NULL` | PRI  |
| `owner` | `varchar(255)` | NO | `NULL` |   |
| `expiration` | `bigint` | NO | `NULL` | MUL  |

Índices: `cache_locks_expiration_index` (expiration); `PRIMARY` (key) — único.

## cash_flows

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `tenant_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `type` | `varchar(255)` | NO | `NULL` | MUL  |
| `category_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `cost_center_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `description` | `varchar(255)` | NO | `NULL` |   |
| `amount` | `decimal(12,2)` | NO | `NULL` |   |
| `flow_date` | `date` | NO | `NULL` | MUL  |
| `status` | `varchar(255)` | NO | `pending` | MUL  |
| `payment_method_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `related_type` | `varchar(255)` | YES | `NULL` | MUL  |
| `related_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `created_by` | `bigint unsigned` | YES | `NULL` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `category_id` → `financial_categories.id`; exclusão: SET NULL; atualização: NO ACTION.
- `cost_center_id` → `cost_centers.id`; exclusão: SET NULL; atualização: NO ACTION.
- `created_by` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.
- `payment_method_id` → `payment_methods.id`; exclusão: SET NULL; atualização: NO ACTION.
- `tenant_id` → `tenants.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `cash_flows_category_id_foreign` (category_id); `cash_flows_cost_center_id_foreign` (cost_center_id); `cash_flows_created_by_foreign` (created_by); `cash_flows_flow_date_index` (flow_date); `cash_flows_payment_method_id_foreign` (payment_method_id); `cash_flows_related_id_index` (related_id); `cash_flows_related_type_index` (related_type); `cash_flows_status_index` (status); `cash_flows_tenant_id_foreign` (tenant_id); `cash_flows_type_index` (type); `PRIMARY` (id) — único.

## checkout_sessions

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `tenant_registration_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `plan_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `amount` | `decimal(12,2)` | NO | `0.00` |   |
| `status` | `varchar(255)` | NO | `pending` | MUL  |
| `payment_method` | `varchar(255)` | YES | `NULL` |   |
| `expires_at` | `timestamp` | YES | `NULL` |   |
| `paid_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `plan_id` → `plans.id`; exclusão: RESTRICT; atualização: NO ACTION.
- `tenant_registration_id` → `tenant_registrations.id`; exclusão: CASCADE; atualização: NO ACTION.

Índices: `checkout_sessions_plan_id_foreign` (plan_id); `checkout_sessions_status_index` (status); `checkout_sessions_tenant_registration_id_foreign` (tenant_registration_id); `PRIMARY` (id) — único.

## client_activities

Registros: **3**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `client_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `user_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `type` | `varchar(255)` | NO | `NULL` | MUL  |
| `title` | `varchar(255)` | NO | `NULL` |   |
| `description` | `text` | YES | `NULL` |   |
| `related_type` | `varchar(255)` | YES | `NULL` | MUL  |
| `related_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `client_id` → `clients.id`; exclusão: CASCADE; atualização: NO ACTION.
- `user_id` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `client_activities_client_id_foreign` (client_id); `client_activities_related_id_index` (related_id); `client_activities_related_type_index` (related_type); `client_activities_type_index` (type); `client_activities_user_id_foreign` (user_id); `PRIMARY` (id) — único.

## client_equipments

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `tenant_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `client_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `name` | `varchar(255)` | NO | `NULL` |   |
| `brand` | `varchar(255)` | YES | `NULL` |   |
| `model` | `varchar(255)` | YES | `NULL` |   |
| `serial_number` | `varchar(255)` | YES | `NULL` | MUL  |
| `patrimony_number` | `varchar(255)` | YES | `NULL` | MUL  |
| `description` | `text` | YES | `NULL` |   |
| `status` | `varchar(255)` | NO | `active` | MUL  |
| `installation_date` | `date` | YES | `NULL` |   |
| `warranty_until` | `date` | YES | `NULL` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `client_id` → `clients.id`; exclusão: CASCADE; atualização: NO ACTION.
- `tenant_id` → `tenants.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `client_equipments_client_id_foreign` (client_id); `client_equipments_patrimony_number_index` (patrimony_number); `client_equipments_serial_number_index` (serial_number); `client_equipments_status_index` (status); `client_equipments_tenant_id_foreign` (tenant_id); `client_equipments_warranty_until_index` (warranty_until); `PRIMARY` (id) — único.

## client_messages

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `client_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `user_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `subject` | `varchar(255)` | NO | `NULL` |   |
| `message` | `text` | NO | `NULL` |   |
| `direction` | `varchar(255)` | NO | `inbound` | MUL  |
| `status` | `varchar(255)` | NO | `unread` | MUL  |
| `read_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `client_id` → `clients.id`; exclusão: CASCADE; atualização: NO ACTION.
- `user_id` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `client_messages_client_id_foreign` (client_id); `client_messages_direction_index` (direction); `client_messages_status_index` (status); `client_messages_user_id_foreign` (user_id); `PRIMARY` (id) — único.

## client_pipeline

Registros: **1**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `client_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `stage` | `varchar(255)` | NO | `lead` | MUL  |
| `source` | `varchar(255)` | YES | `NULL` | MUL  |
| `estimated_value` | `decimal(12,2)` | YES | `NULL` |   |
| `expected_close_date` | `date` | YES | `NULL` |   |
| `responsible_user_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `notes` | `text` | YES | `NULL` |   |
| `status` | `varchar(255)` | NO | `open` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `client_id` → `clients.id`; exclusão: CASCADE; atualização: NO ACTION.
- `responsible_user_id` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `client_pipeline_client_id_foreign` (client_id); `client_pipeline_responsible_user_id_foreign` (responsible_user_id); `client_pipeline_source_index` (source); `client_pipeline_stage_index` (stage); `client_pipeline_status_index` (status); `PRIMARY` (id) — único.

## clients

Registros: **2**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `tenant_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `user_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `name` | `varchar(255)` | NO | `NULL` |   |
| `document` | `varchar(255)` | YES | `NULL` | MUL  |
| `phone` | `varchar(255)` | YES | `NULL` |   |
| `email` | `varchar(255)` | YES | `NULL` | MUL  |
| `company_name` | `varchar(255)` | YES | `NULL` |   |
| `company_document` | `varchar(255)` | YES | `NULL` |   |
| `address` | `varchar(255)` | YES | `NULL` |   |
| `city` | `varchar(255)` | YES | `NULL` |   |
| `state` | `varchar(2)` | YES | `NULL` |   |
| `zip_code` | `varchar(255)` | YES | `NULL` |   |
| `status` | `varchar(255)` | NO | `active` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `tenant_id` → `tenants.id`; exclusão: SET NULL; atualização: NO ACTION.
- `user_id` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `clients_document_index` (document); `clients_email_index` (email); `clients_status_index` (status); `clients_tenant_id_foreign` (tenant_id); `clients_user_id_foreign` (user_id); `PRIMARY` (id) — único.

## commissions

Registros: **1**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `employee_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `related_type` | `varchar(255)` | YES | `NULL` | MUL  |
| `related_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `description` | `varchar(255)` | NO | `NULL` |   |
| `base_value` | `decimal(12,2)` | NO | `0.00` |   |
| `percentage` | `decimal(7,2)` | NO | `0.00` |   |
| `commission_value` | `decimal(12,2)` | NO | `0.00` |   |
| `status` | `varchar(255)` | NO | `pending` | MUL  |
| `paid_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `employee_id` → `employees.id`; exclusão: CASCADE; atualização: NO ACTION.

Índices: `commissions_employee_id_foreign` (employee_id); `commissions_related_id_index` (related_id); `commissions_related_type_index` (related_type); `commissions_status_index` (status); `PRIMARY` (id) — único.

## contracts

Registros: **3**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `tenant_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `client_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `service_project_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `title` | `varchar(255)` | NO | `NULL` |   |
| `contract_number` | `varchar(255)` | NO | `NULL` | UNI  |
| `start_date` | `date` | YES | `NULL` |   |
| `end_date` | `date` | YES | `NULL` | MUL  |
| `value` | `decimal(12,2)` | YES | `NULL` |   |
| `status` | `varchar(255)` | NO | `draft` | MUL  |
| `file_path` | `varchar(255)` | YES | `NULL` |   |
| `renewal_type` | `varchar(255)` | NO | `manual` | MUL  |
| `auto_renew` | `tinyint(1)` | NO | `0` |   |
| `notice_days_before_expiration` | `smallint unsigned` | NO | `30` |   |
| `cancellation_reason` | `text` | YES | `NULL` |   |
| `cancelled_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `client_id` → `clients.id`; exclusão: CASCADE; atualização: NO ACTION.
- `service_project_id` → `services_projects.id`; exclusão: SET NULL; atualização: NO ACTION.
- `tenant_id` → `tenants.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `contracts_client_id_foreign` (client_id); `contracts_contract_number_unique` (contract_number) — único; `contracts_end_date_index` (end_date); `contracts_renewal_type_index` (renewal_type); `contracts_service_project_id_foreign` (service_project_id); `contracts_status_index` (status); `contracts_tenant_id_foreign` (tenant_id); `PRIMARY` (id) — único.

## cost_centers

Registros: **1**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `code` | `varchar(255)` | YES | `NULL` | MUL  |
| `name` | `varchar(255)` | NO | `NULL` |   |
| `description` | `text` | YES | `NULL` |   |
| `parent_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `manager_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `status` | `varchar(255)` | NO | `active` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `manager_id` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.
- `parent_id` → `cost_centers.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `cost_centers_code_index` (code); `cost_centers_manager_id_foreign` (manager_id); `cost_centers_parent_id_foreign` (parent_id); `cost_centers_status_index` (status); `PRIMARY` (id) — único.

## digital_acceptances

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `user_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `client_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `related_type` | `varchar(255)` | NO | `NULL` | MUL  |
| `related_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `accepted_name` | `varchar(255)` | NO | `NULL` |   |
| `accepted_email` | `varchar(255)` | NO | `NULL` |   |
| `ip_address` | `varchar(255)` | YES | `NULL` |   |
| `user_agent` | `text` | YES | `NULL` |   |
| `accepted_at` | `timestamp` | NO | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `client_id` → `clients.id`; exclusão: SET NULL; atualização: NO ACTION.
- `user_id` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `digital_acceptance_unique` (related_type, related_id, accepted_email) — único; `digital_acceptances_client_id_foreign` (client_id); `digital_acceptances_related_id_index` (related_id); `digital_acceptances_related_type_index` (related_type); `digital_acceptances_user_id_foreign` (user_id); `PRIMARY` (id) — único.

## document_templates

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `name` | `varchar(255)` | NO | `NULL` |   |
| `type` | `varchar(255)` | NO | `NULL` | MUL  |
| `description` | `text` | YES | `NULL` |   |
| `content` | `longtext` | NO | `NULL` |   |
| `status` | `varchar(255)` | NO | `active` | MUL  |
| `created_by` | `bigint unsigned` | YES | `NULL` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `created_by` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `document_templates_created_by_foreign` (created_by); `document_templates_status_index` (status); `document_templates_type_index` (type); `PRIMARY` (id) — único.

## documents

Registros: **3**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `tenant_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `client_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `uploaded_by` | `bigint unsigned` | YES | `NULL` | MUL  |
| `title` | `varchar(255)` | NO | `NULL` |   |
| `description` | `text` | YES | `NULL` |   |
| `file_path` | `varchar(255)` | YES | `NULL` |   |
| `file_type` | `varchar(255)` | YES | `NULL` |   |
| `visibility` | `varchar(255)` | NO | `client` | MUL  |
| `category` | `varchar(255)` | NO | `other` | MUL  |
| `expires_at` | `date` | YES | `NULL` | MUL  |
| `related_type` | `varchar(255)` | YES | `NULL` | MUL  |
| `related_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `client_id` → `clients.id`; exclusão: SET NULL; atualização: NO ACTION.
- `tenant_id` → `tenants.id`; exclusão: SET NULL; atualização: NO ACTION.
- `uploaded_by` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `documents_category_index` (category); `documents_client_id_foreign` (client_id); `documents_expires_at_index` (expires_at); `documents_related_id_index` (related_id); `documents_related_type_index` (related_type); `documents_tenant_id_foreign` (tenant_id); `documents_uploaded_by_foreign` (uploaded_by); `documents_visibility_index` (visibility); `PRIMARY` (id) — único.

## email_logs

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `related_type` | `varchar(255)` | YES | `NULL` | MUL  |
| `related_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `recipient_email` | `varchar(255)` | NO | `NULL` | MUL  |
| `subject` | `varchar(255)` | NO | `NULL` |   |
| `status` | `varchar(255)` | NO | `pending` | MUL  |
| `message` | `text` | YES | `NULL` |   |
| `sent_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Índices: `email_logs_recipient_email_index` (recipient_email); `email_logs_related_id_index` (related_id); `email_logs_related_type_index` (related_type); `email_logs_status_index` (status); `PRIMARY` (id) — único.

## employee_benefits

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `employee_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `type` | `varchar(255)` | NO | `NULL` | MUL  |
| `description` | `varchar(255)` | NO | `NULL` |   |
| `amount` | `decimal(12,2)` | NO | `0.00` |   |
| `status` | `varchar(255)` | NO | `active` | MUL  |
| `start_date` | `date` | YES | `NULL` |   |
| `end_date` | `date` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `employee_id` → `employees.id`; exclusão: CASCADE; atualização: NO ACTION.

Índices: `employee_benefits_employee_id_foreign` (employee_id); `employee_benefits_status_index` (status); `employee_benefits_type_index` (type); `PRIMARY` (id) — único.

## employee_documents

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `employee_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `title` | `varchar(255)` | NO | `NULL` |   |
| `description` | `text` | YES | `NULL` |   |
| `file_path` | `varchar(255)` | YES | `NULL` |   |
| `type` | `varchar(255)` | NO | `other` | MUL  |
| `expires_at` | `date` | YES | `NULL` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `employee_id` → `employees.id`; exclusão: CASCADE; atualização: NO ACTION.

Índices: `employee_documents_employee_id_foreign` (employee_id); `employee_documents_expires_at_index` (expires_at); `employee_documents_type_index` (type); `PRIMARY` (id) — único.

## employee_offboardings

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `employee_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `reason` | `varchar(255)` | YES | `NULL` |   |
| `checklist` | `json` | YES | `NULL` |   |
| `status` | `varchar(255)` | NO | `pending` | MUL  |
| `started_at` | `timestamp` | YES | `NULL` |   |
| `finished_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `employee_id` → `employees.id`; exclusão: CASCADE; atualização: NO ACTION.

Índices: `employee_offboardings_employee_id_foreign` (employee_id); `employee_offboardings_status_index` (status); `PRIMARY` (id) — único.

## employee_onboardings

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `employee_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `checklist` | `json` | YES | `NULL` |   |
| `status` | `varchar(255)` | NO | `pending` | MUL  |
| `started_at` | `timestamp` | YES | `NULL` |   |
| `finished_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `employee_id` → `employees.id`; exclusão: CASCADE; atualização: NO ACTION.

Índices: `employee_onboardings_employee_id_foreign` (employee_id); `employee_onboardings_status_index` (status); `PRIMARY` (id) — único.

## employee_task_attachments

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `task_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `uploaded_by` | `bigint unsigned` | YES | `NULL` | MUL  |
| `file_path` | `varchar(255)` | NO | `NULL` |   |
| `file_name` | `varchar(255)` | NO | `NULL` |   |
| `file_type` | `varchar(255)` | YES | `NULL` |   |
| `file_size` | `bigint unsigned` | NO | `0` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `task_id` → `employee_tasks.id`; exclusão: CASCADE; atualização: NO ACTION.
- `uploaded_by` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `employee_task_attachments_task_id_foreign` (task_id); `employee_task_attachments_uploaded_by_foreign` (uploaded_by); `PRIMARY` (id) — único.

## employee_task_comments

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `task_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `user_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `comment` | `text` | NO | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `task_id` → `employee_tasks.id`; exclusão: CASCADE; atualização: NO ACTION.
- `user_id` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `employee_task_comments_task_id_foreign` (task_id); `employee_task_comments_user_id_foreign` (user_id); `PRIMARY` (id) — único.

## employee_tasks

Registros: **1**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `employee_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `title` | `varchar(255)` | NO | `NULL` |   |
| `description` | `text` | YES | `NULL` |   |
| `status` | `varchar(255)` | NO | `pending` | MUL  |
| `priority` | `varchar(255)` | NO | `medium` | MUL  |
| `due_date` | `date` | YES | `NULL` |   |
| `created_by` | `bigint unsigned` | YES | `NULL` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `created_by` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.
- `employee_id` → `employees.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `employee_tasks_created_by_foreign` (created_by); `employee_tasks_employee_id_foreign` (employee_id); `employee_tasks_priority_index` (priority); `employee_tasks_status_index` (status); `PRIMARY` (id) — único.

## employees

Registros: **1**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `tenant_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `user_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `name` | `varchar(255)` | NO | `NULL` |   |
| `document` | `varchar(255)` | YES | `NULL` | MUL  |
| `phone` | `varchar(255)` | YES | `NULL` |   |
| `email` | `varchar(255)` | YES | `NULL` | MUL  |
| `position` | `varchar(255)` | YES | `NULL` |   |
| `department` | `varchar(255)` | YES | `NULL` |   |
| `admission_date` | `date` | YES | `NULL` |   |
| `status` | `varchar(255)` | NO | `active` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `tenant_id` → `tenants.id`; exclusão: SET NULL; atualização: NO ACTION.
- `user_id` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `employees_document_index` (document); `employees_email_index` (email); `employees_status_index` (status); `employees_tenant_id_foreign` (tenant_id); `employees_user_id_foreign` (user_id); `PRIMARY` (id) — único.

## equipment_maintenance_histories

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `equipment_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `service_order_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `ticket_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `performed_by` | `bigint unsigned` | YES | `NULL` | MUL  |
| `description` | `text` | NO | `NULL` |   |
| `maintenance_type` | `varchar(255)` | NO | `corrective` | MUL  |
| `performed_at` | `timestamp` | NO | `NULL` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `equipment_id` → `client_equipments.id`; exclusão: CASCADE; atualização: NO ACTION.
- `service_order_id` → `service_orders.id`; exclusão: SET NULL; atualização: NO ACTION.
- `ticket_id` → `support_tickets.id`; exclusão: SET NULL; atualização: NO ACTION.
- `performed_by` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `eq_maint_equipment_fk` (equipment_id); `eq_maint_so_fk` (service_order_id); `eq_maint_ticket_fk` (ticket_id); `eq_maint_user_fk` (performed_by); `equipment_maintenance_histories_maintenance_type_index` (maintenance_type); `equipment_maintenance_histories_performed_at_index` (performed_at); `PRIMARY` (id) — único.

## expenses

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `tenant_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `supplier_name` | `varchar(255)` | YES | `NULL` | MUL  |
| `category_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `cost_center_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `description` | `varchar(255)` | NO | `NULL` |   |
| `amount` | `decimal(12,2)` | NO | `NULL` |   |
| `due_date` | `date` | NO | `NULL` | MUL  |
| `paid_at` | `timestamp` | YES | `NULL` |   |
| `status` | `varchar(255)` | NO | `pending` | MUL  |
| `payment_method_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `attachment_path` | `varchar(255)` | YES | `NULL` |   |
| `created_by` | `bigint unsigned` | YES | `NULL` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `category_id` → `financial_categories.id`; exclusão: SET NULL; atualização: NO ACTION.
- `cost_center_id` → `cost_centers.id`; exclusão: SET NULL; atualização: NO ACTION.
- `created_by` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.
- `payment_method_id` → `payment_methods.id`; exclusão: SET NULL; atualização: NO ACTION.
- `tenant_id` → `tenants.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `expenses_category_id_foreign` (category_id); `expenses_cost_center_id_foreign` (cost_center_id); `expenses_created_by_foreign` (created_by); `expenses_due_date_index` (due_date); `expenses_payment_method_id_foreign` (payment_method_id); `expenses_status_index` (status); `expenses_supplier_name_index` (supplier_name); `expenses_tenant_id_foreign` (tenant_id); `PRIMARY` (id) — único.

## failed_jobs

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `uuid` | `varchar(255)` | NO | `NULL` | UNI  |
| `connection` | `varchar(255)` | NO | `NULL` | MUL  |
| `queue` | `varchar(255)` | NO | `NULL` |   |
| `payload` | `longtext` | NO | `NULL` |   |
| `exception` | `longtext` | NO | `NULL` |   |
| `failed_at` | `timestamp` | NO | `CURRENT_TIMESTAMP` |  DEFAULT_GENERATED |

Índices: `failed_jobs_connection_queue_failed_at_index` (connection, queue, failed_at); `failed_jobs_uuid_unique` (uuid) — único; `PRIMARY` (id) — único.

## financial_categories

Registros: **1**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `name` | `varchar(255)` | NO | `NULL` |   |
| `description` | `text` | YES | `NULL` |   |
| `status` | `varchar(255)` | NO | `active` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Índices: `financial_categories_status_index` (status); `PRIMARY` (id) — único.

## financial_histories

Registros: **2**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `invoice_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `payment_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `user_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `action` | `varchar(255)` | NO | `NULL` | MUL  |
| `description` | `text` | YES | `NULL` |   |
| `old_data` | `json` | YES | `NULL` |   |
| `new_data` | `json` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `invoice_id` → `invoices.id`; exclusão: SET NULL; atualização: NO ACTION.
- `payment_id` → `payments.id`; exclusão: SET NULL; atualização: NO ACTION.
- `user_id` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `financial_histories_action_index` (action); `financial_histories_invoice_id_foreign` (invoice_id); `financial_histories_payment_id_foreign` (payment_id); `financial_histories_user_id_foreign` (user_id); `PRIMARY` (id) — único.

## generated_documents

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `related_type` | `varchar(255)` | NO | `NULL` | MUL  |
| `related_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `client_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `type` | `varchar(255)` | NO | `NULL` | MUL  |
| `title` | `varchar(255)` | NO | `NULL` |   |
| `file_path` | `varchar(255)` | NO | `NULL` |   |
| `created_by` | `bigint unsigned` | YES | `NULL` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `client_id` → `clients.id`; exclusão: SET NULL; atualização: NO ACTION.
- `created_by` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `generated_documents_client_id_foreign` (client_id); `generated_documents_created_by_foreign` (created_by); `generated_documents_related_id_index` (related_id); `generated_documents_related_type_index` (related_type); `generated_documents_type_index` (type); `PRIMARY` (id) — único.

## global_settings

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `key` | `varchar(255)` | NO | `NULL` | UNI  |
| `value` | `longtext` | YES | `NULL` |   |
| `type` | `varchar(255)` | NO | `string` |   |
| `group` | `varchar(255)` | YES | `NULL` | MUL  |
| `description` | `varchar(255)` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Índices: `global_settings_group_index` (group); `global_settings_key_unique` (key) — único; `PRIMARY` (id) — único.

## goals

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `user_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `type` | `varchar(255)` | NO | `NULL` | MUL  |
| `title` | `varchar(255)` | NO | `NULL` |   |
| `target_value` | `decimal(12,2)` | NO | `NULL` |   |
| `current_value` | `decimal(12,2)` | NO | `0.00` |   |
| `start_date` | `date` | YES | `NULL` |   |
| `end_date` | `date` | YES | `NULL` | MUL  |
| `status` | `varchar(255)` | NO | `active` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `user_id` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `goals_end_date_index` (end_date); `goals_status_index` (status); `goals_type_index` (type); `goals_user_id_foreign` (user_id); `PRIMARY` (id) — único.

## help_articles

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `title` | `varchar(255)` | NO | `NULL` |   |
| `slug` | `varchar(255)` | NO | `NULL` | UNI  |
| `module` | `varchar(255)` | YES | `NULL` | MUL  |
| `content` | `longtext` | NO | `NULL` |   |
| `role` | `varchar(255)` | YES | `NULL` | MUL  |
| `status` | `varchar(255)` | NO | `published` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Índices: `help_articles_module_index` (module); `help_articles_role_index` (role); `help_articles_slug_unique` (slug) — único; `help_articles_status_index` (status); `PRIMARY` (id) — único.

## internal_notes

Registros: **1**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `user_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `related_type` | `varchar(255)` | NO | `NULL` | MUL  |
| `related_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `note` | `text` | NO | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `user_id` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `internal_notes_related_id_index` (related_id); `internal_notes_related_type_index` (related_type); `internal_notes_user_id_foreign` (user_id); `PRIMARY` (id) — único.

## invoices

Registros: **4**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `tenant_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `client_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `recurring_service_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `billing_reference` | `varchar(255)` | YES | `NULL` | MUL  |
| `number` | `varchar(255)` | NO | `NULL` | UNI  |
| `description` | `varchar(255)` | NO | `NULL` |   |
| `amount` | `decimal(12,2)` | NO | `NULL` |   |
| `due_date` | `date` | YES | `NULL` |   |
| `paid_at` | `timestamp` | YES | `NULL` |   |
| `status` | `varchar(255)` | NO | `pending` | MUL  |
| `payment_method` | `varchar(255)` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |
| `financial_category_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `cost_center_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `payment_method_id` | `bigint unsigned` | YES | `NULL` | MUL  |

Relações físicas:

- `client_id` → `clients.id`; exclusão: SET NULL; atualização: NO ACTION.
- `cost_center_id` → `cost_centers.id`; exclusão: SET NULL; atualização: NO ACTION.
- `financial_category_id` → `financial_categories.id`; exclusão: SET NULL; atualização: NO ACTION.
- `payment_method_id` → `payment_methods.id`; exclusão: SET NULL; atualização: NO ACTION.
- `recurring_service_id` → `recurring_services.id`; exclusão: SET NULL; atualização: NO ACTION.
- `tenant_id` → `tenants.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `invoices_billing_reference_index` (billing_reference); `invoices_client_id_foreign` (client_id); `invoices_cost_center_id_foreign` (cost_center_id); `invoices_financial_category_id_foreign` (financial_category_id); `invoices_number_unique` (number) — único; `invoices_payment_method_id_foreign` (payment_method_id); `invoices_recurring_service_id_foreign` (recurring_service_id); `invoices_status_index` (status); `invoices_tenant_id_foreign` (tenant_id); `PRIMARY` (id) — único.

## job_applications

Registros: **1**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `name` | `varchar(255)` | NO | `NULL` |   |
| `email` | `varchar(255)` | NO | `NULL` | MUL  |
| `phone` | `varchar(255)` | YES | `NULL` |   |
| `position` | `varchar(255)` | YES | `NULL` | MUL  |
| `resume_path` | `varchar(255)` | YES | `NULL` |   |
| `message` | `text` | YES | `NULL` |   |
| `status` | `varchar(255)` | NO | `new` | MUL  |
| `reviewed_by` | `bigint unsigned` | YES | `NULL` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `reviewed_by` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `job_applications_email_index` (email); `job_applications_position_index` (position); `job_applications_reviewed_by_foreign` (reviewed_by); `job_applications_status_index` (status); `PRIMARY` (id) — único.

## job_batches

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `varchar(255)` | NO | `NULL` | PRI  |
| `name` | `varchar(255)` | NO | `NULL` |   |
| `total_jobs` | `int` | NO | `NULL` |   |
| `pending_jobs` | `int` | NO | `NULL` |   |
| `failed_jobs` | `int` | NO | `NULL` |   |
| `failed_job_ids` | `longtext` | NO | `NULL` |   |
| `options` | `mediumtext` | YES | `NULL` |   |
| `cancelled_at` | `int` | YES | `NULL` |   |
| `created_at` | `int` | NO | `NULL` |   |
| `finished_at` | `int` | YES | `NULL` |   |

Índices: `PRIMARY` (id) — único.

## jobs

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `queue` | `varchar(255)` | NO | `NULL` | MUL  |
| `payload` | `longtext` | NO | `NULL` |   |
| `attempts` | `smallint unsigned` | NO | `NULL` |   |
| `reserved_at` | `int unsigned` | YES | `NULL` |   |
| `available_at` | `int unsigned` | NO | `NULL` |   |
| `created_at` | `int unsigned` | NO | `NULL` |   |

Índices: `jobs_queue_index` (queue); `PRIMARY` (id) — único.

## knowledge_article_support_ticket

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `knowledge_base_article_id` | `bigint unsigned` | NO | `NULL` |   |
| `support_ticket_id` | `bigint unsigned` | NO | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Índices: `PRIMARY` (id) — único.

## knowledge_base_articles

Registros: **1**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `title` | `varchar(255)` | NO | `NULL` |   |
| `slug` | `varchar(255)` | NO | `NULL` | UNI  |
| `content` | `longtext` | NO | `NULL` |   |
| `category` | `varchar(255)` | YES | `NULL` | MUL  |
| `visibility` | `varchar(255)` | NO | `internal` | MUL  |
| `status` | `varchar(255)` | NO | `draft` | MUL  |
| `created_by` | `bigint unsigned` | YES | `NULL` | MUL  |
| `published_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `created_by` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `knowledge_base_articles_category_index` (category); `knowledge_base_articles_created_by_foreign` (created_by); `knowledge_base_articles_slug_unique` (slug) — único; `knowledge_base_articles_status_index` (status); `knowledge_base_articles_visibility_index` (visibility); `PRIMARY` (id) — único.

## leads

Registros: **2**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `name` | `varchar(255)` | NO | `NULL` |   |
| `email` | `varchar(255)` | NO | `NULL` | MUL  |
| `phone` | `varchar(255)` | YES | `NULL` |   |
| `company_name` | `varchar(255)` | YES | `NULL` |   |
| `document` | `varchar(255)` | YES | `NULL` |   |
| `source` | `varchar(255)` | NO | `site` | MUL  |
| `interest` | `varchar(255)` | YES | `NULL` | MUL  |
| `message` | `text` | YES | `NULL` |   |
| `status` | `varchar(255)` | NO | `new` | MUL  |
| `converted_client_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `assigned_to` | `bigint unsigned` | YES | `NULL` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `assigned_to` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.
- `converted_client_id` → `clients.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `leads_assigned_to_foreign` (assigned_to); `leads_converted_client_id_foreign` (converted_client_id); `leads_email_index` (email); `leads_interest_index` (interest); `leads_source_index` (source); `leads_status_index` (status); `PRIMARY` (id) — único.

## login_attempts

Registros: **10**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `email` | `varchar(255)` | NO | `NULL` | MUL  |
| `ip_address` | `varchar(45)` | YES | `NULL` |   |
| `attempts` | `tinyint unsigned` | NO | `0` |   |
| `blocked_until` | `timestamp` | YES | `NULL` | MUL  |
| `last_attempt_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Índices: `login_attempts_blocked_until_index` (blocked_until); `login_attempts_email_index` (email); `login_attempts_email_ip_address_unique` (email, ip_address) — único; `PRIMARY` (id) — único.

## maintenance_settings

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `enabled` | `tinyint(1)` | NO | `0` |   |
| `message` | `text` | YES | `NULL` |   |
| `allowed_ips` | `json` | YES | `NULL` |   |
| `started_at` | `timestamp` | YES | `NULL` |   |
| `ended_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Índices: `PRIMARY` (id) — único.

## migrations

Registros: **17**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `int unsigned` | NO | `NULL` | PRI auto_increment |
| `migration` | `varchar(255)` | NO | `NULL` |   |
| `batch` | `int` | NO | `NULL` |   |

Índices: `PRIMARY` (id) — único.

## notifications

Registros: **13**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `tenant_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `user_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `title` | `varchar(255)` | NO | `NULL` |   |
| `message` | `text` | NO | `NULL` |   |
| `type` | `varchar(255)` | NO | `info` | MUL  |
| `module` | `varchar(255)` | YES | `NULL` | MUL  |
| `related_type` | `varchar(255)` | YES | `NULL` | MUL  |
| `related_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `read_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `tenant_id` → `tenants.id`; exclusão: SET NULL; atualização: NO ACTION.
- `user_id` → `users.id`; exclusão: CASCADE; atualização: NO ACTION.

Índices: `notifications_module_index` (module); `notifications_related_id_index` (related_id); `notifications_related_type_index` (related_type); `notifications_tenant_id_foreign` (tenant_id); `notifications_type_index` (type); `notifications_user_id_foreign` (user_id); `PRIMARY` (id) — único.

## password_reset_tokens

Registros: **1**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `email` | `varchar(255)` | NO | `NULL` | PRI  |
| `token` | `varchar(255)` | NO | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `expires_at` | `timestamp` | YES | `NULL` |   |

Índices: `PRIMARY` (email) — único.

## payment_methods

Registros: **1**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `name` | `varchar(255)` | NO | `NULL` |   |
| `description` | `text` | YES | `NULL` |   |
| `status` | `varchar(255)` | NO | `active` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Índices: `payment_methods_status_index` (status); `PRIMARY` (id) — único.

## payments

Registros: **1**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `invoice_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `client_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `amount` | `decimal(12,2)` | NO | `NULL` |   |
| `payment_date` | `date` | YES | `NULL` |   |
| `payment_method` | `varchar(255)` | YES | `NULL` |   |
| `transaction_code` | `varchar(255)` | YES | `NULL` |   |
| `status` | `varchar(255)` | NO | `confirmed` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |
| `payment_method_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `financial_category_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `cost_center_id` | `bigint unsigned` | YES | `NULL` | MUL  |

Relações físicas:

- `client_id` → `clients.id`; exclusão: SET NULL; atualização: NO ACTION.
- `cost_center_id` → `cost_centers.id`; exclusão: SET NULL; atualização: NO ACTION.
- `financial_category_id` → `financial_categories.id`; exclusão: SET NULL; atualização: NO ACTION.
- `invoice_id` → `invoices.id`; exclusão: SET NULL; atualização: NO ACTION.
- `payment_method_id` → `payment_methods.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `payments_client_id_foreign` (client_id); `payments_cost_center_id_foreign` (cost_center_id); `payments_financial_category_id_foreign` (financial_category_id); `payments_invoice_id_foreign` (invoice_id); `payments_payment_method_id_foreign` (payment_method_id); `payments_status_index` (status); `PRIMARY` (id) — único.

## payrolls

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `employee_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `reference_month` | `date` | NO | `NULL` | MUL  |
| `base_salary` | `decimal(12,2)` | NO | `0.00` |   |
| `benefits_total` | `decimal(12,2)` | NO | `0.00` |   |
| `discounts_total` | `decimal(12,2)` | NO | `0.00` |   |
| `overtime_total` | `decimal(12,2)` | NO | `0.00` |   |
| `net_salary` | `decimal(12,2)` | NO | `0.00` |   |
| `status` | `varchar(255)` | NO | `draft` | MUL  |
| `paid_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `employee_id` → `employees.id`; exclusão: CASCADE; atualização: NO ACTION.

Índices: `payrolls_employee_id_foreign` (employee_id); `payrolls_reference_month_index` (reference_month); `payrolls_status_index` (status); `PRIMARY` (id) — único.

## permissions

Registros: **21**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `name` | `varchar(255)` | NO | `NULL` | UNI  |
| `module` | `varchar(255)` | NO | `NULL` | MUL  |
| `description` | `varchar(255)` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Índices: `permissions_module_index` (module); `permissions_name_unique` (name) — único; `PRIMARY` (id) — único.

## personal_access_tokens

Registros: **23**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `tokenable_type` | `varchar(255)` | NO | `NULL` | MUL  |
| `tokenable_id` | `bigint unsigned` | NO | `NULL` |   |
| `name` | `text` | NO | `NULL` |   |
| `token` | `varchar(64)` | NO | `NULL` | UNI  |
| `abilities` | `text` | YES | `NULL` |   |
| `last_used_at` | `timestamp` | YES | `NULL` |   |
| `expires_at` | `timestamp` | YES | `NULL` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Índices: `personal_access_tokens_expires_at_index` (expires_at); `personal_access_tokens_token_unique` (token) — único; `personal_access_tokens_tokenable_type_tokenable_id_index` (tokenable_type, tokenable_id); `PRIMARY` (id) — único.

## plans

Registros: **2**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `name` | `varchar(255)` | NO | `NULL` |   |
| `description` | `text` | YES | `NULL` |   |
| `price` | `decimal(12,2)` | NO | `0.00` |   |
| `billing_cycle` | `varchar(255)` | NO | `monthly` |   |
| `max_users` | `int unsigned` | YES | `NULL` |   |
| `max_clients` | `int unsigned` | YES | `NULL` |   |
| `max_storage_mb` | `int unsigned` | YES | `NULL` |   |
| `max_tickets_per_month` | `int unsigned` | YES | `NULL` |   |
| `features` | `json` | YES | `NULL` |   |
| `status` | `varchar(255)` | NO | `active` | MUL  |
| `trial_days` | `int unsigned` | NO | `0` |   |
| `allow_trial` | `tinyint(1)` | NO | `0` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Índices: `plans_status_index` (status); `PRIMARY` (id) — único.

## privacy_requests

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `user_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `client_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `type` | `varchar(255)` | NO | `NULL` | MUL  |
| `status` | `varchar(255)` | NO | `pending` | MUL  |
| `description` | `text` | YES | `NULL` |   |
| `requested_at` | `timestamp` | YES | `NULL` |   |
| `completed_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `client_id` → `clients.id`; exclusão: SET NULL; atualização: NO ACTION.
- `user_id` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `privacy_requests_client_id_foreign` (client_id); `privacy_requests_status_index` (status); `privacy_requests_type_index` (type); `privacy_requests_user_id_foreign` (user_id).

## proposals

Registros: **1**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `tenant_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `client_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `title` | `varchar(255)` | NO | `NULL` |   |
| `description` | `text` | YES | `NULL` |   |
| `proposal_number` | `varchar(255)` | NO | `NULL` | UNI  |
| `value` | `decimal(12,2)` | YES | `NULL` |   |
| `valid_until` | `date` | YES | `NULL` | MUL  |
| `status` | `varchar(255)` | NO | `draft` | MUL  |
| `file_path` | `varchar(255)` | YES | `NULL` |   |
| `created_by` | `bigint unsigned` | YES | `NULL` | MUL  |
| `approved_at` | `timestamp` | YES | `NULL` |   |
| `rejected_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `client_id` → `clients.id`; exclusão: CASCADE; atualização: NO ACTION.
- `created_by` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.
- `tenant_id` → `tenants.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `proposals_client_id_foreign` (client_id); `proposals_created_by_foreign` (created_by); `proposals_proposal_number_unique` (proposal_number) — único; `proposals_status_index` (status); `proposals_tenant_id_foreign` (tenant_id); `proposals_valid_until_index` (valid_until).

## public_support_requests

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `name` | `varchar(255)` | NO | `NULL` |   |
| `email` | `varchar(255)` | NO | `NULL` | MUL  |
| `phone` | `varchar(255)` | YES | `NULL` |   |
| `company_name` | `varchar(255)` | YES | `NULL` |   |
| `subject` | `varchar(255)` | NO | `NULL` |   |
| `message` | `text` | NO | `NULL` |   |
| `status` | `varchar(255)` | NO | `new` | MUL  |
| `converted_ticket_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `converted_ticket_id` → `support_tickets.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `public_support_requests_converted_ticket_id_foreign` (converted_ticket_id); `public_support_requests_email_index` (email); `public_support_requests_status_index` (status).

## quote_items

Registros: **1**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `quote_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `description` | `varchar(255)` | NO | `NULL` |   |
| `quantity` | `decimal(12,2)` | NO | `1.00` |   |
| `unit_value` | `decimal(12,2)` | NO | `0.00` |   |
| `total_value` | `decimal(12,2)` | NO | `0.00` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `quote_id` → `quotes.id`; exclusão: CASCADE; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `quote_items_quote_id_foreign` (quote_id).

## quotes

Registros: **2**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `client_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `lead_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `quote_number` | `varchar(255)` | NO | `NULL` | UNI  |
| `title` | `varchar(255)` | NO | `NULL` |   |
| `description` | `text` | YES | `NULL` |   |
| `subtotal` | `decimal(12,2)` | NO | `0.00` |   |
| `discount` | `decimal(12,2)` | NO | `0.00` |   |
| `total` | `decimal(12,2)` | NO | `0.00` |   |
| `valid_until` | `date` | YES | `NULL` | MUL  |
| `status` | `varchar(255)` | NO | `draft` | MUL  |
| `created_by` | `bigint unsigned` | YES | `NULL` | MUL  |
| `approved_at` | `timestamp` | YES | `NULL` |   |
| `rejected_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `client_id` → `clients.id`; exclusão: SET NULL; atualização: NO ACTION.
- `created_by` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.
- `lead_id` → `leads.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `quotes_client_id_foreign` (client_id); `quotes_created_by_foreign` (created_by); `quotes_lead_id_foreign` (lead_id); `quotes_quote_number_unique` (quote_number) — único; `quotes_status_index` (status); `quotes_valid_until_index` (valid_until).

## recurring_services

Registros: **2**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `client_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `service_project_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `description` | `varchar(255)` | NO | `NULL` |   |
| `monthly_value` | `decimal(12,2)` | NO | `NULL` |   |
| `billing_day` | `tinyint unsigned` | NO | `1` |   |
| `billing_frequency` | `varchar(255)` | NO | `monthly` | MUL  |
| `billing_start_date` | `date` | YES | `NULL` |   |
| `billing_end_date` | `date` | YES | `NULL` |   |
| `next_billing_date` | `date` | NO | `NULL` | MUL  |
| `last_billed_at` | `timestamp` | YES | `NULL` |   |
| `auto_generate_invoice` | `tinyint(1)` | NO | `1` |   |
| `status` | `varchar(255)` | NO | `active` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `client_id` → `clients.id`; exclusão: CASCADE; atualização: NO ACTION.
- `service_project_id` → `services_projects.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `recurring_services_billing_frequency_index` (billing_frequency); `recurring_services_client_id_foreign` (client_id); `recurring_services_next_billing_date_index` (next_billing_date); `recurring_services_service_project_id_foreign` (service_project_id); `recurring_services_status_index` (status).

## reminder_logs

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `related_type` | `varchar(255)` | NO | `NULL` | MUL  |
| `related_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `recipient_email` | `varchar(255)` | NO | `NULL` | MUL  |
| `type` | `varchar(255)` | NO | `NULL` | MUL  |
| `status` | `varchar(255)` | NO | `pending` | MUL  |
| `sent_at` | `timestamp` | YES | `NULL` |   |
| `message` | `text` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Índices: `PRIMARY` (id) — único; `reminder_logs_recipient_email_index` (recipient_email); `reminder_logs_related_id_index` (related_id); `reminder_logs_related_type_index` (related_type); `reminder_logs_status_index` (status); `reminder_logs_type_index` (type).

## role_permissions

Registros: **42**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `role` | `varchar(255)` | NO | `NULL` | MUL  |
| `permission_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `permission_id` → `permissions.id`; exclusão: CASCADE; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `role_permissions_permission_id_foreign` (permission_id); `role_permissions_role_index` (role); `role_permissions_role_permission_id_unique` (role, permission_id) — único.

## saas_payments

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `tenant_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `subscription_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `amount` | `decimal(12,2)` | NO | `0.00` |   |
| `due_date` | `date` | YES | `NULL` |   |
| `paid_at` | `timestamp` | YES | `NULL` |   |
| `status` | `varchar(255)` | NO | `pending` | MUL  |
| `payment_method` | `varchar(255)` | YES | `NULL` |   |
| `transaction_code` | `varchar(255)` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `subscription_id` → `subscriptions.id`; exclusão: SET NULL; atualização: NO ACTION.
- `tenant_id` → `tenants.id`; exclusão: CASCADE; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `saas_payments_status_index` (status); `saas_payments_subscription_id_foreign` (subscription_id); `saas_payments_tenant_id_foreign` (tenant_id).

## security_events

Registros: **12**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `user_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `type` | `varchar(255)` | NO | `NULL` | MUL  |
| `severity` | `varchar(255)` | NO | `low` | MUL  |
| `ip_address` | `varchar(45)` | YES | `NULL` | MUL  |
| `user_agent` | `text` | YES | `NULL` |   |
| `description` | `text` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `user_id` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `security_events_ip_address_index` (ip_address); `security_events_severity_index` (severity); `security_events_type_index` (type); `security_events_user_id_foreign` (user_id).

## service_order_items

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `service_order_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `stock_item_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `quantity` | `decimal(12,2)` | NO | `NULL` |   |
| `unit_value` | `decimal(12,2)` | NO | `0.00` |   |
| `total_value` | `decimal(12,2)` | NO | `0.00` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `service_order_id` → `service_orders.id`; exclusão: CASCADE; atualização: NO ACTION.
- `stock_item_id` → `stock_items.id`; exclusão: RESTRICT; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `service_order_items_service_order_id_foreign` (service_order_id); `service_order_items_stock_item_id_foreign` (stock_item_id).

## service_orders

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `tenant_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `client_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `ticket_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `employee_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `equipment_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `number` | `varchar(255)` | NO | `NULL` | UNI  |
| `title` | `varchar(255)` | NO | `NULL` |   |
| `description` | `text` | YES | `NULL` |   |
| `service_type` | `varchar(255)` | YES | `NULL` | MUL  |
| `status` | `varchar(255)` | NO | `open` | MUL  |
| `scheduled_at` | `timestamp` | YES | `NULL` | MUL  |
| `started_at` | `timestamp` | YES | `NULL` |   |
| `finished_at` | `timestamp` | YES | `NULL` |   |
| `technical_report` | `text` | YES | `NULL` |   |
| `client_signature_path` | `varchar(255)` | YES | `NULL` |   |
| `created_by` | `bigint unsigned` | YES | `NULL` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `client_id` → `clients.id`; exclusão: CASCADE; atualização: NO ACTION.
- `created_by` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.
- `employee_id` → `employees.id`; exclusão: SET NULL; atualização: NO ACTION.
- `equipment_id` → `client_equipments.id`; exclusão: SET NULL; atualização: NO ACTION.
- `tenant_id` → `tenants.id`; exclusão: SET NULL; atualização: NO ACTION.
- `ticket_id` → `support_tickets.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `service_orders_client_id_foreign` (client_id); `service_orders_created_by_foreign` (created_by); `service_orders_employee_id_foreign` (employee_id); `service_orders_equipment_id_foreign` (equipment_id); `service_orders_number_unique` (number) — único; `service_orders_scheduled_at_index` (scheduled_at); `service_orders_service_type_index` (service_type); `service_orders_status_index` (status); `service_orders_tenant_id_foreign` (tenant_id); `service_orders_ticket_id_foreign` (ticket_id).

## service_ratings

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `client_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `ticket_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `service_order_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `rating` | `tinyint unsigned` | NO | `NULL` |   |
| `comment` | `text` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `client_id` → `clients.id`; exclusão: CASCADE; atualização: NO ACTION.
- `service_order_id` → `service_orders.id`; exclusão: SET NULL; atualização: NO ACTION.
- `ticket_id` → `support_tickets.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `service_ratings_client_id_foreign` (client_id); `service_ratings_service_order_id_foreign` (service_order_id); `service_ratings_ticket_id_foreign` (ticket_id).

## services_projects

Registros: **2**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `tenant_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `client_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `title` | `varchar(255)` | NO | `NULL` |   |
| `description` | `text` | YES | `NULL` |   |
| `type` | `varchar(255)` | YES | `NULL` | MUL  |
| `status` | `varchar(255)` | NO | `active` | MUL  |
| `start_date` | `date` | YES | `NULL` |   |
| `end_date` | `date` | YES | `NULL` |   |
| `monthly_value` | `decimal(12,2)` | YES | `NULL` |   |
| `contract_value` | `decimal(12,2)` | YES | `NULL` |   |
| `responsible_employee_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `client_id` → `clients.id`; exclusão: CASCADE; atualização: NO ACTION.
- `responsible_employee_id` → `employees.id`; exclusão: SET NULL; atualização: NO ACTION.
- `tenant_id` → `tenants.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `services_projects_client_id_foreign` (client_id); `services_projects_responsible_employee_id_foreign` (responsible_employee_id); `services_projects_status_index` (status); `services_projects_tenant_id_foreign` (tenant_id); `services_projects_type_index` (type).

## sessions

Registros: **5**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `varchar(255)` | NO | `NULL` | PRI  |
| `user_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `ip_address` | `varchar(45)` | YES | `NULL` |   |
| `user_agent` | `text` | YES | `NULL` |   |
| `payload` | `longtext` | NO | `NULL` |   |
| `last_activity` | `int` | NO | `NULL` | MUL  |

Índices: `PRIMARY` (id) — único; `sessions_last_activity_index` (last_activity); `sessions_user_id_index` (user_id).

## stock_items

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `tenant_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `name` | `varchar(255)` | NO | `NULL` |   |
| `description` | `text` | YES | `NULL` |   |
| `sku` | `varchar(255)` | YES | `NULL` | UNI  |
| `category` | `varchar(255)` | YES | `NULL` | MUL  |
| `unit` | `varchar(255)` | NO | `un` |   |
| `quantity` | `decimal(12,2)` | NO | `0.00` |   |
| `minimum_quantity` | `decimal(12,2)` | NO | `0.00` |   |
| `status` | `varchar(255)` | NO | `active` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `tenant_id` → `tenants.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `stock_items_category_index` (category); `stock_items_sku_unique` (sku) — único; `stock_items_status_index` (status); `stock_items_tenant_id_foreign` (tenant_id).

## stock_movements

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `stock_item_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `type` | `varchar(255)` | NO | `NULL` | MUL  |
| `quantity` | `decimal(12,2)` | NO | `NULL` |   |
| `reason` | `text` | YES | `NULL` |   |
| `related_type` | `varchar(255)` | YES | `NULL` | MUL  |
| `related_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `created_by` | `bigint unsigned` | YES | `NULL` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `created_by` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.
- `stock_item_id` → `stock_items.id`; exclusão: CASCADE; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `stock_movements_created_by_foreign` (created_by); `stock_movements_related_id_index` (related_id); `stock_movements_related_type_index` (related_type); `stock_movements_stock_item_id_foreign` (stock_item_id); `stock_movements_type_index` (type).

## subscriptions

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `tenant_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `plan_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `status` | `varchar(255)` | NO | `trial` | MUL  |
| `started_at` | `timestamp` | YES | `NULL` |   |
| `ends_at` | `timestamp` | YES | `NULL` |   |
| `trial_ends_at` | `timestamp` | YES | `NULL` |   |
| `cancelled_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `plan_id` → `plans.id`; exclusão: RESTRICT; atualização: NO ACTION.
- `tenant_id` → `tenants.id`; exclusão: CASCADE; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `subscriptions_plan_id_foreign` (plan_id); `subscriptions_status_index` (status); `subscriptions_tenant_id_foreign` (tenant_id).

## support_queues

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `ticket_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `client_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `assigned_to` | `bigint unsigned` | YES | `NULL` | MUL  |
| `priority` | `varchar(255)` | NO | `medium` | MUL  |
| `status` | `varchar(255)` | NO | `waiting` | MUL  |
| `position` | `int unsigned` | NO | `0` | MUL  |
| `entered_at` | `timestamp` | YES | `NULL` |   |
| `started_at` | `timestamp` | YES | `NULL` |   |
| `finished_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `assigned_to` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.
- `client_id` → `clients.id`; exclusão: SET NULL; atualização: NO ACTION.
- `ticket_id` → `support_tickets.id`; exclusão: CASCADE; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `support_queues_assigned_to_foreign` (assigned_to); `support_queues_client_id_foreign` (client_id); `support_queues_position_index` (position); `support_queues_priority_index` (priority); `support_queues_status_index` (status); `support_queues_ticket_id_foreign` (ticket_id).

## support_slas

Registros: **1**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `name` | `varchar(255)` | NO | `NULL` |   |
| `priority` | `varchar(255)` | NO | `NULL` | MUL  |
| `response_time_minutes` | `int unsigned` | NO | `NULL` |   |
| `resolution_time_minutes` | `int unsigned` | NO | `NULL` |   |
| `status` | `varchar(255)` | NO | `active` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Índices: `PRIMARY` (id) — único; `support_slas_priority_index` (priority); `support_slas_status_index` (status).

## support_ticket_attachments

Registros: **1**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `ticket_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `message_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `uploaded_by` | `bigint unsigned` | YES | `NULL` | MUL  |
| `file_path` | `varchar(255)` | NO | `NULL` |   |
| `file_name` | `varchar(255)` | NO | `NULL` |   |
| `file_type` | `varchar(255)` | YES | `NULL` |   |
| `file_size` | `bigint unsigned` | NO | `0` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `message_id` → `support_ticket_messages.id`; exclusão: SET NULL; atualização: NO ACTION.
- `ticket_id` → `support_tickets.id`; exclusão: CASCADE; atualização: NO ACTION.
- `uploaded_by` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `support_ticket_attachments_message_id_foreign` (message_id); `support_ticket_attachments_ticket_id_foreign` (ticket_id); `support_ticket_attachments_uploaded_by_foreign` (uploaded_by).

## support_ticket_messages

Registros: **1**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `ticket_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `user_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `message` | `text` | NO | `NULL` |   |
| `is_internal` | `tinyint(1)` | NO | `0` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `ticket_id` → `support_tickets.id`; exclusão: CASCADE; atualização: NO ACTION.
- `user_id` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `support_ticket_messages_ticket_id_foreign` (ticket_id); `support_ticket_messages_user_id_foreign` (user_id).

## support_ticket_status_histories

Registros: **4**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `ticket_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `old_status` | `varchar(255)` | YES | `NULL` |   |
| `new_status` | `varchar(255)` | NO | `NULL` | MUL  |
| `changed_by` | `bigint unsigned` | YES | `NULL` | MUL  |
| `comment` | `text` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `changed_by` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.
- `ticket_id` → `support_tickets.id`; exclusão: CASCADE; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `support_ticket_status_histories_changed_by_foreign` (changed_by); `support_ticket_status_histories_new_status_index` (new_status); `support_ticket_status_histories_ticket_id_foreign` (ticket_id).

## support_tickets

Registros: **5**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `tenant_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `client_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `equipment_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `user_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `assigned_to` | `bigint unsigned` | YES | `NULL` | MUL  |
| `title` | `varchar(255)` | NO | `NULL` |   |
| `description` | `text` | NO | `NULL` |   |
| `priority` | `varchar(255)` | NO | `medium` | MUL  |
| `status` | `varchar(255)` | NO | `open` | MUL  |
| `category` | `varchar(255)` | YES | `NULL` |   |
| `sla_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `first_response_at` | `timestamp` | YES | `NULL` |   |
| `due_response_at` | `timestamp` | YES | `NULL` | MUL  |
| `due_resolution_at` | `timestamp` | YES | `NULL` | MUL  |
| `sla_status` | `varchar(255)` | NO | `on_time` | MUL  |
| `opened_at` | `timestamp` | YES | `NULL` |   |
| `closed_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `assigned_to` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.
- `client_id` → `clients.id`; exclusão: SET NULL; atualização: NO ACTION.
- `equipment_id` → `client_equipments.id`; exclusão: SET NULL; atualização: NO ACTION.
- `sla_id` → `support_slas.id`; exclusão: SET NULL; atualização: NO ACTION.
- `tenant_id` → `tenants.id`; exclusão: SET NULL; atualização: NO ACTION.
- `user_id` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `support_tickets_assigned_to_foreign` (assigned_to); `support_tickets_client_id_foreign` (client_id); `support_tickets_due_resolution_at_index` (due_resolution_at); `support_tickets_due_response_at_index` (due_response_at); `support_tickets_equipment_id_foreign` (equipment_id); `support_tickets_priority_index` (priority); `support_tickets_sla_id_foreign` (sla_id); `support_tickets_sla_status_index` (sla_status); `support_tickets_status_index` (status); `support_tickets_tenant_id_foreign` (tenant_id); `support_tickets_user_id_foreign` (user_id).

## system_settings

Registros: **40**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `key` | `varchar(255)` | NO | `NULL` | UNI  |
| `value` | `text` | YES | `NULL` |   |
| `type` | `varchar(255)` | NO | `string` |   |
| `group` | `varchar(255)` | NO | `system` | MUL  |
| `description` | `text` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Índices: `PRIMARY` (id) — único; `system_settings_group_index` (group); `system_settings_key_unique` (key) — único.

## system_updates

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `version` | `varchar(255)` | NO | `NULL` | MUL  |
| `title` | `varchar(255)` | NO | `NULL` |   |
| `description` | `text` | YES | `NULL` |   |
| `status` | `varchar(255)` | NO | `installed` | MUL  |
| `released_at` | `timestamp` | YES | `NULL` |   |
| `installed_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Índices: `PRIMARY` (id) — único; `system_updates_status_index` (status); `system_updates_version_index` (version).

## tenant_registrations

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `company_name` | `varchar(255)` | NO | `NULL` |   |
| `trade_name` | `varchar(255)` | YES | `NULL` |   |
| `document` | `varchar(255)` | YES | `NULL` |   |
| `responsible_name` | `varchar(255)` | NO | `NULL` |   |
| `responsible_email` | `varchar(255)` | NO | `NULL` |   |
| `responsible_phone` | `varchar(255)` | YES | `NULL` |   |
| `selected_plan_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `status` | `varchar(255)` | NO | `pending` | MUL  |
| `token` | `varchar(255)` | YES | `NULL` | UNI  |
| `approved_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `selected_plan_id` → `plans.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `tenant_registrations_selected_plan_id_foreign` (selected_plan_id); `tenant_registrations_status_index` (status); `tenant_registrations_token_unique` (token) — único.

## tenants

Registros: **1**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `name` | `varchar(255)` | NO | `NULL` |   |
| `document` | `varchar(255)` | YES | `NULL` |   |
| `domain` | `varchar(255)` | YES | `NULL` | MUL  |
| `status` | `varchar(255)` | NO | `active` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Índices: `PRIMARY` (id) — único; `tenants_domain_index` (domain); `tenants_status_index` (status).

## time_entries

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `employee_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `type` | `varchar(255)` | NO | `NULL` | MUL  |
| `entry_at` | `timestamp` | NO | `NULL` | MUL  |
| `source` | `varchar(255)` | NO | `web` | MUL  |
| `ip_address` | `varchar(255)` | YES | `NULL` |   |
| `location` | `varchar(255)` | YES | `NULL` |   |
| `device_info` | `text` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `employee_id` → `employees.id`; exclusão: CASCADE; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `time_entries_employee_id_foreign` (employee_id); `time_entries_entry_at_index` (entry_at); `time_entries_source_index` (source); `time_entries_type_index` (type).

## user_consents

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `user_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `type` | `varchar(255)` | NO | `NULL` | MUL  |
| `version` | `varchar(255)` | YES | `NULL` |   |
| `accepted_at` | `timestamp` | YES | `NULL` |   |
| `revoked_at` | `timestamp` | YES | `NULL` |   |
| `ip_address` | `varchar(45)` | YES | `NULL` |   |
| `user_agent` | `text` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `user_id` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `user_consents_type_index` (type); `user_consents_user_id_foreign` (user_id).

## user_permissions

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `user_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `permission_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `allowed` | `tinyint(1)` | NO | `1` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `permission_id` → `permissions.id`; exclusão: CASCADE; atualização: NO ACTION.
- `user_id` → `users.id`; exclusão: CASCADE; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `user_permissions_permission_id_foreign` (permission_id); `user_permissions_user_id_permission_id_unique` (user_id, permission_id) — único.

## user_sessions

Registros: **12**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `user_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `token_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `ip_address` | `varchar(45)` | YES | `NULL` |   |
| `user_agent` | `text` | YES | `NULL` |   |
| `device_name` | `varchar(255)` | YES | `NULL` |   |
| `last_activity_at` | `timestamp` | YES | `NULL` |   |
| `revoked_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `user_id` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `user_sessions_token_id_index` (token_id); `user_sessions_user_id_foreign` (user_id).

## users

Registros: **10**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `tenant_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `name` | `varchar(255)` | NO | `NULL` |   |
| `email` | `varchar(255)` | NO | `NULL` | UNI  |
| `email_verified_at` | `timestamp` | YES | `NULL` |   |
| `password` | `varchar(255)` | NO | `NULL` |   |
| `role` | `varchar(255)` | NO | `cliente` | MUL  |
| `status` | `varchar(255)` | NO | `active` | MUL  |
| `blocked_at` | `timestamp` | YES | `NULL` |   |
| `blocked_reason` | `text` | YES | `NULL` |   |
| `blocked_by` | `bigint unsigned` | YES | `NULL` | MUL  |
| `last_login_at` | `timestamp` | YES | `NULL` |   |
| `remember_token` | `varchar(100)` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `blocked_by` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.
- `tenant_id` → `tenants.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `users_blocked_by_foreign` (blocked_by); `users_email_unique` (email) — único; `users_role_index` (role); `users_status_index` (status); `users_tenant_id_foreign` (tenant_id).

## vacations

Registros: **1**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `employee_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `start_date` | `date` | NO | `NULL` |   |
| `end_date` | `date` | NO | `NULL` |   |
| `days` | `int unsigned` | NO | `0` |   |
| `status` | `varchar(255)` | NO | `requested` | MUL  |
| `approved_by` | `bigint unsigned` | YES | `NULL` | MUL  |
| `approved_at` | `timestamp` | YES | `NULL` |   |
| `notes` | `text` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `approved_by` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.
- `employee_id` → `employees.id`; exclusão: CASCADE; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `vacations_approved_by_foreign` (approved_by); `vacations_employee_id_foreign` (employee_id); `vacations_status_index` (status).

## whatsapp_clicks

Registros: **4**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `ip_address` | `varchar(45)` | YES | `NULL` |   |
| `user_agent` | `text` | YES | `NULL` |   |
| `referer` | `text` | YES | `NULL` |   |
| `accessed_url` | `text` | YES | `NULL` |   |
| `clicked_at` | `timestamp` | NO | `NULL` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Índices: `PRIMARY` (id) — único; `whatsapp_clicks_clicked_at_index` (clicked_at).

## whatsapp_messages

Registros: **1**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `client_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `user_id` | `bigint unsigned` | YES | `NULL` | MUL  |
| `phone` | `varchar(255)` | NO | `NULL` |   |
| `message` | `text` | NO | `NULL` |   |
| `type` | `varchar(255)` | NO | `custom` | MUL  |
| `status` | `varchar(255)` | NO | `pending` | MUL  |
| `provider` | `varchar(255)` | YES | `NULL` |   |
| `provider_response` | `json` | YES | `NULL` |   |
| `sent_at` | `timestamp` | YES | `NULL` |   |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `client_id` → `clients.id`; exclusão: SET NULL; atualização: NO ACTION.
- `user_id` → `users.id`; exclusão: SET NULL; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `whatsapp_messages_client_id_foreign` (client_id); `whatsapp_messages_status_index` (status); `whatsapp_messages_type_index` (type); `whatsapp_messages_user_id_foreign` (user_id).

## work_shifts

Registros: **0**. Engine: InnoDB. Collation: utf8mb4_unicode_ci.

| Coluna | Tipo | Aceita nulo | Padrão | Chave / extra |
|---|---|---|---|---|
| `id` | `bigint unsigned` | NO | `NULL` | PRI auto_increment |
| `employee_id` | `bigint unsigned` | NO | `NULL` | MUL  |
| `title` | `varchar(255)` | NO | `NULL` |   |
| `start_time` | `time` | NO | `NULL` |   |
| `end_time` | `time` | NO | `NULL` |   |
| `break_minutes` | `int unsigned` | NO | `0` |   |
| `days_of_week` | `json` | YES | `NULL` |   |
| `status` | `varchar(255)` | NO | `active` | MUL  |
| `created_at` | `timestamp` | YES | `NULL` |   |
| `updated_at` | `timestamp` | YES | `NULL` |   |

Relações físicas:

- `employee_id` → `employees.id`; exclusão: CASCADE; atualização: NO ACTION.

Índices: `PRIMARY` (id) — único; `work_shifts_employee_id_foreign` (employee_id); `work_shifts_status_index` (status).
