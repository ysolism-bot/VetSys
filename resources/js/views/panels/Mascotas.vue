<template>
  <div>
    <v-row align="center" class="mb-6">
      <v-col>
        <h1 class="text-h4 font-weight-bold text-primary">
          <v-icon class="mr-2" size="32">mdi-dog</v-icon>
          Mascotas
        </h1>
        <p class="text-medium-emphasis mt-1">Registro de pacientes animales</p>
      </v-col>
      <v-col cols="auto">
        <v-btn color="primary" prepend-icon="mdi-plus" @click="openDialog()">
          Nueva Mascota
        </v-btn>
      </v-col>
    </v-row>

    <v-card class="rounded-xl" elevation="2">
      <v-card-title class="pa-4 pb-2">
        <v-text-field
          v-model="search"
          prepend-inner-icon="mdi-magnify"
          placeholder="Buscar mascota o especie..."
          density="compact"
          variant="outlined"
          hide-details
          rounded="lg"
          style="max-width: 400px;"
        />
      </v-card-title>

      <v-data-table
        :headers="headers"
        :items="filteredPets"
        :loading="loading"
        class="rounded-b-xl"
        no-data-text="No hay mascotas registradas"
      >
        <template v-slot:item.species="{ item }">
          <v-chip :color="speciesColor(item.species)" label size="small">
            <v-icon start size="14">{{ speciesIcon(item.species) }}</v-icon>
            {{ item.species }}
          </v-chip>
        </template>
        <template v-slot:item.owner="{ item }">
          <span>
            {{ item.client?.first_name ? `${item.client.first_name} ${item.client.last_name}` : `ID ${item.client_id}` }}
          </span>
        </template>
        <template v-slot:item.actions="{ item }">
          <v-btn icon="mdi-pencil" size="small" variant="text" color="primary" @click="openDialog(item)" />
          <v-btn icon="mdi-delete" size="small" variant="text" color="error" @click="confirmDelete(item)" />
        </template>
      </v-data-table>
    </v-card>

    <!-- Dialog -->
    <v-dialog v-model="dialog" max-width="520" rounded="xl">
      <v-card rounded="xl">
        <v-card-title class="pa-6 pb-2 text-h6 font-weight-bold">
          {{ editingPet ? 'Editar Mascota' : 'Nueva Mascota' }}
        </v-card-title>
        <v-card-text>
          <v-row>
            <v-col cols="6">
              <v-text-field v-model="form.name" label="Nombre" variant="outlined" density="compact" />
            </v-col>
            <v-col cols="6">
              <v-select v-model="form.species" label="Especie" :items="['Perro','Gato','Ave','Conejo','Reptil','Otro']" variant="outlined" density="compact" />
            </v-col>
            <v-col cols="6">
              <v-text-field v-model="form.breed" label="Raza" variant="outlined" density="compact" />
            </v-col>
            <v-col cols="6">
              <v-text-field v-model="form.birth_date" label="Fecha de Nacimiento" type="date" variant="outlined" density="compact" />
            </v-col>
            <v-col cols="6">
              <v-text-field v-model="form.weight" label="Peso (kg)" type="number" variant="outlined" density="compact" />
            </v-col>
            <v-col cols="6">
              <v-select v-model="form.gender" label="Sexo" :items="['Macho','Hembra']" variant="outlined" density="compact" />
            </v-col>
            <v-col cols="6">
              <v-select
                v-model="form.client_id"
                :items="clientOptions"
                item-title="title"
                item-value="id"
                label="Dueño"
                variant="outlined"
                density="compact"
                :loading="clients.length === 0"
                return-object="false"
              />
            </v-col>
          </v-row>
        </v-card-text>
        <v-card-actions class="pa-4">
          <v-spacer />
          <v-btn variant="text" @click="dialog = false">Cancelar</v-btn>
          <v-btn color="primary" variant="elevated" :loading="saving" @click="savePet">Guardar</v-btn>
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
import PetService from '../../services/PetService';
import ClientService from '../../services/ClientService';
import EventBus from '../../services/EventBus';

const pets    = ref([]);
const clients = ref([]);
const loading = ref(false);
const saving  = ref(false);
const search  = ref('');
const dialog  = ref(false);
const editingPet = ref(null);
const snackbar = ref({ show: false, text: '', color: 'success' });

const defaultForm = () => ({ name: '', species: '', breed: '', birth_date: '', weight: '', gender: '', client_id: '' });
const form = ref(defaultForm());

const headers = [
  { title: 'ID',         key: 'id',         width: 60 },
  { title: 'Nombre',     key: 'name' },
  { title: 'Especie',    key: 'species' },
  { title: 'Raza',       key: 'breed' },
  { title: 'Dueño',      key: 'owner' },
  { title: 'Nacimiento', key: 'birth_date' },
  { title: 'Peso',       key: 'weight' },
  { title: 'Sexo',       key: 'gender' },
  { title: 'Acciones',   key: 'actions',    sortable: false, width: 100 },
];

const filteredPets = computed(() =>
  search.value
    ? pets.value.filter(p =>
        `${p.name} ${p.species} ${p.breed} ${p.client?.first_name} ${p.client?.last_name}`.toLowerCase().includes(search.value.toLowerCase())
      )
    : pets.value
);

const clientOptions = computed(() =>
  clients.value.map(client => ({
    id: client.id,
    title: `${client.first_name} ${client.last_name}`,
  }))
);

const speciesColor = (s) => ({ Perro: 'warning', Gato: 'info', Ave: 'success', Conejo: 'secondary' }[s] || 'grey');
const speciesIcon  = (s) => ({ Perro: 'mdi-dog', Gato: 'mdi-cat', Ave: 'mdi-bird', Conejo: 'mdi-rabbit' }[s] || 'mdi-paw');

const loadPets = async () => {
  loading.value = true;
  try {
    pets.value = await PetService.getAll();
  } catch {
    snackbar.value = { show: true, text: 'Error al cargar mascotas', color: 'error' };
  } finally {
    loading.value = false;
  }
};

const loadClients = async () => {
  try {
    clients.value = await ClientService.getAll();
  } catch {
    snackbar.value = { show: true, text: 'Error al cargar clientes', color: 'error' };
  }
};

const openDialog = (pet = null) => {
  editingPet.value = pet;
  form.value = pet ? { ...pet } : defaultForm();
  dialog.value = true;
};

const savePet = async () => {
  saving.value = true;
  try {
    if (editingPet.value) {
      await PetService.update(editingPet.value.id, form.value);
      snackbar.value = { show: true, text: 'Mascota actualizada', color: 'success' };
    } else {
      await PetService.create(form.value);
      snackbar.value = { show: true, text: 'Mascota registrada', color: 'success' };
    }
    dialog.value = false;
    await loadPets();
    EventBus.emit('dashboard.refresh');
  } catch {
    snackbar.value = { show: true, text: 'Error al guardar', color: 'error' };
  } finally {
    saving.value = false;
  }
};

const confirmDelete = async (pet) => {
  if (confirm(`¿Eliminar a ${pet.name}?`)) {
    try {
      await PetService.delete(pet.id);
      snackbar.value = { show: true, text: 'Mascota eliminada', color: 'success' };
      await loadPets();
      EventBus.emit('dashboard.refresh');
    } catch {
      snackbar.value = { show: true, text: 'Error al eliminar', color: 'error' };
    }
  }
};

onMounted(async () => {
  await Promise.all([loadPets(), loadClients()]);
});
</script>
