<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['system_name', 'MS-TECNOLOGIA', 'string', 'appearance', 'Nome exibido no sistema.'],
            ['primary_color', '#1976d2', 'string', 'appearance', 'Cor principal da interface.'],
            ['company_name', 'MS-TECNOLOGIA', 'string', 'company', 'Razão social.'],
            ['trade_name', 'MS-TECNOLOGIA', 'string', 'company', 'Nome fantasia.'],
            ['email', 'contato@mstecnologia.com.br', 'string', 'company', 'Email institucional.'],
            ['website', 'https://mstecnologia.com.br', 'string', 'company', 'Site institucional.'],
            ['max_login_attempts', '5', 'integer', 'security', 'Máximo de tentativas inválidas antes do bloqueio.'],
            ['login_block_minutes', '15', 'integer', 'security', 'Duração do bloqueio temporário em minutos.'],
            ['session_lifetime_minutes', '120', 'integer', 'security', 'Tempo planejado de sessão.'],
            ['password_min_length', '8', 'integer', 'security', 'Tamanho mínimo da senha.'],
            ['password_require_uppercase', 'false', 'boolean', 'security', 'Exigir letra maiúscula na senha.'],
            ['password_require_lowercase', 'false', 'boolean', 'security', 'Exigir letra minúscula na senha.'],
            ['password_require_number', 'false', 'boolean', 'security', 'Exigir número na senha.'],
            ['password_require_symbol', 'false', 'boolean', 'security', 'Exigir símbolo na senha.'],
            ['password_expiration_days', '0', 'integer', 'security', 'Expiração de senha em dias. Zero desativa.'],
            ['prevent_password_reuse', 'false', 'boolean', 'security', 'Preparar bloqueio de reutilização de senhas.'],
            ['require_strong_password', 'false', 'boolean', 'security', 'Exigir senha forte futuramente.'],
            ['allow_multiple_sessions', 'true', 'boolean', 'security', 'Permitir múltiplas sessões.'],
            ['default_due_days', '10', 'integer', 'financial', 'Dias padrão para vencimento de faturas.'],
            ['late_fee_percentage', '2', 'decimal', 'financial', 'Multa futura por atraso.'],
            ['monthly_interest_percentage', '1', 'decimal', 'financial', 'Juros mensal futuro.'],
            ['currency', 'BRL', 'string', 'financial', 'Moeda padrão.'],
            ['invoice_prefix', 'FAT', 'string', 'financial', 'Prefixo das faturas.'],
            ['next_invoice_number', '1', 'integer', 'financial', 'Próximo número de fatura.'],
            ['support_email', 'suporte@mstecnologia.com.br', 'string', 'support', 'Email de suporte.'],
            ['support_whatsapp', '', 'string', 'support', 'WhatsApp de suporte.'],
            ['business_hours', 'Segunda a sexta, 08h às 18h', 'string', 'support', 'Horário de atendimento.'],
            ['default_ticket_priority', 'medium', 'string', 'support', 'Prioridade padrão de chamados.'],
            ['ticket_auto_close_days', '7', 'integer', 'support', 'Fechamento automático futuro.'],
            ['mail_host', '', 'string', 'email', 'Servidor SMTP.'],
            ['mail_port', '587', 'integer', 'email', 'Porta SMTP.'],
            ['mail_username', '', 'string', 'email', 'Usuário SMTP.'],
            ['mail_password', '', 'secret', 'email', 'Senha SMTP.'],
            ['mail_encryption', 'tls', 'string', 'email', 'Criptografia SMTP.'],
            ['mail_from_address', 'no-reply@mstecnologia.com.br', 'string', 'email', 'Remetente SMTP.'],
            ['mail_from_name', 'MS-TECNOLOGIA', 'string', 'email', 'Nome do remetente.'],
            ['hr_jurisdiction', '', 'string', 'hr', 'Jurisdição trabalhista aprovada pelo RH.'],
            ['hr_accounting_regime', '', 'string', 'hr', 'Regime contábil aprovado pela contabilidade.'],
            ['hr_weekly_hours', '', 'decimal', 'hr', 'Jornada semanal aprovada.'],
            ['hr_vacation_accrual_days', '', 'decimal', 'hr', 'Dias de férias por período conforme política aprovada.'],
            ['hr_overtime_multiplier', '', 'decimal', 'hr', 'Multiplicador de hora extra aprovado.'],
            ['hr_social_contributions_profile', '', 'string', 'hr', 'Perfil de encargos aprovado.'],
            ['hr_official_calculation_enabled', 'false', 'boolean', 'hr', 'Ativa cálculo oficial somente após homologação.'],
        ];

        foreach ($settings as [$key, $value, $type, $group, $description]) {
            SystemSetting::upsertValue($key, $value, $type, $group, $description);
        }
    }
}
