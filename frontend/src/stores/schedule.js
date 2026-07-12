import { defineStore } from 'pinia'
import api from '@/api'

export const useScheduleStore = defineStore('schedule', {
  state: () => ({
    items: [],
    weekStart: null,
    loading: false
  }),

  actions: {
    async fetchWeek(childId, weekStart) {
      this.loading = true
      try {
        const params = {}
        if (childId) params.child_id = childId
        if (weekStart) params.week_start = weekStart
        const { data } = await api.get('/schedule', { params })
        this.items = data
        this.weekStart = weekStart
        return data
      } finally {
        this.loading = false
      }
    },

    async create(payload) {
      const { data } = await api.post('/schedule', payload)
      return data
    },

    async update(id, payload) {
      const { data } = await api.put(`/schedule/${id}`, payload)
      return data
    },

    async delete(id) {
      await api.delete(`/schedule/${id}`)
    },

    async complete(id) {
      const { data } = await api.post(`/schedule/${id}/complete`)
      return data
    }
  }
})
