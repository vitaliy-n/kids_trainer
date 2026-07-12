<template>
  <v-container max-width="700">
    <h1 class="text-h4 mb-4">{{ $t('settings.title') }}</h1>

    <v-card class="mb-4">
      <v-card-item>
        <v-card-title>{{ $t('settings.language') }}</v-card-title>
      </v-card-item>
      <v-card-text>
        <v-select
          v-model="locale"
          :items="languageItems"
          @update:model-value="changeLocale"
        />
      </v-card-text>
    </v-card>

    <v-card class="mb-4">
      <v-card-item>
        <v-card-title class="d-flex align-center">
          {{ $t('reminder.title') }}
          <v-spacer />
          <v-btn color="primary" size="small" prepend-icon="mdi-plus" @click="openAddReminder">
            {{ $t('reminder.add') }}
          </v-btn>
        </v-card-title>
      </v-card-item>
      <v-card-text>
        <v-alert v-if="!reminderStore.reminders.length" type="info" variant="tonal">
          {{ $t('reminder.none') }}
        </v-alert>
        <v-list v-else>
          <v-list-item v-for="r in reminderStore.reminders" :key="r.id">
            <template #prepend>
              <v-switch
                :model-value="r.enabled"
                @update:model-value="toggleReminder(r.id)"
                color="primary"
                hide-details
              />
            </template>
            <v-list-item-title>
              {{ r.time }}
              <v-chip v-if="r.child_name" size="x-small" class="ml-2">{{ r.child_name }}</v-chip>
              <v-chip v-else size="x-small" class="ml-2" color="info">{{ $t('reminder.global') }}</v-chip>
            </v-list-item-title>
            <v-list-item-subtitle>
              <span v-if="r.days_of_week?.length">{{ r.days_of_week.join(', ') }}</span>
              <span v-else>{{ $t('reminder.everyDay') }}</span>
              <span v-if="r.message"> · {{ r.message }}</span>
            </v-list-item-subtitle>
            <template #append>
              <v-btn icon="mdi-delete" size="small" variant="text" color="error" @click="deleteReminder(r.id)" />
            </template>
          </v-list-item>
        </v-list>
      </v-card-text>
    </v-card>

    <v-dialog v-model="showReminderDialog" max-width="500">
      <v-card>
        <v-card-item>
          <v-card-title>{{ $t('reminder.add') }}</v-card-title>
        </v-card-item>
        <v-card-text>
          <v-select
            v-model="reminderForm.child_id"
            :items="childOptions"
            :label="$t('reminder.child')"
            clearable
          />
          <v-text-field
            v-model="reminderForm.time"
            type="time"
            :label="$t('reminder.time')"
            prepend-inner-icon="mdi-clock"
          />
          <div class="text-subtitle-2 mt-4 mb-2">{{ $t('reminder.daysOfWeek') }}</div>
          <div class="d-flex flex-wrap ga-2 mb-4">
            <v-chip
              v-for="day in weekDays"
              :key="day.value"
              :color="reminderForm.days_of_week.includes(day.value) ? 'primary' : undefined"
              :variant="reminderForm.days_of_week.includes(day.value) ? 'flat' : 'outlined'"
              @click="toggleDay(day.value)"
              size="small"
            >
              {{ day.label }}
            </v-chip>
          </div>
          <div class="text-subtitle-2 mb-2">{{ $t('reminder.categories') }}</div>
          <div class="d-flex flex-wrap ga-2 mb-4">
            <v-chip
              v-for="cat in allCategories"
              :key="cat"
              :color="reminderForm.exercise_categories.includes(cat) ? 'primary' : undefined"
              :variant="reminderForm.exercise_categories.includes(cat) ? 'flat' : 'outlined'"
              @click="toggleReminderCategory(cat)"
              size="small"
            >
              {{ $t(`categories.${cat}`) }}
            </v-chip>
          </div>
          <v-text-field
            v-model="reminderForm.message"
            :label="$t('reminder.customMessage')"
            prepend-inner-icon="mdi-message-text"
          />
          <v-btn color="primary" block class="mt-2" :loading="reminderStore.loading" @click="saveReminder">
            {{ $t('common.save') }}
          </v-btn>
        </v-card-text>
      </v-card>
    </v-dialog>
  </v-container>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { useI18n } from 'vue-i18n'
import { useReminderStore } from '@/stores/reminder'
import { useChildStore } from '@/stores/child'

const { locale, t } = useI18n()
const reminderStore = useReminderStore()
const childStore = useChildStore()

const showReminderDialog = ref(false)

const reminderForm = reactive({
  child_id: null,
  time: '10:00',
  days_of_week: [],
  exercise_categories: [],
  message: '',
  enabled: true
})

const allCategories = ['motor', 'coordination', 'neuro', 'sensory', 'speech', 'cognitive', 'social', 'massage']

const weekDays = [
  { value: 'mon', label: t('reminder.mon') },
  { value: 'tue', label: t('reminder.tue') },
  { value: 'wed', label: t('reminder.wed') },
  { value: 'thu', label: t('reminder.thu') },
  { value: 'fri', label: t('reminder.fri') },
  { value: 'sat', label: t('reminder.sat') },
  { value: 'sun', label: t('reminder.sun') },
]

const childOptions = computed(() => [
  { title: t('reminder.global'), value: null },
  ...childStore.children.map(c => ({ title: c.name, value: c.id }))
])

const languageItems = [
  { title: 'Українська', value: 'uk' },
  { title: 'English', value: 'en' },
  { title: 'Русский', value: 'ru' }
]

function changeLocale(val) {
  locale.value = val
  localStorage.setItem('locale', val)
}

function openAddReminder() {
  Object.assign(reminderForm, {
    child_id: null,
    time: '10:00',
    days_of_week: [],
    exercise_categories: [],
    message: '',
    enabled: true
  })
  showReminderDialog.value = true
}

function toggleDay(day) {
  const idx = reminderForm.days_of_week.indexOf(day)
  if (idx === -1) reminderForm.days_of_week.push(day)
  else reminderForm.days_of_week.splice(idx, 1)
}

function toggleReminderCategory(cat) {
  const idx = reminderForm.exercise_categories.indexOf(cat)
  if (idx === -1) reminderForm.exercise_categories.push(cat)
  else reminderForm.exercise_categories.splice(idx, 1)
}

async function saveReminder() {
  await reminderStore.createReminder({ ...reminderForm })
  showReminderDialog.value = false
}

async function toggleReminder(id) {
  await reminderStore.toggleReminder(id)
}

async function deleteReminder(id) {
  await reminderStore.deleteReminder(id)
}

onMounted(async () => {
  await Promise.all([
    reminderStore.fetchReminders(),
    childStore.fetchChildren()
  ])
})
</script>
