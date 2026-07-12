<template>
  <div>
    <v-row v-if="!childStore.hasChildren">
      <v-col cols="12">
        <v-alert type="info" variant="tonal" prominent>
          {{ $t('child.noChild') }}
          <template #append>
            <v-btn to="/children" color="primary" variant="flat">{{ $t('child.create') }}</v-btn>
          </template>
        </v-alert>
      </v-col>
    </v-row>

    <v-row v-else>
      <v-col cols="12" md="6">
        <v-card class="mb-4">
          <v-card-item>
            <v-card-title class="d-flex align-center">
              <v-avatar size="40" class="mr-3" :color="avatarColor(childStore.activeChild)">
                <span class="text-h6">{{ childStore.activeChild?.avatar || childStore.activeChild?.name?.[0]?.toUpperCase() || '?' }}</span>
              </v-avatar>
              {{ childStore.activeChild?.name }}
            </v-card-title>
            <v-card-subtitle>
              {{ $t(`ageGroups.${childStore.activeAgeGroup}`) }}
            </v-card-subtitle>
          </v-card-item>
          <v-card-text>
            <p class="text-body-1">{{ $t('progress.thisWeek') }}: {{ weekStats.exercises }} {{ $t('exercise.title').toLowerCase() }}</p>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" md="6">
        <v-card class="mb-4" v-if="activePlan">
          <v-card-item>
            <v-card-title>
              <v-icon class="mr-2">mdi-clipboard-list-outline</v-icon>
              {{ activePlan.title }}
            </v-card-title>
            <v-card-subtitle>{{ $t('plan.activePlan') }}</v-card-subtitle>
          </v-card-item>
          <v-card-text>
            <v-progress-linear :model-value="planProgress" color="primary" height="10" rounded />
            <p class="text-body-2 mt-2">{{ planProgress }}% {{ $t('plan.completed') }}</p>
          </v-card-text>
          <v-card-actions>
            <v-btn :to="`/plans/${activePlan.id}`" color="primary" variant="text">
              {{ $t('plan.viewDetails') }}
            </v-btn>
          </v-card-actions>
        </v-card>
        <v-card class="mb-4" v-else>
          <v-card-item>
            <v-card-title>
              <v-icon class="mr-2">mdi-calendar-today</v-icon>
              {{ $t('exercise.title') }}
            </v-card-title>
          </v-card-item>
          <v-card-text v-if="todayExercises.length">
            <v-list>
              <v-list-item
                v-for="ex in todayExercises"
                :key="ex.id"
                :to="`/exercises/${ex.id}`"
                :prepend-icon="categoryIcon(ex.category)"
                :title="ex.title"
                :subtitle="`${ex.duration} хв`"
              />
            </v-list>
          </v-card-text>
          <v-card-text v-else class="text-center text-grey">
            {{ $t('common.noData') }}
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>

    <v-row>
      <v-col cols="12" sm="6" md="3">
        <v-card color="primary" variant="tonal" @click="$router.push('/plans')">
          <v-card-text class="text-center pa-6">
            <v-icon size="48" class="mb-2">mdi-clipboard-list-outline</v-icon>
            <div class="text-h6">{{ $t('plan.title') }}</div>
          </v-card-text>
        </v-card>
      </v-col>
      <v-col cols="12" sm="6" md="3">
        <v-card color="secondary" variant="tonal" @click="$router.push('/programs')">
          <v-card-text class="text-center pa-6">
            <v-icon size="48" class="mb-2">mdi-format-list-bulleted</v-icon>
            <div class="text-h6">{{ $t('nav.programs') }}</div>
          </v-card-text>
        </v-card>
      </v-col>
      <v-col cols="12" sm="6" md="3">
        <v-card color="accent" variant="tonal" @click="$router.push('/exercises')">
          <v-card-text class="text-center pa-6">
            <v-icon size="48" class="mb-2">mdi-run</v-icon>
            <div class="text-h6">{{ $t('nav.exercises') }}</div>
          </v-card-text>
        </v-card>
      </v-col>
      <v-col cols="12" sm="6" md="3">
        <v-card color="success" variant="tonal" @click="$router.push('/progress')">
          <v-card-text class="text-center pa-6">
            <v-icon size="48" class="mb-2">mdi-chart-line</v-icon>
            <div class="text-h6">{{ $t('nav.progress') }}</div>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>

    <v-row v-if="childStore.hasChildren" class="mt-2">
      <v-col cols="12">
        <v-card>
          <v-card-item>
            <v-card-title>
              <v-icon class="mr-2">mdi-calendar-today</v-icon>
              {{ $t('calendar.todaySchedule') }}
            </v-card-title>
          </v-card-item>
          <v-card-text v-if="todaySchedule.length">
            <v-list>
              <v-list-item
                v-for="item in todaySchedule"
                :key="item.id"
                :class="{ 'text-decoration-line-through text-grey': item.is_completed }"
              >
                <template #prepend>
                  <v-checkbox
                    :model-value="item.is_completed"
                    density="compact"
                    hide-details
                    color="success"
                    @update:model-value="!item.is_completed && completeSchedule(item)"
                    @click.stop
                  />
                </template>
                <v-list-item-title>{{ item.title || item.custom_title }}</v-list-item-title>
                <v-list-item-subtitle>
                  <span v-if="item.scheduled_time">{{ item.scheduled_time }} · </span>
                  {{ item.duration_minutes }} {{ $t('calendar.min') }}
                </v-list-item-subtitle>
              </v-list-item>
            </v-list>
          </v-card-text>
          <v-card-text v-else class="text-center text-grey">
            {{ $t('calendar.noExercisesToday') }}
          </v-card-text>
          <v-card-actions>
            <v-btn to="/calendar" color="primary" variant="text">{{ $t('calendar.openCalendar') }}</v-btn>
          </v-card-actions>
        </v-card>
      </v-col>
    </v-row>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useChildStore } from '@/stores/child'
import { usePlanStore } from '@/stores/plan'
import api from '@/api'

const childStore = useChildStore()
const planStore = usePlanStore()

const todayExercises = ref([])
const todaySchedule = ref([])
const weekStats = ref({ exercises: 0, minutes: 0 })
const planProgress = ref(0)

const activePlan = computed(() => planStore.activePlan)

onMounted(async () => {
  await childStore.fetchChildren()
  if (childStore.hasChildren) {
    try {
      const { data } = await api.get('/progress', { params: { child_id: childStore.activeChild?.id } })
      weekStats.value = { exercises: data.this_week?.count || 0, minutes: data.this_week?.minutes || 0 }
    } catch {}
    try {
      const { data } = await api.get('/exercises', { params: { limit: 5 } })
      todayExercises.value = data.data || data
    } catch {}
    try {
      await planStore.fetchPlans(childStore.activeChild?.id)
      if (planStore.activePlan) {
        const { data } = await api.get(`/plans/${planStore.activePlan.id}/progress`)
        planProgress.value = data.progress_percent || 0
      }
    } catch {}
    try {
      const today = new Date().toISOString().slice(0, 10)
      const monday = getMonday(today)
      const { data } = await api.get('/schedule', { params: { child_id: childStore.activeChild?.id, week_start: monday } })
      todaySchedule.value = (data || []).filter(i => i.scheduled_date === today)
    } catch {}
  }
})

function getMonday(dateStr) {
  const d = new Date(dateStr)
  const day = d.getDay()
  const diff = d.getDate() - day + (day === 0 ? -6 : 1)
  d.setDate(diff)
  return d.toISOString().slice(0, 10)
}

async function completeSchedule(item) {
  try {
    await api.post(`/schedule/${item.id}/complete`)
    item.is_completed = true
  } catch {}
}

function categoryIcon(category) {
  const icons = {
    motor: 'mdi-hand-back-right',
    coordination: 'mdi-human-handsup',
    neuro: 'mdi-brain',
    sensory: 'mdi-eye',
    speech: 'mdi-chat',
    cognitive: 'mdi-puzzle',
    social: 'mdi-account-group',
    massage: 'mdi-hand-heart'
  }
  return icons[category] || 'mdi-run'
}

function avatarColor(child) {
  const colors = ['primary', 'secondary', 'accent', 'success', 'warning', 'info', 'error']
  const idx = (child?.id || 0) % colors.length
  return colors[idx]
}
</script>
