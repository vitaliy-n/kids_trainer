import { defineStore } from 'pinia'
import api from '@/api'

export const useExerciseStore = defineStore('exercise', {
  state: () => ({
    exercises: [],
    currentExercise: null,
    programs: [],
    currentProgram: null,
    loading: false,
    filters: {
      category: null,
      age_group: null,
      difficulty: null
    }
  }),

  actions: {
    async fetchExercises(params = {}) {
      this.loading = true
      try {
        const { data } = await api.get('/exercises', { params: { ...this.filters, ...params } })
        this.exercises = data.data || data
        return this.exercises
      } finally {
        this.loading = false
      }
    },

    async fetchExercise(id) {
      this.loading = true
      try {
        const { data } = await api.get(`/exercises/${id}`)
        this.currentExercise = data
        return data
      } finally {
        this.loading = false
      }
    },

    async logExercise(id, payload) {
      const { data } = await api.post(`/exercises/${id}/log`, payload)
      return data
    },

    async fetchPrograms(params = {}) {
      this.loading = true
      try {
        const { data } = await api.get('/programs', { params })
        this.programs = data.data || data
        return this.programs
      } finally {
        this.loading = false
      }
    },

    async fetchProgram(id) {
      this.loading = true
      try {
        const { data } = await api.get(`/programs/${id}`)
        this.currentProgram = data
        return data
      } finally {
        this.loading = false
      }
    }
  }
})
