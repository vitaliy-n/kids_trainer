<template>
  <div v-if="courseStore.currentCourse">
    <v-btn variant="text" prepend-icon="mdi-arrow-left" to="/courses" class="mb-4">
      {{ $t('common.back') }}
    </v-btn>

    <v-card class="mb-4">
      <v-card-item>
        <v-card-title class="text-h5">{{ courseStore.currentCourse.title }}</v-card-title>
        <v-card-subtitle>
          {{ courseStore.currentCourse.modules?.length || 0 }} {{ $t('course.modules') }}
          <span v-if="courseStore.currentCourse.age_group"> · {{ courseStore.currentCourse.age_group }}</span>
        </v-card-subtitle>
      </v-card-item>
      <v-card-text v-if="courseStore.currentCourse.description">
        <p class="text-body-1">{{ courseStore.currentCourse.description }}</p>
      </v-card-text>
      <v-card-actions v-if="!isMyCourse">
        <v-btn color="primary" variant="flat" prepend-icon="mdi-school" @click="enroll">
          {{ $t('course.enroll') }}
        </v-btn>
      </v-card-actions>
      <v-card-actions v-if="isMyCourse">
        <v-btn :to="`/courses/${courseStore.currentCourse.id}/edit`" variant="text" prepend-icon="mdi-pencil">
          {{ $t('common.edit') }}
        </v-btn>
        <v-btn color="error" variant="text" prepend-icon="mdi-delete" @click="deleteCourse">
          {{ $t('common.delete') }}
        </v-btn>
      </v-card-actions>
    </v-card>

    <div class="text-h6 mb-3">{{ $t('course.modules') }}</div>
    <v-row>
      <v-col v-for="module in courseStore.currentCourse.modules" :key="module.id" cols="12" md="6">
        <v-card variant="outlined">
          <v-card-item>
            <v-card-title>{{ module.title }}</v-card-title>
            <v-card-subtitle>{{ module.duration_weeks }} {{ $t('course.weeks') }}</v-card-subtitle>
          </v-card-item>
          <v-card-text v-if="module.description">{{ module.description }}</v-card-text>
          <v-card-text v-if="module.goal">
            <v-alert type="info" variant="tonal" density="compact" icon="mdi-target">
              {{ module.goal }}
            </v-alert>
          </v-card-text>
          <v-card-text>
            <div class="text-subtitle-2 mb-2">{{ $t('course.exercises') }} ({{ module.exercises?.length || 0 }})</div>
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
              <v-list-item v-if="!module.exercises?.length">
                <v-list-item-title class="text-grey">{{ $t('course.noExercises') }}</v-list-item-title>
              </v-list-item>
            </v-list>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
  </div>

  <v-progress-circular v-else-if="courseStore.loading" indeterminate color="primary" />
</template>

<script setup>
import { computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useCourseStore } from '@/stores/course'
import { useChildStore } from '@/stores/child'

const route = useRoute()
const router = useRouter()
const courseStore = useCourseStore()
const childStore = useChildStore()

const isMyCourse = computed(() => {
  const my = courseStore.myCourses.find(c => c.id === parseInt(route.params.id))
  return !!my
})

function categoryColor(cat) {
  const colors = {
    motor: '#1867C0', coordination: '#00897B', neuro: '#7B1FA2',
    sensory: '#EF6C00', speech: '#C62828', cognitive: '#283593',
    social: '#AD1457', massage: '#558B2F'
  }
  return colors[cat] || '#757575'
}

async function enroll() {
  await childStore.fetchChildren()
  if (!childStore.activeChild) {
    router.push('/children')
    return
  }
  await courseStore.enroll(route.params.id, childStore.activeChild.id)
  router.push('/courses')
}

async function deleteCourse() {
  await courseStore.deleteCourse(route.params.id)
  router.push('/courses')
}

onMounted(async () => {
  await courseStore.fetchCourse(route.params.id)
  await courseStore.fetchMyCourses()
})
</script>
