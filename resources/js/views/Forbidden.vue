<template>
  <v-container class="fill-height d-flex align-center justify-center">
    <v-card class="rounded-xl text-center pa-10" max-width="480" elevation="4">
      <v-icon size="80" color="error" class="mb-4">mdi-shield-alert</v-icon>
      <h1 class="text-h4 font-weight-bold text-error mb-3">Acceso Denegado</h1>
      <p class="text-medium-emphasis text-body-1 mb-6">
        No tienes permisos para acceder a esta sección.<br />
        Contacta al administrador si crees que esto es un error.
      </p>
      <v-btn color="primary" variant="elevated" prepend-icon="mdi-arrow-left" @click="$router.push({ name: 'DashboardHome' })">
        Volver al Inicio
      </v-btn>
    </v-card>
  </v-container>
</template>

<script setup>
// No logic needed — purely informational page
</script>
