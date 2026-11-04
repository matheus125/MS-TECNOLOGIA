<template>
  <div class="prime-table-shell">
    <div class="prime-table-toolbar">
      <span class="text-subtitle2">{{ title }}</span>

      <div class="row items-center q-gutter-sm no-wrap">
        <q-input
          v-model="filters.global.value"
          outlined
          dense
          clearable
          debounce="250"
          placeholder="Buscar"
          class="prime-table-search"
        >
          <template #prepend>
            <q-icon name="search" />
          </template>
        </q-input>

        <q-btn
          v-if="canCreate"
          unelevated
          color="primary"
          icon="add"
          :label="createLabel"
          @click="$emit('create')"
        />
      </div>
    </div>

    <PDataTable
      v-model:filters="filters"
      v-model:selection="selection"
      :value="rows"
      :loading="loading"
      data-key="id"
      paginator
      :rows="10"
      :rows-per-page-options="[10, 20, 50]"
      sort-mode="multiple"
      filter-display="menu"
      removable-sort
      striped-rows
      scrollable
      table-style="min-width: 720px"
      :global-filter-fields="globalFilterFields"
      class="ms-prime-table"
    >
      <PColumn selection-mode="multiple" header-style="width: 3rem" />

      <PColumn
        v-for="column in normalizedColumns"
        :key="column.name"
        :field="column.field"
        :header="column.label"
        sortable
        :show-filter-match-modes="false"
      >
        <template #body="{ data }">
          <BaseBadge
            v-if="column.name === 'status'"
            :status="String(resolveField(data, column.field) || '')"
          />
          <span v-else>{{ resolveField(data, column.field) }}</span>
        </template>
        <template #filter="{ filterModel }">
          <input
            v-model="filterModel.value"
            class="p-column-filter"
            placeholder="Filtrar"
          />
        </template>
      </PColumn>

      <PColumn
        v-if="hasActions"
        header="Ações"
        frozen
        align-frozen="right"
        header-style="width: 132px"
      >
        <template #body="{ data }">
          <div class="row items-center no-wrap q-gutter-xs">
            <q-btn
              v-if="canView"
              flat
              round
              dense
              icon="visibility"
              color="primary"
              @click="$emit('view', data)"
            >
              <q-tooltip>Visualizar</q-tooltip>
            </q-btn>
            <q-btn
              v-if="canEdit"
              flat
              round
              dense
              icon="edit"
              color="primary"
              @click="$emit('edit', data)"
            >
              <q-tooltip>Editar</q-tooltip>
            </q-btn>
            <q-btn
              v-if="canRemove"
              flat
              round
              dense
              icon="block"
              color="negative"
              @click="$emit('remove', data)"
            >
              <q-tooltip>Inativar</q-tooltip>
            </q-btn>
          </div>
        </template>
      </PColumn>

      <template #empty>
        <div class="q-pa-md text-grey-7">Nenhum registro encontrado.</div>
      </template>
    </PDataTable>

    <div class="prime-table-footer">
      <span>{{ selection.length }} selecionado(s)</span>
      <q-btn outline disable icon="download" label="Exportar" />
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { FilterMatchMode } from '@primevue/core/api'
import BaseBadge from './BaseBadge.vue'

const props = defineProps({
  rows: { type: Array, default: () => [] },
  columns: { type: Array, default: () => [] },
  loading: { type: Boolean, default: false },
  title: { type: String, default: 'Registros' },
  canCreate: { type: Boolean, default: false },
  canView: { type: Boolean, default: false },
  canEdit: { type: Boolean, default: false },
  canRemove: { type: Boolean, default: false },
  createLabel: { type: String, default: 'Novo registro' }
})

defineEmits(['create', 'view', 'edit', 'remove'])

const selection = ref([])
const filters = ref({
  global: { value: null, matchMode: FilterMatchMode.CONTAINS }
})

const normalizedColumns = computed(() =>
  props.columns.map(column => ({
    ...column,
    field: typeof column.field === 'string' ? column.field : column.name
  }))
)

const globalFilterFields = computed(() =>
  normalizedColumns.value.map(column => column.field)
)

const hasActions = computed(
  () => props.canView || props.canEdit || props.canRemove
)

function resolveField(row, field) {
  if (!field) {
    return ''
  }

  return String(field)
    .split('.')
    .reduce((value, key) => value?.[key], row)
}
</script>
