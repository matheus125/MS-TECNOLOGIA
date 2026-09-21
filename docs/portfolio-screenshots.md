# Prints de portfólio

Esta rotina gera capturas profissionais dos projetos `prato_web`, `API_RELATORIO_PRATO`, `CENAF` e `YANOMAMI` para uso no portfólio público da MS Soluções em Tecnologia.

## Instalação

Na raiz do projeto:

```bash
npm install
npx playwright install chromium
```

## Configuração

As URLs e telas ficam em:

```txt
config/screenshots.json
```

Edite `baseUrl`, `loginUrl`, `mobileUrl` e os caminhos de cada tela conforme o ambiente local ou homologação.

Nunca coloque usuário e senha reais no JSON. Use variáveis de ambiente ou um arquivo `.env` local.

O projeto já possui um modelo em:

```txt
.env.screenshots.example
```

Copie para `.env` e ajuste apenas o que faltar:

```bash
cp .env.screenshots.example .env
```

Como os projetos usam logins diferentes, prefira sempre as credenciais por projeto:

```env
PRATO_WEB_USER=
PRATO_WEB_PASSWORD=
API_RELATORIO_PRATO_USER=
API_RELATORIO_PRATO_PASSWORD=
CENAF_USER=
CENAF_PASSWORD=
YANOMAMI_USER=
YANOMAMI_PASSWORD=
```

Credenciais iniciais encontradas em documentação/seeders locais:

- `prato_web`: CPF inicial documentado no README do projeto.
- `API_RELATORIO_PRATO`: CPF inicial documentado no README do projeto.
- `YANOMAMI`: usuário inicial documentado no seeder/README do projeto.
- `CENAF`: preencher manualmente no `.env`; o dump local tem o usuário, mas a senha não está em texto claro.

O script também aceita `SCREENSHOT_USER` e `SCREENSHOT_PASSWORD`, mas isso só é indicado quando todos os sistemas usam o mesmo login.

## Comandos

Gerar capturas normais:

```bash
npm run screenshots:portfolio
```

Gerar em modo demo, com blur e mascaramento adicional:

```bash
npm run screenshots:portfolio:demo
```

Validar configuração e estrutura sem abrir navegador:

```bash
npm run screenshots:portfolio:dry-run
```

Gerar também tablet:

```bash
node scripts/generate-portfolio-screenshots.js --tablet
```

## Estrutura de saída

Os arquivos são salvos em:

```txt
portfolio-screenshots/
├── prato_web/
│   ├── desktop/
│   └── mobile/
├── API_RELATORIO_PRATO/
│   ├── desktop/
│   └── mobile/
├── CENAF/
│   ├── web-desktop/
│   ├── web-mobile/
│   └── mobile-version/
└── YANOMAMI/
    ├── desktop/
    └── mobile/
```

Também são criados:

```txt
portfolio-screenshots/index.html
portfolio-screenshots/manifest.json
```

Abra `portfolio-screenshots/index.html` no navegador para revisar visualmente as capturas.

## Viewports

Padrão:

- Desktop: `1440x900`
- Mobile: `390x844`

Opcional:

- Tablet: `768x1024`, usando `--tablet`

## Adicionar novas telas

No `config/screenshots.json`, adicione um item em `screens`:

```json
{
  "name": "nova-tela",
  "path": "/admin/nova-tela"
}
```

Para tela pública ou de login que não precisa autenticação:

```json
{
  "name": "login",
  "path": "/admin/login",
  "auth": false
}
```

Para URL absoluta:

```json
{
  "name": "externa",
  "url": "https://exemplo.com/tela"
}
```

## Modo demo e dados sensíveis

Use `--demo` sempre que houver risco de dados reais aparecerem.

O script injeta CSS temporário para:

- aplicar blur em `.sensitive`;
- aplicar blur em `[data-sensitive="true"]`;
- ocultar/mascarar campos relacionados a CPF, CNPJ, telefone, endereço, matrícula, valores, tokens e chaves;
- remover notificações, modais de alerta e elementos de debug comuns.

Sempre prefira uma base de demonstração com dados fictícios.

## Cuidados de qualidade

Antes de capturar:

- suba os projetos nas URLs configuradas;
- confirme que não há erros visíveis;
- use banco/base de teste;
- feche banners ou modais desnecessários;
- aguarde jobs/atualizações que alimentam dashboards;
- confira o `manifest.json` para telas que falharam.

## Ajustes úteis

Aumentar espera após carregamento:

```bash
SCREENSHOT_WAIT_MS=2500 npm run screenshots:portfolio:demo
```

Aumentar timeout:

```bash
SCREENSHOT_TIMEOUT_MS=30000 npm run screenshots:portfolio
```

Rodar com navegador visível:

```bash
SCREENSHOT_HEADLESS=false npm run screenshots:portfolio:demo
```
