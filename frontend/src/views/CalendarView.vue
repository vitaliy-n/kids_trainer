<template>
  <div>
    <div class="d-flex align-center mb-4">
      <h1 class="text-h4 mr-4">
        <v-icon class="mr-2">mdi-calendar-week</v-icon>
        {{ $t('calendar.title') }}
      </h1>
      <v-spacer />
      <v-btn-toggle mandatory color="primary" density="compact">
        <v-btn icon="mdi-chevron-left" variant="outlined" @click="changeWeek(-1)" />
        <v-btn variant="outlined" @click="goToday">{{ $t('calendar.today') }}</v-btn>
        <v-btn icon="mdi-chevron-right" variant="outlined" @click="changeWeek(1)" />
      </v-btn-toggle>
    </div>

    <div class="text-h6 mb-4 text-center">{{ weekRangeText }}</div>

    <v-row class="calendar-grid" no-gutters>
      <v-col v-for="day in weekDays" :key="day.date" cols="12" sm="6" md="4" lg="12" class="day-col">
        <v-card
          class="day-card"
          :class="{ 'day-today': day.isToday }"
          variant="outlined"
          @dragover.prevent="onDragOver($event, day)"
          @dragleave="onDragLeave($event, day)"
          @drop.prevent="onDrop($event, day)"
        >
          <v-card-item class="py-2 px-3">
            <div class="d-flex align-center">
              <span class="text-subtitle-2">{{ day.label }}</span>
              <v-spacer />
              <v-btn
                icon="mdi-plus"
                size="x-small"
                variant="text"
                color="primary"
                @click="openAdd(day)"
              />
            </div>
            <div class="text-caption text-grey">{{ day.dateDisplay }}</div>
          </v-card-item>
          <v-card-text class="pa-2 pt-0">
            <div
              v-for="item in day.items"
              :key="item.id"
              class="exercise-card mb-2"
              :style="{ borderLeftColor: item.color || '#757575' }"
              :class="{ 'exercise-completed': item.is_completed }"
              draggable="true"
              @dragstart="onDragStart($event, item)"
              @click="openEdit(item)"
            >
              <div class="d-flex align-center">
                <v-checkbox
                  :model-value="item.is_completed"
                  density="compact"
                  hide-details
                  color="success"
                  class="flex-grow-0"
                  @click.stop
                  @update:model-value="toggleComplete(item)"
                />
                <div class="flex-grow-1">
                  <div class="text-body-2 font-weight-medium">{{ item.title || item.custom_title }}</div>
                  <div class="text-caption text-grey">
                    <span v-if="item.scheduled_time">{{ item.scheduled_time }}</span>
                    <span v-if="item.scheduled_time"> · </span>
                    {{ item.duration_minutes }} {{ $t('calendar.min') }}
                  </div>
                </div>
              </div>
            </div>
            <div v-if="!day.items.length" class="text-center text-grey text-caption py-4">
              {{ $t('calendar.noExercises') }}
            </div>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>

    <ScheduleExerciseDialog
      v-model="showDialog"
      :preset-date="presetDate"
      :preset-time="presetTime"
      :editing-item="editingItem"
      :child-id="childStore.activeChild?.id"
      @saved="onSaved"
      @deleted="onDeleted"
    />
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useScheduleStore } from '@/stores/schedule'
import { useChildStore } from '@/stores/child'
import ScheduleExerciseDialog from '@/components/ScheduleExerciseDialog.vue'
import api from '@/api'

const scheduleStore = useScheduleStore()
const childStore = useChildStore()

const currentWeekStart = ref(getMonday(new Date()))
const showDialog = ref(false)
const presetDate = ref('')
const presetTime = ref('')
const editingItem = ref(null)
const draggedItem = ref(null)

const dayNames = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun']

function getMonday(d) {
  const date = new Date(d)
  const day = date.getDay()
  const diff = date.getDate() - day + (day === 0 ? -6 : 1)
  date.setDate(diff)
  date.setHours(0, 0, 0, 0)
  return date.toISOString().slice(0, 10)
}

const weekDays = computed(() => {
  const start = new Date(currentWeekStart.value)
  const today = new Date().toISOString().slice(0, 10)

  return dayNames.map((dn, i) => {
    const date = new Date(start)
    date.setDate(start.getDate() + i)
    const dateStr = date.toISOString().slice(0, 10)
    return {
      date: dateStr,
      label: dn,
      dateDisplay: date.toLocaleDateString('uk-UA', { day: 'numeric', month: 'short' }),
      isToday: dateStr === today,
      items: scheduleStore.items.filter(item => item.scheduled_date === dateStr)
    }
  })
})

const weekRangeText = computed(() => {
  const start = new Date(currentWeekStart.value)
  const end = new Date(start)
  end.setDate(start.getDate() + 6)
  return `${start.toLocaleDateString('uk-UA', { day: 'numeric', month: 'long' })} — ${end.toLocaleDateString('uk-UA', { day: 'numeric', month: 'long' })}`
})

function changeWeek(delta) {
  const d = new Date(currentWeekStart.value)
  d.setDate(d.getDate() + delta * 7)
  currentWeekStart.value = d.toISOString().slice(0, 10)
  loadWeek()
}

function goToday() {
  currentWeekStart.value = getMonday(new Date())
  loadWeek()
}

async function loadWeek() {
  if (childStore.activeChild) {
    await scheduleStore.fetchWeek(childStore.activeChild.id, currentWeekStart.value)
  }
}

function openAdd(day) {
  editingItem.value = null
  presetDate.value = day.date
  presetTime.value = ''
  showDialog.value = true
}

function openEdit(item) {
  editingItem.value = item
  presetDate.value = item.scheduled_date
  presetTime.value = item.scheduled_time || ''
  showDialog.value = true
}

async function onSaved() {
  await loadWeek()
}

async function onDeleted() {
  if (editingItem.value) {
    await scheduleStore.delete(editingItem.value.id)
    editingItem.value = null
    showDialog.value = false
    await loadWeek()
  }
}

async function toggleComplete(item) {
  if (item.is_completed) return
  await scheduleStore.complete(item.id)
  await loadWeek()
}

function onDragStart(e, item) {
  draggedItem.value = item
  e.dataTransfer.effectAllowed = 'move'
}

function onDragOver(e, day) {
  e.currentTarget.classList.add('drag-over')
}

function onDragLeave(e, day) {
  e.currentTarget.classList.remove('drag-over')
}

async function onDrop(e, day) {
  e.currentTarget.classList.remove('drag-over')
  if (draggedItem.value && draggedItem.value.scheduled_date !== day.date) {
    await scheduleStore.update(draggedItem.value.id, {
      scheduled_date: day.date,
      scheduled_time: draggedItem.value.scheduled_time
    })
    await loadWeek()
  }
  draggedItem.value = null
}

onMounted(async () => {
  await childStore.fetchChildren()
  if (childStore.activeChild) {
    await loadWeek()
  }
})
</script>

<style scoped>
.calendar-grid {
  gap: 0;
}
@media (min-width: 1280px) {
  .day-col {
    flex: 0 0 14.28%;
    max-width: 14.28%;
  }
}
.day-card {
  min-height: 200px;
  transition: background-color 0.2s;
}
.day-today {
  border-color: rgb(var(--v-theme-primary));
  border-width: 2px;
}
.drag-over {
  background-color: rgba(var(--v-theme-primary), 0.1);
}
.exercise-card {
  border-left: 4px solid #757575;
  border-radius: 4px;
  padding: 4px 8px;
  cursor: pointer;
  background: rgba(0,0,0,0.03);
  transition: opacity 0.2s;
}
.exercise-card:hover {
  background: rgba(0,0,0,0.06);
}
.exercise-completed {
  opacity: 0.5;
  text-decoration: line-through;
}
</style>
