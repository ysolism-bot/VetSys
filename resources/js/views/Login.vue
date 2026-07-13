<template>
  <v-container fluid class="fill-height login-container">
    <v-row align="center" justify="center" class="fill-height">
      <v-col cols="12" sm="8" md="5" lg="4">
        <v-card class="elevation-12 rounded-xl login-card pa-8">

          <!-- Header -->
          <div class="text-center mb-6">
            <v-icon size="56" color="primary" class="mb-3">mdi-paw</v-icon>
            <h1 class="text-h4 font-weight-bold text-primary">VetSys</h1>
            <p class="text-subtitle-1 text-medium-emphasis">Gestión Integral Veterinaria</p>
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

          <!-- Role welcome splash (shown after login) -->
          <v-slide-y-transition>
            <div v-if="loginSuccess" class="text-center py-4 mb-4 rounded-xl role-splash" :style="{ background: roleConfig?.gradient }">
              <v-icon :icon="roleConfig?.icon" color="white" size="48" class="mb-2" />
              <h2 class="text-h6 font-weight-bold text-white">¡Bienvenido!</h2>
              <p class="text-white text-body-2 opacity-80 mb-0">
                Accediendo como <strong>{{ roleConfig?.label }}</strong>
              </p>
              <v-progress-linear indeterminate color="white" class="mt-3 rounded" />
            </div>
          </v-slide-y-transition>

          <!-- Login form -->
          <v-form v-if="!loginSuccess" @submit.prevent="handleLogin" ref="form">
            <v-text-field
              v-model="credentials.email"
              label="Correo Electrónico"
              prepend-inner-icon="mdi-email-outline"
              variant="outlined"
              color="primary"
              :rules="[v => !!v || 'El correo es requerido', v => /.+@.+\..+/.test(v) || 'Correo inválido']"
              required
              class="mb-2"
              rounded="lg"
              autocomplete="email"
            />

            <v-text-field
              v-model="credentials.password"
              label="Contraseña"
              prepend-inner-icon="mdi-lock-outline"
              :append-inner-icon="showPassword ? 'mdi-eye-off' : 'mdi-eye'"
              @click:append-inner="showPassword = !showPassword"
              :type="showPassword ? 'text' : 'password'"
              variant="outlined"
              color="primary"
              :rules="[v => !!v || 'La contraseña es requerida']"
              required
              class="mb-2"
              rounded="lg"
              autocomplete="current-password"
            />

            <!-- Quick login hint chips -->
            <div class="mb-4">
              <p class="text-caption text-medium-emphasis mb-2">Acceso rápido (demo):</p>
              <div class="d-flex flex-wrap ga-1">
                <v-chip
                  v-for="demo in demoAccounts"
                  :key="demo.email"
                  size="small"
                  :color="demo.color"
                  variant="tonal"
                  style="cursor: pointer;"
                  @click="fillDemo(demo)"
                >
                  <v-icon start size="12">{{ demo.icon }}</v-icon>
                  {{ demo.label }}
                </v-chip>
              </div>
            </div>

            <v-btn
              type="submit"
              block
              color="primary"
              size="x-large"
              class="rounded-lg text-none font-weight-bold shadow-btn mb-4"
              :loading="isLoading"
              elevation="4"
            >
              Iniciar Sesión
            </v-btn>

            <div class="text-center">
              <span class="text-medium-emphasis">¿No tienes cuenta? </span>
              <router-link to="/register" class="text-primary font-weight-bold text-decoration-none">
                Regístrate
              </router-link>
            </div>
          </v-form>
        </v-card>
      </v-col>
    </v-row>
  </v-container>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { useRouter } from 'vue-router';
import AuthService from '../services/AuthService';
import RoleConfig  from '../services/RoleConfig';

const router       = useRouter();
const form         = ref(null);
const isLoading    = ref(false);
const errorMsg     = ref('');
const showPassword = ref(false);
const loginSuccess = ref(false);
const roleConfig   = ref(null);

const credentials = reactive({
  email:    '',
  password: '',
});

// Cuentas demo para facilitar las pruebas
const demoAccounts = [
  { label: 'Admin',        email: 'admin@vetsys.com',         password: 'password', color: 'error',   icon: 'mdi-shield-crown' },
  { label: 'Cliente',      email: 'test@example.com',         password: 'password', color: 'info',    icon: 'mdi-account' },
];

const fillDemo = (demo) => {
  credentials.email    = demo.email;
  credentials.password = demo.password;
};

const handleLogin = async () => {
  const { valid } = await form.value.validate();
  if (!valid) return;

  isLoading.value = true;
  errorMsg.value  = '';

  try {
    const result = await AuthService.login(credentials);

    // Muestra el splash de rol antes de redirigir
    roleConfig.value   = RoleConfig.get(result.user?.role ?? 'client');
    loginSuccess.value = true;

    // Redirige tras 1.5 segundos para que el usuario vea su rol
    setTimeout(() => {
      router.push({ name: 'Dashboard' });
    }, 1500);

  } catch (error) {
    errorMsg.value = error.response?.data?.message ?? 'Credenciales incorrectas. Inténtalo de nuevo.';
  } finally {
    isLoading.value = false;
  }
};
</script>

<style scoped>
.login-container {
  background: linear-gradient(135deg, #f0f4f8 0%, #d9e2ec 100%);
  min-height: 100vh;
}

.login-card {
  background: rgba(255, 255, 255, 0.97);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.3);
}

.role-splash {
  border-radius: 16px;
  padding: 20px;
  animation: fadeIn 0.4s ease;
}

@keyframes fadeIn {
  from { opacity: 0; transform: scale(0.95); }
  to   { opacity: 1; transform: scale(1); }
}

.shadow-btn {
  box-shadow: 0 8px 20px rgba(13, 71, 161, 0.3) !important;
  transition: transform 0.2s, box-shadow 0.2s;
}

.shadow-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 24px rgba(13, 71, 161, 0.4) !important;
}
</style>
