# Inteligência do Site — MS Soluções em Tecnologia

## Escopo e inventário

Implementação de 21/09/2026. Analytics é **global do site institucional MS**, sem `tenant_id` nas tabelas analíticas. Não é um produto de analytics dos clientes SaaS.

Antes da implementação foram revisados `public-site`, API Laravel, Quasar, Sanctum, `PermissionService`, formulários públicos, cookies e scheduler. Já existiam:

- `public-site/assets/js/cookies.js`, preferências `cookieConsent`, Google Consent Mode e Google Analytics configurado como `G-DXHVS5L4ZQ`;
- endpoints reais `public/contact`, `public/quote-request` e `public/support-request` em `PublicFormController`;
- ponte PHP `public-site/forms/contact.php` para contato;
- `whatsapp_clicks`, para redirecionamento WhatsApp, mas não uma infraestrutura geral de eventos web;
- auditoria, permissões por papel/usuário, filas, scheduler e exportações CSV.

Não há busca interna nem páginas individuais por serviço: serviços são cartões da página principal. `index.html`, `sobre.html`, `servicos.html` e `contato.html` redirecionam para `index.php`. O redirecionamento agora preserva somente parâmetros UTM. Não houve redesenho, mudança de texto ou de identidade visual do site.

O GA existente não foi removido nem seus números são misturados com este módulo. Os relatórios consultam exclusivamente a API própria. A configuração da coleta própria começa **desativada**.

## Arquitetura

```text
Site + consentimento existente
  -> analytics.js (identificador aleatório, evento validado, envio não bloqueante)
  -> POST /api/public/analytics/events
  -> limite de corpo / rate limit / bot / validação / sanitização
  -> transação curta: sessão + evento idempotente
  -> SQL agregado + cache de relatórios (5 minutos)
  -> API administrativa autenticada + permissão + escopo MS
  -> Quasar /gestao/site-analytics

Scheduler -> fila -> agregação diária histórica e limpeza
Formulário público -> gravação de lead/solicitação -> conversão backend
```

A recepção faz persistência mínima síncrona e responde 202; não calcula relatórios nem depende de worker para aceitar eventos. A agregação histórica e a retenção usam jobs. Não foi adicionada biblioteca de tracking ou gráfico; a série diária usa barras HTML/CSS com tooltip e descrição acessível.

## Ativação e configuração

Após aplicar a migration no ambiente desejado:

```bash
cd backend/laravel
php artisan migrate
php artisan config:clear
php artisan queue:work
```

Revisar as variáveis antes de ativar:

| Variável | Padrão | Uso |
|---|---|---|
| `SITE_ANALYTICS_ENABLED` | false | Habilita coleta própria |
| `SITE_ANALYTICS_INTERNAL_TENANT_ID` | vazio | ID explícito da empresa MS; nunca inferido do primeiro tenant |
| `SITE_ANALYTICS_SESSION_TIMEOUT` | 30 | Inatividade em minutos, entre 1 e 1440 |
| `SITE_ANALYTICS_RAW_RETENTION_DAYS` | 90 | Eventos/sessões detalhados; entre 1 e 365 dias |
| `SITE_ANALYTICS_AGGREGATE_RETENTION_DAYS` | 400 | Histórico diário agregado; entre 1 e 3650 dias |
| `SITE_ANALYTICS_EXCLUDE_BOTS` | true | Descarta user agents claramente automatizados |
| `SITE_ANALYTICS_RATE_LIMIT` | 120 | Requisições por minuto por origem de rede |

Recomenda-se retenção agregada maior ou igual à detalhada. Configuração central: `config/site_analytics.php`. Não há editor de secrets/configuração operacional no dashboard. `site_analytics.manage` está criada para governança futura; esta versão não oferece alteração de configuração nem limpeza manual por HTTP.

Manter scheduler ativo (`schedule:run` a cada minuto), worker supervisionado, cache compartilhado entre instâncias e limites de corpo também no servidor web. Em produção, usar fila assíncrona. O endpoint usa o CORS existente; quando o site e API tiverem origens distintas, configurar a origem explícita e `window.MS_API_BASE_URL`. A URL padrão é `/api` na própria origem. Para a ponte PHP usar `MS_BACKEND_API_URL`.

A divulgação pública atual cita Google Analytics especificamente. O texto não foi alterado por restrição de escopo. Antes de habilitar a coleta própria em produção, revisar a divulgação dessa finalidade/ferramenta com o responsável pelas políticas do site.

## Permissões e autenticação

Rotas administrativas exigem Sanctum, usuário ativo, papel `admin` ou `super_admin` e `site_analytics.view`. Exportação exige também `site_analytics.export`.

- Admin precisa pertencer exatamente ao `SITE_ANALYTICS_INTERNAL_TENANT_ID` configurado.
- Super Admin pode acessar globalmente se tiver as permissões.
- Negação direta em `user_permissions` prevalece inclusive para Admin/Super Admin neste módulo.
- Sem configuração da empresa MS, um Admin ativo pode acessar em instalações internas; quando `SITE_ANALYTICS_INTERNAL_TENANT_ID` é preenchido, ele funciona como uma barreira adicional e restringe o acesso ao tenant configurado.
- Clientes, funcionários, suporte, comercial, financeiro, RH e compliance não recebem acesso, mesmo que alguém lhes conceda isoladamente uma permissão analítica.
- Admins de clientes SaaS não podem acessar dados da MS.

A migration cadastra `site_analytics.view`, `.export`, `.manage` e concede os três aos papéis administrativos. A verificação especial do `PermissionService` impede que o bypass genérico de admins ignore as restrições do módulo.

`auth/me` e login devolvem as permissões efetivas. Menu e rota Quasar verificam a permissão; o backend permanece a autoridade. O layout atualiza o usuário autenticado ao carregar. Sessões antigas podem precisar recarregar a página.

## Eventos e payload

```json
{
  "event_uuid": "3ead6150-b5f2-454c-ac23-ea0e7a635cc3",
  "visitor_id": "80e7f803-4294-476a-9fa6-5aa76143640a",
  "session_id": "b161b377-e5c7-49bc-aa55-0643df73eb28",
  "event_type": "page_view",
  "consent": true,
  "path": "/index.php",
  "occurred_at": "2026-09-21T12:00:00Z",
  "device_type": "desktop",
  "utm_source": "newsletter",
  "utm_campaign": "lancamento"
}
```

Endpoint: `POST /api/public/analytics/events`, sem autenticação. Uma requisição por evento, máximo de 4096 bytes. IDs devem ser UUIDs. `event_uuid` possui índice único; repetição aceita sem duplicar. Campos desconhecidos não são persistidos. Horário do servidor é a referência armazenada; o timestamp do navegador é validado, mas não permite injetar eventos históricos.

| Evento | Emissão | Dados específicos |
|---|---|---|
| `page_view` | Página efetivamente carregada após consentimento | caminho |
| `service_view` | Pelo menos 50% de um cartão visível, uma vez por carregamento/consentimento | `service_slug` permitido |
| `cta_click` | Elementos com `data-analytics-cta` estável | `cta_id` permitido; serviço apenas se o CTA estiver dentro do cartão |
| `search` | API preparada; **não emitido automaticamente, pois não existe busca no site** | termo até 80 caracteres, quantidade de resultados |
| `contact_start` | Primeiro foco no formulário de contato | sem conteúdo dos campos |
| `quote_start` | Primeiro foco no formulário de orçamento | sem conteúdo dos campos |
| `support_start` | Primeiro foco no formulário de suporte | sem conteúdo dos campos |
| `contact_submit` | Backend após criar lead de contato | referência técnica de conversão |
| `quote_submit` | Backend após criar lead de orçamento | referência técnica de conversão |
| `support_submit` | Backend após criar solicitação de suporte | referência técnica de conversão |

O endpoint público rejeita `*_submit`, `conversion` e qualquer nome fora da allowlist. Candidaturas não foram adicionadas como conversão comercial. Cliques em WhatsApp não significam mensagem enviada, contato ou orçamento recebido.

Serviços permitidos: `desenvolvimento-web`, `consultoria`, `automacao-processos`, `solucoes-sob-medida`. IDs estáveis de CTA ficam no HTML/PHP e em `config/site_analytics.php`; não derivam dinamicamente do texto do botão. Novos caminhos, serviços e CTAs precisam ser adicionados às allowlists.

## Sessão e visitante

O navegador gera UUID aleatório com `crypto.randomUUID`, somente após consentimento e configuração habilitada. O UUID de visitante e a sessão ficam em localStorage; não é cookie de autenticação. O visitante expira após o período de retenção detalhada; a sessão gira após o timeout central, compartilhada entre abas da mesma origem. Não existe rastreamento entre sites.

O backend persiste **HMAC-SHA256 do visitante**, nunca o UUID original. A chave é `APP_KEY`; sua rotação quebra a continuidade dos pseudônimos. Sessão possui UUID único, primeiro/último horário, landing/última página, origem, UTM e dispositivo. O UUID de sessão é associado ao hash do visitante; tentativa com outro visitante ou sessão expirada é rejeitada. Unicidade e locks em transação evitam duplicação da sessão/evento em retries concorrentes; homologação de carga/concorrência MySQL ainda é necessária.

A coleta é observacional e incompleta por natureza. Bloqueadores, recusa, rede ou armazenamento indisponível podem reduzir a contagem. Não há promessa de contar pessoas reais distintas ou de juntar vários dispositivos.

## Conversões e atribuição

O cliente acrescenta apenas `{visitor_id, session_id, consent, path}` ao payload de formulário em `analytics`, sem duplicar campos do formulário. A ponte PHP encaminha esse contexto opcional.

Depois da gravação bem-sucedida, `Collector::conversion` valida o contexto e exige sessão recente existente. Sem consentimento/sessão válida, o formulário funciona normalmente e não gera conversão analítica. Falha de analytics nunca muda um formulário já confirmado para erro. Essa separação pode perder uma atribuição em falhas ou corrida com o primeiro page view; não inventa sucesso.

O evento de conversão recebe chave única `tipo:id_do_registro`. Não há nome, e-mail, telefone, documento ou enriquecimento do histórico de navegação. A referência técnica fica somente no evento, não é retornada pelo dashboard/exportação e expira com os eventos brutos.

- Campanhas/origens: primeira origem observada na sessão.
- Página: caminho sanitizado da página de envio.
- Serviço: último serviço observado antes da conversão; em cartões adjacentes isso **não comprova escolha/intenção comercial**.
- CTA/pesquisa assistida: sessão com conversão posterior ao evento e dentro do período. Assistência não comprova causalidade; uma mesma sessão pode aparecer em mais de um CTA.

## Privacidade

Todos os eventos deste módulo são **analytics opcionais**, nenhum é estritamente necessário ao funcionamento do site. O consentimento existente, quando válido, deve permitir analytics. Recusa, revogação, expiração, GPC e DNT impedem novos eventos; revogação limpa os identificadores locais e interrompe a observação de serviços. Não há coleta retroativa do período anterior ao aceite. O registro técnico da preferência pertence ao mecanismo de consentimento já existente.

Não são coletados: IP bruto para analytics, user agent persistente, senha, Authorization, cookies de autenticação, tokens, formulário integral, CPF/CNPJ, localização GPS, resolução, canvas, fontes, plugins, teclas ou replay. Não se tenta identificar o visitante.

- URL: persistência somente de caminhos institucionais permitidos; query e fragmento descartados; `/index.html` e `/index.php` viram `/`; caminho desconhecido vira `/other`.
- UTM: cinco campos explícitos, máximo 100 caracteres, sanitizados independentemente da URL.
- Referrer: somente categoria conhecida (`Google`, `Bing`, `Instagram`, `Facebook`, `LinkedIn`, `referral`, `unknown`, `direct`, `campaign`); sem URL externa ou domínio arbitrário persistidos.
- Ausência de referrer é classificada como `direct`, sem provar que o usuário digitou o endereço. Referenciador Google/Bing não é automaticamente chamado de orgânico.
- Busca: rejeição conservadora de e-mail, sequências numéricas, CPF/telefone aparente, credenciais e tokens opacos. Pesquisas sensíveis detectadas são descartadas por inteiro. Heurística não identifica todo dado pessoal possível; não usar busca como campo de dados pessoais.
- IP é usado pelo rate limiter com chave hash e TTL curto. Logs técnicos existentes do servidor e auditoria dos formulários não foram transformados em analytics nem tiveram sua política alterada.

## Banco e índices

Migration: `2026_09_21_000000_create_site_analytics.php`.

1. `site_analytics_sessions`: PK interna, UUID de sessão único, hash de visitante, horários, páginas, origem, cinco UTMs e dispositivo. Índices de datas, visitante/sessão/atividade e origem/campanha/dispositivo com início.
2. `site_analytics_events`: PK interna, UUID único, FK de sessão com cascade, tipo, caminho, horário, serviço, CTA, busca/resultado, referência de conversão única. Índices tipo/data, página/data, serviço/data e sessão/data/id.
3. `site_analytics_daily_stats`: data como PK, visitantes/sessões do dia, page views, conversões e horário de agregação. Sem identificadores de visitante/sessão.

Nenhuma tabela analítica contém JSON genérico ou dados de tenant do cliente. A migration é aditiva; `down` remove apenas tabelas e permissões do módulo.

## API administrativa

| Método / endpoint | Resposta |
|---|---|
| `GET /api/public/analytics/config` | habilitação, timeout e validade do identificador; sem secrets |
| `GET /api/admin/site-analytics/report` | todos os widgets do período, com cache |
| `GET /api/admin/site-analytics/history` | totais diários retidos por mais tempo |
| `GET /api/admin/site-analytics/export` | CSV agregado de páginas e conversões; auditoria |

`report` e `export`: `from` e `to` obrigatórios (`YYYY-MM-DD`), dentro da retenção detalhada e sem futuro. Filtros opcionais: `path`, `service_slug`, `source`, `utm_campaign`, `device_type`, `event_type`. Campos enumerados e tamanhos são validados. História aceita somente datas dentro da retenção agregada; não representa detalhes expirados.

Cache: `site_analytics:global:v1:<hash das datas/filtros ordenados>`, 300 segundos. Nunca é compartilhado com analytics de tenant. Autorização acontece antes da leitura do cache. Rankings limitados a 100 linhas, jornadas a 20, paginação local no painel. CSV exporta exatamente o ranking de páginas consultado; não exporta UUIDs ou dados brutos. Não há botão XLSX fictício.

## Dashboard, métricas e fórmulas

Rota Quasar: `/gestao/site-analytics`; menu de Gestão **Inteligência do Site**. Períodos: hoje, 7 dias, 30 dias, mês atual, mês anterior, personalizado. Paleta MS `#1F215C`, `#283593`, `#4D56A5`. Loading, falha com retentativa, vazio real, tabelas responsivas, gráfico diário e exportação funcional.

- **Visitantes:** `COUNT(DISTINCT visitor_hash)` dos eventos selecionados.
- **Sessões:** `COUNT(DISTINCT session_id)` com evento no período/filtros; não somente sessões iniciadas naquele intervalo.
- **Visualizações:** quantidade de `page_view`.
- **Conversões:** quantidade de `contact_submit + quote_submit + support_submit` confirmadas.
- **Taxa de conversão:** sessões distintas com conversão / sessões distintas observadas × 100. Sem denominador, `null`/travessão.
- **Página/serviço:** contagens por dimensão; denominador é sessões com qualquer evento associado à dimensão. Serviço exibe também visualizações do cartão, CTAs dentro dele e orçamentos atribuídos.
- **Pesquisas:** quantidade, soma de resultados retornados, quantidade com zero resultados e sessões com conversão posterior. Sem busca real, tabela permanece vazia.
- **Dispositivos/campanhas/origens:** sessões e conversões por classificação da sessão.
- **Comparação:** `(atual - anterior) / anterior × 100` em intervalo anterior de mesma duração. Retorna `null` se anterior zero ou fora da retenção; não divide por zero.
- **Funil ordenado:** serviço -> CTA de orçamento (`cta_id` contendo `quote`) -> primeiro foco em orçamento -> lead/orçamento confirmado. Cada estágio exige os anteriores na ordem dos eventos recebidos dentro do período. Conta sessões, não soma eventos. Último estágio não inventa uma segunda conversão de lead.
- **Jornada:** primeiras três page views da sessão dentro do período, agrupadas em SQL, sem devolver sessões individuais.
- **Caminho até conversão:** mesmo agrupamento, somente page views anteriores à primeira conversão confirmada, em sessões convertidas.
- **Última página observada:** agrupamento de sessões já inativas cujo último evento está no período. Não é taxa de rejeição, duração real ou abandono comprovado de formulário.

Filtros de evento/página/serviço restringem os eventos dos widgets comuns. No funil/jornada/encerramentos, selecionam a coorte de sessões elegíveis e depois analisam sua sequência no período; a diferença aparece nas notas do dashboard. Os totais de pessoas/sessões diários **não devem ser somados como únicos do período**.

Não há duração, tempo de engajamento, atividade em tempo real, heatmap, replay, localização ou métricas de sucesso de envio ao WhatsApp.

## Insights determinísticos

Somente com amostra mínima e valores reais:

- serviço mais visualizado (pelo menos 5 visualizações);
- maior taxa entre serviços com pelo menos 10 sessões e 3 sessões convertidas;
- CTA mais utilizado (5 cliques);
- origem e campanha com mais conversões (3 conversões);
- termo mais pesquisado e busca sem resultado mais frequente (5 ocorrências);
- participação mobile (período com 10 sessões);
- participação da principal página nos orçamentos (5 orçamentos no período);
- página com mais encerramentos observáveis (5 sessões), explicitamente sem afirmar abandono.

Não usa LLM ou serviço externo. Amostra insuficiente gera texto de estado vazio, nunca valores ilustrativos.

## Retenção, jobs e observabilidade

`AggregateSiteAnalyticsJob`: enfileirado de hora em hora, cria totais diários, completa dias ainda ausentes e recalcula hoje/ontem. Três tentativas e timeout de 120 segundos. Também pode ser executado com `php artisan ms:analytics-aggregate`.

`PruneSiteAnalyticsJob`: agendado às 05:30, no fuso da aplicação. Primeiro garante a agregação; se falhar, não limpa. Exclui eventos anteriores ao início da janela detalhada, sessões expiradas anteriores à janela e agregados mais antigos que o limite próprio. O padrão usa 90 dias detalhados e 400 dias agregados. Consultas detalhadas fora da janela são rejeitadas, sem retornar zero enganoso.

Eventos rejeitados por tamanho/validação incrementam contadores de cache `site_analytics:rejected_size` e `site_analytics:rejected_validation`, com TTL de 24 horas. O throttle responde 429. Bots óbvios e coleta desativada retornam 204 sem armazenamento. Não existe detecção sofisticada; user agent pode ser falsificado e tráfego humano compartilhando IP pode atingir o limite.

Logs agregados: `site_analytics.aggregated`, `.pruned`, `.aggregation_failed`, `.conversion_failed`; não incluem payloads de formulário ou um log por page view. Falhas de jobs também usam o mecanismo Laravel existente. Exportações são registradas em `audit_logs`. Não foram criados endpoints de limpeza manual ou edição de configurações, portanto não há operações dessas classes sem auditoria.

## Performance e limites operacionais

Recepção: corpo de até 4 KB, transação curta, índices únicos, validação sem dependências pesadas, envio com `keepalive` e sem aguardar para navegar/enviar formulário. Não há lote persistente no browser nem retry automático para não reemitir eventos após revogação.

Relatórios: agrupamentos SQL, datas limitadas pela retenção, cache de 5 minutos, sem retornar eventos individuais nem carregar todos em PHP. Histórico antigo consulta somente tabela diária. Primeiro acesso a uma combinação de filtros calcula as agregações detalhadas; carga alta requer profiling no MySQL real e possivelmente agregações dimensionais adicionais. Esta versão não foi benchmarkada com milhões de eventos.

Attribution e consentimento são declarados pelo cliente, não prova criptográfica; o endpoint público pode sofrer contaminação por eventos fabricados dentro dos limites. Conversões exigem uma gravação real, mas a atribuição opcional ainda é observacional. Não usar esses números como contabilidade oficial de leads nem como identificação de pessoas.

## Testes e reprodução

```bash
cd backend/laravel
php artisan test --compact --filter=SiteAnalyticsTest
php artisan test --compact
cd ../../
npm --prefix frontend/quasar run lint:check
npm --prefix frontend/quasar run build
npm run test:site-analytics
```

Backend usa SQLite em memória com `RefreshDatabase`: migrations reais, endpoints, permissões, dados sanitizados, timeout, idempotência, conversões após gravação, filtros, métricas, funil ordenado, exportação e retenção.

Browser usa Playwright/Chromium já existente, servidores temporários em loopback, site PHP renderizado e build real do Quasar. Provedores externos são bloqueados; respostas de API são fixtures **somente nos testes**, para validar contratos visuais e estados. A confirmação real dos formulários/relatórios é coberta pela suíte Laravel. Não equivale a E2E de produção ou teste de carga MySQL.

Antes do release: aplicar migration no ambiente de destino; configurar empresa MS e CORS/proxy; validar política/consentimento; ativar explicitamente; confirmar fila/scheduler; executar smoke com API e banco do ambiente; monitorar volume/retenção. Este trabalho não publica nem ativa rastreamento remotamente.
