<template>
  <div>
    <v-row align="center" class="mb-6">
      <v-col>
        <h1 class="text-h4 font-weight-bold text-primary">
          <v-icon class="mr-2" size="32">mdi-calendar-clock</v-icon>
          Citas
        </h1>
        <p class="text-medium-emphasis mt-1">Gestión de citas veterinarias</p>
      </v-col>
      <v-col cols="auto">
        <v-btn color="primary" prepend-icon="mdi-plus" @click="openDialog()">
          Nueva Cita
        </v-btn>
      </v-col>
    </v-row>

    <!-- Search & Table -->
    <v-card class="rounded-xl" elevation="2">
      <v-card-title class="pa-4 pb-2">
        <v-text-field
          v-model="search"
          prepend-inner-icon="mdi-magnify"
          placeholder="Buscar por cliente, mascota o motivo..."
          density="compact"
          variant="outlined"
          hide-details
          rounded="lg"
          style="max-width: 400px;"
        />
      </v-card-title>

      <v-data-table
        :headers="headers"
        :items="filteredAppointments"
        :loading="loading"
        class="rounded-b-xl"
        no-data-text="No hay citas registradas"
      >
        <template v-slot:item.appointment_date="{ item }">
          {{ formatDate(item.appointment_date) }}
        </template>
        <template v-slot:item.client="{ item }">
          <span>
            {{ item.client?.first_name ? `${item.client.first_name} ${item.client.last_name}` : `—` }}
          </span>
        </template>
        <template v-slot:item.pet="{ item }">
          <span>{{ item.pet?.name || '—' }}</span>
        </template>
        <template v-slot:item.status="{ item }">
          <v-chip :color="statusColor(item.status)" label size="small" class="font-weight-bold">
            {{ statusLabel(item.status) }}
          </v-chip>
        </template>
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
          {{ editingAppointment ? 'Editar Cita' : 'Nueva Cita' }}
        </v-card-title>
        <v-card-text>
          <v-row>
            <v-col cols="12">
              <v-select
                v-model="form.client_id"
                :items="clientOptions"
                item-title="title"
                item-value="id"
                label="Cliente"
                variant="outlined"
                density="compact"
                :loading="clients.length === 0"
                :return-object="false"
              />
            </v-col>
            <v-col cols="12">
              <v-select
                v-model="form.pet_id"
                :items="petOptions"
                item-title="title"
                item-value="id"
                label="Mascota"
                variant="outlined"
                density="compact"
                :loading="pets.length === 0"
                :return-object="false"
              />
            </v-col>
            <v-col cols="12">
              <v-text-field
                v-model="form.appointment_date"
                label="Fecha y Hora"
                type="datetime-local"
                variant="outlined"
                density="compact"
              />
            </v-col>
            <v-col cols="12">
              <v-text-field
                v-model="form.reason"
                label="Motivo de Consulta"
                variant="outlined"
                density="compact"
              />
            </v-col>
            <v-col cols="12">
              <v-select
                v-model="form.status"
                :items="statusOptions"
                label="Estado"
                variant="outlined"
                density="compact"
              />
            </v-col>
          </v-row>
        </v-card-text>
        <v-card-actions class="pa-4">
          <v-spacer />
          <v-btn variant="text" @click="dialog = false">Cancelar</v-btn>
          <v-btn color="primary" variant="elevated" :loading="saving" @click="saveAppointment">Guardar</v-btn>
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
import AppointmentService from '../../services/AppointmentService';
import ClientService from '../../services/ClientService';
import PetService from '../../services/PetService';
import EventBus from '../../services/EventBus';

const appointments = ref([]);
const clients = ref([]);
const pets = ref([]);
const loading = ref(false);
const saving = ref(false);
const search = ref('');
const dialog = ref(false);
const editingAppointment = ref(null);
const snackbar = ref({ show: false, text: '', color: 'success' });

const statusOptions = [
  { title: 'Pendiente', value: 'pendiente' },
  { title: 'Completada', value: 'completada' },
  { title: 'Cancelada', value: 'cancelada' }
];

const defaultForm = () => ({
  client_id: null,
  pet_id: null,
  appointment_date: '',
  reason: '',
  status: 'pendiente'
});
const form = ref(defaultForm());

const headers = [
  { title: 'ID', key: 'id', width: 60 },
  { title: 'Fecha', key: 'appointment_date' },
  { title: 'Cliente', key: 'client' },
  { title: 'Mascota', key: 'pet' },
  { title: 'Motivo', key: 'reason' },
  { title: 'Estado', key: 'status', sortable: false },
  { title: 'Acciones', key: 'actions', sortable: false, width: 100 }
];

const clientOptions = computed(() =>
  clients.value.map(client => ({
    id: client.id,
    title: `${client.first_name} ${client.last_name}`
  }))
);

const petOptions = computed(() =>
  pets.value.map(pet => ({
    id: pet.id,
    title: `${pet.name} (${pet.species})`
  }))
);

const filteredAppointments = computed(() =>
  search.value
    ? appointments.value.filter(a =>
        `${a.client?.first_name} ${a.client?.last_name} ${a.pet?.name} ${a.reason}`.toLowerCase().includes(search.value.toLowerCase())
      )
    : appointments.value
);

const statusColor = (status) => ({
  pendiente: 'warning',
  completada: 'success',
  cancelada: 'error'
}[status] || 'grey');

const statusLabel = (status) => ({
  pendiente: 'Pendiente',
  completada: 'Completada',
  cancelada: 'Cancelada'
}[status] || status);

const formatDate = (date) => new Date(date).toLocaleString('es-PE');

const loadAppointments = async () => {
  loading.value = true;
  try {
    appointments.value = await AppointmentService.getAll();
  } catch {
    snackbar.value = { show: true, text: 'Error al cargar citas', color: 'error' };
  } finally {
    loading.value = false;
  }
};

const loadClients = async () => {
  try {
    clients.value = await ClientService.getAll();
    console.log('✅ Clientes cargados:', clients.value.length);
  } catch {
    snackbar.value = { show: true, text: 'Error al cargar clientes', color: 'error' };
  }
};

const loadPets = async () => {
  try {
    pets.value = await PetService.getAll();
    console.log('✅ Mascotas cargadas:', pets.value.length);
  } catch {
    snackbar.value = { show: true, text: 'Error al cargar mascotas', color: 'error' };
  }
};

const openDialog = (appointment = null) => {
  editingAppointment.value = appointment;
  form.value = appointment ? { ...appointment } : defaultForm();
  console.log('📝 Diálogo abierto. Clientes disponibles:', clients.value.length, 'Mascotas:', pets.value.length);
  console.log('📝 ClientOptions:', clientOptions.value);
  dialog.value = true;
};

const saveAppointment = async () => {
  // Validar que todos los campos requeridos estén completos
  if (!form.value.client_id) {
    snackbar.value = { show: true, text: 'Selecciona un cliente', color: 'warning' };
    return;
  }
  if (!form.value.pet_id) {
    snackbar.value = { show: true, text: 'Selecciona una mascota', color: 'warning' };
    return;
  }
  if (!form.value.appointment_date) {
    snackbar.value = { show: true, text: 'Selecciona fecha y hora', color: 'warning' };
    return;
  }

  saving.value = true;
  try {
    const payload = {
      client_id: form.value.client_id,
      pet_id: form.value.pet_id,
      appointment_date: new Date(form.value.appointment_date).toISOString().slice(0, 19).replace('T', ' '),
      reason: form.value.reason || null,
      status: form.value.status || 'pendiente'
    };

    if (editingAppointment.value) {
      await AppointmentService.update(editingAppointment.value.id, payload);
      snackbar.value = { show: true, text: 'Cita actualizada', color: 'success' };
    } else {
      console.log('📤 Form values:', {
        client_id: form.value.client_id,
        pet_id: form.value.pet_id,
        appointment_date: form.value.appointment_date
      });
      console.log('📤 Payload enviado:', payload);
      await AppointmentService.create(payload);
      snackbar.value = { show: true, text: 'Cita creada', color: 'success' };
    }
    dialog.value = false;
    await loadAppointments();
    EventBus.emit('dashboard.refresh');
  } catch (error) {
    console.error('❌ Error al guardar cita:', error);
    console.error('📋 Status:', error.response?.status);
    console.error('📋 Respuesta completa:', error.response?.data);
    console.error('📋 Errores:', error.response?.data?.errors);
    snackbar.value = { show: true, text: 'Error al guardar la cita', color: 'error' };
  } finally {
    saving.value = false;
  }
};

const confirmDelete = async (appointment) => {
  if (confirm(`¿Eliminar cita del ${appointment.appointment_date}?`)) {
    try {
      await AppointmentService.delete(appointment.id);
      snackbar.value = { show: true, text: 'Cita eliminada', color: 'success' };
      await loadAppointments();
      EventBus.emit('dashboard.refresh');
    } catch {
      snackbar.value = { show: true, text: 'Error al eliminar la cita', color: 'error' };
    }
  }
};

onMounted(async () => {
  await Promise.all([loadAppointments(), loadClients(), loadPets()]);
});
</script>
