<template>
  <div>
    <h1 class="text-h4 mb-4">Users</h1>
    <v-data-table :headers="headers" :items="items" :loading="loading">
      <template #item.roles="{ value }">
        <v-chip v-for="r in value" :key="r" size="small" color="primary">{{ r }}</v-chip>
      </template>
      <template #item.actions="{ item }">
        <v-btn size="small" @click="toggleAdmin(item)">
          {{ item.roles?.includes('admin') ? 'Remove Admin' : 'Make Admin' }}
        </v-btn>
      </template>
    </v-data-table>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '@/api'

const items = ref([])
const loading = ref(false)
const headers = [
  { title: 'ID', key: 'id' },
  { title: 'Name', key: 'name' },
  { title: 'Email', key: 'email' },
  { title: 'Roles', key: 'roles' },
  { title: 'Actions', key: 'actions', sortable: false }
]

onMounted(() => fetchData())

async function fetchData() {
  loading.value = true
  try {
    const { data } = await api.get('/admin/users')
    items.value = data.data || data
  } finally {
    loading.value = false
  }
}

async function toggleAdmin(user) {
  await api.post(`/admin/users/${user.id}/toggle-admin`)
  await fetchData()
}
</script>
