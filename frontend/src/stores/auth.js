import { defineStore } from 'pinia'
import api from '@/api'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: localStorage.getItem('auth_token') || null,
    loading: false
  }),

  getters: {
    isAuthenticated: (state) => !!state.token,
    isAdmin: (state) => state.user?.roles?.includes('admin') || false
  },

  actions: {
    async login(credentials) {
      this.loading = true
      try {
        const { data } = await api.post('/auth/login', credentials)
        this.token = data.token
        this.user = data.user
        localStorage.setItem('auth_token', data.token)
        return data
      } finally {
        this.loading = false
      }
    },

    async register(payload) {
      this.loading = true
      try {
        const { data } = await api.post('/auth/register', payload)
        this.token = data.token
        this.user = data.user
        localStorage.setItem('auth_token', data.token)
        return data
      } finally {
        this.loading = false
      }
    },

    async fetchUser() {
      if (!this.token) return null
      try {
        const { data } = await api.get('/auth/me')
        this.user = data
        return data
      } catch {
        this.logout()
        return null
      }
    },

    async updateProfile(payload) {
      const { data } = await api.put('/profile', payload)
      this.user = data
      return data
    },

    logout() {
      if (this.token) {
        api.post('/auth/logout').catch(() => {})
      }
      this.token = null
      this.user = null
      localStorage.removeItem('auth_token')
    }
  }
})
