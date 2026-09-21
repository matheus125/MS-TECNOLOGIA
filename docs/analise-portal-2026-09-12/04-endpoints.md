# Inventário de endpoints da API

Extraído de `php artisan route:list --json` em 12/09/2026. As permissões abaixo são apenas os middlewares de rota; Requests e controllers podem impor restrições adicionais.

319 entradas de rota; GET/HEAD e PUT/PATCH agrupados conforme Laravel.

| Método | Caminho | Controller e ação | Middlewares |
|---|---|---|---|
| GET / HEAD | `/api/announcements` | `AnnouncementController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte,financeiro,funcionario,rh,comercial,customer_success,compliance` |
| POST | `/api/announcements` | `AnnouncementController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte,financeiro,funcionario,rh,comercial,customer_success,compliance` |
| PUT / PATCH | `/api/announcements/{announcement}` | `AnnouncementController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte,financeiro,funcionario,rh,comercial,customer_success,compliance` |
| DELETE | `/api/announcements/{announcement}` | `AnnouncementController@destroy` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte,financeiro,funcionario,rh,comercial,customer_success,compliance` |
| GET / HEAD | `/api/appointments` | `AppointmentController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,funcionario` |
| POST | `/api/appointments` | `AppointmentController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,funcionario` |
| GET / HEAD | `/api/appointments/{appointment}` | `AppointmentController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,funcionario` |
| PUT / PATCH | `/api/appointments/{appointment}` | `AppointmentController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,funcionario` |
| DELETE | `/api/appointments/{appointment}` | `AppointmentController@destroy` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,funcionario` |
| GET / HEAD | `/api/audit-logs` | `AuditLogController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,super_admin,compliance` |
| POST | `/api/auth/forgot-password` | `AuthController@forgotPassword` | `api` |
| POST | `/api/auth/login` | `AuthController@login` | `api` |
| POST | `/api/auth/logout` | `AuthController@logout` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum` |
| GET / HEAD | `/api/auth/me` | `AuthController@me` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum` |
| POST | `/api/auth/reset-password` | `AuthController@resetPassword` | `api` |
| GET / HEAD | `/api/automation-logs` | `AutomationLogController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| GET / HEAD | `/api/automation-rules` | `AutomationRuleController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| POST | `/api/automation-rules` | `AutomationRuleController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| GET / HEAD | `/api/automation-rules/{automation_rule}` | `AutomationRuleController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| PUT / PATCH | `/api/automation-rules/{automation_rule}` | `AutomationRuleController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| DELETE | `/api/automation-rules/{automation_rule}` | `AutomationRuleController@destroy` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| GET / HEAD | `/api/backups` | `BackupController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| POST | `/api/backups/run` | `BackupController@run` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| GET / HEAD | `/api/backups/{backup}/download` | `BackupController@download` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| GET / HEAD | `/api/business-intelligence` | `BusinessIntelligenceController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/cash-flows` | `CashFlowController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| POST | `/api/cash-flows` | `CashFlowController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/cash-flows/{cash_flow}` | `CashFlowController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| PUT / PATCH | `/api/cash-flows/{cash_flow}` | `CashFlowController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/client-equipments` | `ClientEquipmentController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte` |
| POST | `/api/client-equipments` | `ClientEquipmentController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte` |
| GET / HEAD | `/api/client-equipments/{client_equipment}` | `ClientEquipmentController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte` |
| PUT / PATCH | `/api/client-equipments/{client_equipment}` | `ClientEquipmentController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte` |
| DELETE | `/api/client-equipments/{client_equipment}` | `ClientEquipmentController@destroy` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte` |
| GET / HEAD | `/api/client-messages` | `ClientMessageController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte` |
| POST | `/api/client-messages` | `ClientMessageController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte` |
| GET / HEAD | `/api/client-messages/{client_message}` | `ClientMessageController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte` |
| PUT / PATCH | `/api/client-messages/{client_message}` | `ClientMessageController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte` |
| GET / HEAD | `/api/client-pipeline` | `ClientPipelineController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,comercial` |
| POST | `/api/client-pipeline` | `ClientPipelineController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,comercial` |
| GET / HEAD | `/api/client-pipeline/{client_pipeline}` | `ClientPipelineController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,comercial` |
| PUT / PATCH | `/api/client-pipeline/{client_pipeline}` | `ClientPipelineController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,comercial` |
| DELETE | `/api/client-pipeline/{client_pipeline}` | `ClientPipelineController@destroy` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,comercial` |
| GET / HEAD | `/api/clients` | `ClientController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,comercial,customer_success` |
| POST | `/api/clients` | `ClientController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,comercial,customer_success` |
| GET / HEAD | `/api/clients/{client}` | `ClientController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,comercial,customer_success` |
| PUT / PATCH | `/api/clients/{client}` | `ClientController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,comercial,customer_success` |
| DELETE | `/api/clients/{client}` | `ClientController@destroy` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| GET / HEAD | `/api/clients/{client}/activities` | `ClientActivityController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,financeiro,comercial,customer_success` |
| POST | `/api/clients/{client}/activities` | `ClientActivityController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte,financeiro,comercial,customer_success` |
| GET / HEAD | `/api/commissions` | `CommissionController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro,funcionario` |
| POST | `/api/commissions` | `CommissionController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro,funcionario` |
| GET / HEAD | `/api/commissions/{commission}` | `CommissionController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro,funcionario` |
| PUT / PATCH | `/api/commissions/{commission}` | `CommissionController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro,funcionario` |
| POST | `/api/commissions/{commission}/approve` | `CommissionController@approve` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| POST | `/api/commissions/{commission}/mark-paid` | `CommissionController@markPaid` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/contracts` | `ContractController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,financeiro,customer_success` |
| POST | `/api/contracts` | `ContractController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,financeiro,customer_success` |
| GET / HEAD | `/api/contracts/{contract}` | `ContractController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,financeiro,customer_success` |
| PUT / PATCH | `/api/contracts/{contract}` | `ContractController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,financeiro,customer_success` |
| DELETE | `/api/contracts/{contract}` | `ContractController@destroy` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,financeiro,customer_success` |
| POST | `/api/contracts/{contract}/accept` | `ContractController@accept` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente` |
| GET / HEAD | `/api/contracts/{contract}/pdf` | `PdfGenerationController@contract` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,financeiro` |
| POST | `/api/contracts/{contract}/renew` | `ContractController@renew` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| POST | `/api/contracts/{contract}/send-email` | `EmailSendController@contract` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/cost-centers` | `FinancialReferenceController@costCenters` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| POST | `/api/cost-centers` | `FinancialReferenceController@storeCostCenter` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/dashboard` | `DashboardController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum` |
| GET / HEAD | `/api/digital-acceptances` | `DigitalAcceptanceController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente` |
| GET / HEAD | `/api/document-templates` | `DocumentTemplateController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,compliance` |
| POST | `/api/document-templates` | `DocumentTemplateController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,compliance` |
| GET / HEAD | `/api/document-templates/{document_template}` | `DocumentTemplateController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,compliance` |
| PUT / PATCH | `/api/document-templates/{document_template}` | `DocumentTemplateController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,compliance` |
| DELETE | `/api/document-templates/{document_template}` | `DocumentTemplateController@destroy` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,compliance` |
| GET / HEAD | `/api/documents` | `DocumentController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,financeiro,funcionario,customer_success,compliance` |
| POST | `/api/documents` | `DocumentController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,financeiro,funcionario,customer_success,compliance` |
| GET / HEAD | `/api/documents/{document}` | `DocumentController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,financeiro,funcionario,customer_success,compliance` |
| DELETE | `/api/documents/{document}` | `DocumentController@destroy` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,financeiro,funcionario,customer_success,compliance` |
| GET / HEAD | `/api/documents/{document}/download` | `DocumentController@download` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,financeiro,funcionario,customer_success,compliance` |
| GET / HEAD | `/api/dre` | `DreController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/email-logs` | `EmailSendController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| GET / HEAD | `/api/employee-benefits` | `EmployeeBenefitController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario,rh` |
| POST | `/api/employee-benefits` | `EmployeeBenefitController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario,rh` |
| PUT / PATCH | `/api/employee-benefits/{employee_benefit}` | `EmployeeBenefitController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario,rh` |
| GET / HEAD | `/api/employee-documents` | `EmployeeDocumentController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario,rh` |
| POST | `/api/employee-documents` | `EmployeeDocumentController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario,rh` |
| GET / HEAD | `/api/employee-offboardings` | `EmployeeOffboardingController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,rh` |
| POST | `/api/employee-offboardings` | `EmployeeOffboardingController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,rh` |
| GET / HEAD | `/api/employee-onboardings` | `EmployeeOnboardingController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,rh` |
| POST | `/api/employee-onboardings` | `EmployeeOnboardingController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,rh` |
| GET / HEAD | `/api/employee-tasks` | `EmployeeTaskController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario` |
| POST | `/api/employee-tasks` | `EmployeeTaskController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario` |
| GET / HEAD | `/api/employee-tasks/{employee_task}` | `EmployeeTaskController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario` |
| PUT / PATCH | `/api/employee-tasks/{employee_task}` | `EmployeeTaskController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario` |
| POST | `/api/employee-tasks/{id}/attachments` | `EmployeeTaskAttachmentController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario` |
| POST | `/api/employee-tasks/{id}/comments` | `EmployeeTaskCommentController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario` |
| GET / HEAD | `/api/employees` | `EmployeeController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario,rh` |
| POST | `/api/employees` | `EmployeeController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario,rh` |
| GET / HEAD | `/api/employees/{employee}` | `EmployeeController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario,rh` |
| PUT / PATCH | `/api/employees/{employee}` | `EmployeeController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario,rh` |
| DELETE | `/api/employees/{employee}` | `EmployeeController@destroy` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| GET / HEAD | `/api/expenses` | `ExpenseController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| POST | `/api/expenses` | `ExpenseController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/expenses/{expense}` | `ExpenseController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| PUT / PATCH | `/api/expenses/{expense}` | `ExpenseController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| POST | `/api/expenses/{expense}/mark-paid` | `ExpenseController@markPaid` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/financial-categories` | `FinancialReferenceController@categories` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| POST | `/api/financial-categories` | `FinancialReferenceController@storeCategory` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/financial-histories` | `FinancialHistoryController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/generated-documents/{generatedDocument}/download` | `PdfGenerationController@download` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,financeiro,funcionario` |
| GET / HEAD | `/api/goals` | `GoalController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro,funcionario,suporte` |
| POST | `/api/goals` | `GoalController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro,funcionario,suporte` |
| GET / HEAD | `/api/goals/{goal}` | `GoalController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro,funcionario,suporte` |
| PUT / PATCH | `/api/goals/{goal}` | `GoalController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro,funcionario,suporte` |
| GET / HEAD | `/api/hr-dashboard` | `HrDashboardController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,rh` |
| GET / HEAD | `/api/internal-notes` | `InternalNoteController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte,financeiro,funcionario` |
| POST | `/api/internal-notes` | `InternalNoteController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte,financeiro,funcionario` |
| GET / HEAD | `/api/invoices` | `InvoiceController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,financeiro` |
| POST | `/api/invoices` | `InvoiceController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,financeiro` |
| POST | `/api/invoices/generate-recurring` | `InvoiceController@generateRecurring` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/invoices/{invoice}` | `InvoiceController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,financeiro` |
| PUT / PATCH | `/api/invoices/{invoice}` | `InvoiceController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,financeiro` |
| POST | `/api/invoices/{invoice}/cancel` | `InvoiceController@cancel` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| POST | `/api/invoices/{invoice}/mark-as-paid` | `InvoiceController@markAsPaid` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/invoices/{invoice}/pdf` | `PdfGenerationController@invoice` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,financeiro` |
| POST | `/api/invoices/{invoice}/send-email` | `EmailSendController@invoice` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/job-applications` | `JobApplicationController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| GET / HEAD | `/api/job-applications/{jobApplication}` | `JobApplicationController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| PUT | `/api/job-applications/{jobApplication}` | `JobApplicationController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| GET / HEAD | `/api/job-applications/{jobApplication}/download-resume` | `JobApplicationController@downloadResume` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| GET / HEAD | `/api/knowledge-base-articles` | `KnowledgeBaseArticleController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,financeiro,funcionario` |
| POST | `/api/knowledge-base-articles` | `KnowledgeBaseArticleController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,financeiro,funcionario` |
| POST | `/api/knowledge-base-articles/{knowledgeBaseArticle}/tickets/{supportTicket}` | `KnowledgeBaseArticleController@attachTicket` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte` |
| GET / HEAD | `/api/knowledge-base-articles/{knowledge_base_article}` | `KnowledgeBaseArticleController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,financeiro,funcionario` |
| PUT / PATCH | `/api/knowledge-base-articles/{knowledge_base_article}` | `KnowledgeBaseArticleController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,financeiro,funcionario` |
| DELETE | `/api/knowledge-base-articles/{knowledge_base_article}` | `KnowledgeBaseArticleController@destroy` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,financeiro,funcionario` |
| GET / HEAD | `/api/leads` | `LeadController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,comercial` |
| POST | `/api/leads` | `LeadController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,comercial` |
| GET / HEAD | `/api/leads/{lead}` | `LeadController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,comercial` |
| PUT / PATCH | `/api/leads/{lead}` | `LeadController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,comercial` |
| POST | `/api/leads/{lead}/convert-client` | `LeadController@convertClient` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,comercial` |
| POST | `/api/leads/{lead}/proposal` | `LeadController@createProposal` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,comercial` |
| POST | `/api/maintenance/clear-cache` | `MaintenanceController@clearCache` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,super_admin` |
| GET / HEAD | `/api/maintenance/logs` | `MaintenanceController@logs` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,super_admin` |
| POST | `/api/maintenance/run-backup` | `MaintenanceController@runBackup` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,super_admin` |
| GET / HEAD | `/api/maintenance/status` | `MaintenanceController@status` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,super_admin` |
| GET / HEAD | `/api/notifications` | `NotificationController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum` |
| POST | `/api/notifications/read-all` | `NotificationController@readAll` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum` |
| GET / HEAD | `/api/notifications/unread-count` | `NotificationController@unreadCount` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum` |
| DELETE | `/api/notifications/{notification}` | `NotificationController@destroy` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum` |
| POST | `/api/notifications/{notification}/read` | `NotificationController@read` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum` |
| GET / HEAD | `/api/payment-methods` | `FinancialReferenceController@paymentMethods` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| POST | `/api/payment-methods` | `FinancialReferenceController@storePaymentMethod` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/payments` | `PaymentController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,financeiro` |
| POST | `/api/payments` | `PaymentController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/payrolls` | `PayrollController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro,funcionario,rh` |
| POST | `/api/payrolls` | `PayrollController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro,funcionario,rh` |
| PUT / PATCH | `/api/payrolls/{payroll}` | `PayrollController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro,funcionario,rh` |
| POST | `/api/payrolls/{payroll}/approve` | `PayrollController@approve` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,rh` |
| POST | `/api/payrolls/{payroll}/mark-paid` | `PayrollController@markPaid` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/permissions` | `PermissionController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,super_admin` |
| POST | `/api/permissions` | `PermissionController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,super_admin` |
| PUT | `/api/permissions/{permission}` | `PermissionController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,super_admin` |
| GET / HEAD | `/api/privacy-requests` | `PrivacyRequestController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum` |
| POST | `/api/privacy-requests` | `PrivacyRequestController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum` |
| PUT | `/api/privacy-requests/{privacyRequest}` | `PrivacyRequestController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,super_admin,compliance` |
| GET / HEAD | `/api/privacy-requests/{privacyRequest}/export` | `PrivacyRequestController@export` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum` |
| GET / HEAD | `/api/productivity-dashboard` | `ProductivityDashboardController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte,funcionario` |
| GET / HEAD | `/api/profile` | `ProfileController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum` |
| PUT | `/api/profile` | `ProfileController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum` |
| POST | `/api/profile/change-password` | `ProfileController@changePassword` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum` |
| GET / HEAD | `/api/proposals` | `ProposalController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,comercial` |
| POST | `/api/proposals` | `ProposalController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,comercial` |
| GET / HEAD | `/api/proposals/{proposal}` | `ProposalController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,comercial` |
| PUT / PATCH | `/api/proposals/{proposal}` | `ProposalController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,comercial` |
| DELETE | `/api/proposals/{proposal}` | `ProposalController@destroy` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,comercial` |
| POST | `/api/proposals/{proposal}/approve` | `ProposalController@approve` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente` |
| GET / HEAD | `/api/proposals/{proposal}/download` | `ProposalController@download` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente` |
| GET / HEAD | `/api/proposals/{proposal}/pdf` | `PdfGenerationController@proposal` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente` |
| POST | `/api/proposals/{proposal}/reject` | `ProposalController@reject` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente` |
| POST | `/api/proposals/{proposal}/send-email` | `EmailSendController@proposal` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,comercial` |
| GET / HEAD | `/api/public-support-requests` | `PublicSupportRequestController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte` |
| GET / HEAD | `/api/public-support-requests/{publicSupportRequest}` | `PublicSupportRequestController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte` |
| PUT | `/api/public-support-requests/{publicSupportRequest}` | `PublicSupportRequestController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte` |
| POST | `/api/public-support-requests/{publicSupportRequest}/convert-ticket` | `PublicSupportRequestController@convertTicket` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte` |
| POST | `/api/public/contact` | `PublicFormController@contact` | `api`, `Illuminate\Routing\Middleware\ThrottleRequests:10,1` |
| POST | `/api/public/job-application` | `PublicFormController@jobApplication` | `api`, `Illuminate\Routing\Middleware\ThrottleRequests:10,1` |
| GET / HEAD | `/api/public/plans` | `PublicPlanController@index` | `api`, `Illuminate\Routing\Middleware\ThrottleRequests:10,1` |
| POST | `/api/public/quote-request` | `PublicFormController@quoteRequest` | `api`, `Illuminate\Routing\Middleware\ThrottleRequests:10,1` |
| POST | `/api/public/support-request` | `PublicFormController@supportRequest` | `api`, `Illuminate\Routing\Middleware\ThrottleRequests:10,1` |
| POST | `/api/public/tenant-registration` | `TenantRegistrationController@publicStore` | `api`, `Illuminate\Routing\Middleware\ThrottleRequests:10,1` |
| PUT | `/api/quote-items/{quoteItem}` | `QuoteItemController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,comercial` |
| DELETE | `/api/quote-items/{quoteItem}` | `QuoteItemController@destroy` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,comercial` |
| GET / HEAD | `/api/quotes` | `QuoteController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,comercial` |
| POST | `/api/quotes` | `QuoteController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,comercial` |
| GET / HEAD | `/api/quotes/{quote}` | `QuoteController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,comercial` |
| PUT / PATCH | `/api/quotes/{quote}` | `QuoteController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,comercial` |
| POST | `/api/quotes/{quote}/approve` | `QuoteController@approve` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente` |
| POST | `/api/quotes/{quote}/items` | `QuoteItemController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,comercial` |
| GET / HEAD | `/api/quotes/{quote}/pdf` | `PdfGenerationController@quote` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente` |
| POST | `/api/quotes/{quote}/reject` | `QuoteController@reject` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente` |
| POST | `/api/quotes/{quote}/send` | `QuoteController@send` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,comercial` |
| POST | `/api/quotes/{quote}/send-email` | `EmailSendController@quote` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,comercial` |
| GET / HEAD | `/api/recurring-services` | `RecurringServiceController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,financeiro` |
| POST | `/api/recurring-services` | `RecurringServiceController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,financeiro` |
| GET / HEAD | `/api/recurring-services/{recurring_service}` | `RecurringServiceController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,financeiro` |
| PUT / PATCH | `/api/recurring-services/{recurring_service}` | `RecurringServiceController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,financeiro` |
| DELETE | `/api/recurring-services/{recurring_service}` | `RecurringServiceController@destroy` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,financeiro` |
| GET / HEAD | `/api/reminder-logs` | `ReminderController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| POST | `/api/reminders/run` | `ReminderController@run` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/reports` | `DashboardController@reports` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/reports/clients` | `ReportExportController@clients` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/reports/contracts` | `ReportExportController@contracts` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/reports/invoices` | `ReportExportController@invoices` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/reports/job-applications` | `ReportExportController@jobApplications` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| GET / HEAD | `/api/reports/leads` | `ReportExportController@leads` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| GET / HEAD | `/api/reports/logs` | `ReportExportController@logs` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| GET / HEAD | `/api/reports/operational/appointments` | `OperationalReportController@appointments` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte` |
| GET / HEAD | `/api/reports/operational/equipments` | `OperationalReportController@equipments` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte` |
| GET / HEAD | `/api/reports/operational/service-orders` | `OperationalReportController@serviceOrders` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte,financeiro` |
| GET / HEAD | `/api/reports/operational/stock` | `OperationalReportController@stock` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte` |
| GET / HEAD | `/api/reports/payments` | `ReportExportController@payments` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/reports/public-support-requests` | `ReportExportController@publicSupportRequests` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| GET / HEAD | `/api/reports/quotes` | `ReportExportController@quotes` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| GET / HEAD | `/api/reports/services` | `ReportExportController@services` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/reports/tasks` | `ReportExportController@tasks` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/reports/tickets` | `ReportExportController@tickets` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro` |
| GET / HEAD | `/api/security-events` | `SecurityEventController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,super_admin,compliance` |
| GET / HEAD | `/api/security-events/export` | `SecurityEventController@export` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,super_admin` |
| GET / HEAD | `/api/service-orders` | `ServiceOrderController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,funcionario,financeiro` |
| POST | `/api/service-orders` | `ServiceOrderController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,funcionario,financeiro` |
| POST | `/api/service-orders/{serviceOrder}/finish` | `ServiceOrderController@finish` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte,funcionario` |
| POST | `/api/service-orders/{serviceOrder}/items` | `ServiceOrderController@addItem` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte,funcionario` |
| GET / HEAD | `/api/service-orders/{serviceOrder}/pdf` | `PdfGenerationController@serviceOrder` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,funcionario,financeiro` |
| POST | `/api/service-orders/{serviceOrder}/send-email` | `EmailSendController@serviceOrder` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte` |
| POST | `/api/service-orders/{serviceOrder}/start` | `ServiceOrderController@start` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte,funcionario` |
| GET / HEAD | `/api/service-orders/{service_order}` | `ServiceOrderController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,funcionario,financeiro` |
| PUT / PATCH | `/api/service-orders/{service_order}` | `ServiceOrderController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,funcionario,financeiro` |
| GET / HEAD | `/api/service-projects` | `ServiceProjectController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,funcionario,customer_success` |
| POST | `/api/service-projects` | `ServiceProjectController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,funcionario,customer_success` |
| GET / HEAD | `/api/service-projects/{service_project}` | `ServiceProjectController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,funcionario,customer_success` |
| PUT / PATCH | `/api/service-projects/{service_project}` | `ServiceProjectController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,funcionario,customer_success` |
| DELETE | `/api/service-projects/{service_project}` | `ServiceProjectController@destroy` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,funcionario,customer_success` |
| GET / HEAD | `/api/service-ratings` | `ServiceRatingController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte` |
| POST | `/api/service-ratings` | `ServiceRatingController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte` |
| GET / HEAD | `/api/settings` | `SettingsController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| PUT | `/api/settings` | `SettingsController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| GET / HEAD | `/api/settings/company` | `SettingsController@company` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| POST | `/api/settings/company` | `SettingsController@updateCompany` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| POST | `/api/settings/test-email` | `SettingsController@testEmail` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| GET / HEAD | `/api/stock-items` | `StockItemController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte,funcionario` |
| POST | `/api/stock-items` | `StockItemController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte,funcionario` |
| GET / HEAD | `/api/stock-items/{stock_item}` | `StockItemController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte,funcionario` |
| PUT / PATCH | `/api/stock-items/{stock_item}` | `StockItemController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte,funcionario` |
| DELETE | `/api/stock-items/{stock_item}` | `StockItemController@destroy` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte,funcionario` |
| GET / HEAD | `/api/stock-movements` | `StockMovementController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte,funcionario` |
| POST | `/api/stock-movements` | `StockMovementController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| POST | `/api/superadmin/checkout-sessions/{checkoutSession}/mark-paid` | `TenantRegistrationController@markCheckoutPaid` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:super_admin` |
| GET / HEAD | `/api/superadmin/global-settings` | `GlobalSettingController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:super_admin` |
| POST | `/api/superadmin/global-settings` | `GlobalSettingController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:super_admin` |
| GET / HEAD | `/api/superadmin/plans` | `PlanController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:super_admin` |
| POST | `/api/superadmin/plans` | `PlanController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:super_admin` |
| PUT / PATCH | `/api/superadmin/plans/{plan}` | `PlanController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:super_admin` |
| GET / HEAD | `/api/superadmin/saas-payments` | `SaasPaymentController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:super_admin` |
| POST | `/api/superadmin/saas-payments` | `SaasPaymentController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:super_admin` |
| PUT / PATCH | `/api/superadmin/saas-payments/{saas_payment}` | `SaasPaymentController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:super_admin` |
| GET / HEAD | `/api/superadmin/subscriptions` | `SubscriptionController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:super_admin` |
| POST | `/api/superadmin/subscriptions` | `SubscriptionController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:super_admin` |
| PUT / PATCH | `/api/superadmin/subscriptions/{subscription}` | `SubscriptionController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:super_admin` |
| GET / HEAD | `/api/superadmin/tenant-registrations` | `TenantRegistrationController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:super_admin` |
| GET / HEAD | `/api/superadmin/tenant-registrations/{tenantRegistration}` | `TenantRegistrationController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:super_admin` |
| POST | `/api/superadmin/tenant-registrations/{tenantRegistration}/approve` | `TenantRegistrationController@approve` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:super_admin` |
| POST | `/api/superadmin/tenant-registrations/{tenantRegistration}/create-checkout` | `TenantRegistrationController@createCheckout` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:super_admin` |
| POST | `/api/superadmin/tenant-registrations/{tenantRegistration}/reject` | `TenantRegistrationController@reject` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:super_admin` |
| GET / HEAD | `/api/support-queue` | `SupportQueueController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte` |
| POST | `/api/support-queue/{supportQueue}/finish` | `SupportQueueController@finish` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte` |
| POST | `/api/support-queue/{supportQueue}/start` | `SupportQueueController@start` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte` |
| GET / HEAD | `/api/support-slas` | `SupportSlaController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte` |
| POST | `/api/support-slas` | `SupportSlaController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte` |
| GET / HEAD | `/api/support-slas/{support_sla}` | `SupportSlaController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte` |
| PUT / PATCH | `/api/support-slas/{support_sla}` | `SupportSlaController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte` |
| DELETE | `/api/support-slas/{support_sla}` | `SupportSlaController@destroy` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,suporte` |
| GET / HEAD | `/api/support-ticket-attachments/{attachment}/download` | `SupportTicketController@downloadAttachment` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,funcionario,customer_success` |
| GET / HEAD | `/api/support-tickets` | `SupportTicketController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,funcionario,customer_success` |
| POST | `/api/support-tickets` | `SupportTicketController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,funcionario,customer_success` |
| POST | `/api/support-tickets/{supportTicket}/attachments` | `SupportTicketController@addAttachment` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,funcionario,customer_success` |
| POST | `/api/support-tickets/{supportTicket}/messages` | `SupportTicketController@addMessage` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,funcionario,customer_success` |
| GET / HEAD | `/api/support-tickets/{support_ticket}` | `SupportTicketController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,funcionario,customer_success` |
| PUT / PATCH | `/api/support-tickets/{support_ticket}` | `SupportTicketController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,cliente,suporte,funcionario,customer_success` |
| GET / HEAD | `/api/system/health` | `SystemHealthController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum` |
| GET / HEAD | `/api/tenants` | `TenantController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| POST | `/api/tenants` | `TenantController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| PUT / PATCH | `/api/tenants/{tenant}` | `TenantController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| GET / HEAD | `/api/time-entries` | `TimeEntryController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario,rh` |
| POST | `/api/time-entries` | `TimeEntryController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario,rh` |
| GET / HEAD | `/api/user-consents` | `UserConsentController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum` |
| POST | `/api/user-consents/accept` | `UserConsentController@accept` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum` |
| POST | `/api/user-consents/revoke` | `UserConsentController@revoke` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum` |
| GET / HEAD | `/api/user-sessions` | `UserSessionController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum` |
| POST | `/api/user-sessions/{userSession}/revoke` | `UserSessionController@revoke` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum` |
| GET / HEAD | `/api/users` | `UserController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,super_admin` |
| POST | `/api/users` | `UserController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,super_admin` |
| GET / HEAD | `/api/users/{user}` | `UserController@show` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,super_admin` |
| PUT / PATCH | `/api/users/{user}` | `UserController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,super_admin` |
| DELETE | `/api/users/{user}` | `UserController@destroy` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,super_admin` |
| POST | `/api/users/{user}/block` | `UserController@block` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,super_admin` |
| POST | `/api/users/{user}/reset-password` | `UserController@resetPassword` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| PATCH | `/api/users/{user}/status` | `UserController@changeStatus` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin` |
| POST | `/api/users/{user}/unblock` | `UserController@unblock` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,super_admin` |
| GET / HEAD | `/api/vacations` | `VacationController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario,rh` |
| POST | `/api/vacations` | `VacationController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario,rh` |
| PUT / PATCH | `/api/vacations/{vacation}` | `VacationController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario,rh` |
| POST | `/api/vacations/{vacation}/approve` | `VacationController@approve` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,rh` |
| POST | `/api/vacations/{vacation}/reject` | `VacationController@reject` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,rh` |
| GET / HEAD | `/api/whatsapp-messages` | `WhatsappMessageController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro,suporte` |
| POST | `/api/whatsapp-messages/send` | `WhatsappMessageController@send` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,financeiro,suporte` |
| GET / HEAD | `/api/work-shifts` | `WorkShiftController@index` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario,rh` |
| POST | `/api/work-shifts` | `WorkShiftController@store` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario,rh` |
| PUT / PATCH | `/api/work-shifts/{work_shift}` | `WorkShiftController@update` | `api`, `Illuminate\Auth\Middleware\Authenticate:sanctum`, `App\Http\Middleware\EnsureUserHasRole:admin,funcionario,rh` |
