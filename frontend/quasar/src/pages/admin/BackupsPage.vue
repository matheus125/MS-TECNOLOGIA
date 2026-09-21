<template>
  <ListPage
    area="Área Administrativa"
    title="Backups"
    description="Execução manual e histórico dos backups do sistema."
    :loader="listBackups"
    :columns="columns"
    :fields="fields"
    :create-action="runBackup"
    :default-values="{ type: 'database' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listBackups, runBackup } from '@/services/api.js'

const columns = [
  { name: 'id', label: '#', field: 'id', align: 'left' },
  { name: 'type', label: 'Tipo', field: 'type', align: 'left' },
  { name: 'status', label: 'Status', field: 'status', align: 'left' },
  { name: 'file_path', label: 'Arquivo', field: 'file_path', align: 'left' },
  { name: 'file_size', label: 'Tamanho', field: 'file_size', align: 'left' },
  { name: 'started_at', label: 'Início', field: 'started_at', align: 'left' },
  { name: 'finished_at', label: 'Fim', field: 'finished_at', align: 'left' }
]

const fields = [
  {
    name: 'type',
    label: 'Tipo',
    type: 'select',
    options: [
      { label: 'Banco de dados', value: 'database' },
      { label: 'Arquivos', value: 'files' },
      { label: 'Completo', value: 'full' }
    ]
  }
]
</script>
