<template>
  <v-app>
    <v-app-bar v-if="authStore.isAuthenticated" color="primary">
      <v-app-bar-nav-icon @click="drawer = !drawer" />
      <v-app-bar-title>{{ $t('app.title') }}</v-app-bar-title>
      <v-spacer />
      <ChildSwitcher />
      <v-menu offset="10">
        <template #activator="{ props }">
          <v-btn v-bind="props" icon="mdi-account" variant="text" />
        </template>
        <v-list min-width="200">
          <v-list-item to="/settings" prepend-icon="mdi-cog">
            <v-list-item-title>{{ $t('nav.settings') }}</v-list-item-title>
          </v-list-item>
          <v-list-item v-if="authStore.isAdmin" to="/admin" prepend-icon="mdi-shield-account">
            <v-list-item-title>{{ $t('nav.admin') }}</v-list-item-title>
          </v-list-item>
          <v-divider />
          <v-list-item @click="logout" prepend-icon="mdi-logout">
            <v-list-item-title>{{ $t('auth.logout') }}</v-list-item-title>
          </v-list-item>
        </v-list>
      </v-menu>
    </v-app-bar>

    <v-navigation-drawer v-if="authStore.isAuthenticated" v-model="drawer">
      <v-list>
        <v-list-item to="/" prepend-icon="mdi-home">
          <v-list-item-title>{{ $t('nav.home') }}</v-list-item-title>
        </v-list-item>
        <v-list-item to="/children" prepend-icon="mdi-account-child">
          <v-list-item-title>{{ $t('nav.child') }}</v-list-item-title>
        </v-list-item>
        <v-list-item to="/plans" prepend-icon="mdi-clipboard-list-outline">
          <v-list-item-title>{{ $t('nav.plans') }}</v-list-item-title>
        </v-list-item>
        <v-list-item to="/calendar" prepend-icon="mdi-calendar-week">
          <v-list-item-title>{{ $t('nav.calendar') }}</v-list-item-title>
        </v-list-item>
        <v-list-item to="/courses" prepend-icon="mdi-school">
          <v-list-item-title>{{ $t('nav.courses') }}</v-list-item-title>
        </v-list-item>
        <v-list-item to="/programs" prepend-icon="mdi-format-list-bulleted">
          <v-list-item-title>{{ $t('nav.programs') }}</v-list-item-title>
        </v-list-item>
        <v-list-item to="/exercises" prepend-icon="mdi-run">
          <v-list-item-title>{{ $t('nav.exercises') }}</v-list-item-title>
        </v-list-item>
        <v-list-item to="/progress" prepend-icon="mdi-chart-line">
          <v-list-item-title>{{ $t('nav.progress') }}</v-list-item-title>
        </v-list-item>
        <v-list-item to="/checklists" prepend-icon="mdi-clipboard-check">
          <v-list-item-title>{{ $t('nav.checklists') }}</v-list-item-title>
        </v-list-item>
        <v-list-item to="/articles" prepend-icon="mdi-book-open">
          <v-list-item-title>{{ $t('nav.articles') }}</v-list-item-title>
        </v-list-item>
        <v-list-item to="/achievements" prepend-icon="mdi-trophy">
          <v-list-item-title>{{ $t('nav.achievements') }}</v-list-item-title>
        </v-list-item>
      </v-list>
    </v-navigation-drawer>

    <v-main>
      <v-container>
        <router-view />
      </v-container>
    </v-main>
  </v-app>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useChildStore } from '@/stores/child'
import ChildSwitcher from '@/components/ChildSwitcher.vue'

const authStore = useAuthStore()
const childStore = useChildStore()
const drawer = ref(false)

onMounted(async () => {
  if (authStore.token && !authStore.user) {
    await authStore.fetchUser()
  }
  if (authStore.isAuthenticated) {
    try {
      await childStore.fetchChildren()
    } catch {}
  }
})

function logout() {
  authStore.logout()
  window.location.href = '/login'
}
</script>
