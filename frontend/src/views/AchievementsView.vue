<template>
  <div>
    <h1 class="text-h4 mb-4">{{ $t('achievements.title') }}</h1>

    <v-row>
      <v-col cols="12">
        <v-card class="mb-4">
          <v-card-item>
            <v-card-title>{{ $t('achievements.level') }}: {{ level }}</v-card-title>
          </v-card-item>
          <v-card-text>
            <v-progress-linear :model-value="levelProgress" color="primary" height="12" rounded />
            <div class="text-center mt-2">{{ totalExercises }} / {{ nextLevelAt }} {{ $t('exercise.title').toLowerCase() }}</div>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>

    <v-row>
      <v-col cols="12" md="6">
        <h2 class="text-h6 mb-3">{{ $t('achievements.badges') }}</h2>
        <v-row>
          <v-col v-for="badge in badges" :key="badge.id" cols="6" sm="4">
            <v-card :color="badge.earned ? 'primary' : 'grey'" :variant="badge.earned ? 'tonal' : 'outlined'" class="text-center">
              <v-card-text class="pa-4">
                <v-icon size="48" :color="badge.earned ? 'primary' : 'grey'">{{ badge.icon || 'mdi-medal' }}</v-icon>
                <div class="text-body-2 mt-2">{{ badge.name }}</div>
              </v-card-text>
            </v-card>
          </v-col>
        </v-row>
      </v-col>

      <v-col cols="12" md="6">
        <h2 class="text-h6 mb-3">{{ $t('achievements.stickers') }}</h2>
        <v-row>
          <v-col v-for="sticker in stickers" :key="sticker.id" cols="4" sm="3" md="2">
            <v-card :color="sticker.earned ? 'accent' : 'grey'" :variant="sticker.earned ? 'tonal' : 'outlined'" class="text-center">
              <v-card-text class="pa-2">
                <v-icon size="36" :color="sticker.earned ? 'accent' : 'grey'">{{ sticker.icon || 'mdi-sticker' }}</v-icon>
                <div class="text-caption mt-1">{{ sticker.name }}</div>
              </v-card-text>
            </v-card>
          </v-col>
        </v-row>
      </v-col>
    </v-row>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import api from '@/api'

const badges = ref([])
const stickers = ref([])
const totalExercises = ref(0)

const level = computed(() => Math.floor(totalExercises.value / 10) + 1)
const nextLevelAt = computed(() => level.value * 10)
const levelProgress = computed(() => ((totalExercises.value % 10) / 10) * 100)

onMounted(async () => {
  try {
    const { data } = await api.get('/badges')
    badges.value = data
  } catch {}
  try {
    const { data } = await api.get('/stickers')
    stickers.value = data
  } catch {}
  try {
    const { data } = await api.get('/progress')
    totalExercises.value = data.total_exercises || 0
  } catch {}
})
</script>
