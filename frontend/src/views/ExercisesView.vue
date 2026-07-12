<template>
  <div>
    <h1 class="text-h4 mb-4">{{ $t('exercise.title') }}</h1>

    <v-card class="mb-4">
      <v-card-text>
        <v-row>
          <v-col cols="12" sm="4">
            <v-select
              v-model="exerciseStore.filters.category"
              :items="categoryItems"
              :label="$t('exercise.allCategories')"
              clearable
              density="compact"
            />
          </v-col>
          <v-col cols="12" sm="4">
            <v-select
              v-model="exerciseStore.filters.difficulty"
              :items="difficultyItems"
              :label="$t('exercise.allDifficulties')"
              clearable
              density="compact"
            />
          </v-col>
          <v-col cols="12" sm="4">
            <v-select
              v-model="exerciseStore.filters.age_group"
              :items="ageGroupItems"
              :label="$t('exercise.allAgeGroups')"
              clearable
              density="compact"
            />
          </v-col>
        </v-row>
        <v-btn color="primary" @click="exerciseStore.fetchExercises()" prepend-icon="mdi-magnify">
          {{ $t('common.search') }}
        </v-btn>
      </v-card-text>
    </v-card>

    <v-row v-if="exerciseStore.exercises.length">
      <v-col v-for="ex in exerciseStore.exercises" :key="ex.id" cols="12" sm="6" md="4" lg="3">
        <v-card :to="`/exercises/${ex.id}`" hover>
          <v-card-item>
            <v-card-title class="text-subtitle-1">{{ ex.title }}</v-card-title>
            <v-card-subtitle>
              <v-chip size="x-small" color="primary">{{ $t(`categories.${ex.category}`) }}</v-chip>
            </v-card-subtitle>
          </v-card-item>
          <v-card-text>
            <div class="d-flex justify-space-between text-body-2">
              <span><v-icon small>mdi-clock</v-icon> {{ ex.duration }} хв</span>
              <span><v-icon small>mdi-repeat</v-icon> {{ ex.repetitions }}</span>
            </div>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
    <v-alert v-else-if="!exerciseStore.loading" type="info" variant="tonal">{{ $t('common.noData') }}</v-alert>
  </div>
</template>

<script setup>
import { computed, onMounted } from 'vue'
import { useExerciseStore } from '@/stores/exercise'
import { useI18n } from 'vue-i18n'

const exerciseStore = useExerciseStore()
const { t } = useI18n()

const categoryItems = computed(() => [
  { title: t('categories.motor'), value: 'motor' },
  { title: t('categories.coordination'), value: 'coordination' },
  { title: t('categories.neuro'), value: 'neuro' },
  { title: t('categories.sensory'), value: 'sensory' }
])

const difficultyItems = [
  { title: '1', value: 1 },
  { title: '2', value: 2 },
  { title: '3', value: 3 },
  { title: '4', value: 4 },
  { title: '5', value: 5 }
]

const ageGroupItems = computed(() => [
  { title: t('ageGroups.0-6m'), value: '0-6m' },
  { title: t('ageGroups.6-12m'), value: '6-12m' },
  { title: t('ageGroups.1-2y'), value: '1-2y' },
  { title: t('ageGroups.2-3y'), value: '2-3y' },
  { title: t('ageGroups.3-4y'), value: '3-4y' },
  { title: t('ageGroups.4-5y'), value: '4-5y' }
])

onMounted(() => {
  exerciseStore.fetchExercises()
})
</script>
