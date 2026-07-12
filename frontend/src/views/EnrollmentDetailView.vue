<template>
  <div v-if="courseStore.currentEnrollment">
    <v-btn variant="text" prepend-icon="mdi-arrow-left" to="/courses" class="mb-4">
      {{ $t('common.back') }}
    </v-btn>

    <v-card class="mb-4">
      <v-card-item>
        <v-card-title class="text-h5">{{ courseStore.currentEnrollment.course.title }}</v-card-title>
        <v-card-subtitle>
          {{ completedModules }} / {{ courseStore.currentEnrollment.course.modules?.length || 0 }} {{ $t('course.modules') }}
        </v-card-subtitle>
      </v-card-item>
      <v-card-text>
        <v-progress-linear
          :model-value="progressPercent"
          color="primary"
          height="10"
          rounded
        />
        <div class="d-flex align-center mt-3">
          <v-chip :color="courseStore.currentEnrollment.status === 'active' ? 'success' : 'warning'" size="small" variant="tonal">
            {{ $t(`course.enrollmentStatus.${courseStore.currentEnrollment.status}`) }}
          </v-chip>
          <v-spacer />
          <v-btn
            v-if="courseStore.currentEnrollment.status === 'active'"
            color="warning" variant="text" size="small"
            @click="toggleStatus('paused')"
          >
            {{ $t('course.pause') }}
          </v-btn>
          <v-btn
            v-if="courseStore.currentEnrollment.status === 'paused'"
            color="success" variant="text" size="small"
            @click="toggleStatus('active')"
          >
            {{ $t('course.resume') }}
          </v-btn>
        </div>
      </v-card-text>
    </v-card>

    <v-row>
      <v-col v-for="module in courseStore.currentEnrollment.course.modules" :key="module.id" cols="12" md="6">
        <v-card variant="outlined" :class="{ 'border-success': moduleProgress(module.id)?.status === 'completed' }">
          <v-card-item>
            <div class="d-flex align-center">
              <v-card-title>{{ module.title }}</v-card-title>
              <v-spacer />
              <v-chip
                :color="moduleStatusColor(moduleProgress(module.id)?.status)"
                size="small"
                variant="tonal"
              >
                {{ $t(`course.moduleStatus.${moduleProgress(module.id)?.status || 'not_started'}`) }}
              </v-chip>
            </div>
            <v-card-subtitle>{{ module.duration_weeks }} {{ $t('course.weeks') }}</v-card-subtitle>
          </v-card-item>
          <v-card-text v-if="module.goal">
            <v-alert type="info" variant="tonal" density="compact" icon="mdi-target">
              {{ module.goal }}
            </v-alert>
          </v-card-text>
          <v-card-text>
            <v-list density="compact">
              <v-list-item
                v-for="ex in module.exercises"
                :key="ex.id"
                :to="`/exercises/${ex.id}`"
              >
                <template #prepend>
                  <v-icon :color="categoryColor(ex.category)">mdi-circle-medium</v-icon>
                </template>
                <v-list-item-title>{{ ex.title }}</v-list-item-title>
                <v-list-item-subtitle>{{ $t(`categories.${ex.category}`) }} · {{ ex.duration }} {{ $t('calendar.min') }}</v-list-item-subtitle>
              </v-list-item>
            </v-list>
          </v-card-text>
          <v-card-actions>
            <v-btn
              v-if="moduleProgress(module.id)?.status !== 'completed'"
              color="success" variant="flat" block
              @click="completeModule(module.id)"
            >
              {{ $t('course.completeModule') }}
            </v-btn>
            <v-btn
              v-else
              variant="text" block
              @click="restartModule(module.id)"
            >
              {{ $t('course.restartModule') }}
            </v-btn>
          </v-card-actions>
        </v-card>
      </v-col>
    </v-row>
  </div>

  <v-progress-circular v-else-if="courseStore.loading" indeterminate color="primary" />
</template>

<script setup>
import { computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { useCourseStore } from '@/stores/course'

const route = useRoute()
const courseStore = useCourseStore()

const completedModules = computed(() =>
  courseStore.currentEnrollment?.modules_progress?.filter(m => m.status === 'completed').length || 0
)

const progressPercent = computed(() => {
  const total = courseStore.currentEnrollment?.course?.modules?.length || 0
  if (!total) return 0
  return Math.round(completedModules.value / total * 100)
})

function moduleProgress(moduleId) {
  return courseStore.currentEnrollment?.modules_progress?.find(m => m.module_id === moduleId)
}

function moduleStatusColor(status) {
  return { not_started: 'grey', in_progress: 'warning', completed: 'success' }[status] || 'grey'
}

function categoryColor(cat) {
  const colors = {
    motor: '#1867C0', coordination: '#00897B', neuro: '#7B1FA2',
    sensory: '#EF6C00', speech: '#C62828', cognitive: '#283593',
    social: '#AD1457', massage: '#558B2F'
  }
  return colors[cat] || '#757575'
}

async function completeModule(moduleId) {
  await courseStore.completeModule(route.params.id, moduleId)
  await courseStore.fetchEnrollment(route.params.id)
}

async function restartModule(moduleId) {
  await courseStore.startModule(route.params.id, moduleId)
  await courseStore.fetchEnrollment(route.params.id)
}

async function toggleStatus(status) {
  await courseStore.updateEnrollmentStatus(route.params.id, status)
  await courseStore.fetchEnrollment(route.params.id)
}

onMounted(async () => {
  await courseStore.fetchEnrollment(route.params.id)
})
</script>
