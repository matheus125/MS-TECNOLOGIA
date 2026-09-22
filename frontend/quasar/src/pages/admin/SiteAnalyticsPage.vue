<template>
  <q-page padding class="site-analytics">
    <div class="row items-center justify-between q-mb-lg">
      <div
        ><h1 class="text-h5 q-my-sm">Inteligência do Site</h1
        ><p class="text-grey-7"
          >Site institucional MS · dados agregados de visitantes com
          consentimento</p
        ></div
      >
      <q-btn
        v-if="canExport"
        outline
        icon="download"
        label="Exportar páginas (CSV)"
        :disable="!report || loading"
        @click="exportCsv"
      />
    </div>
    <q-card flat bordered class="q-pa-md q-mb-lg">
      <q-form @submit="load">
        <div class="row q-col-gutter-md">
          <q-select
            v-model="period"
            class="col-12 col-sm-4 col-md-2"
            outlined
            label="Período"
            :options="periods"
            emit-value
            map-options
            @update:model-value="selectPeriod"
          />
          <q-input
            v-model="filters.from"
            class="col-6 col-sm-4 col-md-2"
            outlined
            type="date"
            label="De"
            :readonly="period !== 'custom'"
          />
          <q-input
            v-model="filters.to"
            class="col-6 col-sm-4 col-md-2"
            outlined
            type="date"
            label="Até"
            :readonly="period !== 'custom'"
          />
          <q-select
            v-model="filters.device_type"
            class="col-12 col-sm-4 col-md-3"
            outlined
            clearable
            label="Dispositivo"
            :options="['desktop', 'mobile', 'tablet', 'other']"
          />
          <q-select
            v-model="filters.service_slug"
            class="col-12 col-sm-4 col-md-3"
            outlined
            clearable
            label="Serviço"
            :options="services"
          />
          <q-input
            v-model="filters.path"
            class="col-12 col-sm-4 col-md-3"
            outlined
            clearable
            label="Página (caminho exato)"
            placeholder="/"
          />
          <q-input
            v-model="filters.source"
            class="col-12 col-sm-4 col-md-3"
            outlined
            clearable
            label="Origem"
            placeholder="direct, Google, campaign…"
          />
          <q-input
            v-model="filters.utm_campaign"
            class="col-12 col-sm-4 col-md-3"
            outlined
            clearable
            label="Campanha UTM"
          />
          <q-select
            v-model="filters.event_type"
            class="col-12 col-sm-4 col-md-3"
            outlined
            clearable
            label="Tipo de evento"
            :options="events"
          />
        </div>
        <q-btn
          class="q-mt-md"
          color="primary"
          type="submit"
          label="Consultar"
          :loading="loading"
        />
      </q-form>
    </q-card>
    <q-banner v-if="error" class="bg-red-1 text-negative q-mb-md" role="alert"
      >{{ error }} <q-btn flat label="Tentar novamente" @click="load"
    /></q-banner>
    <div v-if="loading" class="text-center q-pa-xl" role="status"
      ><q-spinner color="primary" size="40px" /><p
        >Consultando métricas…</p
      ></div
    >
    <template v-else-if="report">
      <q-banner v-if="!report.enabled" class="bg-orange-1 q-mb-md"
        >A coleta está desativada na configuração do servidor. Dados históricos
        continuam disponíveis.</q-banner
      >
      <div class="row q-col-gutter-md q-mb-lg">
        <div v-for="card in cards" :key="card.key" class="col-6 col-md">
          <q-card flat bordered class="q-pa-md"
            ><div class="text-grey-7">{{ card.label }}</div
            ><div class="text-h4 metric">{{
              format(report.overview[card.key], card.percent)
            }}</div>
            <small v-if="report.change[card.key] != null"
              >{{ report.change[card.key] > 0 ? '+' : ''
              }}{{ report.change[card.key] }}% vs. período anterior</small
            >
          </q-card>
        </div>
      </div>
      <q-banner v-if="!report.overview.sessions" class="bg-indigo-1 q-mb-lg"
        >Ainda não há dados suficientes para este período.</q-banner
      >
      <p class="text-caption text-grey-7"
        >Visitantes são identificadores pseudônimos, não pessoas identificadas.
        Taxa = sessões com conversão ÷ sessões observadas. Fuso:
        {{ report.timezone }}. Atualizado em
        {{ new Date(report.generated_at).toLocaleString('pt-BR') }}. Cache de
        até 5 minutos.</p
      >
      <q-card flat bordered class="q-pa-md q-mb-lg">
        <h2 class="text-h6 q-mt-none">Visitantes e sessões por dia</h2>
        <div
          class="chart"
          role="img"
          aria-label="Gráfico diário de visitantes e sessões; valores disponíveis nos botões de cada dia"
        >
          <button
            v-for="day in report.traffic"
            :key="day.date"
            class="chart-day"
            :aria-label="`${day.date}: ${day.visitors} visitantes, ${day.sessions} sessões`"
          >
            <div class="bars"
              ><span
                class="visitors"
                :style="{
                  height: `${(Number(day.visitors) / chartMax) * 130}px`
                }" /><span
                class="sessions"
                :style="{
                  height: `${(Number(day.sessions) / chartMax) * 130}px`
                }"
            /></div>
            <small>{{ day.date.slice(5) }}</small>
            <q-tooltip
              >{{ day.date }}: {{ day.visitors }} visitantes ·
              {{ day.sessions }} sessões</q-tooltip
            >
          </button>
        </div>
        <div class="text-caption q-mt-sm"
          >■ Visitantes (azul escuro) · ■ Sessões (azul claro). Visitantes
          únicos diários não devem ser somados como únicos do período.</div
        >
      </q-card>
      <q-card flat bordered class="q-pa-md q-mb-lg">
        <h2 class="text-h6 q-mt-none">Insights</h2>
        <ul v-if="report.insights.length"
          ><li
            v-for="insight in report.insights"
            :key="insight"
            class="q-mb-sm"
            >{{ insight }}</li
          ></ul
        >
        <p v-else class="text-grey-7"
          >Amostra insuficiente para destacar tendências. Os totais reais estão
          disponíveis nos relatórios.</p
        >
      </q-card>
      <div class="row q-col-gutter-lg">
        <div v-for="table in tables" :key="table.key" class="col-12">
          <q-card flat bordered>
            <q-table
              flat
              :title="table.title"
              :rows="report[table.key] || []"
              :columns="table.columns"
              :row-key="table.columns[0].name"
              :pagination="{ rowsPerPage: 10 }"
              no-data-label="Ainda não há dados suficientes para este período."
              wrap-cells
            >
              <template #bottom-row
                ><q-tr
                  ><q-td
                    :colspan="table.columns.length"
                    class="text-caption text-grey-7"
                    >{{ table.note }}</q-td
                  ></q-tr
                ></template
              >
            </q-table>
          </q-card>
        </div>
      </div>
      <q-card flat bordered class="q-pa-md q-mt-lg">
        <h2 class="text-h6 q-mt-none">Histórico diário agregado</h2>
        <p class="text-caption"
          >Totais preservados após a exclusão dos eventos detalhados. Sem
          filtros de página, campanha ou dispositivo.</p
        >
        <div class="row q-gutter-sm"
          ><q-input
            v-model="historyFrom"
            type="date"
            outlined
            label="De" /><q-input
            v-model="historyTo"
            type="date"
            outlined
            label="Até" /><q-btn
            label="Consultar histórico"
            @click="loadHistory"
            :loading="historyLoading"
        /></div>
        <q-table
          v-if="history !== null"
          flat
          :rows="history"
          :columns="
            columns([
              ['date', 'Dia'],
              ['visitors', 'Visitantes no dia'],
              ['sessions', 'Sessões no dia'],
              ['views', 'Visualizações'],
              ['conversions', 'Conversões']
            ])
          "
          row-key="date"
          no-data-label="Sem agregações para este período."
        />
      </q-card>
    </template>
  </q-page>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import {
  getStoredUser,
  request,
  downloadSiteAnalytics
} from '@/services/api.js'

const period = ref('30')
const report = ref(null)
const loading = ref(false)
const error = ref('')
const history = ref(null)
const historyLoading = ref(false)
const date = d =>
  `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`
const historyFrom = ref(date(new Date(new Date().getFullYear(), 0, 1)))
const historyTo = ref(date(new Date()))
const filters = reactive({
  from: '',
  to: '',
  path: '',
  service_slug: null,
  source: '',
  utm_campaign: '',
  device_type: null,
  event_type: null
})
const canExport = computed(() =>
  getStoredUser()?.permissions?.includes('site_analytics.export')
)
const periods = [
  { label: 'Hoje', value: '1' },
  { label: '7 dias', value: '7' },
  { label: '30 dias', value: '30' },
  { label: 'Este mês', value: 'month' },
  { label: 'Mês anterior', value: 'previous' },
  { label: 'Personalizado', value: 'custom' }
]
const services = [
  'desenvolvimento-web',
  'consultoria',
  'automacao-processos',
  'solucoes-sob-medida'
]
const events = [
  'page_view',
  'service_view',
  'cta_click',
  'search',
  'contact_start',
  'quote_start',
  'support_start',
  'contact_submit',
  'quote_submit',
  'support_submit'
]
const cards = [
  { key: 'visitors', label: 'Visitantes' },
  { key: 'sessions', label: 'Sessões' },
  { key: 'views', label: 'Visualizações' },
  { key: 'conversions', label: 'Conversões' },
  { key: 'conversion_rate', label: 'Taxa de conversão', percent: true }
]
const chartMax = computed(() =>
  Math.max(
    1,
    ...(report.value?.traffic || []).map(d =>
      Math.max(Number(d.visitors), Number(d.sessions))
    )
  )
)
function columns(pairs) {
  return pairs.map(([name, label]) => ({
    name,
    label,
    field: name,
    align: 'left',
    sortable: true
  }))
}
const tables = [
  {
    key: 'pages',
    title: 'Páginas e conversões confirmadas',
    columns: columns([
      ['path', 'Página'],
      ['views', 'Visualizações'],
      ['sessions', 'Sessões'],
      ['contacts', 'Contatos'],
      ['quotes', 'Orçamentos'],
      ['support', 'Suporte'],
      ['conversion_rate', 'Conversão %']
    ]),
    note: 'Conversão atribuída à página de envio. Sessões com qualquer evento nessa página; máximo de 100 linhas.'
  },
  {
    key: 'services',
    title: 'Serviços mais procurados',
    columns: columns([
      ['service_slug', 'Serviço'],
      ['service_views', 'Visualizações'],
      ['clicks', 'CTAs no serviço'],
      ['quotes', 'Orçamentos'],
      ['conversions', 'Conversões'],
      ['conversion_rate', 'Conversão %']
    ]),
    note: 'Visualização = pelo menos 50% do cartão visível. Conversão atribuída ao último serviço observado na sessão, não a uma preferência declarada.'
  },
  {
    key: 'sources',
    title: 'Origem do tráfego',
    columns: columns([
      ['source', 'Origem'],
      ['sessions', 'Sessões'],
      ['conversions', 'Conversões'],
      ['conversion_rate', 'Conversão %']
    ]),
    note: 'direct significa ausência de referrer externo; Google/Bing identificam o referenciador, sem presumir tráfego orgânico.'
  },
  {
    key: 'campaigns',
    title: 'Campanhas UTM',
    columns: columns([
      ['utm_campaign', 'Campanha'],
      ['utm_source', 'Source'],
      ['utm_medium', 'Medium'],
      ['sessions', 'Sessões'],
      ['conversions', 'Conversões'],
      ['conversion_rate', 'Conversão %']
    ]),
    note: 'Atribuição pela primeira origem observada na sessão.'
  },
  {
    key: 'ctas',
    title: 'CTAs mais clicados',
    columns: columns([
      ['cta_id', 'CTA'],
      ['path', 'Página'],
      ['clicks', 'Cliques'],
      ['assisted_sessions', 'Sessões com conversão posterior']
    ]),
    note: 'Assistência significa conversão posterior na mesma sessão; não comprova causalidade. WhatsApp é clique, não contato confirmado.'
  },
  {
    key: 'searches',
    title: 'Pesquisas e buscas sem resultado',
    columns: columns([
      ['search_term', 'Termo'],
      ['searches', 'Pesquisas'],
      ['results', 'Resultados somados'],
      ['no_results', 'Sem resultado'],
      ['assisted_sessions', 'Sessões com conversão posterior']
    ]),
    note: 'O site atual não tem busca interna. Esta tabela permanecerá vazia até existir uma busca que emita eventos reais.'
  },
  {
    key: 'devices',
    title: 'Dispositivos',
    columns: columns([
      ['device_type', 'Dispositivo'],
      ['sessions', 'Sessões'],
      ['conversions', 'Conversões']
    ]),
    note: 'Classificação simples do navegador, sem fingerprint.'
  },
  {
    key: 'funnel',
    title: 'Funil ordenado de orçamento',
    columns: columns([
      ['label', 'Etapa'],
      ['sessions', 'Sessões'],
      ['rate', '% da etapa anterior']
    ]),
    note: 'Somente sessões que cumpriram as etapas nessa ordem no período. O último estágio exige lead confirmado pela API. Filtros selecionam a coorte de sessões.'
  },
  {
    key: 'journeys',
    title: 'Caminhos de navegação agregados',
    columns: columns([
      ['path', 'Primeiras três páginas observadas'],
      ['sessions', 'Sessões']
    ]),
    note: 'Até 20 caminhos. Sem replay, identidade ou conteúdo de formulários; filtros selecionam a coorte de sessões.'
  },
  {
    key: 'conversion_journeys',
    title: 'Caminhos até uma conversão confirmada',
    columns: columns([
      ['path', 'Primeiras páginas antes da conversão'],
      ['sessions', 'Sessões convertidas']
    ]),
    note: 'Até três páginas anteriores à primeira conversão confirmada no período; até 20 caminhos. Sem identificar visitantes.'
  },
  {
    key: 'exits',
    title: 'Últimas páginas observadas',
    columns: columns([
      ['exit_page', 'Página'],
      ['sessions', 'Sessões encerradas por inatividade']
    ]),
    note: 'Somente sessões cujo timeout já passou. Não representa taxa de rejeição nem prova de abandono.'
  }
]
function format(value, percent) {
  return value == null
    ? '—'
    : `${Number(value).toLocaleString('pt-BR')}${percent ? '%' : ''}`
}
function query(values) {
  return new URLSearchParams(
    Object.entries(values).filter(([, v]) => v != null && v !== '')
  ).toString()
}
function selectPeriod() {
  if (period.value === 'custom') return
  const end = new Date(),
    start = new Date()
  if (period.value === 'month') start.setDate(1)
  else if (period.value === 'previous') {
    start.setDate(1)
    start.setMonth(start.getMonth() - 1)
    end.setDate(0)
  } else start.setDate(start.getDate() - Number(period.value) + 1)
  filters.from = date(start)
  filters.to = date(end)
}
async function load() {
  loading.value = true
  error.value = ''
  report.value = null
  try {
    report.value = (
      await request(`/admin/site-analytics/report?${query(filters)}`)
    ).data
  } catch (e) {
    error.value = e.message
  } finally {
    loading.value = false
  }
}
async function exportCsv() {
  try {
    await downloadSiteAnalytics(query(filters))
  } catch (e) {
    error.value = e.message
  }
}
async function loadHistory() {
  historyLoading.value = true
  try {
    history.value = (
      await request(
        `/admin/site-analytics/history?${query({ from: historyFrom.value, to: historyTo.value })}`
      )
    ).data
  } catch (e) {
    error.value = e.message
  } finally {
    historyLoading.value = false
  }
}
onMounted(() => {
  selectPeriod()
  load()
})
</script>

<style scoped>
.site-analytics {
  color: #1f215c;
}
.site-analytics :deep(.q-table__title) {
  white-space: normal;
  overflow-wrap: anywhere;
}
.metric {
  color: #283593;
}
.chart {
  display: flex;
  overflow-x: auto;
  gap: 8px;
  align-items: flex-end;
  min-height: 170px;
}
.chart-day {
  background: transparent;
  border: 0;
  color: #1f215c;
  min-width: 42px;
  padding: 4px;
}
.chart-day:focus-visible {
  outline: 2px solid #283593;
}
.bars {
  height: 134px;
  display: flex;
  align-items: flex-end;
  justify-content: center;
  gap: 3px;
}
.bars span {
  display: block;
  width: 12px;
}
.visitors {
  background: #1f215c;
}
.sessions {
  background: #4d56a5;
}
</style>
