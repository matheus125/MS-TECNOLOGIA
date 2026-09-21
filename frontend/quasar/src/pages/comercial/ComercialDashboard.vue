<template>
  <AreaPage
    area="Área Comercial"
    title="Dashboard Comercial"
    description="Visão inicial para leads, pipeline, propostas e orçamentos."
  >
    <div class="row q-col-gutter-md">
      <div class="col-12 col-md-3">
        <DashboardCard label="Leads" value="Pipeline" icon="person_add" />
      </div>
      <div class="col-12 col-md-3">
        <DashboardCard
          label="Propostas"
          value="Acompanhar"
          icon="request_quote"
        />
      </div>
      <div class="col-12 col-md-3">
        <DashboardCard label="Orçamentos" value="Enviar" icon="summarize" />
      </div>
      <div class="col-12 col-md-3">
        <DashboardCard
          label="Conversão"
          value="Em evolução"
          icon="trending_up"
        />
      </div>
    </div>
  </AreaPage>
</template>

<script setup>
import AreaPage from '@/components/AreaPage.vue'
import DashboardCard from '@/components/quasar/DashboardCard.vue'
</script>
