<template>
  <v-container class="fill-height" max-width="500">
    <v-card class="w-100" elevation="10">
      <v-card-item>
        <v-card-title class="text-h4 text-center pa-4">{{ $t('auth.loginTitle') }}</v-card-title>
      </v-card-item>
      <v-card-text>
        <v-form @submit.prevent="handleLogin" validate-on="submit">
          <v-text-field
            v-model="form.email"
            :label="$t('auth.email')"
            type="email"
            prepend-inner-icon="mdi-email"
            :rules="[rules.required, rules.email]"
            required
          />
          <v-text-field
            v-model="form.password"
            :label="$t('auth.password')"
            type="password"
            prepend-inner-icon="mdi-lock"
            :rules="[rules.required]"
            required
          />
          <v-btn
            type="submit"
            color="primary"
            block
            size="large"
            :loading="authStore.loading"
            class="mt-4"
          >
            {{ $t('auth.login') }}
          </v-btn>
        </v-form>
      </v-card-text>
      <v-card-actions class="justify-center pb-2">
        <router-link to="/register" style="text-decoration: none;">
          {{ $t('auth.noAccount') }} {{ $t('auth.register') }}
        </router-link>
      </v-card-actions>
      <v-divider class="mx-4" />
      <div class="pa-4">
        <p class="text-caption text-center text-medium-emphasis mb-2">Тестові акаунти:</p>
        <div class="d-flex flex-column ga-2">
          <v-btn
            variant="outlined"
            color="primary"
            size="small"
            prepend-icon="mdi-shield-account"
            @click="fillTest('admin@kidstrainer.com', 'password')"
          >
            Admin — admin@kidstrainer.com
          </v-btn>
          <v-btn
            variant="outlined"
            color="secondary"
            size="small"
            prepend-icon="mdi-account"
            @click="fillTest('user@kidstrainer.com', 'password')"
          >
            User — user@kidstrainer.com
          </v-btn>
        </div>
        <p class="text-caption text-center text-medium-emphasis mt-2">Пароль для обох: <code>password</code></p>
      </div>
    </v-card>
  </v-container>
</template>

<script setup>
import { reactive } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const authStore = useAuthStore()

const form = reactive({
  email: '',
  password: ''
})

const rules = {
  required: v => !!v || 'Required',
  email: v => /.+@.+\..+/.test(v) || 'Invalid email'
}

async function handleLogin() {
  try {
    await authStore.login(form)
    router.push('/')
  } catch (error) {
    console.error('Login failed:', error)
  }
}

function fillTest(email, password) {
  form.email = email
  form.password = password
}
</script>
