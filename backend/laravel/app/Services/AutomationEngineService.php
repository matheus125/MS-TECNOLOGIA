<?php

namespace App\Services;

use App\Models\AutomationLog;
use App\Models\AutomationRule;
use Illuminate\Database\Eloquent\Model;
use Throwable;

class AutomationEngineService
{
    public function run(string $trigger, ?Model $related = null): int
    {
        $count = 0;

        AutomationRule::where('trigger', $trigger)->where('status', 'active')->get()
            ->each(function (AutomationRule $rule) use ($related, &$count): void {
                $key = 'automation-'.$rule->id.'-'.($related ? $related::class.'-'.$related->getKey() : 'global');
                if (AutomationLog::where('idempotency_key', $key)->where('status', 'success')->exists()) return;
                $log = AutomationLog::create([
                    'tenant_id' => $related?->getAttribute('tenant_id'), 'automation_rule_id' => $rule->id,
                    'related_type' => $related ? $related::class : null, 'related_id' => $related?->getKey(),
                    'idempotency_key' => $key, 'status' => 'running', 'message' => 'Execução iniciada.',
                ]);
                try {
                    abort_unless($this->conditionsMatch($rule->conditions ?? [], $related), 422, 'Condições da automação não atendidas.');
                    foreach ($rule->actions ?? [] as $action) $this->executeAction($action, $related);
                    $log->update(['status' => 'success', 'message' => 'Ações executadas com sucesso.', 'executed_at' => now()]);
                    $count++;
                } catch (Throwable $exception) {
                    $log->update(['status' => 'failed', 'message' => $exception->getMessage(), 'executed_at' => now()]);
                }
            });

        return $count;
    }

    private function conditionsMatch(array $conditions, ?Model $related): bool
    {
        foreach ($conditions as $field => $expected) {
            $actual = $related?->getAttribute($field);
            if (is_array($expected) && isset($expected['equals'])) $expected = $expected['equals'];
            if ((string) $actual !== (string) $expected) return false;
        }
        return true;
    }

    private function executeAction(mixed $action, ?Model $related): void
    {
        $type = is_string($action) ? $action : ($action['action'] ?? null);
        if ($type === 'set_status') {
            abort_unless($related, 422, 'Ação set_status exige recurso relacionado.');
            $related->update(['status' => $action['status'] ?? null]);
            return;
        }
        if ($type === 'send_email') {
            $recipient = is_array($action) ? ($action['recipient'] ?? null) : null;
            abort_unless($related && $recipient, 422, 'Ação send_email exige destinatário.');
            app(EmailService::class)->sendModel($related, $recipient, $action['subject'] ?? 'Notificação automática', $action['body'] ?? 'Notificação automática.');
            return;
        }
        abort(422, 'Ação de automação não suportada.');
    }
}
