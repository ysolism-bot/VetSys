<template>
  <v-app>
    <v-app-bar flat color="transparent" class="px-md-10 px-4 mt-2">
      <v-toolbar-title class="font-weight-bold text-h5 text-primary">
        <v-icon color="primary" class="mr-2">mdi-paw</v-icon>
        VetSys
      </v-toolbar-title>
      <v-spacer></v-spacer>
      <v-btn
        variant="outlined"
        color="primary"
        class="rounded-pill font-weight-bold px-6"
        to="/login"
      >
        Iniciar Sesión
      </v-btn>
    </v-app-bar>

    <v-main class="hero-section">
      <v-container class="fill-height">
        <v-row align="center" justify="center">
          <v-col cols="12" md="6" class="text-center text-md-left">
            <h1 class="text-h2 font-weight-black mb-4 text-grey-darken-4">
              Cuidado experto para tus <span class="text-primary">mascotas</span>
            </h1>
            <p class="text-h6 font-weight-regular text-medium-emphasis mb-8">
              La plataforma integral para gestionar clientes, pacientes y sus historiales clínicos de manera rápida, segura y moderna.
            </p>
            <v-btn
              color="primary"
              size="x-large"
              class="rounded-pill font-weight-bold px-8 shadow-btn"
              elevation="4"
              to="/login"
            >
              Comenzar ahora
              <v-icon right class="ml-2">mdi-arrow-right</v-icon>
            </v-btn>
          </v-col>
          <v-col cols="12" md="6" class="d-none d-md-flex justify-center align-center">
            <v-img
              src="https://images.unsplash.com/photo-1541882650059-eecffab40679?auto=format&fit=crop&q=80&w=600"
              max-width="500"
              class="rounded-xl shadow-img"
              cover
              alt="Veterinary"
            ></v-img>
          </v-col>
        </v-row>
      </v-container>
    </v-main>
  </v-app>
</template>

<script setup>
</script>

<style scoped>
.hero-section {
  background: linear-gradient(135deg, #f8fbfd 0%, #e6f0fa 100%);
  min-height: 100vh;
}

.shadow-btn {
  box-shadow: 0 8px 20px rgba(25, 118, 210, 0.3) !important;
  transition: transform 0.2s, box-shadow 0.2s;
}

.shadow-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 24px rgba(25, 118, 210, 0.4) !important;
}

.shadow-img {
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
  border: 4px solid white;
}
</style>
