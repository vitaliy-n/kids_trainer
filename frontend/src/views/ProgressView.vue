<template>
  <div>
    <h1 class="text-h4 mb-4">{{ $t('progress.title') }}</h1>

    <v-row v-if="progress">
      <v-col cols="12" sm="6" md="3">
        <v-card color="primary" variant="tonal">
          <v-card-text class="text-center pa-6">
            <div class="text-h3">{{ progress.total_exercises }}</div>
            <div class="text-body-1">{{ $t('progress.totalExercises') }}</div>
          </v-card-text>
        </v-card>
      </v-col>
      <v-col cols="12" sm="6" md="3">
        <v-card color="secondary" variant="tonal">
          <v-card-text class="text-center pa-6">
            <div class="text-h3">{{ progress.total_minutes }}</div>
            <div class="text-body-1">{{ $t('progress.totalTime') }} (хв)</div>
          </v-card-text>
        </v-card>
      </v-col>
      <v-col cols="12" sm="6" md="3">
        <v-card color="accent" variant="tonal">
          <v-card-text class="text-center pa-6">
            <div class="text-h3">{{ progress.streak }}</div>
            <div class="text-body-1">{{ $t('progress.streak') }}</div>
          </v-card-text>
        </v-card>
      </v-col>
      <v-col cols="12" sm="6" md="3">
        <v-card color="success" variant="tonal">
          <v-card-text class="text-center pa-6">
            <div class="text-h3">{{ progress.this_week?.count || 0 }}</div>
            <div class="text-body-1">{{ $t('progress.thisWeek') }}</div>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>

    <v-row class="mt-4">
      <v-col cols="12" md="6">
        <v-card>
          <v-card-item>
            <v-card-title>{{ $t('progress.byCategory') }}</v-card-title>
          </v-card-item>
          <v-card-text>
            <v-list v-if="progress?.by_category">
              <v-list-item v-for="(stat, cat) in progress.by_category" :key="cat">
                <v-list-item-title>{{ $t(`categories.${cat}`) }}</v-list-item-title>
                <template #append>
                  <v-progress-linear
                    :model-value="(stat.count / progress.total_exercises) * 100"
                    color="primary"
                    height="8"
                    style="width: 120px"
                  />
                  <span class="ml-2">{{ stat.count }}</span>
                </template>
              </v-list-item>
            </v-list>
            <v-alert v-else type="info" variant="tonal">{{ $t('common.noData') }}</v-alert>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" md="6">
        <v-card>
          <v-card-item>
            <v-card-title>{{ $t('progress.activityCalendar') }}</v-card-title>
          </v-card-item>
          <v-card-text>
            <div class="heatmap">
              <div v-for="day in calendar" :key="day.date" class="heatmap-day" :class="`level-${day.level}`" :title="`${day.date}: ${day.count} вправ`" />
            </div>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '@/api'
import { useChildStore } from '@/stores/child'

const childStore = useChildStore()
const progress = ref(null)
const calendar = ref([])

onMounted(async () => {
  await childStore.fetchChildren()
  const childId = childStore.activeChild?.id
  try {
    const { data } = await api.get('/progress', { params: { child_id: childId } })
    progress.value = data
  } catch {}
  try {
    const { data } = await api.get('/progress/calendar', { params: { child_id: childId } })
    calendar.value = data
  } catch {}
})
</script>

<style scoped>
.heatmap {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  gap: 4px;
}
.heatmap-day {
  aspect-ratio: 1;
  border-radius: 4px;
  background: #e0e0e0;
}
.level-0 { background: #e0e0e0; }
.level-1 { background: #c8e6c9; }
.level-2 { background: #81c784; }
.level-3 { background: #4caf50; }
.level-4 { background: #2e7d32; }
</style>
