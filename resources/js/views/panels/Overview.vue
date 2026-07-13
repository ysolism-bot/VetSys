<template>
  <div>
    <!-- Welcome banner -->
    <v-row class="mb-4" align="center">
      <v-col>
        <h1 class="text-h4 font-weight-bold text-primary">
          Bienvenido, {{ user?.name?.split(' ')[0] }} 👋
        </h1>
        <p class="text-medium-emphasis text-body-1 mt-1">
          {{ welcomeMessage }}
        </p>
      </v-col>
      <v-col cols="auto">
        <v-chip :color="roleColor" label class="text-uppercase font-weight-bold px-4" size="large">
          <v-icon start>{{ roleIcon }}</v-icon>
          {{ roleLabel }}
        </v-chip>
      </v-col>
    </v-row>

    <!-- Stats cards — shown to staff roles only -->
    <v-row v-if="isStaff" class="mb-6">
      <v-col cols="12" sm="6" lg="3" v-for="stat in stats" :key="stat.label">
        <v-card class="rounded-xl pa-4" elevation="2" :color="stat.bgColor">
          <div class="d-flex align-center justify-space-between">
            <div>
              <p class="text-body-2 text-medium-emphasis mb-1">{{ stat.label }}</p>
              <h2 class="text-h4 font-weight-bold">{{ stat.value }}</h2>
              <p class="text-caption text-success mt-1">
                <v-icon size="14">mdi-trending-up</v-icon> {{ stat.trend }}
              </p>
            </div>
            <v-avatar :color="stat.iconColor" size="56" rounded="lg">
              <v-icon :icon="stat.icon" color="white" size="28" />
            </v-avatar>
          </div>
        </v-card>
      </v-col>
    </v-row>

    <!-- Client self-service panel -->
    <v-row v-if="isClient">
      <v-col cols="12" md="6">
        <v-card class="rounded-xl pa-6" elevation="2">
          <div class="d-flex align-center ga-3 mb-4">
            <v-avatar color="primary" size="48" rounded="lg">
              <v-icon icon="mdi-paw" color="white" />
            </v-avatar>
            <div>
              <h3 class="text-h6 font-weight-bold">Mis Mascotas</h3>
              <p class="text-caption text-medium-emphasis">Información de tus animales</p>
            </div>
          </div>
          <v-list lines="two">
            <v-list-item
              v-for="pet in myPets"
              :key="pet.name"
              :prepend-avatar="pet.avatar"
              :title="pet.name"
              :subtitle="pet.breed"
            >
              <template v-slot:append>
                <v-chip size="small" :color="pet.statusColor" label>{{ pet.status }}</v-chip>
              </template>
            </v-list-item>
          </v-list>
          <v-btn variant="tonal" color="primary" class="mt-2" prepend-icon="mdi-plus">
            Registrar Mascota
          </v-btn>
        </v-card>
      </v-col>

      <v-col cols="12" md="6">
        <v-card class="rounded-xl pa-6" elevation="2">
          <div class="d-flex align-center ga-3 mb-4">
            <v-avatar color="info" size="48" rounded="lg">
              <v-icon icon="mdi-calendar-check" color="white" />
            </v-avatar>
            <div>
              <h3 class="text-h6 font-weight-bold">Próximas Citas</h3>
              <p class="text-caption text-medium-emphasis">Tus consultas agendadas</p>
            </div>
          </div>
          <v-timeline align="start" density="compact" side="end">
            <v-timeline-item
              v-for="appt in myAppointments"
              :key="appt.date"
              :dot-color="appt.color"
              size="small"
            >
              <div class="font-weight-bold text-body-2">{{ appt.pet }}</div>
              <div class="text-caption text-medium-emphasis">{{ appt.date }} — {{ appt.reason }}</div>
            </v-timeline-item>
          </v-timeline>
        </v-card>
      </v-col>
    </v-row>

    <!-- Recent activity for staff -->
    <v-row v-if="isStaff">
      <v-col cols="12" md="8">
        <v-card class="rounded-xl" elevation="2">
          <v-card-title class="pa-4 pb-0 text-h6 font-weight-bold">Actividad Reciente</v-card-title>
          <v-list lines="two" class="pa-2">
            <v-list-item
              v-for="activity in recentActivity"
              :key="activity.id"
              :prepend-icon="activity.icon"
              :title="activity.title"
              :subtitle="activity.subtitle"
              rounded="lg"
              class="mb-1"
            >
              <template v-slot:append>
                <v-chip size="x-small" :color="activity.chipColor" label>{{ activity.time }}</v-chip>
              </template>
            </v-list-item>
          </v-list>
        </v-card>
      </v-col>

      <v-col cols="12" md="4">
        <v-card class="rounded-xl pa-4" elevation="2">
          <h3 class="text-h6 font-weight-bold mb-4">Citas de Hoy</h3>
          <v-timeline density="compact" side="end">
            <v-timeline-item
              v-for="appt in todayAppointments"
              :key="appt.time"
              :dot-color="appt.done ? 'success' : 'primary'"
              size="small"
            >
              <div class="font-weight-bold text-body-2">{{ appt.pet }}</div>
              <div class="text-caption text-medium-emphasis">{{ appt.time }} · {{ appt.owner }}</div>
            </v-timeline-item>
          </v-timeline>
        </v-card>
      </v-col>
    </v-row>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';
import AuthService from '../../services/AuthService';
import DashboardService from '../../services/DashboardService';
import EventBus from '../../services/EventBus';

const user = ref(null);
const overview = ref({
  stats: { clients: 0, pets: 0, consultations_today: 0, consultations_month: 0 },
  recent_activities: [],
  today_appointments: [],
});
const refreshInterval = ref(null);

const refreshDashboard = async () => {
  try {
    const data = await DashboardService.overview();
    overview.value = {
      stats: data.stats ?? overview.value.stats,
      recent_activities: data.recent_activities ?? [],
      today_appointments: data.today_appointments ?? [],
    };
  } catch (error) {
    console.error('Error loading dashboard overview', error);
  }
};

onMounted(() => {
  user.value = AuthService.getUser();
  refreshDashboard();
  EventBus.on('dashboard.refresh', refreshDashboard);
  refreshInterval.value = window.setInterval(refreshDashboard, 15000);
});

onBeforeUnmount(() => {
  EventBus.off('dashboard.refresh', refreshDashboard);
  if (refreshInterval.value) {
    window.clearInterval(refreshInterval.value);
  }
});

const userRole = computed(() => user.value?.role || 'client');
const isStaff = computed(() => ['admin', 'vet', 'receptionist'].includes(userRole.value));
const isClient = computed(() => userRole.value === 'client');

const roleLabel = computed(() => ({
  admin: 'Administrador', vet: 'Veterinario', receptionist: 'Recepcionista', client: 'Cliente'
}[userRole.value] || 'Usuario'));

const roleIcon = computed(() => ({
  admin: 'mdi-shield-crown', vet: 'mdi-stethoscope', receptionist: 'mdi-headset', client: 'mdi-account'
}[userRole.value] || 'mdi-account'));

const roleColor = computed(() => ({
  admin: 'error', vet: 'success', receptionist: 'warning', client: 'info'
}[userRole.value] || 'secondary'));

const welcomeMessage = computed(() => ({
  admin: 'Tienes acceso completo al sistema. Gestiona usuarios, clientes y toda la clínica.',
  vet: 'Revisa el historial clínico de tus pacientes y consultas del día.',
  receptionist: 'Administra citas, registra clientes y coordina la agenda de la clínica.',
  client: 'Consulta la información de tus mascotas y tus próximas citas veterinarias.'
}[userRole.value] || 'Bienvenido al sistema.'));

const stats = computed(() => [
  {
    label: 'Clientes',
    value: overview.value.stats.clients,
    icon: 'mdi-account-multiple',
    iconColor: 'info',
    bgColor: 'blue-lighten-5',
    trend: '+8 este mes',
  },
  {
    label: 'Mascotas',
    value: overview.value.stats.pets,
    icon: 'mdi-paw',
    iconColor: 'success',
    bgColor: 'green-lighten-5',
    trend: '+5 esta semana',
  },
  {
    label: 'Consultas Hoy',
    value: overview.value.stats.consultations_today,
    icon: 'mdi-calendar-check',
    iconColor: 'warning',
    bgColor: 'orange-lighten-5',
    trend: `${overview.value.stats.consultations_month} este mes`,
  },
  {
    label: 'Consultas Mes',
    value: overview.value.stats.consultations_month,
    icon: 'mdi-cash-multiple',
    iconColor: 'primary',
    bgColor: 'indigo-lighten-5',
    trend: 'Actualizado en vivo',
  },
]);

const recentActivity = computed(() => overview.value.recent_activities);
const todayAppointments = computed(() => overview.value.today_appointments);

const myPets = [
  { name: 'Rocky', breed: 'Labrador Retriever', avatar: 'https://placedog.net/48/48?id=1', status: 'Saludable', statusColor: 'success' },
  { name: 'Mia',   breed: 'Beagle', avatar: 'https://placedog.net/48/48?id=2', status: 'Vacuna pendiente', statusColor: 'warning' },
];
const myAppointments = [
  { date: '25 Jun, 10:00 AM', pet: 'Rocky', reason: 'Control anual', color: 'primary' },
  { date: '30 Jun, 3:30 PM',  pet: 'Mia',   reason: 'Vacuna antirrábica', color: 'warning' },
];
</script>
