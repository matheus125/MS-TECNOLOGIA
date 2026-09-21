<template>
  <ListPage
    area="Área Administrativa"
    title="Leads"
    :loader="listLeads"
    :columns="columns"
    :fields="fields"
    :create-action="createLead"
    :update-action="updateLead"
    :default-values="{ source: 'manual', status: 'new' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { createLead, listLeads, updateLead } from '@/services/api.js'

const columns = [
  { name: 'name', label: 'Nome', field: 'name' },
  { name: 'email', label: 'E-mail', field: 'email' },
  { name: 'phone', label: 'Telefone', field: 'phone' },
  { name: 'company_name', label: 'Empresa', field: 'company_name' },
  { name: 'source', label: 'Origem', field: 'source' },
  { name: 'status', label: 'Status', field: 'status' }
]

const fields = [
  { name: 'name', label: 'Nome', required: true },
  { name: 'email', label: 'E-mail', type: 'email', required: true },
  { name: 'phone', label: 'Telefone' },
  { name: 'company_name', label: 'Empresa' },
  { name: 'document', label: 'CPF/CNPJ' },
  { name: 'source', label: 'Origem' },
  { name: 'interest', label: 'Interesse' },
  {
    name: 'assigned_to',
    label: 'ID responsável',
    type: 'number',
    omitWhenEmpty: true
  },
  { name: 'message', label: 'Mensagem', type: 'textarea', fullWidth: true },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Novo', value: 'new' },
      { label: 'Contactado', value: 'contacted' },
      { label: 'Qualificado', value: 'qualified' },
      { label: 'Proposta enviada', value: 'proposal_sent' },
      { label: 'Convertido', value: 'converted' },
      { label: 'Perdido', value: 'lost' }
    ]
  }
]
</script>
