<template>
  <div class="p-6">
    <h1 class="text-2xl font-bold mb-6">📅 Citas</h1>

    <!-- Formulario nueva cita -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
      <h2 class="text-lg font-semibold mb-4">Nueva Cita</h2>
      <div class="grid grid-cols-2 gap-4">
        <input v-model="form.client_id" type="number" placeholder="ID del cliente"
          class="border rounded p-2" />
        <input v-model="form.pet_id" type="number" placeholder="ID de la mascota"
          class="border rounded p-2" />
        <input v-model="form.appointment_date" type="datetime-local"
          class="border rounded p-2" />
        <input v-model="form.reason" type="text" placeholder="Motivo de consulta"
          class="border rounded p-2" />
        <select v-model="form.status" class="border rounded p-2">
          <option value="pendiente">Pendiente</option>
          <option value="completada">Completada</option>
          <option value="cancelada">Cancelada</option>
        </select>
        <button @click="saveAppointment"
          class="bg-blue-600 text-white rounded p-2 hover:bg-blue-700">
          Guardar Cita
        </button>
      </div>
    </div>

    <!-- Lista de citas -->
    <div class="bg-white rounded-lg shadow">
      <table class="w-full">
        <thead class="bg-gray-100">
          <tr>
            <th class="p-3 text-left">Fecha</th>
            <th class="p-3 text-left">Motivo</th>
            <th class="p-3 text-left">Estado</th>
            <th class="p-3 text-left">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="apt in appointments" :key="apt.id" class="border-t">
            <td class="p-3">{{ formatDate(apt.appointment_date) }}</td>
            <td class="p-3">{{ apt.reason }}</td>
            <td class="p-3">
              <span :class="statusColor(apt.status)" class="px-2 py-1 rounded-full text-sm">
                {{ apt.status }}
              </span>
            </td>
            <td class="p-3">
              <button @click="deleteAppointment(apt.id)"
                class="text-red-500 hover:text-red-700">Eliminar</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>
import AppointmentService from '../services/AppointmentService.js';

export default {
  data() {
    return {
      appointments: [],
      form: {
        client_id: '',
        pet_id: '',
        appointment_date: '',
        reason: '',
        status: 'pendiente'
      }
    };
  },
  mounted() {
    this.loadAppointments();
  },
  methods: {
    async loadAppointments() {
      const res = await AppointmentService.getAll();
      this.appointments = res.data;
    },
    async saveAppointment() {
      await AppointmentService.create(this.form);
      this.form = { client_id: '', pet_id: '', appointment_date: '', reason: '', status: 'pendiente' };
      this.loadAppointments();
    },
    async deleteAppointment(id) {
      await AppointmentService.delete(id);
      this.loadAppointments();
    },
    formatDate(date) {
      return new Date(date).toLocaleString('es-PE');
    },
    statusColor(status) {
      return {
        'pendiente': 'bg-yellow-100 text-yellow-800',
        'completada': 'bg-green-100 text-green-800',
        'cancelada': 'bg-red-100 text-red-800',
      }[status];
    }
  }
};
</script>