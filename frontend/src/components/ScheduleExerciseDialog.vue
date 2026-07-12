<template>
  <v-dialog :model-value="modelValue" @update:model-value="$emit('update:modelValue', $event)" max-width="600">
    <v-card>
      <v-card-item>
        <v-card-title>{{ editing ? $t('calendar.editExercise') : $t('calendar.addExercise') }}</v-card-title>
      </v-card-item>
      <v-card-text>
        <v-tabs v-model="tab" v-if="!editing">
          <v-tab value="library">{{ $t('calendar.fromLibrary') }}</v-tab>
          <v-tab value="custom">{{ $t('calendar.custom') }}</v-tab>
        </v-tabs>

        <v-window v-model="tab" class="mt-4">
          <v-window-item value="library">
            <v-autocomplete
              v-model="form.exercise_id"
              :items="filteredExercises"
              item-value="id"
              item-title="title"
              :label="$t('calendar.selectExercise')"
              prepend-inner-icon="mdi-magnify"
              clearable
              return-object
              @update:model-value="onExerciseSelect"
            />
            <div class="d-flex flex-wrap ga-1 mt-2 mb-2">
              <v-chip
                v-for="cat in categories"
                :key="cat"
                size="small"
                :color="selectedCategory === cat ? 'primary' : undefined"
                :variant="selectedCategory === cat ? 'flat' : 'outlined'"
                @click="selectedCategory = selectedCategory === cat ? null : cat"
              >
                {{ $t(`categories.${cat}`) }}
              </v-chip>
            </div>
          </v-window-item>

          <v-window-item value="custom">
            <v-text-field
              v-model="form.custom_title"
              :label="$t('calendar.exerciseTitle')"
              prepend-inner-icon="mdi-format-title"
              :rules="[v => tab !== 'custom' || !!v || 'Required']"
            />
            <v-textarea
              v-model="form.custom_description"
              :label="$t('calendar.exerciseDescription')"
              rows="2"
            />
          </v-window-item>
        </v-window>

        <v-row class="mt-2">
          <v-col cols="6">
            <v-text-field
              v-model="form.scheduled_date"
              type="date"
              :label="$t('calendar.date')"
              prepend-inner-icon="mdi-calendar"
            />
          </v-col>
          <v-col cols="6">
            <v-text-field
              v-model="form.scheduled_time"
              type="time"
              :label="$t('calendar.time')"
              prepend-inner-icon="mdi-clock-outline"
            />
          </v-col>
        </v-row>

        <v-text-field
          v-model.number="form.duration_minutes"
          type="number"
          :label="$t('calendar.durationMinutes')"
          prepend-inner-icon="mdi-timer-outline"
          :min="1"
          :max="180"
        />

        <div class="text-subtitle-1 mt-4 mb-2">{{ $t('calendar.recurrence') }}</div>
        <v-btn-toggle v-model="form.recurrence" mandatory color="primary">
          <v-btn value="none" variant="outlined">{{ $t('calendar.noRepeat') }}</v-btn>
          <v-btn value="daily" variant="outlined">{{ $t('calendar.daily') }}</v-btn>
          <v-btn value="weekly" variant="outlined">{{ $t('calendar.weekly') }}</v-btn>
        </v-btn-toggle>

        <v-text-field
          v-if="form.recurrence !== 'none'"
          v-model="form.recurrence_end_date"
          type="date"
          :label="$t('calendar.recurrenceEndDate')"
          prepend-inner-icon="mdi-calendar-end"
          class="mt-4"
        />

        <v-switch
          v-model="form.reminder_enabled"
          :label="$t('calendar.reminder')"
          color="primary"
          hide-details
          class="mt-2"
        />

        <v-textarea
          v-model="form.notes"
          :label="$t('calendar.notes')"
          rows="2"
          class="mt-2"
        />
      </v-card-text>
      <v-card-actions>
        <v-spacer />
        <v-btn variant="text" @click="$emit('update:modelValue', false)">{{ $t('common.cancel') }}</v-btn>
        <v-btn v-if="editing" color="error" variant="text" @click="$emit('delete')">{{ $t('common.delete') }}</v-btn>
        <v-btn color="primary" variant="flat" :loading="saving" @click="save">
          {{ editing ? $t('common.save') : $t('common.add') }}
        </v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script setup>
import { ref, reactive, computed, watch } from 'vue'
import api from '@/api'

const props = defineProps({
  modelValue: Boolean,
  presetDate: String,
  presetTime: String,
  editingItem: Object,
  childId: [Number, String]
})

const emit = defineEmits(['update:modelValue', 'saved', 'deleted'])

const tab = ref('library')
const saving = ref(false)
const selectedCategory = ref(null)
const exercises = ref([])

const categories = ['motor', 'coordination', 'neuro', 'sensory', 'speech', 'cognitive', 'social', 'massage']

const form = reactive({
  exercise_id: null,
  custom_title: '',
  custom_description: '',
  scheduled_date: '',
  scheduled_time: '',
  duration_minutes: 5,
  recurrence: 'none',
  recurrence_end_date: '',
  reminder_enabled: false,
  notes: ''
})

const editing = computed(() => !!props.editingItem)

const filteredExercises = computed(() => {
  if (!exercises.value.length) return []
  if (!selectedCategory.value) return exercises.value
  return exercises.value.filter(e => e.category === selectedCategory.value)
})

async function loadExercises() {
  try {
    const { data } = await api.get('/exercises', { params: { per_page: 999 } })
    exercises.value = data.data || data
  } catch {}
}

function onExerciseSelect(val) {
  if (val && typeof val === 'object') {
    form.exercise_id = val.id
    if (val.duration) form.duration_minutes = val.duration
  } else {
    form.exercise_id = val
  }
}

function resetForm() {
  tab.value = 'library'
  selectedCategory.value = null
  form.exercise_id = null
  form.custom_title = ''
  form.custom_description = ''
  form.scheduled_date = props.presetDate || new Date().toISOString().slice(0, 10)
  form.scheduled_time = props.presetTime || ''
  form.duration_minutes = 5
  form.recurrence = 'none'
  form.recurrence_end_date = ''
  form.reminder_enabled = false
  form.notes = ''
}

watch(() => props.modelValue, (val) => {
  if (val) {
    loadExercises()
    if (props.editingItem) {
      form.exercise_id = props.editingItem.exercise_id
      form.custom_title = props.editingItem.custom_title || ''
      form.custom_description = props.editingItem.custom_description || ''
      form.scheduled_date = props.editingItem.scheduled_date
      form.scheduled_time = props.editingItem.scheduled_time || ''
      form.duration_minutes = props.editingItem.duration_minutes
      form.recurrence = 'none'
      form.recurrence_end_date = ''
      form.reminder_enabled = false
      form.notes = props.editingItem.notes || ''
      tab.value = props.editingItem.exercise_id ? 'library' : 'custom'
    } else {
      resetForm()
    }
  }
})

async function save() {
  saving.value = true
  try {
    const payload = {
      child_id: props.childId,
      scheduled_date: form.scheduled_date,
      scheduled_time: form.scheduled_time || null,
      duration_minutes: form.duration_minutes,
      recurrence: form.recurrence,
      notes: form.notes || null,
      reminder_enabled: form.reminder_enabled,
    }

    if (tab.value === 'custom' || (!form.exercise_id && form.custom_title)) {
      payload.custom_title = form.custom_title
      payload.custom_description = form.custom_description || null
    } else {
      payload.exercise_id = form.exercise_id
    }

    if (form.recurrence !== 'none' && form.recurrence_end_date) {
      payload.recurrence_end_date = form.recurrence_end_date
    }

    if (editing.value) {
      const { data } = await api.put(`/schedule/${props.editingItem.id}`, {
        scheduled_date: form.scheduled_date,
        scheduled_time: form.scheduled_time || null,
        duration_minutes: form.duration_minutes,
        notes: form.notes || null,
        custom_title: form.custom_title || null,
        custom_description: form.custom_description || null,
      })
      emit('saved', data)
    } else {
      const { data } = await api.post('/schedule', payload)
      emit('saved', data)
    }
    emit('update:modelValue', false)
  } finally {
    saving.value = false
  }
}
</script>
