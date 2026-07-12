import { defineStore } from 'pinia'
import api from '@/api'

export const usePlanStore = defineStore('plan', {
  state: () => ({
    plans: [],
    templates: [],
    activePlan: null,
    currentPlan: null,
    progress: null,
    loading: false
  }),

  getters: {
    hasActivePlan: (state) => state.plans.some(p => p.status === 'active'),
    activePlans: (state) => state.plans.filter(p => p.status === 'active'),
  },

  actions: {
    async fetchTemplates() {
      const { data } = await api.get('/plans/templates')
      this.templates = data
      return data
    },

    async fetchPlans(childId) {
      this.loading = true
      try {
        const params = childId ? { child_id: childId } : {}
        const { data } = await api.get('/plans', { params })
        this.plans = data
        this.activePlan = data.find(p => p.status === 'active') || null
        return data
      } finally {
        this.loading = false
      }
    },

    async createPlan(payload) {
      const { data } = await api.post('/plans', payload)
      this.plans.unshift(data)
      if (data.status === 'active' && !this.activePlan) {
        this.activePlan = data
      }
      return data
    },

    async fetchPlan(id) {
      this.loading = true
      try {
        const { data } = await api.get(`/plans/${id}`)
        this.currentPlan = data
        return data
      } finally {
        this.loading = false
      }
    },

    async updatePlanStatus(id, status) {
      const { data } = await api.put(`/plans/${id}`, { status })
      const idx = this.plans.findIndex(p => p.id === id)
      if (idx !== -1) this.plans[idx] = data
      if (this.currentPlan?.id === id) this.currentPlan = { ...this.currentPlan, ...data }
      return data
    },

    async deletePlan(id) {
      await api.delete(`/plans/${id}`)
      this.plans = this.plans.filter(p => p.id !== id)
      if (this.currentPlan?.id === id) this.currentPlan = null
    },

    async markDayComplete(planId, dayId) {
      await api.post(`/plans/${planId}/days/${dayId}/complete`)
      if (this.currentPlan?.id === planId) {
        const day = this.currentPlan.days?.find(d => d.id === dayId)
        if (day) {
          day.is_completed = true
          day.exercises?.forEach(e => e.is_completed = true)
        }
      }
    },

    async markExerciseComplete(planId, dayId, exerciseId) {
      const { data } = await api.post(`/plans/${planId}/days/${dayId}/exercises/${exerciseId}/complete`)
      if (this.currentPlan?.id === planId) {
        const day = this.currentPlan.days?.find(d => d.id === dayId)
        if (day) {
          const ex = day.exercises?.find(e => e.id === exerciseId)
          if (ex) ex.is_completed = true
          if (data.day_completed) {
            day.is_completed = true
            day.exercises?.forEach(e => e.is_completed = true)
          }
        }
      }
      return data
    },

    async fetchProgress(id) {
      const { data } = await api.get(`/plans/${id}/progress`)
      this.progress = data
      return data
    }
  }
})
