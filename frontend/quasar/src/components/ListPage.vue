<template>
  <AreaPage :area="area" :title="title" :description="description">
    <ErrorState v-if="errorMessage" :message="errorMessage" class="q-mb-md" />
    <BaseDataTable
      :rows="rows"
      :columns="columns"
      :loading="loading"
      :title="title"
      :create-label="`Novo ${entityLabel}`"
      :can-create="Boolean(createAction)"
      :can-view="true"
      :can-edit="Boolean(updateAction)"
      :can-remove="Boolean(removeAction)"
      @create="openCreate"
      @view="openView"
      @edit="openEdit"
      @remove="removeRow"
    />

    <BaseDialog v-model="formDialog" :title="dialogTitle" width="760px">
      <q-form class="q-gutter-md" @submit="saveRow">
        <div class="row q-col-gutter-md">
          <div
            v-for="field in editableFields"
            :key="field.name"
            class="col-12"
            :class="field.fullWidth ? 'col-md-12' : 'col-md-6'"
          >
            <q-select
              v-if="['select', 'lookup'].includes(field.type)"
              v-model="form[field.name]"
              outlined
              emit-value
              map-options
              :label="field.label"
              :options="
                field.type === 'lookup'
                  ? lookupOptions[field.lookup] || []
                  : field.options || []
              "
              :loading="field.type === 'lookup' && lookupLoading[field.lookup]"
              :use-input="field.type === 'lookup'"
              :input-debounce="field.type === 'lookup' ? 250 : 0"
              :fill-input="field.type === 'lookup'"
              @filter="
                field.type === 'lookup'
                  ? (value, update, abort) =>
                      filterLookup(field.lookup, value, update, abort)
                  : undefined
              "
              clearable
              :rules="rulesFor(field)"
            />
            <q-input
              v-else
              v-model="form[field.name]"
              outlined
              :type="inputType(field)"
              :label="field.label"
              :mask="field.mask"
              :prefix="field.prefix"
              :autogrow="field.type === 'textarea'"
              :rules="rulesFor(field)"
            />
          </div>
        </div>

        <q-banner v-if="formError" rounded class="bg-red-1 text-red-9">
          {{ formError }}
        </q-banner>

        <div class="row justify-end q-gutter-sm">
          <q-btn flat label="Cancelar" @click="formDialog = false" />
          <q-btn
            unelevated
            color="primary"
            label="Salvar"
            type="submit"
            :loading="saving"
          />
        </div>
      </q-form>
    </BaseDialog>

    <BaseDialog
      v-model="viewDialog"
      :title="`Detalhes de ${entityLabel}`"
      width="760px"
    >
      <q-list bordered separator>
        <q-item v-for="column in columns" :key="column.name">
          <q-item-section>
            <q-item-label caption>{{ column.label }}</q-item-label>
            <q-item-label>{{
              resolveField(selectedRow, column.field) || '-'
            }}</q-item-label>
          </q-item-section>
        </q-item>
      </q-list>
    </BaseDialog>
  </AreaPage>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import AreaPage from './AreaPage.vue'
import BaseDialog from '@/components/prime/BaseDialog.vue'
import BaseDataTable from '@/components/prime/BaseDataTable.vue'
import ErrorState from '@/components/shared/ErrorState.vue'

const props = defineProps({
  area: { type: String, required: true },
  title: { type: String, required: true },
  description: { type: String, default: 'Listagem inicial integrada à API.' },
  loader: { type: Function, required: true },
  columns: { type: Array, default: () => [] },
  fields: { type: Array, default: () => [] },
  createAction: { type: Function, default: null },
  updateAction: { type: Function, default: null },
  removeAction: { type: Function, default: null },
  defaultValues: { type: Object, default: () => ({}) },
  lookupLoaders: { type: Object, default: () => ({}) },
  entityLabel: { type: String, default: '' }
})

const rows = ref([])
const loading = ref(false)
const errorMessage = ref('')
const formDialog = ref(false)
const viewDialog = ref(false)
const saving = ref(false)
const formError = ref('')
const mode = ref('create')
const selectedRow = ref(null)
const form = reactive({})
const lookupOptions = reactive({})
const lookupLoading = reactive({})
const lookupQueries = reactive({})

const editableFields = computed(() =>
  props.fields.length
    ? props.fields
    : props.columns
        .filter(
          column => !['id', 'created_at', 'updated_at'].includes(column.name)
        )
        .map(column => ({
          name: column.field || column.name,
          label: column.label,
          type: column.name === 'status' ? 'select' : 'text',
          options:
            column.name === 'status'
              ? [
                  { label: 'Ativo', value: 'active' },
                  { label: 'Inativo', value: 'inactive' },
                  { label: 'Bloqueado', value: 'blocked' }
                ]
              : []
        }))
)

const dialogTitle = computed(() =>
  mode.value === 'create'
    ? `Novo ${entityLabel.value}`
    : `Editar ${entityLabel.value}`
)

const entityLabel = computed(
  () => props.entityLabel || singularize(props.title)
)

onMounted(loadRows)

async function loadRows() {
  loading.value = true
  errorMessage.value = ''
  try {
    const response = await props.loader()
    rows.value = response.data?.data || response.data || []
  } catch (error) {
    rows.value = []
    errorMessage.value =
      error.message || 'Não foi possível carregar esta listagem.'
  } finally {
    loading.value = false
  }
}

function resetForm(row = {}) {
  Object.keys(form).forEach(key => delete form[key])
  editableFields.value.forEach(field => {
    const value = row[field.name] ?? props.defaultValues[field.name] ?? ''
    form[field.name] = field.type === 'date' ? formatDateForInput(value) : value
  })
}

function openCreate() {
  if (!props.createAction) return
  mode.value = 'create'
  selectedRow.value = null
  formError.value = ''
  loadLookups()
  resetForm()
  formDialog.value = true
}

function openEdit(row) {
  if (!props.updateAction) return
  mode.value = 'edit'
  selectedRow.value = row
  formError.value = ''
  loadLookups()
  resetForm(row)
  formDialog.value = true
}

async function loadLookups() {
  const keys = editableFields.value
    .filter(
      field => field.type === 'lookup' && props.lookupLoaders[field.lookup]
    )
    .map(field => field.lookup)
    .filter((key, index, all) => all.indexOf(key) === index)

  await Promise.all(
    keys.map(async key => {
      if (lookupOptions[key]) return
      await fetchLookup(key, '')
    })
  )
}

async function fetchLookup(key, query) {
  const loader = props.lookupLoaders[key]
  if (!loader) return

  lookupLoading[key] = true
  lookupQueries[key] = query
  try {
    const response = await loader({ per_page: 25, q: query })
    const items = response.data?.data || response.data || []
    lookupOptions[key] = Array.isArray(items)
      ? items.map(item => ({
          label:
            item.name ||
            item.trade_name ||
            item.company_name ||
            item.email ||
            `Registro #${item.id}`,
          value: item.id
        }))
      : []
  } finally {
    lookupLoading[key] = false
  }
}

function filterLookup(key, value, update, abort) {
  const query = String(value || '').trim()
  if (lookupQueries[key] === query && lookupOptions[key]) {
    update(() => {})
    return
  }

  fetchLookup(key, query)
    .then(() => update(() => {}))
    .catch(() => abort())
}

function openView(row) {
  selectedRow.value = row
  viewDialog.value = true
}

async function saveRow() {
  saving.value = true
  formError.value = ''

  try {
    if (mode.value === 'create') {
      await props.createAction(cleanPayload(form))
    } else {
      await props.updateAction(selectedRow.value.id, cleanPayload(form))
    }

    formDialog.value = false
    await loadRows()
  } catch (error) {
    formError.value = error.message || 'Não foi possível salvar o registro.'
  } finally {
    saving.value = false
  }
}

async function removeRow(row) {
  if (!props.removeAction) return

  const confirmed = window.confirm(
    `Confirma a inativação deste ${entityLabel.value}?`
  )
  if (!confirmed) return

  loading.value = true
  try {
    await props.removeAction(row.id)
    await loadRows()
  } catch (error) {
    errorMessage.value =
      error.message || 'Não foi possível inativar este registro.'
  } finally {
    loading.value = false
  }
}

function cleanPayload(payload) {
  const fieldsByName = Object.fromEntries(
    editableFields.value.map(field => [field.name, field])
  )

  return Object.fromEntries(
    Object.entries(payload)
      .filter(
        ([key, value]) => !(fieldsByName[key]?.omitWhenEmpty && value === '')
      )
      .map(([key, value]) => [key, value === '' ? null : value])
  )
}

function resolveField(row, field) {
  if (!row || !field) return ''

  return String(field)
    .split('.')
    .reduce((value, key) => value?.[key], row)
}

function inputType(field) {
  const types = {
    email: 'email',
    number: 'number',
    money: 'number',
    date: 'date',
    password: 'password'
  }

  return types[field.type] || 'text'
}

function formatDateForInput(value) {
  if (!value) return ''

  const text = String(value)
  if (/^\d{4}-\d{2}-\d{2}$/.test(text)) return text

  return text.slice(0, 10)
}

function singularize(value) {
  const normalized = String(value || '').trim()
  const known = {
    Usuários: 'usuário',
    Clientes: 'cliente',
    Leads: 'lead',
    Orçamentos: 'orçamento',
    Propostas: 'proposta',
    Contratos: 'contrato',
    Projetos: 'projeto',
    Equipamentos: 'equipamento',
    Chamados: 'chamado',
    Notificações: 'notificação',
    Permissões: 'permissão',
    Anúncios: 'anúncio',
    Agendamentos: 'agendamento',
    Funcionários: 'funcionário',
    Documentos: 'documento',
    Faturas: 'fatura',
    Pagamentos: 'pagamento',
    Tarefas: 'tarefa',
    Benefícios: 'benefício',
    Assinaturas: 'assinatura',
    'Ordens de Serviço': 'ordem de serviço',
    'Inteligência do Site': 'insight do site'
  }

  if (known[normalized]) return known[normalized]
  if (/ões$/i.test(normalized))
    return normalized.replace(/ões$/i, 'ão').toLowerCase()
  if (/s$/i.test(normalized)) return normalized.slice(0, -1).toLowerCase()
  return normalized.toLowerCase()
}

function rulesFor(field) {
  return field.required ? [value => Boolean(value) || 'Campo obrigatório.'] : []
}
</script>
