# RELATÓRIO — ETAPA 17/24

## Status

CONCLUÍDA

## Alterações realizadas

- Agendamentos passaram a ter fim, modalidade, timezone e vínculos opcionais
  com chamado, OS e projeto.
- Tipos de agenda incluem visita técnica, suporte remoto, reunião,
  instalação, manutenção, entrega, treinamento e interno.
- Backend rejeita conflito de horário para o mesmo funcionário.
- Horários são normalizados para o timezone informado, com padrão
  `America/Manaus`.
- Remarcações registram horário anterior e novo em histórico.
- Cancelamento exige motivo e também gera histórico.
- Cliente continua limitado aos próprios agendamentos.
- Estados possuem transições controladas e agendamento não é tratado como OS,
  tarefa ou ponto.

## Banco de dados

Migration criada:

- `2026_09_16_000005_expand_appointments`

Adicionados campos de término, modalidade, timezone, vínculos operacionais,
motivo de cancelamento, origem de remarcação e tabela
`appointment_histories`.

## Arquivos principais

- `AppointmentController.php`
- `AppointmentRequest.php`
- `Appointment.php`
- `AppointmentHistory.php`
- `StatusTransitionService.php`
- `2026_09_16_000005_expand_appointments.php`
- `AppointmentWorkflowTest.php`

## Testes executados

- Agenda: **2 testes, 8 asserções — aprovados**.
- Suíte backend completa: **74 testes, 259 asserções — aprovada**.
- PHP lint: aprovado.
- Frontend lint: aprovado.
- Frontend build: aprovado, com aviso não bloqueante de chunks grandes.

## Integrações

Não foi criada integração Google Calendar ou Outlook, pois não existe provider
real configurado no projeto.

## Pendências reais

- Lembretes específicos de agenda ainda dependem do serviço geral de
  lembretes e não de um provider externo.
- Regras de horário útil e disponibilidade por jornada precisam ser ampliadas
  quando o calendário de RH estiver consolidado.

## Próxima etapa

ETAPA 18/24.
