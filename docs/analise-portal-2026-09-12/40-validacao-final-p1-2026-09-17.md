# Validação final P1 — 2026-09-17

## Folha e parâmetros legais

Foi criada a configuração explícita `config/hr.php` e variáveis correspondentes no `.env.example`. O cálculo oficial permanece desativado por padrão. A configuração exige, antes de qualquer ativação, jurisdição, regime contábil, jornada semanal, regra de aquisição de férias, multiplicador de hora extra e perfil de encargos. Sem esses parâmetros aprovados por RH/contabilidade, a folha continua administrativa e não oficial.

## SPA autenticado

A falha de carregamento foi reproduzida durante uma tentativa anterior porque a captura usava rota direta em uma aplicação configurada com Vue Router em modo hash. A homologação foi repetida usando o formato correto `/#/rota` e contra a API MySQL local.

Resultado: dashboard e tela de Clientes carregaram autenticados; as principais rotas administrativas foram capturadas em viewport 390x844:

- dashboard;
- clientes;
- leads;
- contratos;
- agenda;
- ordens de serviço;
- financeiro;
- RH;
- férias;
- folhas.

As capturas foram gravadas em `/tmp/ms-mobile-routes-real/` durante a validação e não fazem parte do repositório.

Também foi melhorado o erro de conexão em `src/services/api.js`: falhas de rede agora informam a URL da API e orientam verificar servidor/CORS.

## MySQL, migrations e backup

- MySQL local respondeu `mysqld is alive`.
- `php artisan migrate:status`: todas as migrations aplicadas.
- `php artisan ms:release-check`: `Gate: READY`.
- Backup FULL criado com sucesso, ID 2, checksum registrado.
- Restore dry-run isolado validado com 6 arquivos extraídos.

Isso valida o ambiente local. Ainda não comprova produção, que exige execução equivalente no servidor de produção.
