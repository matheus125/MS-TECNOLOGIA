# MS Tecnologia

Projeto reorganizado em três áreas independentes:

- `public-site/`: site institucional público, estático, com assets próprios e formulário PHP preservado.
- `frontend/quasar/`: aplicação interna em Quasar com PrimeVue para componentes avançados.
- `backend/laravel/`: API Laravel com Sanctum, autenticação, dashboard e controle de tentativas de login.

## Arquitetura híbrida

O frontend interno usa Quasar como base estrutural e PrimeVue como camada de componentes empresariais:

- Quasar: layouts, rotas, autenticação, proteção de rotas, dashboard, sidebar, topbar, responsividade e integração global.
- PrimeVue: DataTable, filtros, paginação, ordenação, seleção múltipla, dialogs, uploads, calendários, selects avançados e badges.
- Laravel: API REST, autenticação, permissões, banco de dados, validações, logs, Sanctum e regras de negócio.

Estrutura principal no Quasar:

- `src/boot/primevue.js`: registro global do PrimeVue, tema Aura, PrimeIcons e PrimeFlex.
- `src/components/quasar/`: componentes estruturais da aplicação.
- `src/components/prime/`: componentes avançados baseados em PrimeVue.
- `src/components/shared/`: estados e elementos reutilizáveis entre telas.
- `src/css/theme.scss`: ajustes visuais para compatibilidade entre Quasar e PrimeVue.

## Site público

```bash
npm run public:serve
```

Acesse `http://127.0.0.1:8080`. O site público não depende do Quasar nem do Laravel para abrir as páginas estáticas.

O formulário de contato continua em `public-site/forms/contact.php`. Se o envio de e-mail do servidor não estiver configurado, os leads são salvos em `public-site/forms/leads/`, pasta ignorada pelo Git.

## Backend Laravel

```bash
cd backend/laravel
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

Por padrão, o `.env.example` usa SQLite. Para MySQL ou PostgreSQL, ajuste `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` e `DB_PASSWORD` antes de rodar as migrations.

Endpoints:

- `POST /api/auth/login`
- `POST /api/auth/forgot-password`
- `POST /api/auth/reset-password`
- `POST /api/auth/logout`
- `GET /api/auth/me`
- `GET /api/profile`
- `POST /api/profile/change-password`
- `GET /api/dashboard`
- `GET|PUT /api/settings`
- `GET|POST /api/settings/company`
- `POST /api/settings/test-email`
- `GET /api/backups`
- `POST /api/backups/run`
- `GET /api/backups/{id}/download`

Usuário administrador inicial:

- Email padrão: `admin@mstecnologia.com.br`
- Senha padrão apenas para bootstrap: `change-me-secure-password`

Troque `ADMIN_EMAIL` e `ADMIN_PASSWORD` no `.env` antes de usar em ambiente real.

Usuários de teste criados pelo seeder quando `APP_ENV=local` ou `SEED_DEMO_DATA=true`:

- Admin: `admin@email.com`
- Cliente: `cliente@email.com`
- Suporte: `suporte@email.com`
- Financeiro: `financeiro@email.com`
- Funcionário: `funcionario@email.com`

Todos usam a senha `password` em desenvolvimento.

Perfis disponíveis:

- `super_admin`
- `admin`
- `cliente`
- `suporte`
- `financeiro`
- `funcionario`

Rotas internas do Quasar:

- Admin: `/admin/dashboard`, `/admin/clientes`, `/admin/projetos`, `/admin/contratos`, `/admin/documentos`, `/admin/funcionarios`, `/admin/suporte`, `/admin/financeiro`, `/admin/usuarios`, `/admin/comunicados`, `/admin/auditoria`, `/admin/backups`, `/admin/relatorios`, `/admin/configuracoes`
- Cliente: `/cliente/dashboard`, `/cliente/dados`, `/cliente/servicos`, `/cliente/chamados`, `/cliente/faturas`, `/cliente/documentos`
- Suporte: `/suporte/dashboard`, `/suporte/chamados`, `/suporte/clientes`, `/suporte/historico`
- Financeiro: `/financeiro/dashboard`, `/financeiro/contas-receber`, `/financeiro/contas-pagar`, `/financeiro/faturas`, `/financeiro/pagamentos`, `/financeiro/contratos`, `/financeiro/relatorios`
- Funcionário: `/funcionario/dashboard`, `/funcionario/perfil`, `/funcionario/tarefas`, `/funcionario/projetos`, `/funcionario/chamados`, `/funcionario/comunicados`
- Perfil global: `/perfil`
- Erros: `/403`, `/erro`, `/manutencao`

## Frontend Quasar

```bash
cd frontend/quasar
npm install
npm run dev
```

Acesse o endereço informado pelo Quasar, normalmente `http://localhost:9000`. Para apontar para outra API, crie `frontend/quasar/.env` com:

```env
VITE_API_BASE_URL=http://127.0.0.1:8000/api
```

Dependências principais do frontend:

- `quasar`
- `vue`
- `vue-router`
- `primevue`
- `primeicons`
- `primeflex`
- `@primeuix/themes`

As listagens internas usam `src/components/prime/BaseDataTable.vue`, que já prepara busca global, filtros por coluna, ordenação, paginação, seleção múltipla e status coloridos.

## Testes

```bash
npm run backend:test
npm --prefix frontend/quasar run lint:check
```

Fluxo manual:

1. Suba o Laravel com `php artisan serve`.
2. Suba o Quasar com `npm run dev`.
3. Acesse `/login`.
4. Teste credenciais inválidas cinco vezes para validar o bloqueio temporário.
5. Entre com o usuário do seeder e confirme o redirecionamento para `/dashboard`.
6. Use o botão `Sair` para testar o logout.

## Configurações e produção

Checklist básico antes de publicar:

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --force
php artisan db:seed --force
npm --prefix frontend/quasar install
npm --prefix frontend/quasar run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Revise no `.env`:

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://sua-api`
- `DB_CONNECTION`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- `ADMIN_EMAIL` e `ADMIN_PASSWORD` com senha temporária forte
- `FRONTEND_URL=https://seu-frontend`
- `SANCTUM_STATEFUL_DOMAINS=seu-frontend`
- `SESSION_DOMAIN=.seu-dominio.com.br` quando usar cookies compartilhados
- `CORS_ALLOWED_ORIGINS=https://seu-frontend`
- `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`
- permissões de escrita para `storage/` e `bootstrap/cache/`

No Quasar, use `frontend/quasar/.env`:

```env
VITE_API_BASE_URL=https://sua-api/api
```

Módulos administrativos desta fase:

- Configurações gerais e dados da empresa em `/admin/configuracoes`.
- Segurança: tentativas de login, tempo de bloqueio e tamanho mínimo de senha.
- Financeiro: prefixo, próximo número e vencimento padrão de fatura.
- Suporte: email, WhatsApp, horário e prioridade padrão.
- Email/SMTP: parâmetros salvos e endpoint de teste preparado.
- Backups: execução manual e histórico em `/admin/backups`.
- Auditoria: filtros por usuário, módulo, ação e período em `/admin/auditoria`.

## Preparação SaaS

O projeto possui `tenants`, campos `tenant_id` nas principais tabelas, planos, assinaturas, pagamentos SaaS, cadastro público de empresa e área inicial de `super_admin`.

Rotas principais:

- Público: `/planos.html`
- API pública: `GET /api/public/plans`, `POST /api/public/tenant-registration`
- Super admin: `/superadmin/dashboard`, `/superadmin/tenants`, `/superadmin/planos`, `/superadmin/assinaturas`, `/superadmin/pagamentos`

Antes de operar SaaS real, revise domínios/subdomínios, isolamento obrigatório de tenant e escopos globais em models críticos.

## Segurança, LGPD e auditoria

Novos módulos:

- Sessões ativas: `/admin/sessoes`, `/cliente/sessoes`
- Eventos de segurança: `/admin/seguranca`
- Permissões granulares: `/admin/permissoes`
- Solicitações LGPD: `/admin/privacidade`, `/cliente/privacidade`
- Consentimentos: `/admin/consentimentos`, `/cliente/consentimentos`

Endpoints:

- `GET /api/security-events`
- `GET /api/security-events/export`
- `GET /api/user-sessions`
- `POST /api/user-sessions/{id}/revoke`
- `GET|POST /api/privacy-requests`
- `GET|POST /api/user-consents`
- `POST /api/users/{id}/block`
- `POST /api/users/{id}/unblock`

## Homologação

Configuração sugerida:

```env
APP_ENV=staging
APP_DEBUG=false
APP_URL=https://homologacao.seudominio.com
VITE_API_BASE_URL=https://homologacao.seudominio.com/api
```

Checklist:

1. Configurar banco de homologação.
2. Rodar `php artisan ms:install`.
3. Criar/validar admin e super admin.
4. Testar login por perfil.
5. Testar permissões, uploads, email, PDFs e backups.
6. Validar `/api/system/health`.

## Fila, scheduler e diagnóstico

Fila:

```bash
cd backend/laravel
php artisan queue:work
```

Cron:

```bash
* * * * * php /caminho/backend/laravel/artisan schedule:run >> /dev/null 2>&1
```

Comandos úteis:

```bash
php artisan ms:install
php artisan ms:diagnose
php artisan test
```

## Deploy automatizado

Scripts na raiz:

```bash
./prepare-backend.sh
./build-frontend.sh
./clear-cache.sh
./deploy.sh
```

Checklist final de produção:

```bash
composer install --no-dev --optimize-autoloader
npm --prefix frontend/quasar install
npm --prefix frontend/quasar run build
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link
php artisan queue:restart
```

Documentação complementar:

- `docs/installation.md`
- `docs/technical/`
- `docs/user/`
