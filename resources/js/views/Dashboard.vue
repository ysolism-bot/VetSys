<template>
  <v-layout class="fill-height">

    <!-- ═══════════════ NAVIGATION DRAWER ═══════════════ -->
    <v-navigation-drawer
      v-model="drawer"
      :rail="rail"
      expand-on-hover
      permanent
      color="primary"
      elevation="4"
    >
      <!-- User profile header -->
      <v-list>
        <v-list-item
          :prepend-avatar="avatarUrl"
          :title="user?.name || 'Usuario'"
          :subtitle="user?.email"
          nav
        >
          <template v-slot:append>
            <v-chip
              :color="roleChipColor"
              size="x-small"
              label
              class="text-uppercase font-weight-bold"
            >
              {{ roleLabel }}
            </v-chip>
          </template>
        </v-list-item>
      </v-list>

      <v-divider color="white" opacity="0.3" />

      <!-- Navigation items from RoleConfig (OOP) -->
      <v-list density="compact" nav class="mt-2">
        <template v-for="item in navItems" :key="item.name">
          <v-list-item
            :prepend-icon="item.icon"
            :title="item.title"
            :to="item.path"
            :value="item.name"
            rounded="lg"
            active-class="bg-white text-primary font-weight-bold"
            class="text-white mb-1"
          />
        </template>
      </v-list>

      <!-- Logout at bottom -->
      <template v-slot:append>
        <v-divider color="white" opacity="0.3" class="mb-2" />
        <div class="pa-2">
          <v-btn
            block
            variant="tonal"
            color="error"
            prepend-icon="mdi-logout"
            @click="handleLogout"
            class="justify-start"
            :loading="loggingOut"
          >
            Cerrar Sesión
          </v-btn>
        </div>
      </template>
    </v-navigation-drawer>

    <!-- ═══════════════ APP BAR ═══════════════ -->
    <v-app-bar elevation="1" color="surface">
      <v-app-bar-title>
        <div class="d-flex align-center ga-2">
          <v-icon color="primary" size="28">mdi-paw</v-icon>
          <span class="text-primary font-weight-bold text-h6">VetSys</span>
          <span class="text-medium-emphasis text-body-2">— {{ currentPageTitle }}</span>
        </div>
      </v-app-bar-title>

      <template v-slot:append>
        <v-btn icon="mdi-bell-outline" variant="text" color="primary" />
        <v-avatar color="primary" size="36" class="mr-2" style="cursor:pointer;">
          <span class="text-white text-body-2 font-weight-bold">{{ userInitials }}</span>
        </v-avatar>
      </template>
    </v-app-bar>

    <!-- ═══════════════ MAIN CONTENT ═══════════════ -->
    <v-main class="bg-grey-lighten-4" style="min-height:100vh;">
      <v-container fluid class="pa-6">
        <router-view />
      </v-container>
    </v-main>

  </v-layout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import AuthService from '../services/AuthService';
import RoleConfig  from '../services/RoleConfig';

const router = useRouter();
const route  = useRoute();
const user   = ref(null);
const drawer = ref(true);
const rail   = ref(false);
const loggingOut = ref(false);

const userRole = computed(() => user.value?.role || 'client');

// Delegamos todo al RoleConfig OOP — sin listas hardcodeadas aquí
const navItems       = computed(() => RoleConfig.getNavItems(userRole.value));
const roleLabel      = computed(() => RoleConfig.getLabel(userRole.value));
const roleChipColor  = computed(() => RoleConfig.getColor(userRole.value));
const roleIcon       = computed(() => RoleConfig.getIcon(userRole.value));

const avatarUrl = computed(() =>
  `https://ui-avatars.com/api/?name=${encodeURIComponent(user.value?.name || 'U')}&background=ffffff&color=0D47A1&bold=true`
);

const userInitials = computed(() => {
  if (!user.value?.name) return 'U';
  return user.value.name.split(' ').map(n => n[0]).slice(0, 2).join('').toUpperCase();
});

const currentPageTitle = computed(() => {
  const matched = navItems.value.find(item => route.name === item.name);
  return matched?.title || 'Panel';
});

onMounted(() => {
  user.value = AuthService.getUser();
});

const handleLogout = async () => {
  loggingOut.value = true;
  await AuthService.logout();
  router.push({ name: 'Login' });
};
</script>
