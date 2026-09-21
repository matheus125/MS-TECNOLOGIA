# RELATÓRIO — ETAPA 12/24

## Status

CONCLUÍDA

## Configurações

- Mantida a configuração global existente.
- Adicionadas configurações por tenant e por usuário.
- `SystemSetting::valueFor` passou a resolver usuário → tenant → global,
  fazendo com que o valor efetivamente usado respeite a precedência.
- Criado `ConfigurationService` para consultas explícitas dessa precedência.

## Manutenção

- Criado middleware `EnsureSystemAvailable`.
- Quando a manutenção está ativa, o backend retorna HTTP 503 para usuários
  comuns.
- Administradores e Super Admin permanecem capazes de acessar as rotas de
  manutenção e recuperar o sistema.
- Adicionado endpoint para ativar/desativar manutenção e mensagem/IPs
  permitidos.

## Jobs e scheduler

- Jobs de faturas recorrentes chamam `RecurringInvoiceService`.
- Job de lembrete chama `ReminderService`.
- Job de PDF chama `PdfService`.
- Jobs de e-mail e WhatsApp chamam os serviços correspondentes.
- Scheduler executa faturas recorrentes, backup diário, lembretes e limpeza
  de backups expirados.
- Fila continua configurável por `QUEUE_CONNECTION`, com suporte a failed jobs
  já existente.

## Backups

Tipos suportados:

- `database`: dump/banco SQLite;
- `files`: arquivo ZIP dos arquivos locais;
- `full`: ZIP contendo banco e arquivos.

Cada backup agora registra:

- checksum SHA-256;
- tamanho;
- validação;
- retenção de 30 dias;
- estado de execução e falha.

Downloads verificam checksum. Foi adicionado endpoint de restauração em modo
`dry_run`, que extrai o backup em diretório isolado e valida a integridade do
banco SQLite quando aplicável. Restauração efetiva de produção continua
exigindo operação controlada.

## Atualizações e rollback

O fluxo operacional recomendado ficou documentado na implementação:

1. executar backup validado;
2. ativar manutenção;
3. executar deploy e migrations;
4. validar saúde, filas e testes;
5. desativar manutenção.

Em falha, manter manutenção ativa, restaurar o backup validado em ambiente
controlado e aplicar rollback da versão/migration conforme o procedimento de
deploy.

## Banco de dados

Migrations aplicadas:

- `2026_09_15_000900_backup_integrity`
- `2026_09_15_001000_scoped_settings`
- `2026_09_15_001100_backup_tenant_scope`

## Arquivos principais alterados

- `EnsureSystemAvailable.php`
- `MaintenanceController.php`
- `BackupController.php`
- `BackupLog.php`
- Jobs de PDF, e-mail, WhatsApp, lembrete, faturas e backup
- `SystemSetting.php`
- `ConfigurationService.php`
- Models/migrations de configurações e backups
- `routes/api.php`
- `routes/console.php`
- `InfrastructureOperationsTest.php`

## Testes executados

- Migrations locais: aplicadas com sucesso.
- Backend: **60 testes aprovados, 206 asserções**.
- Testes específicos de manutenção, configuração e validação de backup:
  aprovados. O ambiente de testes SQLite em memória não gerou um artefato
  FULL persistível para executar a restauração; o endpoint de dry-run ficou
  pronto para validação em ambiente com arquivo SQLite persistente.
- `npm run lint:check`: aprovado.
- `npm run build`: aprovado, com aviso existente de chunks grandes.

## Pendências reais

- Restauração efetiva em produção ainda depende de janela operacional e
  credenciais do banco; foi implementada e validada apenas em modo isolado.
- Backup MySQL depende da disponibilidade do `mysqldump` no servidor.
- Worker de fila precisa permanecer ativo no ambiente de produção (`queue:work`)
  e ser supervisionado por serviço operacional.

## Próxima etapa

ETAPA 13/24.
