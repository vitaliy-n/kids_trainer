import { defineStore } from 'pinia'
import api from '@/api'

export const useCourseStore = defineStore('course', {
  state: () => ({
    courses: [],
    myCourses: [],
    currentCourse: null,
    enrollments: [],
    currentEnrollment: null,
    loading: false
  }),

  actions: {
    async fetchCourses() {
      this.loading = true
      try {
        const { data } = await api.get('/courses')
        this.courses = data
        return data
      } finally {
        this.loading = false
      }
    },

    async fetchMyCourses() {
      const { data } = await api.get('/courses/my')
      this.myCourses = data
      return data
    },

    async fetchCourse(id) {
      this.loading = true
      try {
        const { data } = await api.get(`/courses/${id}`)
        this.currentCourse = data
        return data
      } finally {
        this.loading = false
      }
    },

    async createCourse(payload) {
      const { data } = await api.post('/courses', payload)
      return data
    },

    async updateCourse(id, payload) {
      const { data } = await api.put(`/courses/${id}`, payload)
      return data
    },

    async deleteCourse(id) {
      await api.delete(`/courses/${id}`)
    },

    async addModule(courseId, payload) {
      const { data } = await api.post(`/courses/${courseId}/modules`, payload)
      return data
    },

    async deleteModule(courseId, moduleId) {
      await api.delete(`/courses/${courseId}/modules/${moduleId}`)
    },

    async fetchEnrollments(childId) {
      const params = childId ? { child_id: childId } : {}
      const { data } = await api.get('/enrollments', { params })
      this.enrollments = data
      return data
    },

    async enroll(courseId, childId) {
      const { data } = await api.post('/enrollments', { course_id: courseId, child_id: childId })
      return data
    },

    async fetchEnrollment(id) {
      this.loading = true
      try {
        const { data } = await api.get(`/enrollments/${id}`)
        this.currentEnrollment = data
        return data
      } finally {
        this.loading = false
      }
    },

    async startModule(enrollmentId, moduleId) {
      const { data } = await api.post(`/enrollments/${enrollmentId}/modules/${moduleId}/start`)
      return data
    },

    async completeModule(enrollmentId, moduleId) {
      const { data } = await api.post(`/enrollments/${enrollmentId}/modules/${moduleId}/complete`)
      return data
    },

    async updateEnrollmentStatus(id, status) {
      const { data } = await api.put(`/enrollments/${id}/status`, { status })
      return data
    }
  }
})
