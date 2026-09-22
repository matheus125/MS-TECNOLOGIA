<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AnnouncementController;
use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\AuditLogController;
use App\Http\Controllers\Api\AutomationLogController;
use App\Http\Controllers\Api\AutomationRuleController;
use App\Http\Controllers\Api\BackupController;
use App\Http\Controllers\Api\BusinessIntelligenceController;
use App\Http\Controllers\Api\CashFlowController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\ClientActivityController;
use App\Http\Controllers\Api\ClientEquipmentController;
use App\Http\Controllers\Api\ClientMessageController;
use App\Http\Controllers\Api\ClientPipelineController;
use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Api\CommissionController;
use App\Http\Controllers\Api\ContractController;
use App\Http\Controllers\Api\CustomerSuccessController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DigitalAcceptanceController;
use App\Http\Controllers\Api\DocumentTemplateController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\DreController;
use App\Http\Controllers\Api\EmailSendController;
use App\Http\Controllers\Api\EmployeeBenefitController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\EmployeeDocumentController;
use App\Http\Controllers\Api\EmployeeOffboardingController;
use App\Http\Controllers\Api\EmployeeOnboardingController;
use App\Http\Controllers\Api\EmployeeTaskController;
use App\Http\Controllers\Api\EmployeeTaskAttachmentController;
use App\Http\Controllers\Api\EmployeeTaskCommentController;
use App\Http\Controllers\Api\ExpenseController;
use App\Http\Controllers\Api\FinancialHistoryController;
use App\Http\Controllers\Api\FinancialReferenceController;
use App\Http\Controllers\Api\GoalController;
use App\Http\Controllers\Api\GlobalSettingController;
use App\Http\Controllers\Api\HrDashboardController;
use App\Http\Controllers\Api\InternalNoteController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\JobApplicationController;
use App\Http\Controllers\Api\KnowledgeBaseArticleController;
use App\Http\Controllers\Api\LeadController;
use App\Http\Controllers\Api\MaintenanceController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\OperationalReportController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PaymentWebhookController;
use App\Http\Controllers\Api\PayrollController;
use App\Http\Controllers\Api\PdfGenerationController;
use App\Http\Controllers\Api\PlanController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\PrivacyRequestController;
use App\Http\Controllers\Api\ProductivityDashboardController;
use App\Http\Controllers\Api\ProposalController;
use App\Http\Controllers\Api\PublicFormController;
use App\Http\Controllers\Api\PublicPlanController;
use App\Http\Controllers\Api\PublicSupportRequestController;
use App\Http\Controllers\Api\QuoteController;
use App\Http\Controllers\Api\QuoteItemController;
use App\Http\Controllers\Api\RecurringServiceController;
use App\Http\Controllers\Api\ReminderController;
use App\Http\Controllers\Api\ReportExportController;
use App\Http\Controllers\Api\SaasPaymentController;
use App\Http\Controllers\Api\SecurityEventController;
use App\Http\Controllers\Api\ServiceProjectController;
use App\Http\Controllers\Api\ServiceRatingController;
use App\Http\Controllers\Api\ServiceOrderController;
use App\Http\Controllers\Api\SettingsController;
use App\Http\Controllers\Api\StockItemController;
use App\Http\Controllers\Api\StockMovementController;
use App\Http\Controllers\Api\SupportSlaController;
use App\Http\Controllers\Api\SupportTicketController;
use App\Http\Controllers\Api\SupportQueueController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\SystemHealthController;
use App\Http\Controllers\Api\TenantController;
use App\Http\Controllers\Api\TenantRegistrationController;
use App\Http\Controllers\Api\TimeEntryController;
use App\Http\Controllers\Api\UserConsentController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\UserSessionController;
use App\Http\Controllers\Api\WhatsappMessageController;
use App\Http\Controllers\Api\WorkShiftController;
use App\Http\Controllers\Api\VacationController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/auth/reset-password', [AuthController::class, 'resetPassword']);

Route::middleware('throttle:10,1')->prefix('public')->group(function (): void {
    Route::get('/plans', [PublicPlanController::class, 'index']);
    Route::post('/tenant-registration', [TenantRegistrationController::class, 'publicStore']);
    Route::post('/contact', [PublicFormController::class, 'contact']);
    Route::post('/quote-request', [PublicFormController::class, 'quoteRequest']);
    Route::post('/support-request', [PublicFormController::class, 'supportRequest']);
    Route::post('/job-application', [PublicFormController::class, 'jobApplication']);
});
Route::post('/webhooks/{provider}/payments', [PaymentWebhookController::class, 'receive'])
    ->middleware('throttle:30,1');

Route::middleware(['auth:sanctum', 'tenant', 'tenant.active', 'maintenance'])->group(function (): void {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::get('/system/health', [SystemHealthController::class, 'index']);
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::post('/profile/change-password', [ProfileController::class, 'changePassword']);
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::prefix('customer-success')->middleware(['role:admin,customer_success', 'permission:customer_success.view'])->group(function (): void {
        Route::get('/dashboard', [CustomerSuccessController::class, 'dashboard']);
        Route::get('/accounts', [CustomerSuccessController::class, 'index']);
        Route::post('/accounts', [CustomerSuccessController::class, 'store'])->middleware('permission:customer_success.manage');
        Route::get('/accounts/{account}', [CustomerSuccessController::class, 'show']);
        Route::put('/accounts/{account}', [CustomerSuccessController::class, 'update'])->middleware('permission:customer_success.manage');
        Route::post('/accounts/{account}/actions', [CustomerSuccessController::class, 'action'])->middleware('permission:customer_success.actions');
        Route::post('/accounts/{account}/expansion-opportunity', [CustomerSuccessController::class, 'expansionOpportunity'])->middleware('permission:customer_success.actions');
    });
    Route::get('/reports', [DashboardController::class, 'reports'])
        ->middleware('role:admin,financeiro');
    Route::prefix('reports')->middleware('role:admin,financeiro')->group(function (): void {
        Route::get('/clients', [ReportExportController::class, 'clients']);
        Route::get('/tickets', [ReportExportController::class, 'tickets']);
        Route::get('/invoices', [ReportExportController::class, 'invoices']);
        Route::get('/payments', [ReportExportController::class, 'payments']);
        Route::get('/contracts', [ReportExportController::class, 'contracts']);
        Route::get('/services', [ReportExportController::class, 'services']);
        Route::get('/tasks', [ReportExportController::class, 'tasks']);
        Route::get('/leads', [ReportExportController::class, 'leads'])->middleware('role:admin');
        Route::get('/quotes', [ReportExportController::class, 'quotes'])->middleware('role:admin');
        Route::get('/public-support-requests', [ReportExportController::class, 'publicSupportRequests'])->middleware('role:admin');
        Route::get('/job-applications', [ReportExportController::class, 'jobApplications'])->middleware('role:admin');
        Route::get('/logs', [ReportExportController::class, 'logs'])->middleware('role:admin');
    });
    Route::prefix('reports/operational')->group(function (): void {
        Route::get('/service-orders', [OperationalReportController::class, 'serviceOrders'])
            ->middleware('role:admin,suporte,financeiro');
        Route::get('/equipments', [OperationalReportController::class, 'equipments'])
            ->middleware('role:admin,suporte');
        Route::get('/stock', [OperationalReportController::class, 'stock'])
            ->middleware('role:admin,suporte');
        Route::get('/appointments', [OperationalReportController::class, 'appointments'])
            ->middleware('role:admin,suporte');
    });
    Route::get('/audit-logs', [AuditLogController::class, 'index'])
        ->middleware(['role:admin,super_admin,compliance', 'permission:audit.view']);

    Route::get('/settings', [SettingsController::class, 'index'])
        ->middleware('role:admin');
    Route::put('/settings', [SettingsController::class, 'update'])
        ->middleware('role:admin');
    Route::post('/settings/hr/approve', [SettingsController::class, 'approveHr'])
        ->middleware('role:admin,rh,financeiro');
    Route::get('/settings/company', [SettingsController::class, 'company'])
        ->middleware('role:admin');
    Route::post('/settings/company', [SettingsController::class, 'updateCompany'])
        ->middleware('role:admin');
    Route::post('/settings/test-email', [SettingsController::class, 'testEmail'])
        ->middleware('role:admin');

    Route::get('/security-events', [SecurityEventController::class, 'index'])
        ->middleware(['role:admin,super_admin,compliance', 'permission:security.view']);
    Route::get('/security-events/export', [SecurityEventController::class, 'export'])
        ->middleware('role:admin,super_admin');

    Route::get('/permissions', [PermissionController::class, 'index'])
        ->middleware(['role:admin,super_admin', 'permission:permissions.manage']);
    Route::post('/permissions', [PermissionController::class, 'store'])
        ->middleware(['role:admin,super_admin', 'permission:permissions.manage']);
    Route::put('/permissions/{permission}', [PermissionController::class, 'update'])
        ->middleware(['role:admin,super_admin', 'permission:permissions.manage']);

    Route::get('/user-sessions', [UserSessionController::class, 'index']);
    Route::post('/user-sessions/{userSession}/revoke', [UserSessionController::class, 'revoke']);

    Route::get('/privacy-requests', [PrivacyRequestController::class, 'index']);
    Route::post('/privacy-requests', [PrivacyRequestController::class, 'store']);
    Route::put('/privacy-requests/{privacyRequest}', [PrivacyRequestController::class, 'update'])
        ->middleware('role:admin,super_admin,compliance');
    Route::post('/privacy-requests/{privacyRequest}/execute', [PrivacyRequestController::class, 'execute'])
        ->middleware('role:admin,super_admin,compliance');
    Route::get('/privacy-requests/{privacyRequest}/export', [PrivacyRequestController::class, 'export']);

    Route::get('/user-consents', [UserConsentController::class, 'index']);
    Route::post('/user-consents/accept', [UserConsentController::class, 'accept']);
    Route::post('/user-consents/revoke', [UserConsentController::class, 'revoke']);

    Route::get('/maintenance/status', [MaintenanceController::class, 'status'])
        ->middleware('role:admin,super_admin');
    Route::post('/maintenance/toggle', [MaintenanceController::class, 'toggle'])
        ->middleware('role:admin,super_admin');
    Route::post('/maintenance/clear-cache', [MaintenanceController::class, 'clearCache'])
        ->middleware('role:admin,super_admin');
    Route::post('/maintenance/run-backup', [MaintenanceController::class, 'runBackup'])
        ->middleware('role:admin,super_admin');
    Route::get('/maintenance/logs', [MaintenanceController::class, 'logs'])
        ->middleware('role:admin,super_admin');

    Route::get('/backups', [BackupController::class, 'index'])
        ->middleware('role:admin');
    Route::post('/backups/run', [BackupController::class, 'run'])
        ->middleware('role:admin');
    Route::get('/backups/{backup}/download', [BackupController::class, 'download'])
        ->middleware('role:admin');
    Route::post('/backups/{backup}/restore', [BackupController::class, 'restore'])
        ->middleware('role:admin');

    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'read']);
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll']);
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy']);

    Route::middleware('role:admin,super_admin')->apiResource('users', UserController::class);
    Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])
        ->middleware('role:admin');
    Route::patch('/users/{user}/status', [UserController::class, 'changeStatus'])
        ->middleware('role:admin');
    Route::post('/users/{user}/block', [UserController::class, 'block'])
        ->middleware('role:admin,super_admin');
    Route::post('/users/{user}/unblock', [UserController::class, 'unblock'])
        ->middleware('role:admin,super_admin');

    Route::apiResource('clients', ClientController::class)
        ->except(['destroy'])
        ->middleware(['role:admin,cliente,suporte,comercial,customer_success', 'permission:clients']);
    Route::get('/clients/{client}/360', [ClientController::class, 'overview360'])
        ->middleware('role:admin,cliente,suporte,financeiro,comercial,customer_success');
    Route::delete('/clients/{client}', [ClientController::class, 'destroy'])
        ->middleware('role:admin');
    Route::get('/clients/{client}/activities', [ClientActivityController::class, 'index'])
        ->middleware('role:admin,cliente,suporte,financeiro,comercial,customer_success');
    Route::post('/clients/{client}/activities', [ClientActivityController::class, 'store'])
        ->middleware('role:admin,suporte,financeiro,comercial,customer_success');

    Route::apiResource('support-slas', SupportSlaController::class)
        ->middleware('role:admin,suporte');

    Route::apiResource('support-tickets', SupportTicketController::class)
        ->except(['destroy'])
        ->middleware(['role:admin,cliente,suporte,funcionario,customer_success', 'permission:tickets']);
    Route::post('/support-tickets/{supportTicket}/messages', [SupportTicketController::class, 'addMessage'])
        ->middleware('role:admin,cliente,suporte,funcionario,customer_success');
    Route::post('/support-tickets/{supportTicket}/attachments', [SupportTicketController::class, 'addAttachment'])
        ->middleware('role:admin,cliente,suporte,funcionario,customer_success');
    Route::get('/support-ticket-attachments/{attachment}/download', [SupportTicketController::class, 'downloadAttachment'])
        ->middleware('role:admin,cliente,suporte,funcionario,customer_success');

    Route::get('/support-queue', [SupportQueueController::class, 'index'])
        ->middleware('role:admin,suporte');
    Route::post('/support-queue/{supportQueue}/start', [SupportQueueController::class, 'start'])
        ->middleware('role:admin,suporte');
    Route::post('/support-queue/{supportQueue}/finish', [SupportQueueController::class, 'finish'])
        ->middleware('role:admin,suporte');

    Route::apiResource('knowledge-base-articles', KnowledgeBaseArticleController::class)
        ->except(['destroy'])
        ->middleware('role:admin,cliente,suporte,financeiro,funcionario');
    Route::post('/knowledge-base-articles/{knowledgeBaseArticle}/tickets/{supportTicket}', [KnowledgeBaseArticleController::class, 'attachTicket'])
        ->middleware('role:admin,suporte');

    Route::apiResource('proposals', ProposalController::class)
        ->except(['destroy'])
        ->middleware(['role:admin,cliente,comercial', 'permission:proposals']);
    Route::get('/proposals/{proposal}/pdf', [PdfGenerationController::class, 'proposal'])
        ->middleware('role:admin,cliente');
    Route::post('/proposals/{proposal}/send-email', [EmailSendController::class, 'proposal'])
        ->middleware('role:admin,comercial');
    Route::post('/proposals/{proposal}/approve', [ProposalController::class, 'approve'])
        ->middleware('role:admin,cliente');
    Route::post('/proposals/{proposal}/send', [ProposalController::class, 'send'])
        ->middleware('role:admin,comercial');
    Route::post('/proposals/{proposal}/reject', [ProposalController::class, 'reject'])
        ->middleware('role:admin,cliente');
    Route::get('/proposals/{proposal}/download', [ProposalController::class, 'download'])
        ->middleware('role:admin,cliente');

    Route::apiResource('client-pipeline', ClientPipelineController::class)
        ->except(['destroy'])
        ->middleware('role:admin,comercial');

    Route::apiResource('leads', LeadController::class)
        ->except(['destroy'])
        ->middleware(['role:admin,comercial', 'permission:leads']);
    Route::post('/leads/{lead}/convert-client', [LeadController::class, 'convertClient'])
        ->middleware('role:admin,comercial');
    Route::post('/leads/{lead}/proposal', [LeadController::class, 'createProposal'])
        ->middleware('role:admin,comercial');

    Route::get('/public-support-requests', [PublicSupportRequestController::class, 'index'])
        ->middleware('role:admin,suporte');
    Route::get('/public-support-requests/{publicSupportRequest}', [PublicSupportRequestController::class, 'show'])
        ->middleware('role:admin,suporte');
    Route::put('/public-support-requests/{publicSupportRequest}', [PublicSupportRequestController::class, 'update'])
        ->middleware('role:admin,suporte');
    Route::post('/public-support-requests/{publicSupportRequest}/convert-ticket', [PublicSupportRequestController::class, 'convertTicket'])
        ->middleware('role:admin,suporte');

    Route::apiResource('quotes', QuoteController::class)
        ->except(['destroy'])
        ->middleware(['role:admin,cliente,comercial', 'permission:quotes']);
    Route::get('/quotes/{quote}/pdf', [PdfGenerationController::class, 'quote'])
        ->middleware('role:admin,cliente');
    Route::post('/quotes/{quote}/send-email', [EmailSendController::class, 'quote'])
        ->middleware('role:admin,comercial');
    Route::post('/quotes/{quote}/send', [QuoteController::class, 'send'])
        ->middleware('role:admin,comercial');
    Route::post('/quotes/{quote}/approve', [QuoteController::class, 'approve'])
        ->middleware('role:admin,cliente');
    Route::post('/quotes/{quote}/reject', [QuoteController::class, 'reject'])
        ->middleware('role:admin,cliente');
    Route::post('/quotes/{quote}/items', [QuoteItemController::class, 'store'])
        ->middleware('role:admin,comercial');
    Route::put('/quote-items/{quoteItem}', [QuoteItemController::class, 'update'])
        ->middleware('role:admin,comercial');
    Route::delete('/quote-items/{quoteItem}', [QuoteItemController::class, 'destroy'])
        ->middleware('role:admin,comercial');

    Route::get('/digital-acceptances', [DigitalAcceptanceController::class, 'index'])
        ->middleware('role:admin,cliente');

    Route::get('/job-applications', [JobApplicationController::class, 'index'])
        ->middleware('role:admin,rh');
    Route::get('/job-applications/{jobApplication}', [JobApplicationController::class, 'show'])
        ->middleware('role:admin,rh');
    Route::put('/job-applications/{jobApplication}', [JobApplicationController::class, 'update'])
        ->middleware('role:admin,rh');
    Route::get('/job-applications/{jobApplication}/download-resume', [JobApplicationController::class, 'downloadResume'])
        ->middleware('role:admin,rh');
    Route::post('/job-applications/{jobApplication}/hire', [JobApplicationController::class, 'hire'])
        ->middleware('role:admin,rh');

    Route::get('/internal-notes', [InternalNoteController::class, 'index'])
        ->middleware('role:admin,suporte,financeiro,funcionario');
    Route::post('/internal-notes', [InternalNoteController::class, 'store'])
        ->middleware('role:admin,suporte,financeiro,funcionario');

    Route::apiResource('invoices', InvoiceController::class)
        ->except(['destroy'])
        ->middleware(['role:admin,cliente,financeiro', 'permission:invoices']);
    Route::get('/invoices/{invoice}/pdf', [PdfGenerationController::class, 'invoice'])
        ->middleware('role:admin,cliente,financeiro');
    Route::post('/invoices/{invoice}/send-email', [EmailSendController::class, 'invoice'])
        ->middleware('role:admin,financeiro');
    Route::post('/invoices/generate-recurring', [InvoiceController::class, 'generateRecurring'])
        ->middleware('role:admin,financeiro');
    Route::post('/invoices/{invoice}/mark-as-paid', [InvoiceController::class, 'markAsPaid'])
        ->middleware('role:admin,financeiro');
    Route::post('/invoices/{invoice}/cancel', [InvoiceController::class, 'cancel'])
        ->middleware('role:admin,financeiro');

    Route::get('/payments', [PaymentController::class, 'index'])
        ->middleware('role:admin,cliente,financeiro');
    Route::post('/payments', [PaymentController::class, 'store'])
        ->middleware('role:admin,financeiro');
    Route::post('/payments/{payment}/reverse', [PaymentController::class, 'reverse'])
        ->middleware('role:admin,financeiro');
    Route::get('/financial-histories', [FinancialHistoryController::class, 'index'])
        ->middleware('role:admin,financeiro');
    Route::get('/financial-categories', [FinancialReferenceController::class, 'categories'])
        ->middleware('role:admin,financeiro');
    Route::post('/financial-categories', [FinancialReferenceController::class, 'storeCategory'])
        ->middleware('role:admin,financeiro');
    Route::get('/cost-centers', [FinancialReferenceController::class, 'costCenters'])
        ->middleware('role:admin,financeiro');
    Route::post('/cost-centers', [FinancialReferenceController::class, 'storeCostCenter'])
        ->middleware('role:admin,financeiro');
    Route::get('/payment-methods', [FinancialReferenceController::class, 'paymentMethods'])
        ->middleware('role:admin,financeiro');
    Route::post('/payment-methods', [FinancialReferenceController::class, 'storePaymentMethod'])
        ->middleware('role:admin,financeiro');

    Route::apiResource('recurring-services', RecurringServiceController::class)
        ->middleware('role:admin,cliente,financeiro');

    Route::apiResource('cash-flows', CashFlowController::class)
        ->except(['destroy'])
        ->middleware('role:admin,financeiro');
    Route::apiResource('expenses', ExpenseController::class)
        ->except(['destroy'])
        ->middleware('role:admin,financeiro');
    Route::post('/expenses/{expense}/mark-paid', [ExpenseController::class, 'markPaid'])
        ->middleware('role:admin,financeiro');
    Route::apiResource('commissions', CommissionController::class)
        ->except(['destroy'])
        ->middleware('role:admin,financeiro,funcionario');
    Route::post('/commissions/{commission}/approve', [CommissionController::class, 'approve'])
        ->middleware('role:admin,financeiro');
    Route::post('/commissions/{commission}/mark-paid', [CommissionController::class, 'markPaid'])
        ->middleware('role:admin,financeiro');
    Route::apiResource('goals', GoalController::class)
        ->except(['destroy'])
        ->middleware('role:admin,financeiro,funcionario,suporte');
    Route::get('/business-intelligence', [BusinessIntelligenceController::class, 'index'])
        ->middleware('role:admin,financeiro');
    Route::get('/dre', [DreController::class, 'index'])
        ->middleware('role:admin,financeiro');

    Route::apiResource('employees', EmployeeController::class)
        ->except(['destroy'])
        ->middleware(['role:admin,funcionario,rh', 'permission:employees']);
    Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])
        ->middleware('role:admin');

    Route::apiResource('employee-tasks', EmployeeTaskController::class)
        ->except(['destroy'])
        ->middleware('role:admin,funcionario');
    Route::post('/employee-tasks/{id}/comments', [EmployeeTaskCommentController::class, 'store'])
        ->middleware('role:admin,funcionario');
    Route::post('/employee-tasks/{id}/attachments', [EmployeeTaskAttachmentController::class, 'store'])
        ->middleware('role:admin,funcionario');

    Route::apiResource('service-projects', ServiceProjectController::class)
        ->middleware('role:admin,cliente,funcionario,customer_success');

    Route::apiResource('contracts', ContractController::class)
        ->middleware('role:admin,cliente,financeiro,customer_success');
    Route::get('/contracts/{contract}/pdf', [PdfGenerationController::class, 'contract'])
        ->middleware('role:admin,cliente,financeiro');
    Route::post('/contracts/{contract}/send-email', [EmailSendController::class, 'contract'])
        ->middleware('role:admin,financeiro');
    Route::post('/contracts/{contract}/renew', [ContractController::class, 'renew'])
        ->middleware('role:admin,financeiro,customer_success');
    Route::post('/contracts/{contract}/send', [ContractController::class, 'send'])
        ->middleware('role:admin,financeiro,customer_success');
    Route::post('/contracts/{contract}/accept', [ContractController::class, 'accept'])
        ->middleware('role:admin,cliente');

    Route::apiResource('appointments', AppointmentController::class)
        ->middleware('role:admin,cliente,suporte,funcionario');

    Route::apiResource('service-orders', ServiceOrderController::class)
        ->except(['destroy'])
        ->middleware('role:admin,cliente,suporte,funcionario,financeiro');
    Route::get('/service-orders/{serviceOrder}/pdf', [PdfGenerationController::class, 'serviceOrder'])
        ->middleware('role:admin,cliente,suporte,funcionario,financeiro');
    Route::post('/service-orders/{serviceOrder}/send-email', [EmailSendController::class, 'serviceOrder'])
        ->middleware('role:admin,suporte');
    Route::post('/service-orders/{serviceOrder}/start', [ServiceOrderController::class, 'start'])
        ->middleware('role:admin,suporte,funcionario');
    Route::post('/service-orders/{serviceOrder}/finish', [ServiceOrderController::class, 'finish'])
        ->middleware('role:admin,suporte,funcionario');
    Route::post('/service-orders/{serviceOrder}/accept', [ServiceOrderController::class, 'accept'])
        ->middleware('role:admin,cliente');
    Route::post('/service-orders/{serviceOrder}/items', [ServiceOrderController::class, 'addItem'])
        ->middleware('role:admin,suporte,funcionario');

    Route::apiResource('client-equipments', ClientEquipmentController::class)
        ->middleware('role:admin,cliente,suporte');

    Route::apiResource('stock-items', StockItemController::class)
        ->middleware('role:admin,suporte,funcionario');
    Route::get('/stock-movements', [StockMovementController::class, 'index'])
        ->middleware('role:admin,suporte,funcionario');
    Route::post('/stock-movements', [StockMovementController::class, 'store'])
        ->middleware('role:admin');
    Route::post('/stock-movements/{stockMovement}/reverse', [StockMovementController::class, 'reverse'])
        ->middleware('role:admin');

    Route::apiResource('documents', DocumentController::class)
        ->only(['index', 'store', 'show', 'destroy'])
        ->middleware(['role:admin,cliente,suporte,financeiro,funcionario,customer_success,compliance', 'permission:documents']);
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])
        ->middleware(['role:admin,cliente,suporte,financeiro,funcionario,customer_success,compliance', 'permission:documents.view']);
    Route::apiResource('document-templates', DocumentTemplateController::class)
        ->middleware('role:admin,compliance');
    Route::get('/generated-documents/{generatedDocument}/download', [PdfGenerationController::class, 'download'])
        ->middleware('role:admin,cliente,suporte,financeiro,funcionario');
    Route::get('/email-logs', [EmailSendController::class, 'index'])
        ->middleware('role:admin');
    Route::get('/reminder-logs', [ReminderController::class, 'index'])
        ->middleware('role:admin,financeiro');
    Route::post('/reminders/run', [ReminderController::class, 'run'])
        ->middleware('role:admin,financeiro');
    Route::apiResource('client-messages', ClientMessageController::class)
        ->except(['destroy'])
        ->middleware('role:admin,cliente,suporte');

    Route::get('/whatsapp-messages', [WhatsappMessageController::class, 'index'])
        ->middleware('role:admin,financeiro,suporte');
    Route::post('/whatsapp-messages/send', [WhatsappMessageController::class, 'send'])
        ->middleware('role:admin,financeiro,suporte');

    Route::apiResource('automation-rules', AutomationRuleController::class)
        ->middleware('role:admin');
    Route::get('/automation-logs', [AutomationLogController::class, 'index'])
        ->middleware('role:admin');
    Route::get('/productivity-dashboard', [ProductivityDashboardController::class, 'index'])
        ->middleware('role:admin,suporte,funcionario');
    Route::apiResource('service-ratings', ServiceRatingController::class)
        ->only(['index', 'store'])
        ->middleware('role:admin,cliente,suporte');

    Route::get('/hr-dashboard', [HrDashboardController::class, 'index'])
        ->middleware('role:admin,rh');
    Route::get('/time-entries', [TimeEntryController::class, 'index'])
        ->middleware('role:admin,funcionario,rh');
    Route::post('/time-entries', [TimeEntryController::class, 'store'])
        ->middleware('role:admin,funcionario,rh');
    Route::apiResource('work-shifts', WorkShiftController::class)
        ->only(['index', 'store', 'update'])
        ->middleware('role:admin,funcionario,rh');
    Route::apiResource('vacations', VacationController::class)
        ->only(['index', 'store', 'update'])
        ->middleware('role:admin,funcionario,rh');
    Route::post('/vacations/{vacation}/approve', [VacationController::class, 'approve'])
        ->middleware('role:admin,rh');
    Route::post('/vacations/{vacation}/reject', [VacationController::class, 'reject'])
        ->middleware('role:admin,rh');
    Route::post('/vacations/{vacation}/cancel', [VacationController::class, 'cancel'])
        ->middleware('role:admin,rh,funcionario');
    Route::apiResource('employee-benefits', EmployeeBenefitController::class)
        ->only(['index', 'store', 'update'])
        ->middleware('role:admin,funcionario,rh');
    Route::apiResource('payrolls', PayrollController::class)
        ->only(['index', 'store', 'update'])
        ->middleware('role:admin,financeiro,funcionario,rh');
    Route::post('/payrolls/{payroll}/approve', [PayrollController::class, 'approve'])
        ->middleware('role:admin,rh');
    Route::post('/payrolls/{payroll}/mark-paid', [PayrollController::class, 'markPaid'])
        ->middleware('role:admin,financeiro');
    Route::apiResource('employee-onboardings', EmployeeOnboardingController::class)
        ->only(['index', 'store'])
        ->middleware('role:admin,rh');
    Route::post('/employee-onboardings/{employeeOnboarding}/start', [EmployeeOnboardingController::class, 'start'])
        ->middleware('role:admin,rh');
    Route::post('/employee-onboardings/{employeeOnboarding}/complete', [EmployeeOnboardingController::class, 'complete'])
        ->middleware('role:admin,rh');
    Route::apiResource('employee-offboardings', EmployeeOffboardingController::class)
        ->only(['index', 'store'])
        ->middleware('role:admin,rh');
    Route::post('/employee-offboardings/{employeeOffboarding}/start', [EmployeeOffboardingController::class, 'start'])
        ->middleware('role:admin,rh');
    Route::post('/employee-offboardings/{employeeOffboarding}/complete', [EmployeeOffboardingController::class, 'complete'])
        ->middleware('role:admin,rh');
    Route::apiResource('employee-documents', EmployeeDocumentController::class)
        ->only(['index', 'store'])
        ->middleware('role:admin,funcionario,rh');

    Route::apiResource('announcements', AnnouncementController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->middleware('role:admin,suporte,financeiro,funcionario,rh,comercial,customer_success,compliance');

    Route::apiResource('tenants', TenantController::class)
        ->only(['index', 'store', 'update'])
        ->middleware('role:admin');

    Route::prefix('superadmin')
        ->middleware('role:super_admin')
        ->group(function (): void {
            Route::apiResource('plans', PlanController::class)->only(['index', 'store', 'update']);
            Route::apiResource('subscriptions', SubscriptionController::class)->only(['index', 'store', 'update']);
            Route::apiResource('saas-payments', SaasPaymentController::class)->only(['index', 'store', 'update']);
            Route::get('/global-settings', [GlobalSettingController::class, 'index']);
            Route::post('/global-settings', [GlobalSettingController::class, 'store']);

            Route::get('/tenant-registrations', [TenantRegistrationController::class, 'index']);
            Route::get('/tenant-registrations/{tenantRegistration}', [TenantRegistrationController::class, 'show']);
            Route::post('/tenant-registrations/{tenantRegistration}/approve', [TenantRegistrationController::class, 'approve']);
            Route::post('/tenant-registrations/{tenantRegistration}/reject', [TenantRegistrationController::class, 'reject']);
            Route::post('/tenant-registrations/{tenantRegistration}/create-checkout', [TenantRegistrationController::class, 'createCheckout']);
            Route::post('/checkout-sessions/{checkoutSession}/mark-paid', [TenantRegistrationController::class, 'markCheckoutPaid']);
        });
});

// Global MS analytics: intentionally outside customer tenant middleware.
Route::get('/public/analytics/config', [\App\Http\Controllers\Api\SiteAnalyticsController::class, 'config'])->middleware('throttle:60,1');
Route::post('/public/analytics/events', [\App\Http\Controllers\Api\SiteAnalyticsController::class, 'store'])
    ->middleware([\App\Http\Middleware\SiteAnalyticsIntake::class, 'throttle:site-analytics']);
Route::prefix('admin/site-analytics')->middleware(['auth:sanctum', 'active', 'role:admin,super_admin', 'permission:site_analytics.view'])->group(function () {
    Route::get('/report', [\App\Http\Controllers\Api\SiteAnalyticsController::class, 'report']);
    Route::get('/history', [\App\Http\Controllers\Api\SiteAnalyticsController::class, 'history']);
    Route::get('/export', [\App\Http\Controllers\Api\SiteAnalyticsController::class, 'export'])->middleware('permission:site_analytics.export');
});
