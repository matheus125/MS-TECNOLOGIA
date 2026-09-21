# Proteção adicional da política DEMO

A aprovação da política de RH agora rejeita explicitamente:

- status `pending_demo`;
- qualquer valor contendo `DEMO`.

A API retorna HTTP 422 e não grava aprovação ou auditoria de aprovação. Isso permite demonstrar a tela com dados fictícios sem risco de tratá-los como regra oficial.
