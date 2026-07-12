import { defineStore } from 'pinia'
import api from '@/api'

export const useReminderStore = defineStore('reminder', {
  state: () => ({
    reminders: [],
    loading: false
  }),

  actions: {
    async fetchReminders() {
      this.loading = true
      try {
        const { data } = await api.get('/reminders')
        this.reminders = data
        return data
      } finally {
        this.loading = false
      }
    },

    async createReminder(payload) {
      const { data } = await api.post('/reminders', payload)
      this.reminders.push(data)
      return data
    },

    async updateReminder(id, payload) {
      const { data } = await api.put(`/reminders/${id}`, payload)
      const idx = this.reminders.findIndex(r => r.id === id)
      if (idx !== -1) this.reminders[idx] = data
      return data
    },

    async deleteReminder(id) {
      await api.delete(`/reminders/${id}`)
      this.reminders = this.reminders.filter(r => r.id !== id)
    },

    async toggleReminder(id) {
      const { data } = await api.post(`/reminders/${id}/toggle`)
      const idx = this.reminders.findIndex(r => r.id === id)
      if (idx !== -1) this.reminders[idx].enabled = data.enabled
      return data
    }
  }
})
