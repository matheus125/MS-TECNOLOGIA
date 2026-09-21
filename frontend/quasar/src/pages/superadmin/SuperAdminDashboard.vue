<template>
  <AreaPage
    area="Super Admin"
    title="Dashboard SaaS"
    description="Visão inicial de empresas, planos, assinaturas e operação global."
  >
    <div class="row q-col-gutter-md">
      <div class="col-12 col-md-3">
        <DashboardCard label="Empresas" value="-" icon="domain" />
      </div>
      <div class="col-12 col-md-3">
        <DashboardCard label="Receita SaaS" value="-" icon="payments" />
      </div>
      <div class="col-12 col-md-3">
        <DashboardCard
          label="Pagamentos pendentes"
          value="-"
          icon="pending_actions"
        />
      </div>
      <div class="col-12 col-md-3">
        <DashboardCard label="Saúde" value="Monitorar" icon="monitor_heart" />
      </div>
    </div>
  </AreaPage>
</template>

<script setup>
import AreaPage from '@/components/AreaPage.vue'
import DashboardCard from '@/components/quasar/DashboardCard.vue'
</script>
