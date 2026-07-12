<template>
  <div>
    <div class="d-flex justify-space-between align-center mb-4">
      <h1 class="text-h4">Badges</h1>
      <v-btn color="primary" prepend-icon="mdi-plus" @click="openDialog()">Create</v-btn>
    </div>
    <v-data-table :headers="headers" :items="items" :loading="loading" @click:row="(_, { item }) => openDialog(item)">
      <template #item.actions="{ item }">
        <v-icon small @click.stop="deleteItem(item)">mdi-delete</v-icon>
      </template>
    </v-data-table>

    <v-dialog v-model="dialog" max-width="500">
      <v-card>
        <v-card-title>{{ editingItem?.id ? 'Edit Badge' : 'New Badge' }}</v-card-title>
        <v-card-text>
          <v-text-field v-model="form.name" label="Name" />
          <v-text-field v-model="form.icon" label="Icon (MDI)" />
          <v-text-field v-model="form.condition" label="Condition" />
          <v-select v-model="form.type" :items="['badge', 'sticker']" label="Type" />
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

const form = reactive({ name: '', icon: '', condition: '', type: 'badge' })
const headers = [
  { title: 'Name', key: 'name' },
  { title: 'Type', key: 'type' },
  { title: 'Condition', key: 'condition' },
  { title: 'Actions', key: 'actions', sortable: false }
]

onMounted(() => fetchData())

async function fetchData() {
  loading.value = true
  try {
    const { data } = await api.get('/admin/badges')
    items.value = data.data || data
  } finally {
    loading.value = false
  }
}

function openDialog(item = null) {
  editingItem.value = item
  Object.assign(form, item || { name: '', icon: '', condition: '', type: 'badge' })
  dialog.value = true
}

async function save() {
  saving.value = true
  try {
    if (editingItem.value?.id) {
      await api.put(`/admin/badges/${editingItem.value.id}`, form)
    } else {
      await api.post('/admin/badges', form)
    }
    dialog.value = false
    await fetchData()
  } finally {
    saving.value = false
  }
}

async function deleteItem(item) {
  if (!confirm(`Delete "${item.name}"?`)) return
  await api.delete(`/admin/badges/${item.id}`)
  await fetchData()
}
</script>
