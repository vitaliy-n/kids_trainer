<template>
  <div>
    <div class="d-flex justify-space-between align-center mb-4">
      <h1 class="text-h4">Exercises</h1>
      <v-btn color="primary" prepend-icon="mdi-plus" @click="openDialog()">Create</v-btn>
    </div>

    <v-data-table
      :headers="headers"
      :items="items"
      :loading="loading"
      @click:row="(_, { item }) => openDialog(item)"
    >
      <template #item.category="{ value }">{{ $t(`categories.${value}`) }}</template>
      <template #item.age_group="{ value }">{{ $t(`ageGroups.${value}`) }}</template>
      <template #item.actions="{ item }">
        <v-icon small @click.stop="deleteItem(item)">mdi-delete</v-icon>
      </template>
    </v-data-table>

    <v-dialog v-model="dialog" max-width="700">
      <v-card>
        <v-card-title>{{ editingItem?.id ? 'Edit Exercise' : 'New Exercise' }}</v-card-title>
        <v-card-text>
          <v-row>
            <v-col cols="12" sm="6">
              <v-text-field v-model="form.title" label="Title" />
            </v-col>
            <v-col cols="12" sm="6">
              <v-text-field v-model="form.video_url" label="Video URL" />
            </v-col>
            <v-col cols="12" sm="6">
              <v-select v-model="form.category" :items="categories" label="Category" />
            </v-col>
            <v-col cols="12" sm="6">
              <v-select v-model="form.age_group" :items="ageGroups" label="Age Group" />
            </v-col>
            <v-col cols="12" sm="6">
              <v-text-field v-model.number="form.difficulty" type="number" label="Difficulty (1-5)" />
            </v-col>
            <v-col cols="12" sm="6">
              <v-text-field v-model.number="form.duration" type="number" label="Duration (min)" />
            </v-col>
            <v-col cols="12" sm="6">
              <v-text-field v-model.number="form.repetitions" type="number" label="Repetitions" />
            </v-col>
            <v-col cols="12">
              <v-textarea v-model="form.description" label="Description" />
            </v-col>
            <v-col cols="12">
              <v-textarea v-model="form.steps" label="Steps" />
            </v-col>
            <v-col cols="12">
              <v-textarea v-model="form.benefit" label="Benefit" />
            </v-col>
          </v-row>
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
import { useI18n } from 'vue-i18n'
import api from '@/api'

const { t } = useI18n()
const items = ref([])
const loading = ref(false)
const dialog = ref(false)
const saving = ref(false)
const editingItem = ref(null)

const form = reactive({
  title: '', video_url: '', category: '', age_group: '',
  difficulty: 1, duration: 5, repetitions: 5,
  description: '', steps: '', benefit: ''
})

const headers = [
  { title: 'Title', key: 'title' },
  { title: 'Category', key: 'category' },
  { title: 'Age Group', key: 'age_group' },
  { title: 'Difficulty', key: 'difficulty' },
  { title: 'Actions', key: 'actions', sortable: false }
]

const categories = ['motor', 'coordination', 'neuro', 'sensory']
const ageGroups = ['0-6m', '6-12m', '1-2y', '2-3y', '3-4y', '4-5y']

onMounted(() => fetchData())

async function fetchData() {
  loading.value = true
  try {
    const { data } = await api.get('/admin/exercises')
    items.value = data.data || data
  } finally {
    loading.value = false
  }
}

function openDialog(item = null) {
  editingItem.value = item
  if (item) {
    Object.assign(form, item)
  } else {
    Object.assign(form, {
      title: '', video_url: '', category: '', age_group: '',
      difficulty: 1, duration: 5, repetitions: 5,
      description: '', steps: '', benefit: ''
    })
  }
  dialog.value = true
}

async function save() {
  saving.value = true
  try {
    if (editingItem.value?.id) {
      await api.put(`/admin/exercises/${editingItem.value.id}`, form)
    } else {
      await api.post('/admin/exercises', form)
    }
    dialog.value = false
    await fetchData()
  } finally {
    saving.value = false
  }
}

async function deleteItem(item) {
  if (!confirm(`Delete "${item.title}"?`)) return
  await api.delete(`/admin/exercises/${item.id}`)
  await fetchData()
}
</script>
