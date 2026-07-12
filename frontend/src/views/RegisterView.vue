<template>
  <v-container class="fill-height" max-width="500">
    <v-card class="w-100" elevation="10">
      <v-card-item>
        <v-card-title class="text-h4 text-center pa-4">{{ $t('auth.registerTitle') }}</v-card-title>
      </v-card-item>
      <v-card-text>
        <v-form @submit.prevent="handleRegister" validate-on="submit">
          <v-text-field
            v-model="form.name"
            :label="$t('auth.name')"
            prepend-inner-icon="mdi-account"
            :rules="[rules.required]"
            required
          />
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
            :rules="[rules.required, rules.minLength]"
            required
          />
          <v-text-field
            v-model="form.password_confirmation"
            :label="$t('auth.confirmPassword')"
            type="password"
            prepend-inner-icon="mdi-lock-check"
            :rules="[rules.required, rules.match]"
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
            {{ $t('auth.register') }}
          </v-btn>
        </v-form>
      </v-card-text>
      <v-card-actions class="justify-center pb-4">
        <router-link to="/login" style="text-decoration: none;">
          {{ $t('auth.haveAccount') }} {{ $t('auth.login') }}
        </router-link>
      </v-card-actions>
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
  name: '',
  email: '',
  password: '',
  password_confirmation: ''
})

const rules = {
  required: v => !!v || 'Required',
  email: v => /.+@.+\..+/.test(v) || 'Invalid email',
  minLength: v => v.length >= 8 || 'Min 8 characters',
  match: v => v === form.password || 'Passwords do not match'
}

async function handleRegister() {
  try {
    await authStore.register(form)
    router.push('/child')
  } catch (error) {
    console.error('Registration failed:', error)
  }
}
</script>
