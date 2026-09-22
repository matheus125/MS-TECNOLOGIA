<template>
  <div class="sidebar-menu" :class="{ 'sidebar-menu--mini': mini }">
    <header class="sidebar-brand">
      <img :src="logo" alt="MS Soluções em Tecnologia" />
      <q-btn
        flat
        round
        dense
        :icon="mini ? 'chevron_right' : 'chevron_left'"
        class="sidebar-collapse"
        :aria-label="mini ? 'Expandir menu' : 'Recolher menu'"
        @click="$emit('toggle-mini')"
      >
        <q-tooltip v-if="mini">Expandir menu</q-tooltip>
      </q-btn>
    </header>

    <div class="sidebar-navigation">
      <q-banner v-if="unauthorized" class="bg-red-1 text-red-9 q-ma-sm" rounded>
        Acesso não autorizado.
      </q-banner>

      <section
        v-for="group in groupedItems"
        :key="group.key"
        class="sidebar-section"
      >
        <q-item-label v-if="!mini" header class="sidebar-section-label">
          {{ group.label }}
        </q-item-label>

        <q-item
          v-for="item in group.items"
          :key="item.to"
          clickable
          v-ripple
          :to="item.to"
          exact
          class="sidebar-item"
        >
          <q-item-section avatar>
            <q-icon :name="item.icon" size="21px" />
          </q-item-section>
          <q-item-section v-show="!mini">
            <q-item-label>{{ item.label }}</q-item-label>
          </q-item-section>
          <q-tooltip v-if="mini">{{ item.label }}</q-tooltip>
        </q-item>
      </section>
    </div>

    <footer v-if="!mini" class="sidebar-footer">
      <span>{{ areaLabel }}</span>
    </footer>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import logo from '@/assets/branding/ms-logo.png'

const props = defineProps({
  areaLabel: { type: String, default: 'Sistema Interno' },
  items: { type: Array, default: () => [] },
  mini: { type: Boolean, default: false },
  unauthorized: { type: Boolean, default: false }
})

defineEmits(['toggle-mini'])

const categories = [
  { key: 'principal', label: 'Principal' },
  { key: 'comercial', label: 'Comercial' },
  { key: 'operacoes', label: 'Operações' },
  { key: 'financeiro', label: 'Financeiro' },
  { key: 'comunicacao', label: 'Comunicação' },
  { key: 'gestao', label: 'Gestão' },
  { key: 'sistema', label: 'Sistema' },
  { key: 'outros', label: 'Navegação' }
]

const categoryLabels = {
  principal: ['Dashboard', 'Meu Perfil'],
  comercial: [
    'Clientes',
    'Leads',
    'Pipeline',
    'Orçamentos',
    'Propostas',
    'Contratos'
  ],
  operacoes: [
    'Projetos',
    'Serviços',
    'Agenda',
    'Chamados',
    'Suporte',
    'Fila',
    'Ordens de Serviço',
    'Equipamentos',
    'Estoque',
    'Movimentações',
    'Avaliações'
  ],
  financeiro: [
    'Financeiro',
    'Faturas',
    'Pagamentos',
    'Pagamentos SaaS',
    'Fluxo de Caixa',
    'Despesas',
    'Comissões',
    'Metas'
  ],
  comunicacao: [
    'Documentos',
    'Modelos',
    'Emails',
    'Lembretes',
    'Mensagens',
    'WhatsApp',
    'Comunicados',
    'Suporte Público'
  ],
  gestao: [
    'Inteligência do Site',
    'Funcionários',
    'Candidaturas',
    'RH',
    'Empresas',
    'Planos',
    'Assinaturas'
  ],
  sistema: [
    'Automações',
    'Produtividade',
    'BI',
    'Auditoria',
    'Segurança',
    'Logs globais',
    'Configurações',
    'Cadastros'
  ]
}

function categoryFor(item) {
  return (
    Object.entries(categoryLabels).find(([, labels]) =>
      labels.includes(item.label)
    )?.[0] || 'outros'
  )
}

const groupedItems = computed(() => {
  const grouped = new Map(categories.map(category => [category.key, []]))

  for (const item of props.items) {
    grouped.get(categoryFor(item)).push(item)
  }

  return categories
    .map(category => ({ ...category, items: grouped.get(category.key) }))
    .filter(group => group.items.length)
})
</script>

<style scoped>
.sidebar-menu {
  display: flex;
  flex-direction: column;
  min-height: 100%;
  background: var(--ms-sidebar-bg);
}

.sidebar-brand {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 96px;
  padding: 10px 34px 10px 16px;
  /* Apenas o cabeçalho preserva o fundo claro original da marca. */
  background: var(--ms-surface);
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}

.sidebar-brand img {
  display: block;
  width: min(100%, 174px);
  max-height: 74px;
  height: auto;
  object-fit: contain;
  background: var(--ms-surface);
  border-radius: 6px;
  padding: 4px 8px;
}

.sidebar-collapse {
  position: absolute;
  top: 12px;
  right: 8px;
  color: var(--ms-sidebar-text-secondary);
}

.sidebar-collapse:hover {
  color: var(--ms-sidebar-text);
  background: var(--ms-sidebar-hover);
}

.sidebar-navigation {
  flex: 1;
  overflow-y: auto;
  padding: 8px 0 16px;
  scrollbar-width: thin;
  scrollbar-color: rgba(255, 255, 255, 0.18) transparent;
}

.sidebar-navigation::-webkit-scrollbar {
  width: 6px;
}

.sidebar-navigation::-webkit-scrollbar-track {
  background: transparent;
}

.sidebar-navigation::-webkit-scrollbar-thumb {
  background: rgba(255, 255, 255, 0.18);
  border-radius: 6px;
}

.sidebar-navigation::-webkit-scrollbar-thumb:hover {
  background: rgba(255, 255, 255, 0.3);
}

.sidebar-section {
  margin-bottom: 8px;
}

.sidebar-section-label {
  padding: 14px 20px 6px;
  color: rgba(255, 255, 255, 0.45) !important;
  font-size: 10px;
  font-weight: 600;
  letter-spacing: 0.06em;
  line-height: 1.2;
  text-transform: uppercase;
}

.sidebar-item {
  min-height: 44px;
  margin: 2px 10px;
  padding: 0 12px;
  border-radius: 8px;
  transition:
    background-color 180ms ease,
    color 180ms ease;
}

.sidebar-item :deep(.q-item__section--avatar) {
  min-width: 34px;
}

.sidebar-footer {
  min-height: 42px;
  padding: 10px 18px;
  border-top: 1px solid rgba(255, 255, 255, 0.08);
  color: var(--ms-sidebar-text-secondary);
  font-size: 11px;
}

.sidebar-menu--mini .sidebar-brand {
  min-height: 78px;
  padding: 12px 8px;
}

.sidebar-menu--mini .sidebar-brand img {
  width: 50px;
  max-height: 42px;
  padding: 2px 4px;
}

.sidebar-menu--mini .sidebar-collapse {
  top: 4px;
  right: 4px;
}

.sidebar-menu--mini .sidebar-item {
  justify-content: center;
  margin-right: 8px;
  margin-left: 8px;
  padding: 0;
}

.sidebar-menu--mini .sidebar-item :deep(.q-item__section--avatar) {
  min-width: 0;
}
</style>
