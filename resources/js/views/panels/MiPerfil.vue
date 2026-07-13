<template>
  <div>
    <h1 class="text-h4 font-weight-bold text-primary mb-6">
      <v-icon class="mr-2" size="32">mdi-account-circle</v-icon>
      Mi Perfil
    </h1>

    <v-row>
      <!-- Profile card -->
      <v-col cols="12" md="4">
        <v-card class="rounded-xl pa-6 text-center" elevation="2">
          <v-avatar
            size="100"
            color="primary"
            class="mb-4"
          >
            <span class="text-h4 text-white font-weight-bold">{{ initials }}</span>
          </v-avatar>
          <h2 class="text-h6 font-weight-bold">{{ user?.name }}</h2>
          <p class="text-medium-emphasis text-body-2 mb-3">{{ user?.email }}</p>
          <v-chip color="info" label size="small" class="text-uppercase font-weight-bold mb-4">
            <v-icon start size="14">mdi-account</v-icon>
            Cliente
          </v-chip>
          <v-divider class="mb-4" />
          <v-btn block color="primary" variant="tonal" prepend-icon="mdi-pencil">
            Editar Perfil
          </v-btn>
        </v-card>
      </v-col>

      <!-- Details & Pets -->
      <v-col cols="12" md="8">
        <v-card class="rounded-xl pa-4 mb-4" elevation="2">
          <v-card-title class="text-h6 font-weight-bold pa-2 pb-4">Información Personal</v-card-title>
          <v-row>
            <v-col cols="12" sm="6">
              <v-text-field label="Nombre completo" :model-value="user?.name" variant="outlined" density="compact" readonly />
            </v-col>
            <v-col cols="12" sm="6">
              <v-text-field label="Correo electrónico" :model-value="user?.email" variant="outlined" density="compact" readonly />
            </v-col>
            <v-col cols="12" sm="6">
              <v-text-field label="Teléfono" model-value="—" variant="outlined" density="compact" readonly />
            </v-col>
            <v-col cols="12" sm="6">
              <v-text-field label="Dirección" model-value="—" variant="outlined" density="compact" readonly />
            </v-col>
          </v-row>
        </v-card>

        <!-- Client's pets -->
        <v-card class="rounded-xl pa-4" elevation="2">
          <v-card-title class="text-h6 font-weight-bold pa-2 pb-4">Mis Mascotas</v-card-title>
          <v-row>
            <v-col cols="12" sm="6" v-for="pet in myPets" :key="pet.name">
              <v-card class="rounded-lg pa-3" variant="outlined">
                <div class="d-flex align-center ga-3">
                  <v-avatar :color="pet.color" size="40" rounded="lg">
                    <v-icon :icon="pet.icon" color="white" />
                  </v-avatar>
                  <div>
                    <div class="font-weight-bold text-body-1">{{ pet.name }}</div>
                    <div class="text-caption text-medium-emphasis">{{ pet.breed }} · {{ pet.age }}</div>
                  </div>
                  <v-spacer />
                  <v-chip :color="pet.statusColor" size="x-small" label>{{ pet.status }}</v-chip>
                </div>
              </v-card>
            </v-col>
          </v-row>
          <v-btn variant="tonal" color="primary" class="mt-4" prepend-icon="mdi-plus" block>
            Agregar Mascota
          </v-btn>
        </v-card>
      </v-col>
    </v-row>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import AuthService from '../../services/AuthService';

const user = ref(null);

onMounted(() => {
  user.value = AuthService.getUser();
});

const initials = computed(() => {
  if (!user.value?.name) return 'U';
  return user.value.name.split(' ').map(n => n[0]).slice(0, 2).join('').toUpperCase();
});

// Mock pets for client view
const myPets = [
  { name: 'Rocky', breed: 'Labrador', age: '3 años', icon: 'mdi-dog', color: 'warning', status: 'Saludable', statusColor: 'success' },
  { name: 'Mia',   breed: 'Beagle',   age: '1 año',  icon: 'mdi-dog', color: 'info',    status: 'Vacuna pendiente', statusColor: 'warning' },
];
</script>
