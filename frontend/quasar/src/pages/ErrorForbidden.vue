<template>
  <q-page class="flex flex-center q-pa-xl">
    <div class="text-center">
      <q-icon name="lock" color="negative" size="64px" />
      <h1 class="text-h4 q-mt-md q-mb-sm">Acesso não autorizado</h1>
      <p class="text-body1 text-grey-7">
        Seu perfil não tem permissão para abrir esta área.
      </p>
      <q-btn
        color="primary"
        icon="arrow_back"
        label="Voltar"
        @click="$router.back()"
      />
    </div>
  </q-page>
</template>
