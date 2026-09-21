# RELATÓRIO — ETAPA 15/24

## Status

CONCLUÍDA

## Alterações realizadas

- SLA deixou de ser recalculado em `GET` de listagem ou detalhe.
- Criado `SupportSlaService` para aplicar prazos na abertura, atualizar
  tickets durante mutações e processar tickets temporais pelo scheduler.
- Criado `RefreshSupportSlaJob`, agendado a cada 15 minutos.
- Chamados passaram a aceitar origem controlada e identificador `CH-AAAA-XXXXXX`.
- Abertura de chamado cria entrada na fila.
- Início e encerramento da fila usam transação e `lockForUpdate`, impedindo
  atendimento duplicado ou finalização fora de estado.
- Avaliações exigem um chamado ou OS, validam vínculo com o cliente e impedem
  mais de uma avaliação por atendimento.
- Mantida a separação entre mensagens públicas e internas.
- Estados existentes foram preservados; a máquina de chamados passou a
  permitir cancelamento e reabertura controlada (`closed` para `in_progress`).

## Banco de dados

Migration criada:

- `2026_09_16_000003_add_support_ticket_identity`

Colunas adicionadas em `support_tickets`:

- `number`, único e indexado;
- `origin`, com valor padrão `portal`.

## Arquivos principais

- `SupportSlaService.php`
- `RefreshSupportSlaJob.php`
- `SupportTicketController.php`
- `SupportQueueController.php`
- `ServiceRatingController.php`
- `SupportTicketRequest.php`
- `StatusTransitionService.php`
- `SupportTicket.php`
- `routes/console.php`
- `SupportWorkflowTest.php`

## Testes executados

- Testes específicos de suporte: **3 testes, 13 asserções — aprovados**.
- Suíte backend completa: **69 testes, 238 asserções — aprovada**.
- PHP lint: aprovado.
- Frontend lint: aprovado.
- Frontend build: aprovado, com aviso não bloqueante de chunks grandes.

## Pendências reais

- Horário útil, pausas de SLA e regras contratuais ainda utilizam os prazos
  simples em minutos existentes; calendário operacional completo fica para
  uma etapa posterior.
- A fila é criada na abertura, mas a distribuição automática por capacidade
  de equipe ainda não foi implementada.
- Versionamento de artigos da base de conhecimento ainda depende da estrutura
  atual; o endpoint de publicação e vínculo foi mantido funcional.

## Próxima etapa

ETAPA 16/24.
