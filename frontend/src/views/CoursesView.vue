<template>
  <div>
    <div class="d-flex align-center mb-4">
      <h1 class="text-h4 mr-4">
        <v-icon class="mr-2">mdi-school</v-icon>
        {{ $t('course.title') }}
      </h1>
      <v-spacer />
      <v-btn color="primary" prepend-icon="mdi-plus" to="/courses/create">
        {{ $t('course.create') }}
      </v-btn>
    </div>

    <v-tabs v-model="tab" class="mb-4">
      <v-tab value="available">{{ $t('course.available') }}</v-tab>
      <v-tab value="my">{{ $t('course.myCourses') }}</v-tab>
      <v-tab value="enrolled">{{ $t('course.enrolled') }}</v-tab>
    </v-tabs>

    <v-window v-model="tab">
      <v-window-item value="available">
        <v-row v-if="courseStore.courses.length">
          <v-col v-for="course in courseStore.courses" :key="course.id" cols="12" sm="6" md="4">
            <v-card :to="`/courses/${course.id}`" variant="outlined" class="h-100">
              <v-card-item>
                <v-card-title>{{ course.title }}</v-card-title>
                <v-card-subtitle>{{ course.modules_count }} {{ $t('course.modules') }}</v-card-subtitle>
              </v-card-item>
              <v-card-text v-if="course.description">{{ course.description }}</v-card-text>
              <v-card-text>
                <v-chip v-if="course.age_group" size="small" label class="mr-1">{{ course.age_group }}</v-chip>
                <v-chip v-if="course.is_public" size="small" color="info" variant="tonal">{{ $t('course.public') }}</v-chip>
              </v-card-text>
            </v-card>
          </v-col>
        </v-row>
        <v-alert v-else type="info" variant="tonal">{{ $t('course.noCourses') }}</v-alert>
      </v-window-item>

      <v-window-item value="my">
        <v-row v-if="courseStore.myCourses.length">
          <v-col v-for="course in courseStore.myCourses" :key="course.id" cols="12" sm="6" md="4">
            <v-card :to="`/courses/${course.id}`" variant="outlined" class="h-100">
              <v-card-item>
                <v-card-title>{{ course.title }}</v-card-title>
                <v-card-subtitle>{{ course.modules_count }} {{ $t('course.modules') }}</v-card-subtitle>
              </v-card-item>
              <v-card-text>
                <v-chip :color="course.status === 'published' ? 'success' : 'warning'" size="small" variant="tonal">
                  {{ $t(`course.status.${course.status}`) }}
                </v-chip>
              </v-card-text>
            </v-card>
          </v-col>
        </v-row>
        <v-alert v-else type="info" variant="tonal">{{ $t('course.noMyCourses') }}</v-alert>
      </v-window-item>

      <v-window-item value="enrolled">
        <v-row v-if="courseStore.enrollments.length">
          <v-col v-for="enr in courseStore.enrollments" :key="enr.id" cols="12" sm="6" md="4">
            <v-card :to="`/courses/enrollments/${enr.id}`" variant="outlined" class="h-100">
              <v-card-item>
                <v-card-title>{{ enr.course.title }}</v-card-title>
                <v-card-subtitle>
                  {{ enr.modules_progress.filter(m => m.status === 'completed').length }} / {{ enr.course.modules_count }} {{ $t('course.modules') }}
                </v-card-subtitle>
              </v-card-item>
              <v-card-text>
                <v-progress-linear
                  :model-value="enr.course.modules_count ? (enr.modules_progress.filter(m => m.status === 'completed').length / enr.course.modules_count * 100) : 0"
                  color="primary"
                  height="8"
                  rounded
                />
                <div class="mt-2">
                  <v-chip :color="enr.status === 'active' ? 'success' : enr.status === 'paused' ? 'warning' : 'info'" size="small" variant="tonal">
                    {{ $t(`course.enrollmentStatus.${enr.status}`) }}
                  </v-chip>
                </div>
              </v-card-text>
            </v-card>
          </v-col>
        </v-row>
        <v-alert v-else type="info" variant="tonal">{{ $t('course.noEnrollments') }}</v-alert>
      </v-window-item>
    </v-window>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useCourseStore } from '@/stores/course'
import { useChildStore } from '@/stores/child'

const courseStore = useCourseStore()
const childStore = useChildStore()
const tab = ref('available')

onMounted(async () => {
  await childStore.fetchChildren()
  await Promise.all([
    courseStore.fetchCourses(),
    courseStore.fetchMyCourses(),
  ])
  if (childStore.activeChild) {
    await courseStore.fetchEnrollments(childStore.activeChild.id)
  }
})
</script>
