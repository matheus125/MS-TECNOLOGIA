<template>
  <AreaPage
    area="Compliance"
    title="Dashboard de Compliance"
    description="Privacidade, consentimentos, auditoria, segurança e políticas internas."
  >
    <div class="row q-col-gutter-md">
      <div class="col-12 col-md-3">
        <DashboardCard label="LGPD" value="Solicitações" icon="privacy_tip" />
      </div>
      <div class="col-12 col-md-3">
        <DashboardCard label="Auditoria" value="Logs" icon="manage_search" />
      </div>
      <div class="col-12 col-md-3">
        <DashboardCard label="Segurança" value="Eventos" icon="security" />
      </div>
      <div class="col-12 col-md-3">
        <DashboardCard label="Riscos" value="Preparar" icon="report" />
      </div>
    </div>
  </AreaPage>
</template>

<script setup>
import AreaPage from '@/components/AreaPage.vue'
import DashboardCard from '@/components/quasar/DashboardCard.vue'
</script>
