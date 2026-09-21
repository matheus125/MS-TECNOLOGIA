<template>
  <ListPage
    area="Base de Conhecimento"
    title="Artigos"
    description="Artigos públicos, de clientes e internos."
    :loader="listKnowledgeArticles"
    :columns="columns"
    :fields="fields"
    :create-action="createKnowledgeArticle"
    :update-action="updateKnowledgeArticle"
    :default-values="{ visibility: 'internal', status: 'draft' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createKnowledgeArticle,
  listKnowledgeArticles,
  updateKnowledgeArticle
} from '@/services/api.js'

const columns = [
  { name: 'title', label: 'Título', field: 'title', align: 'left' },
  { name: 'category', label: 'Categoria', field: 'category', align: 'left' },
  {
    name: 'visibility',
    label: 'Visibilidade',
    field: 'visibility',
    align: 'left'
  },
  { name: 'status', label: 'Status', field: 'status', align: 'left' }
]

const fields = [
  { name: 'title', label: 'Título', fullWidth: true },
  { name: 'category', label: 'Categoria' },
  { name: 'content', label: 'Conteúdo', type: 'textarea', fullWidth: true },
  {
    name: 'visibility',
    label: 'Visibilidade',
    type: 'select',
    options: [
      { label: 'Público', value: 'public' },
      { label: 'Cliente', value: 'client' },
      { label: 'Interno', value: 'internal' }
    ]
  },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Rascunho', value: 'draft' },
      { label: 'Publicado', value: 'published' },
      { label: 'Arquivado', value: 'archived' }
    ]
  }
]
</script>
