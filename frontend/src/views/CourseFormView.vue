<template>
  <div>
    <v-btn variant="text" prepend-icon="mdi-arrow-left" to="/courses" class="mb-4">
      {{ $t('common.back') }}
    </v-btn>

    <h1 class="text-h4 mb-4">{{ $t('course.create') }}</h1>

    <v-card class="mb-4">
      <v-card-text>
        <v-text-field
          v-model="form.title"
          :label="$t('course.titleLabel')"
          prepend-inner-icon="mdi-format-title"
          :rules="[v => !!v || 'Required']"
        />
        <v-textarea
          v-model="form.description"
          :label="$t('course.descriptionLabel')"
          rows="2"
        />
        <v-row>
          <v-col cols="6">
            <v-select
              v-model="form.age_group"
              :items="ageGroups"
              :label="$t('course.ageGroup')"
              clearable
            />
          </v-col>
          <v-col cols="6">
            <v-switch
              v-model="form.is_public"
              :label="$t('course.public')"
              color="primary"
              hide-details
            />
          </v-col>
        </v-row>
      </v-card-text>
    </v-card>

    <div class="d-flex align-center mb-3">
      <h2 class="text-h6">{{ $t('course.modules') }}</h2>
      <v-spacer />
      <v-btn color="primary" variant="text" prepend-icon="mdi-plus" @click="addModule">
        {{ $t('course.addModule') }}
      </v-btn>
    </div>

    <v-card v-for="(mod, i) in form.modules" :key="i" class="mb-4" variant="outlined">
      <v-card-item>
        <div class="d-flex align-center">
          <v-card-title class="text-subtitle-1">{{ $t('course.module') }} {{ i + 1 }}</v-card-title>
          <v-spacer />
          <v-btn icon="mdi-close" size="small" variant="text" color="error" @click="removeModule(i)" />
        </div>
      </v-card-item>
      <v-card-text>
        <v-text-field
          v-model="mod.title"
          :label="$t('course.moduleTitle')"
          :rules="[v => !!v || 'Required']"
          density="compact"
        />
        <v-textarea
          v-model="mod.description"
          :label="$t('course.moduleDescription')"
          rows="2"
          density="compact"
        />
        <v-text-field
          v-model="mod.goal"
          :label="$t('course.moduleGoal')"
          prepend-inner-icon="mdi-target"
          density="compact"
        />
        <v-text-field
          v-model.number="mod.duration_weeks"
          type="number"
          :label="$t('course.durationWeeks')"
          :min="1"
          :max="12"
          density="compact"
        />

        <div class="text-subtitle-2 mt-3 mb-2">{{ $t('course.selectExercises') }}</div>
        <v-autocomplete
          v-model="mod.exercise_ids"
          :items="exercises"
          item-value="id"
          item-title="title"
          :label="$t('course.exercises')"
          multiple
          chips
          closable-chips
          prepend-inner-icon="mdi-dumbbell"
        />
      </v-card-text>
    </v-card>

    <v-btn
      color="primary"
      size="large"
      block
      :loading="saving"
      :disabled="!form.title || form.modules.length === 0"
      @click="save"
    >
      {{ $t('course.publish') }}
    </v-btn>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useCourseStore } from '@/stores/course'
import api from '@/api'

const router = useRouter()
const courseStore = useCourseStore()
const saving = ref(false)
const exercises = ref([])

const ageGroups = ['0-6m', '6-12m', '1-2y', '2-3y', '3-4y', '4-5y', '5-6y', '6-7y', '7-8y']

const form = reactive({
  title: '',
  description: '',
  age_group: null,
  is_public: false,
  status: 'published',
  modules: []
})

function addModule() {
  form.modules.push({
    title: '',
    description: '',
    goal: '',
    duration_weeks: 1,
    exercise_ids: []
  })
}

function removeModule(i) {
  form.modules.splice(i, 1)
}

async function loadExercises() {
  try {
    const { data } = await api.get('/exercises', { params: { per_page: 999 } })
    exercises.value = data.data || data
  } catch {}
}

async function save() {
  saving.value = true
  try {
    await courseStore.createCourse({
      title: form.title,
      description: form.description || null,
      age_group: form.age_group || null,
      is_public: form.is_public,
      status: form.status,
      modules: form.modules.map(m => ({
        title: m.title,
        description: m.description || null,
        goal: m.goal || null,
        duration_weeks: m.duration_weeks,
        exercise_ids: m.exercise_ids
      }))
    })
    router.push('/courses')
  } finally {
    saving.value = false
  }
}

onMounted(() => {
  loadExercises()
  addModule()
})
</script>
