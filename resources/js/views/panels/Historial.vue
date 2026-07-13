<template>
  <div>
    <v-row align="center" class="mb-6">
      <v-col>
        <h1 class="text-h4 font-weight-bold text-primary">
          <v-icon class="mr-2" size="32">mdi-clipboard-pulse</v-icon>
          Historial Clínico
        </h1>
        <p class="text-medium-emphasis mt-1">Registros médicos de pacientes</p>
      </v-col>
      <v-col cols="auto">
        <v-btn color="primary" prepend-icon="mdi-plus" @click="openDialog()">
          Nueva Entrada
        </v-btn>
      </v-col>
    </v-row>

    <v-card class="rounded-xl" elevation="2">
      <v-card-title class="pa-4 pb-2">
        <v-text-field
          v-model="search"
          prepend-inner-icon="mdi-magnify"
          placeholder="Buscar por diagnóstico o tratamiento..."
          density="compact"
          variant="outlined"
          hide-details
          rounded="lg"
          style="max-width: 400px;"
        />
      </v-card-title>

      <v-data-table
        :headers="headers"
        :items="filteredHistories"
        :loading="loading"
        class="rounded-b-xl"
        no-data-text="No hay historiales registrados"
      >
        <template v-slot:item.pet="{ item }">
          <span>
            {{ item.pet?.name ?? `ID ${item.pet_id}` }}
            <small v-if="item.pet?.client"> — {{ item.pet.client.first_name }} {{ item.pet.client.last_name }}</small>
          </span>
        </template>
        <template v-slot:item.consultation_date="{ item }">
          <span class="text-caption">{{ formatDate(item.consultation_date || item.created_at) }}</span>
        </template>
        <template v-slot:item.actions="{ item }">
          <v-btn icon="mdi-eye" size="small" variant="text" color="info" @click="viewHistory(item)" />
          <v-btn icon="mdi-pencil" size="small" variant="text" color="primary" @click="openDialog(item)" />
        </template>
      </v-data-table>
    </v-card>

    <!-- Create/Edit Dialog -->
    <v-dialog v-model="dialog" max-width="600" rounded="xl">
      <v-card rounded="xl">
        <v-card-title class="pa-6 pb-2 text-h6 font-weight-bold">
          {{ editingHistory ? 'Editar Registro' : 'Nuevo Registro Clínico' }}
        </v-card-title>
        <v-card-text>
          <v-row>
                <v-col cols="6">
                  <v-select
                    v-model="form.pet_id"
                    :items="petOptions"
                    item-title="title"
                    item-value="id"
                    label="Mascota"
                    variant="outlined"
                    density="compact"
                    :loading="pets.length === 0"
                  />
                </v-col>
            <v-col cols="6">
              <v-text-field v-model="form.consultation_date" label="Fecha" type="date" variant="outlined" density="compact" />
            </v-col>
            <v-col cols="12">
              <v-textarea v-model="form.reason" label="Motivo" variant="outlined" density="compact" rows="2" />
            </v-col>
            <v-col cols="12">
              <v-textarea v-model="form.diagnosis" label="Diagnóstico" variant="outlined" density="compact" rows="2" />
            </v-col>
            <v-col cols="12">
              <v-textarea v-model="form.treatment" label="Tratamiento" variant="outlined" density="compact" rows="2" />
            </v-col>
            <v-col cols="12">
              <v-textarea v-model="form.notes" label="Notas adicionales" variant="outlined" density="compact" rows="2" />
            </v-col>
          </v-row>
        </v-card-text>
        <v-card-actions class="pa-4">
          <v-spacer />
          <v-btn variant="text" @click="dialog = false">Cancelar</v-btn>
          <v-btn color="primary" variant="elevated" :loading="saving" @click="saveHistory">Guardar</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>

    <v-snackbar v-model="snackbar.show" :color="snackbar.color" timeout="3000" rounded="lg">
      {{ snackbar.text }}
    </v-snackbar>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import ClinicalHistoryService from '../../services/ClinicalHistoryService';
import PetService from '../../services/PetService';
import EventBus from '../../services/EventBus';

const histories   = ref([]);
const pets        = ref([]);
const loading     = ref(false);
const saving      = ref(false);
const search      = ref('');
const dialog      = ref(false);
const editingHistory = ref(null);
const snackbar = ref({ show: false, text: '', color: 'success' });

const defaultForm = () => ({
  pet_id: null,
  consultation_date: new Date().toISOString().split('T')[0],
  reason: '',
  symptoms: '',
  diagnosis: '',
  treatment: '',
  notes: '',
});
const form = ref(defaultForm());

const headers = [
  { title: 'ID',          key: 'id',               width: 60 },
  { title: 'Mascota',     key: 'pet' },
  { title: 'Razón',       key: 'reason' },
  { title: 'Diagnóstico', key: 'diagnosis' },
  { title: 'Fecha',       key: 'consultation_date' },
  { title: 'Acciones',    key: 'actions', sortable: false, width: 100 },
];

const filteredHistories = computed(() =>
  search.value
    ? histories.value.filter(h =>
        `${h.reason} ${h.diagnosis} ${h.treatment} ${h.notes} ${h.pet?.name || ''}`.toLowerCase().includes(search.value.toLowerCase())
      )
    : histories.value
);

const formatDate = (d) => d ? new Date(d).toLocaleDateString('es-PE', { day: '2-digit', month: 'short', year: 'numeric' }) : '—';

const loadHistories = async () => {
  loading.value = true;
  try {
    histories.value = await ClinicalHistoryService.getAll();
  } catch {
    snackbar.value = { show: true, text: 'Error al cargar historiales', color: 'error' };
  } finally {
    loading.value = false;
  }
};

const loadPets = async () => {
  try {
    pets.value = await PetService.getAll();
  } catch {
    snackbar.value = { show: true, text: 'Error al cargar mascotas', color: 'error' };
  }
};

const petOptions = computed(() => pets.value.map(p => ({ id: p.id, title: `${p.name}${p.client ? ' — ' + p.client.first_name + ' ' + p.client.last_name : ''}` })));

const openDialog = (history = null) => {
  editingHistory.value = history;
  if (history) {
    form.value = { ...history, pet_id: history.pet_id ?? history.pet?.id };
  } else {
    form.value = defaultForm();
  }
  dialog.value = true;
};

const viewHistory = (history) => {
  openDialog(history);
};

const saveHistory = async () => {
  saving.value = true;
  try {
    if (editingHistory.value) {
      await ClinicalHistoryService.update(editingHistory.value.id, form.value);
      snackbar.value = { show: true, text: 'Historial actualizado', color: 'success' };
    } else {
      await ClinicalHistoryService.create(form.value);
      snackbar.value = { show: true, text: 'Registro creado', color: 'success' };
    }
    dialog.value = false;
    await loadHistories();
    EventBus.emit('dashboard.refresh');
  } catch {
    snackbar.value = { show: true, text: 'Error al guardar', color: 'error' };
  } finally {
    saving.value = false;
  }
};

onMounted(async () => {
  await Promise.all([loadHistories(), loadPets()]);
});
</script>
