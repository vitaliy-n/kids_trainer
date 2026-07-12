<template>
  <div>
    <h1 class="text-h4 mb-4">{{ $t('program.title') }}</h1>
    <v-row v-if="exerciseStore.programs.length">
      <v-col v-for="program in exerciseStore.programs" :key="program.id" cols="12" md="6" lg="4">
        <v-card :to="`/programs/${program.id}`" hover>
          <v-card-item>
            <v-card-title>{{ program.title }}</v-card-title>
            <v-card-subtitle>
              {{ $t(`ageGroups.${program.age_group}`) }}
            </v-card-subtitle>
          </v-card-item>
          <v-card-text>
            <p>{{ program.description }}</p>
            <v-chip-group>
              <v-chip size="small" v-for="cat in program.categories" :key="cat">
                {{ $t(`categories.${cat}`) }}
              </v-chip>
            </v-chip-group>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
    <v-alert v-else type="info" variant="tonal">{{ $t('common.noData') }}</v-alert>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import { useExerciseStore } from '@/stores/exercise'

const exerciseStore = useExerciseStore()

onMounted(() => {
  exerciseStore.fetchPrograms()
})
</script>
