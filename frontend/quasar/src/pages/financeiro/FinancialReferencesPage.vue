<template>
  <AreaPage
    area="Área Financeira"
    title="Cadastros financeiros"
    description="Categorias, centros de custo e formas de pagamento."
  >
    <q-tabs v-model="tab" align="left" class="text-primary q-mb-md">
      <q-tab name="categories" label="Categorias" />
      <q-tab name="costs" label="Centros de custo" />
      <q-tab name="methods" label="Formas de pagamento" />
    </q-tabs>
    <ListPage
      :area="'Área Financeira'"
      :title="current.title"
      :loader="current.loader"
      :columns="columns"
      :fields="fields"
      :create-action="current.create"
      :default-values="{ status: 'active' }"
    />
  </AreaPage>
</template>

<script setup>
import { computed, ref } from 'vue'
import AreaPage from '@/components/AreaPage.vue'
import ListPage from '@/components/ListPage.vue'
import {
  createCostCenter,
  createFinancialCategory,
  createPaymentMethod,
  listCostCenters,
  listFinancialCategories,
  listPaymentMethods
} from '@/services/api.js'

const tab = ref('categories')
const columns = [
  { name: 'name', label: 'Nome', field: 'name', align: 'left' },
  {
    name: 'description',
    label: 'Descrição',
    field: 'description',
    align: 'left'
  },
  { name: 'status', label: 'Status', field: 'status', align: 'left' }
]
const fields = [
  { name: 'name', label: 'Nome' },
  {
    name: 'description',
    label: 'Descrição',
    type: 'textarea',
    fullWidth: true
  },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Ativo', value: 'active' },
      { label: 'Inativo', value: 'inactive' }
    ]
  }
]
const current = computed(
  () =>
    ({
      categories: {
        title: 'Categorias financeiras',
        loader: listFinancialCategories,
        create: createFinancialCategory
      },
      costs: {
        title: 'Centros de custo',
        loader: listCostCenters,
        create: createCostCenter
      },
      methods: {
        title: 'Formas de pagamento',
        loader: listPaymentMethods,
        create: createPaymentMethod
      }
    })[tab.value]
)
</script>
