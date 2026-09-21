# Backup

Backups manuais são registrados pelo endpoint `/api/maintenance/run-backup` e pelo módulo já existente de backups.

Para produção, recomenda-se:

- backup diário de banco;
- backup dos uploads;
- armazenamento fora do servidor;
- teste periódico de restauração.
