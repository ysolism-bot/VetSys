<template>
  <div>
    <v-row align="center" class="mb-6">
      <v-col>
        <h1 class="text-h4 font-weight-bold text-primary">
          <v-icon class="mr-2" size="32">mdi-account-group</v-icon>
          Clientes
        </h1>
        <p class="text-medium-emphasis mt-1">Gestión de clientes de la clínica</p>
      </v-col>
      <v-col cols="auto">
        <v-btn color="primary" prepend-icon="mdi-plus" @click="openDialog()">
          Nuevo Cliente
        </v-btn>
      </v-col>
    </v-row>

    <!-- Search & Table -->
    <v-card class="rounded-xl" elevation="2">
      <v-card-title class="pa-4 pb-2">
        <v-text-field
          v-model="search"
          prepend-inner-icon="mdi-magnify"
          placeholder="Buscar por nombre, email o teléfono..."
          density="compact"
          variant="outlined"
          hide-details
          rounded="lg"
          style="max-width: 400px;"
        />
      </v-card-title>

      <v-data-table
        :headers="headers"
        :items="filteredClients"
        :loading="loading"
        class="rounded-b-xl"
        no-data-text="No hay clientes registrados"
      >
        <template v-slot:item.actions="{ item }">
          <v-btn icon="mdi-pencil" size="small" variant="text" color="primary" @click="openDialog(item)" />
          <v-btn icon="mdi-delete" size="small" variant="text" color="error" @click="confirmDelete(item)" />
        </template>
      </v-data-table>
    </v-card>

    <!-- Create/Edit Dialog -->
    <v-dialog v-model="dialog" max-width="520" rounded="xl">
      <v-card rounded="xl">
        <v-card-title class="pa-6 pb-2 text-h6 font-weight-bold">
          {{ editingClient ? 'Editar Cliente' : 'Nuevo Cliente' }}
        </v-card-title>
        <v-card-text>
          <v-row>
            <v-col cols="6">
              <v-text-field v-model="form.first_name" label="Nombre" variant="outlined" density="compact" />
            </v-col>
            <v-col cols="6">
              <v-text-field v-model="form.last_name" label="Apellido" variant="outlined" density="compact" />
            </v-col>
            <v-col cols="12">
              <v-text-field v-model="form.email" label="Email" type="email" variant="outlined" density="compact" />
            </v-col>
            <v-col cols="6">
              <v-text-field v-model="form.phone" label="Teléfono" variant="outlined" density="compact" />
            </v-col>
            <v-col cols="6">
              <v-text-field v-model="form.address" label="Dirección" variant="outlined" density="compact" />
            </v-col>
          </v-row>
        </v-card-text>
        <v-card-actions class="pa-4">
          <v-spacer />
          <v-btn variant="text" @click="dialog = false">Cancelar</v-btn>
          <v-btn color="primary" variant="elevated" :loading="saving" @click="saveClient">Guardar</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>

    <!-- Snackbar -->
    <v-snackbar v-model="snackbar.show" :color="snackbar.color" timeout="3000" rounded="lg">
      {{ snackbar.text }}
    </v-snackbar>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import ClientService from '../../services/ClientService';
import EventBus from '../../services/EventBus';

const clients = ref([]);
const loading = ref(false);
const saving  = ref(false);
const search  = ref('');
const dialog  = ref(false);
const editingClient = ref(null);
const snackbar = ref({ show: false, text: '', color: 'success' });

const defaultForm = () => ({ first_name: '', last_name: '', email: '', phone: '', address: '' });
const form = ref(defaultForm());

const headers = [
  { title: 'ID',       key: 'id',         width: 60 },
  { title: 'Nombre',   key: 'first_name' },
  { title: 'Apellido', key: 'last_name' },
  { title: 'Email',    key: 'email' },
  { title: 'Teléfono', key: 'phone' },
  { title: 'Acciones', key: 'actions', sortable: false, width: 100 },
];

const filteredClients = computed(() =>
  search.value
    ? clients.value.filter(c =>
        `${c.first_name} ${c.last_name} ${c.email} ${c.phone}`.toLowerCase().includes(search.value.toLowerCase())
      )
    : clients.value
);

const loadClients = async () => {
  loading.value = true;
  try {
    clients.value = await ClientService.getAll();
  } catch {
    snackbar.value = { show: true, text: 'Error al cargar clientes', color: 'error' };
  } finally {
    loading.value = false;
  }
};

const openDialog = (client = null) => {
  editingClient.value = client;
  form.value = client ? { ...client } : defaultForm();
  dialog.value = true;
};

const saveClient = async () => {
  saving.value = true;
  try {
    if (editingClient.value) {
      await ClientService.update(editingClient.value.id, form.value);
      snackbar.value = { show: true, text: 'Cliente actualizado', color: 'success' };
    } else {
      await ClientService.create(form.value);
      snackbar.value = { show: true, text: 'Cliente creado', color: 'success' };
    }
    dialog.value = false;
    await loadClients();
    EventBus.emit('dashboard.refresh');
  } catch {
    snackbar.value = { show: true, text: 'Error al guardar', color: 'error' };
  } finally {
    saving.value = false;
  }
};

const confirmDelete = async (client) => {
  if (confirm(`¿Eliminar al cliente ${client.first_name} ${client.last_name}?`)) {
    try {
      await ClientService.delete(client.id);
      snackbar.value = { show: true, text: 'Cliente eliminado', color: 'success' };
      await loadClients();
      EventBus.emit('dashboard.refresh');
    } catch {
      snackbar.value = { show: true, text: 'Error al eliminar', color: 'error' };
    }
  }
};

onMounted(loadClients);
</script>
