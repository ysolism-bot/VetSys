<template>
  <div>
    <v-row align="center" class="mb-6">
      <v-col>
        <h1 class="text-h4 font-weight-bold text-primary">
          <v-icon class="mr-2" size="32">mdi-shield-account</v-icon>
          Gestión de Usuarios
        </h1>
        <p class="text-medium-emphasis mt-1">Administra roles y permisos del sistema</p>
      </v-col>
      <v-col cols="auto">
        <v-btn
          color="primary"
          prepend-icon="mdi-refresh"
          variant="tonal"
          @click="loadUsers"
          :loading="loading"
        >
          Actualizar
        </v-btn>
      </v-col>
    </v-row>

    <!-- Role summary chips -->
    <v-row class="mb-6">
      <v-col cols="6" sm="3" v-for="r in roleSummary" :key="r.role">
        <v-card class="rounded-xl pa-3 text-center" elevation="1" :color="r.bgColor">
          <v-icon :icon="r.icon" :color="r.color" size="32" class="mb-1" />
          <div class="text-h5 font-weight-bold">{{ r.count }}</div>
          <div class="text-caption text-medium-emphasis">{{ r.label }}</div>
        </v-card>
      </v-col>
    </v-row>

    <!-- Users table -->
    <v-card class="rounded-xl" elevation="2">
      <v-card-title class="pa-4 pb-2">
        <v-row align="center">
          <v-col>
            <span class="text-h6 font-weight-bold">Lista de Usuarios</span>
          </v-col>
          <v-col cols="12" md="4">
            <v-text-field
              v-model="search"
              prepend-inner-icon="mdi-magnify"
              placeholder="Buscar usuario..."
              density="compact"
              variant="outlined"
              hide-details
              rounded="lg"
            />
          </v-col>
        </v-row>
      </v-card-title>

      <v-data-table
        :headers="headers"
        :items="filteredUsers"
        :loading="loading"
        class="rounded-b-xl"
        no-data-text="No hay usuarios registrados"
      >
        <template v-slot:item.role="{ item }">
          <v-select
            :model-value="item.role"
            :items="roleOptions"
            item-title="label"
            item-value="value"
            density="compact"
            variant="outlined"
            hide-details
            style="min-width: 160px;"
            @update:model-value="(newRole) => updateRole(item, newRole)"
          >
            <template v-slot:prepend-inner>
              <v-icon :color="roleColor(item.role)" size="16">{{ roleIcon(item.role) }}</v-icon>
            </template>
          </v-select>
        </template>

        <template v-slot:item.created_at="{ item }">
          <span class="text-caption text-medium-emphasis">{{ formatDate(item.created_at) }}</span>
        </template>
      </v-data-table>
    </v-card>

    <!-- Snackbar feedback -->
    <v-snackbar v-model="snackbar.show" :color="snackbar.color" timeout="3000" rounded="lg">
      {{ snackbar.text }}
      <template v-slot:actions>
        <v-btn variant="text" @click="snackbar.show = false">Cerrar</v-btn>
      </template>
    </v-snackbar>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import AuthService from '../../services/AuthService';

const users   = ref([]);
const loading = ref(false);
const search  = ref('');

const snackbar = ref({ show: false, text: '', color: 'success' });

const headers = [
  { title: 'ID',    key: 'id',         width: 60 },
  { title: 'Nombre', key: 'name' },
  { title: 'Email',  key: 'email' },
  { title: 'Rol',    key: 'role',      width: 200 },
  { title: 'Creado', key: 'created_at' },
];

const roleOptions = [
  { label: 'Administrador', value: 'admin' },
  { label: 'Veterinario',   value: 'vet' },
  { label: 'Recepcionista', value: 'receptionist' },
  { label: 'Cliente',       value: 'client' },
];

const roleColor = (role) => ({ admin: 'error', vet: 'success', receptionist: 'warning', client: 'info' }[role] || 'secondary');
const roleIcon  = (role) => ({ admin: 'mdi-shield-crown', vet: 'mdi-stethoscope', receptionist: 'mdi-headset', client: 'mdi-account' }[role] || 'mdi-account');

const roleSummary = computed(() => {
  const counts = { admin: 0, vet: 0, receptionist: 0, client: 0 };
  users.value.forEach(u => { if (counts[u.role] !== undefined) counts[u.role]++; });
  return [
    { role: 'admin',        label: 'Admins',        count: counts.admin,        icon: 'mdi-shield-crown', color: 'error',   bgColor: 'red-lighten-5' },
    { role: 'vet',          label: 'Veterinarios',   count: counts.vet,          icon: 'mdi-stethoscope',  color: 'success', bgColor: 'green-lighten-5' },
    { role: 'receptionist', label: 'Recepcionistas', count: counts.receptionist, icon: 'mdi-headset',      color: 'warning', bgColor: 'orange-lighten-5' },
    { role: 'client',       label: 'Clientes',       count: counts.client,       icon: 'mdi-account',      color: 'info',    bgColor: 'blue-lighten-5' },
  ];
});

const filteredUsers = computed(() =>
  search.value
    ? users.value.filter(u =>
        u.name.toLowerCase().includes(search.value.toLowerCase()) ||
        u.email.toLowerCase().includes(search.value.toLowerCase())
      )
    : users.value
);

const formatDate = (dateStr) => {
  if (!dateStr) return '—';
  return new Date(dateStr).toLocaleDateString('es-PE', { day: '2-digit', month: 'short', year: 'numeric' });
};

const loadUsers = async () => {
  loading.value = true;
  try {
    const response = await AuthService.api.get('admin/users');
    users.value = response.data.users ?? response.data;
  } catch {
    snackbar.value = { show: true, text: 'Error al cargar usuarios', color: 'error' };
  } finally {
    loading.value = false;
  }
};

const updateRole = async (user, newRole) => {
  try {
    await AuthService.api.patch(`admin/users/${user.id}/role`, { role: newRole });
    const index = users.value.findIndex(u => u.id === user.id);
    if (index !== -1) users.value[index].role = newRole;
    snackbar.value = { show: true, text: `Rol de ${user.name} actualizado a "${newRole}"`, color: 'success' };
  } catch (e) {
    snackbar.value = { show: true, text: 'Error al actualizar el rol', color: 'error' };
  }
};

onMounted(loadUsers);
</script>
