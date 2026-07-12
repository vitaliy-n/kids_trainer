import { defineStore } from 'pinia'
import api from '@/api'

export const useProgressStore = defineStore('progress', {
  state: () => ({
    progress: null,
    calendar: [],
    loading: false
  }),

  actions: {
    async fetchProgress() {
      this.loading = true
      try {
        const { data } = await api.get('/progress')
        this.progress = data
        return data
      } finally {
        this.loading = false
      }
    },

    async fetchCalendar(params = {}) {
      this.loading = true
      try {
        const { data } = await api.get('/progress/calendar', { params })
        this.calendar = data
        return data
      } finally {
        this.loading = false
      }
    }
  }
})
