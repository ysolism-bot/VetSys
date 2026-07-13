<template>
  <v-container fluid class="fill-height register-container">
    <v-row align="center" justify="center" class="fill-height">
      <v-col cols="12" sm="10" md="7" lg="5">
        <v-card class="elevation-12 rounded-xl register-card pa-8">

          <!-- Header -->
          <div class="text-center mb-6">
            <v-icon size="56" color="primary" class="mb-3">mdi-paw</v-icon>
            <h1 class="text-h4 font-weight-bold text-primary">VetSys</h1>
            <p class="text-subtitle-1 text-medium-emphasis">Crea tu cuenta</p>
          </div>

          <!-- Error alert -->
          <v-alert
            v-if="errorMsg"
            type="error"
            variant="tonal"
            class="mb-4 rounded-lg"
            closable
            @click:close="errorMsg = ''"
          >
            {{ errorMsg }}
          </v-alert>

          <!-- Success step -->
          <v-slide-y-transition>
            <div v-if="registered" class="text-center py-6">
              <v-icon size="72" color="success" class="mb-4">mdi-check-circle</v-icon>
              <h2 class="text-h5 font-weight-bold mb-2">¡Cuenta creada!</h2>
              <p class="text-medium-emphasis mb-4">
                Bienvenido a VetSys como <strong>{{ RoleConfig.getLabel(userData.role) }}</strong>
              </p>
              <v-btn color="primary" variant="elevated" @click="goToDashboard" :loading="redirecting">
                Ir al Panel
              </v-btn>
            </div>
          </v-slide-y-transition>

          <v-form v-if="!registered" @submit.prevent="handleRegister" ref="form">

            <!-- Step 1: Rol selector -->
            <div class="mb-4">
              <p class="text-subtitle-2 font-weight-bold text-primary mb-3">
                <v-icon size="18" class="mr-1">mdi-account-badge</v-icon>
                Selecciona tu rol en la clínica
              </p>

              <v-row dense>
                <v-col cols="12" sm="4" v-for="role in availableRoles" :key="role.value">
                  <v-card
                    class="role-card rounded-xl pa-3 text-center"
                    :class="{ 'role-card--selected': userData.role === role.value }"
                    :color="userData.role === role.value ? role.color : ''"
                    :variant="userData.role === role.value ? 'elevated' : 'outlined'"
                    @click="userData.role = role.value"
                    style="cursor: pointer; transition: all 0.25s ease;"
                  >
                    <v-icon
                      :icon="role.icon"
                      size="32"
                      :color="userData.role === role.value ? 'white' : role.color"
                      class="mb-1"
                    />
                    <div
                      class="text-body-2 font-weight-bold"
                      :class="userData.role === role.value ? 'text-white' : ''"
                    >
                      {{ role.label }}
                    </div>
                    <div
                      class="text-caption"
                      :class="userData.role === role.value ? 'text-white' : 'text-medium-emphasis'"
                      style="font-size: 10px; line-height: 1.2;"
                    >
                      {{ role.description }}
                    </div>
                  </v-card>
                </v-col>
              </v-row>
            </div>

            <v-divider class="mb-4" />

            <!-- Step 2: User data -->
            <v-text-field
              v-model="userData.name"
              label="Nombre Completo"
              prepend-inner-icon="mdi-account-outline"
              variant="outlined"
              color="primary"
              :rules="[v => !!v || 'El nombre es requerido']"
              required
              class="mb-2"
              rounded="lg"
            />

            <v-text-field
              v-model="userData.email"
              label="Correo Electrónico"
              prepend-inner-icon="mdi-email-outline"
              variant="outlined"
              color="primary"
              :rules="[v => !!v || 'El correo es requerido', v => /.+@.+\..+/.test(v) || 'Correo inválido']"
              required
              class="mb-2"
              rounded="lg"
            />

            <v-text-field
              v-model="userData.password"
              label="Contraseña"
              prepend-inner-icon="mdi-lock-outline"
              :append-inner-icon="showPassword ? 'mdi-eye-off' : 'mdi-eye'"
              @click:append-inner="showPassword = !showPassword"
              :type="showPassword ? 'text' : 'password'"
              variant="outlined"
              color="primary"
              :rules="[v => !!v || 'La contraseña es requerida', v => v.length >= 8 || 'Mínimo 8 caracteres']"
              required
              class="mb-6"
              rounded="lg"
            />

            <v-btn
              type="submit"
              block
              :color="selectedRoleConfig.color"
              size="x-large"
              class="rounded-lg text-none font-weight-bold shadow-btn mb-4"
              :loading="isLoading"
              elevation="4"
            >
              <v-icon start>{{ selectedRoleConfig.icon }}</v-icon>
              Registrarme como {{ selectedRoleConfig.label }}
            </v-btn>

            <div class="text-center">
              <span class="text-medium-emphasis">¿Ya tienes cuenta? </span>
              <router-link to="/login" class="text-primary font-weight-bold text-decoration-none">
                Inicia Sesión
              </router-link>
            </div>
          </v-form>
        </v-card>
      </v-col>
    </v-row>
  </v-container>
</template>

<script setup>
import { ref, reactive, computed } from 'vue';
import { useRouter } from 'vue-router';
import AuthService from '../services/AuthService';
import RoleConfig  from '../services/RoleConfig';

const router      = useRouter();
const form        = ref(null);
const isLoading   = ref(false);
const redirecting = ref(false);
const errorMsg    = ref('');
const showPassword = ref(false);
const registered  = ref(false);

// Roles disponibles para registro (sin admin)
const availableRoles = RoleConfig.getRegistrableRoles();

const userData = reactive({
  name:     '',
  email:    '',
  password: '',
  role:     'client',   // valor por defecto
});

// Config del rol actualmente seleccionado
const selectedRoleConfig = computed(() => RoleConfig.get(userData.role));

const handleRegister = async () => {
  const { valid } = await form.value.validate();
  if (!valid) return;

  isLoading.value = true;
  errorMsg.value  = '';

  try {
    await AuthService.register(userData);
    registered.value = true;
  } catch (error) {
    if (error.response?.status === 422) {
      const errors = error.response.data?.errors;
      errorMsg.value = errors?.email?.[0] ?? 'Los datos proporcionados no son válidos.';
    } else {
      errorMsg.value = error.response?.data?.message ?? 'Error de conexión. Inténtalo de nuevo.';
    }
  } finally {
    isLoading.value = false;
  }
};

const goToDashboard = () => {
  redirecting.value = true;
  router.push({ name: 'Dashboard' });
};
</script>

<style scoped>
.register-container {
  background: linear-gradient(135deg, #f8fbfd 0%, #e6f0fa 100%);
  min-height: 100vh;
}

.register-card {
  background: rgba(255, 255, 255, 0.98);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.3);
}

.role-card {
  user-select: none;
  min-height: 100px;
}

.role-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 16px rgba(0,0,0,0.12) !important;
}

.role-card--selected {
  transform: translateY(-3px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.2) !important;
}

.shadow-btn {
  transition: transform 0.2s, box-shadow 0.2s;
}

.shadow-btn:hover {
  transform: translateY(-2px);
}
</style>
