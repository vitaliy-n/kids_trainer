<template>
  <div>
    <div class="d-flex justify-space-between align-center mb-4">
      <h1 class="text-h4">Checklists</h1>
      <v-btn color="primary" prepend-icon="mdi-plus" @click="openDialog()">Create</v-btn>
    </div>
    <v-data-table :headers="headers" :items="items" :loading="loading" @click:row="(_, { item }) => openDialog(item)">
      <template #item.actions="{ item }">
        <v-icon small @click.stop="deleteItem(item)">mdi-delete</v-icon>
      </template>
    </v-data-table>

    <v-dialog v-model="dialog" max-width="600">
      <v-card>
        <v-card-title>{{ editingItem?.id ? 'Edit Checklist Item' : 'New Checklist Item' }}</v-card-title>
        <v-card-text>
          <v-text-field v-model="form.description" label="Description" />
          <v-select v-model="form.category" :items="categories" label="Category" />
          <v-select v-model="form.age_group" :items="ageGroups" label="Age Group" />
        </v-card-text>
        <v-card-actions>
          <v-spacer />
          <v-btn @click="dialog = false">Cancel</v-btn>
          <v-btn color="primary" @click="save" :loading="saving">Save</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import api from '@/api'

const items = ref([])
const loading = ref(false)
const dialog = ref(false)
const saving = ref(false)
const editingItem = ref(null)

const form = reactive({ description: '', category: '', age_group: '' })
const headers = [
  { title: 'Description', key: 'description' },
  { title: 'Category', key: 'category' },
  { title: 'Age Group', key: 'age_group' },
  { title: 'Actions', key: 'actions', sortable: false }
]
const categories = ['motor', 'coordination', 'neuro', 'sensory', 'speech', 'social']
const ageGroups = ['0-6m', '6-12m', '1-2y', '2-3y', '3-4y', '4-5y']

onMounted(() => fetchData())

async function fetchData() {
  loading.value = true
  try {
    const { data } = await api.get('/admin/checklists')
    items.value = data.data || data
  } finally {
    loading.value = false
  }
}

function openDialog(item = null) {
  editingItem.value = item
  Object.assign(form, item || { description: '', category: '', age_group: '' })
  dialog.value = true
}

async function save() {
  saving.value = true
  try {
    if (editingItem.value?.id) {
      await api.put(`/admin/checklists/${editingItem.value.id}`, form)
    } else {
      await api.post('/admin/checklists', form)
    }
    dialog.value = false
    await fetchData()
  } finally {
    saving.value = false
  }
}

async function deleteItem(item) {
  if (!confirm(`Delete "${item.description}"?`)) return
  await api.delete(`/admin/checklists/${item.id}`)
  await fetchData()
}
</script>
