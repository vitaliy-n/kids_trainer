<template>
  <div v-if="planStore.currentPlan">
    <v-btn variant="text" prepend-icon="mdi-arrow-left" to="/plans" class="mb-4">
      {{ $t('common.back') }}
    </v-btn>

    <v-card class="mb-4">
      <v-card-item>
        <v-card-title class="text-h5">{{ planStore.currentPlan.title }}</v-card-title>
        <v-card-subtitle>
          {{ planStore.currentPlan.weeks }} {{ $t('plan.weeks') }} ·
          {{ $t(`plan.status.${planStore.currentPlan.status}`) }}
        </v-card-subtitle>
      </v-card-item>
      <v-card-text v-if="planStore.currentPlan.description">
        <p class="text-body-1">{{ planStore.currentPlan.description }}</p>
      </v-card-text>
      <v-card-text>
        <div class="d-flex flex-wrap ga-1 mb-3">
          <v-chip v-for="cat in planStore.currentPlan.categories" :key="cat" size="small" label>
            {{ $t(`categories.${cat}`) }}
          </v-chip>
        </div>
        <v-progress-linear
          v-if="progress"
          :model-value="progress.progress_percent"
          color="primary"
          height="10"
          rounded
        />
        <p v-if="progress" class="text-body-2 mt-2">
          {{ progress.completed_days }} / {{ progress.total_days }} {{ $t('plan.days') }} ({{ progress.progress_percent }}%)
        </p>
      </v-card-text>
      <v-card-actions>
        <v-btn
          v-if="planStore.currentPlan.status === 'active'"
          color="warning" variant="text"
          prepend-icon="mdi-pause"
          @click="updateStatus('paused')"
        >
          {{ $t('plan.pause') }}
        </v-btn>
        <v-btn
          v-if="planStore.currentPlan.status === 'paused'"
          color="success" variant="text"
          prepend-icon="mdi-play"
          @click="updateStatus('active')"
        >
          {{ $t('plan.resume') }}
        </v-btn>
        <v-btn color="error" variant="text" prepend-icon="mdi-delete" @click="deletePlan">
          {{ $t('common.delete') }}
        </v-btn>
      </v-card-actions>
    </v-card>

    <v-expansion-panels multiple>
      <v-expansion-panel
        v-for="week in weeks"
        :key="week"
      >
        <v-expansion-panel-title>
          <div class="d-flex align-center w-100">
            <span class="text-subtitle-1">{{ $t('plan.week') }} {{ week }}</span>
            <v-spacer />
            <v-chip size="small" :color="weekCompleted(week) ? 'success' : 'primary'" variant="tonal">
              {{ weekProgress(week) }}
            </v-chip>
          </div>
        </v-expansion-panel-title>
        <v-expansion-panel-text>
          <v-list>
            <v-list-item
              v-for="day in weekDays(week)"
              :key="day.id"
              :class="{ 'bg-success-lighten-4': day.is_completed }"
            >
              <v-list-item-title class="d-flex align-center">
                <v-icon class="mr-2" :color="day.is_completed ? 'success' : 'grey'">
                  {{ day.is_completed ? 'mdi-check-circle' : 'mdi-circle-outline' }}
                </v-icon>
                {{ $t('plan.day') }} {{ day.day_number }}
                <span v-if="day.planned_date" class="text-caption text-grey ml-2">{{ day.planned_date }}</span>
                <v-spacer />
                <v-btn
                  v-if="!day.is_completed"
                  size="small" variant="text" color="primary"
                  @click="completeDay(day)"
                >
                  {{ $t('plan.markDayDone') }}
                </v-btn>
              </v-list-item-title>
              <v-list>
                <v-list-item
                  v-for="ex in day.exercises"
                  :key="ex.id"
                  :to="`/exercises/${ex.id}`"
                  density="compact"
                >
                  <template #prepend>
                    <v-checkbox
                      :model-value="ex.is_completed"
                      @update:model-value="!ex.is_completed && completeExercise(day, ex.id)"
                      @click.prevent="$event.stopPropagation()"
                      color="success"
                      hide-details
                      density="compact"
                    />
                  </template>
                  <v-list-item-title>{{ ex.title }}</v-list-item-title>
                  <v-list-item-subtitle>
                    {{ $t(`categories.${ex.category}`) }} · {{ ex.duration }} {{ $t('exercise.duration').toLowerCase() }}
                  </v-list-item-subtitle>
                </v-list-item>
              </v-list>
            </v-list-item>
          </v-list>
        </v-expansion-panel-text>
      </v-expansion-panel>
    </v-expansion-panels>
  </div>

  <v-progress-circular v-else-if="planStore.loading" indeterminate color="primary" />
</template>

<script setup>
import { computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { usePlanStore } from '@/stores/plan'

const route = useRoute()
const router = useRouter()
const planStore = usePlanStore()
const progress = computed(() => planStore.progress)

const weeks = computed(() => {
  if (!planStore.currentPlan?.days) return []
  return [...new Set(planStore.currentPlan.days.map(d => d.week_number))].sort((a, b) => a - b)
})

function weekDays(week) {
  return planStore.currentPlan.days?.filter(d => d.week_number === week) || []
}

function weekProgress(week) {
  const days = weekDays(week)
  const done = days.filter(d => d.is_completed).length
  return `${done}/${days.length}`
}

function weekCompleted(week) {
  const days = weekDays(week)
  return days.length > 0 && days.every(d => d.is_completed)
}

onMounted(async () => {
  await planStore.fetchPlan(route.params.id)
  await planStore.fetchProgress(route.params.id)
})

async function updateStatus(status) {
  await planStore.updatePlanStatus(route.params.id, status)
  await planStore.fetchPlan(route.params.id)
}

async function deletePlan() {
  await planStore.deletePlan(route.params.id)
  router.push('/plans')
}

async function completeDay(day) {
  await planStore.markDayComplete(route.params.id, day.id)
  await planStore.fetchProgress(route.params.id)
}

async function completeExercise(day, exerciseId) {
  await planStore.markExerciseComplete(route.params.id, day.id, exerciseId)
  await planStore.fetchProgress(route.params.id)
}
</script>
