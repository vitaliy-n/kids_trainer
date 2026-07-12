<template>
  <div v-if="exerciseStore.currentProgram">
    <v-btn :to="{ name: 'programs' }" variant="text" prepend-icon="mdi-arrow-left" class="mb-4">
      {{ $t('common.back') }}
    </v-btn>
    <h1 class="text-h4 mb-2">{{ exerciseStore.currentProgram.title }}</h1>
    <p class="text-body-1 mb-4">{{ exerciseStore.currentProgram.description }}</p>
    <v-chip class="mb-4" color="primary">
      {{ $t(`ageGroups.${exerciseStore.currentProgram.age_group}`) }}
    </v-chip>

    <h2 class="text-h6 mb-3">{{ $t('program.exercises') }}</h2>
    <v-list>
      <v-list-item
        v-for="(ex, i) in exerciseStore.currentProgram.exercises"
        :key="ex.id"
        :to="`/exercises/${ex.id}`"
        :prepend-icon="categoryIcon(ex.category)"
      >
        <template #prepend>
          <v-avatar color="primary" size="32">{{ i + 1 }}</v-avatar>
        </template>
        <v-list-item-title>{{ ex.title }}</v-list-item-title>
        <v-list-item-subtitle>
          {{ ex.duration }} хв · {{ $t(`categories.${ex.category}`) }}
        </v-list-item-subtitle>
      </v-list-item>
    </v-list>
  </div>
  <v-progress-circular v-else indeterminate color="primary" />
</template>

<script setup>
import { onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { useExerciseStore } from '@/stores/exercise'

const route = useRoute()
const exerciseStore = useExerciseStore()

onMounted(() => {
  exerciseStore.fetchProgram(route.params.id)
})

function categoryIcon(category) {
  const icons = { motor: 'mdi-hand-back-right', coordination: 'mdi-human-handsup', neuro: 'mdi-brain', sensory: 'mdi-eye' }
  return icons[category] || 'mdi-run'
}
</script>
