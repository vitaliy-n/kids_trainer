import { defineStore } from 'pinia'
import api from '@/api'

export const useChildStore = defineStore('child', {
  state: () => ({
    children: [],
    activeChild: null,
    loading: false
  }),

  getters: {
    hasChildren: (state) => state.children.length > 0,
    childrenCount: (state) => state.children.length,
    activeAgeGroup: (state) => state.activeChild?.age_group || null,
  },

  actions: {
    async fetchChildren() {
      this.loading = true
      try {
        const { data } = await api.get('/children')
        this.children = data
        this.activeChild = data.find(c => c.is_active) || data[0] || null
        return data
      } finally {
        this.loading = false
      }
    },

    async fetchChild() {
      return this.fetchChildren()
    },

    async createChild(payload) {
      const { data } = await api.post('/children', payload)
      this.children.push(data)
      if (data.is_active) {
        this.activeChild = data
      }
      return data
    },

    async updateChild(id, payload) {
      const { data } = await api.put(`/children/${id}`, payload)
      const idx = this.children.findIndex(c => c.id === id)
      if (idx !== -1) this.children[idx] = data
      if (this.activeChild?.id === id) this.activeChild = data
      return data
    },

    async deleteChild(id) {
      await api.delete(`/children/${id}`)
      this.children = this.children.filter(c => c.id !== id)
      if (this.activeChild?.id === id) {
        this.activeChild = this.children.find(c => c.is_active) || this.children[0] || null
      }
    },

    async activateChild(id) {
      const { data } = await api.post(`/children/${id}/activate`)
      this.children.forEach(c => {
        c.is_active = c.id === id
      })
      this.activeChild = data
      return data
    },

    get child() {
      return this.activeChild
    },

    get hasChild() {
      return this.hasChildren
    },

    get ageGroup() {
      return this.activeAgeGroup
    }
  }
})
