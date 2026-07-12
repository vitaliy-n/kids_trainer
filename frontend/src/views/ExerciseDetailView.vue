<template>
  <div v-if="exercise">
    <v-btn :to="{ name: 'exercises' }" variant="text" prepend-icon="mdi-arrow-left" class="mb-4">
      {{ $t('common.back') }}
    </v-btn>

    <v-row>
      <v-col cols="12" md="8">
        <v-card class="mb-4">
          <div v-if="exercise.video_url" class="video-container">
            <iframe
              v-if="isYouTube"
              :src="`https://www.youtube.com/embed/${youtubeId}`"
              frameborder="0"
              allowfullscreen
            />
            <iframe
              v-else-if="isVimeo"
              :src="`https://player.vimeo.com/video/${vimeoId}`"
              frameborder="0"
              allowfullscreen
            />
            <div v-else class="text-center pa-8">
              <v-icon size="64">mdi-video-off</v-icon>
              <p class="mt-2">{{ $t('exercise.videoInstruction') }}</p>
            </div>
          </div>
          <v-card-item>
            <v-card-title class="text-h5">{{ exercise.title }}</v-card-title>
            <v-card-subtitle class="d-flex flex-wrap gap-2 mt-2">
              <v-chip size="small" color="primary">{{ $t(`categories.${exercise.category}`) }}</v-chip>
              <v-chip size="small">{{ $t(`ageGroups.${exercise.age_group}`) }}</v-chip>
              <v-chip size="small">{{ $t('exercise.difficulty') }}: {{ exercise.difficulty }}/5</v-chip>
            </v-card-subtitle>
          </v-card-item>
          <v-card-text>
            <h3 class="text-h6 mb-2">{{ $t('exercise.steps') }}</h3>
            <div v-if="exercise.steps" v-html="exercise.steps" />
            <p v-else>{{ exercise.description }}</p>

            <v-divider class="my-4" />

            <div class="d-flex flex-wrap gap-4">
              <div>
                <v-icon>mdi-clock</v-icon>
                {{ $t('exercise.duration') }}: {{ exercise.duration }} хв
              </div>
              <div>
                <v-icon>mdi-repeat</v-icon>
                {{ $t('exercise.repetitions') }}: {{ exercise.repetitions }}
              </div>
            </div>

            <v-divider class="my-4" />

            <h3 class="text-h6 mb-2">{{ $t('exercise.benefit') }}</h3>
            <p>{{ exercise.benefit }}</p>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" md="4">
        <v-card>
          <v-card-item>
            <v-card-title>{{ $t('exercise.logExercise') }}</v-card-title>
          </v-card-item>
          <v-card-text>
            <v-form @submit.prevent="logExercise">
              <v-text-field
                v-model.number="logForm.duration"
                :label="`${$t('exercise.duration')} (хв)`"
                type="number"
                :model-value="exercise.duration"
              />
              <v-rating
                v-model="logForm.rating"
                :label="$t('exercise.rating')"
                color="primary"
              />
              <v-btn type="submit" color="primary" block class="mt-4" :loading="logging">
                {{ $t('exercise.completed') }}
              </v-btn>
            </v-form>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
  </div>
  <v-progress-circular v-else indeterminate color="primary" />
</template>

<script setup>
import { ref, computed, onMounted, reactive } from 'vue'
import { useRoute } from 'vue-router'
import { useExerciseStore } from '@/stores/exercise'
import { useChildStore } from '@/stores/child'

const route = useRoute()
const exerciseStore = useExerciseStore()
const childStore = useChildStore()

const exercise = ref(null)
const logging = ref(false)
const logForm = reactive({ duration: 0, rating: 3 })

const isYouTube = computed(() => exercise.value?.video_url?.includes('youtube') || exercise.value?.video_url?.includes('youtu.be'))
const isVimeo = computed(() => exercise.value?.video_url?.includes('vimeo'))
const youtubeId = computed(() => {
  const url = exercise.value?.video_url || ''
  const match = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\s]+)/)
  return match ? match[1] : ''
})
const vimeoId = computed(() => {
  const url = exercise.value?.video_url || ''
  const match = url.match(/vimeo\.com\/(\d+)/)
  return match ? match[1] : ''
})

onMounted(async () => {
  exercise.value = await exerciseStore.fetchExercise(route.params.id)
  logForm.duration = exercise.value?.duration || 0
})

async function logExercise() {
  logging.value = true
  try {
    await exerciseStore.logExercise(route.params.id, { ...logForm, child_id: childStore.activeChild?.id })
    logging.value = false
  } catch {
    logging.value = false
  }
}
</script>

<style scoped>
.video-container {
  position: relative;
  padding-bottom: 56.25%;
  height: 0;
  overflow: hidden;
}
.video-container iframe {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
}
</style>
