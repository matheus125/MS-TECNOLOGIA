<template>
  <ListPage
    area="Super Admin"
    title="Configurações Globais"
    description="Parâmetros globais de SaaS, billing, segurança e branding."
    :loader="listGlobalSettings"
    :columns="columns"
    :fields="fields"
    :create-action="saveGlobalSetting"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listGlobalSettings, saveGlobalSetting } from '@/services/api.js'

const columns = [
  { name: 'key', label: 'Chave', field: 'key' },
  { name: 'value', label: 'Valor', field: 'value' },
  { name: 'type', label: 'Tipo', field: 'type' },
  { name: 'group', label: 'Grupo', field: 'group' },
  { name: 'description', label: 'Descrição', field: 'description' }
]

const fields = [
  { name: 'key', label: 'Chave', required: true },
  { name: 'value', label: 'Valor' },
  { name: 'type', label: 'Tipo', required: true },
  { name: 'group', label: 'Grupo' },
  { name: 'description', label: 'Descrição', fullWidth: true }
]
</script>
