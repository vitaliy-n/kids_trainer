<template>
  <div>
    <h1 class="text-h4 mb-4">
      <v-icon class="mr-2">mdi-clipboard-list-outline</v-icon>
      {{ $t('plan.title') }}
    </h1>

    <v-row v-if="planStore.plans.length">
      <v-col v-for="plan in planStore.plans" :key="plan.id" cols="12" md="6">
        <v-card :to="`/plans/${plan.id}`" :color="plan.status === 'active' ? 'primary' : undefined" :variant="plan.status === 'active' ? 'tonal' : 'outlined'">
          <v-card-item>
            <v-card-title>{{ plan.title }}</v-card-title>
            <v-card-subtitle>
              {{ plan.weeks }} {{ $t('plan.weeks') }} · {{ $t(`plan.status.${plan.status}`) }}
            </v-card-subtitle>
          </v-card-item>
          <v-card-text v-if="plan.description">{{ plan.description }}</v-card-text>
          <v-card-text>
            <div class="d-flex flex-wrap ga-1 mb-2">
              <v-chip v-for="cat in plan.categories" :key="cat" size="small" label>
                {{ $t(`categories.${cat}`) }}
              </v-chip>
            </div>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>

    <v-alert v-else type="info" variant="tonal" class="mb-4">
      {{ $t('plan.noActivePlan') }}
    </v-alert>

    <v-divider class="my-6" />

    <h2 class="text-h6 mb-4">{{ $t('plan.createFromTemplate') }}</h2>
    <v-row>
      <v-col v-for="tmpl in planStore.templates" :key="tmpl.id" cols="12" sm="6" md="4">
        <v-card variant="outlined" class="h-100">
          <v-card-item>
            <v-card-title>{{ tmpl.title }}</v-card-title>
            <v-card-subtitle>{{ tmpl.weeks }} {{ $t('plan.weeks') }} · {{ tmpl.total_days }} {{ $t('plan.days') }}</v-card-subtitle>
          </v-card-item>
          <v-card-text>
            <p class="text-body-2 mb-2">{{ tmpl.description }}</p>
            <div class="d-flex flex-wrap ga-1">
              <v-chip v-for="cat in tmpl.categories" :key="cat" size="x-small" label>
                {{ $t(`categories.${cat}`) }}
              </v-chip>
            </div>
          </v-card-text>
          <v-card-actions>
            <v-btn color="primary" variant="flat" block @click="createFromTemplate(tmpl)">
              {{ $t('plan.useTemplate') }}
            </v-btn>
          </v-card-actions>
        </v-card>
      </v-col>
    </v-row>

    <v-divider class="my-6" />

    <v-btn color="secondary" prepend-icon="mdi-plus" @click="showCustomDialog = true">
      {{ $t('plan.customPlan') }}
    </v-btn>

    <v-dialog v-model="showTemplateDialog" max-width="500">
      <v-card>
        <v-card-item>
          <v-card-title>{{ $t('plan.createFromTemplate') }}: {{ selectedTemplate?.title }}</v-card-title>
        </v-card-item>
        <v-card-text>
          <p class="mb-4">{{ $t('plan.templateConfirm') }}</p>
          <v-text-field
            v-model="customTitle"
            :label="$t('plan.titleLabel')"
            prepend-inner-icon="mdi-format-title"
          />
        </v-card-text>
        <v-card-actions>
          <v-spacer />
          <v-btn variant="text" @click="showTemplateDialog = false">{{ $t('common.cancel') }}</v-btn>
          <v-btn color="primary" variant="flat" :loading="planStore.loading" @click="confirmTemplate">
            {{ $t('common.create') }}
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>

    <v-dialog v-model="showCustomDialog" max-width="600">
      <v-card>
        <v-card-item>
          <v-card-title>{{ $t('plan.customPlan') }}</v-card-title>
        </v-card-item>
        <v-card-text>
          <v-form @submit.prevent="createCustomPlan">
            <v-text-field
              v-model="customForm.title"
              :label="$t('plan.titleLabel')"
              prepend-inner-icon="mdi-format-title"
              :rules="[v => !!v || 'Required']"
              required
            />
            <v-textarea
              v-model="customForm.description"
              :label="$t('plan.descriptionLabel')"
              rows="2"
            />
            <div class="text-subtitle-1 mt-4 mb-2">{{ $t('plan.selectCategories') }}</div>
            <div class="d-flex flex-wrap ga-2 mb-4">
              <v-chip
                v-for="cat in allCategories"
                :key="cat"
                :color="customForm.categories.includes(cat) ? 'primary' : undefined"
                :variant="customForm.categories.includes(cat) ? 'flat' : 'outlined'"
                @click="toggleCategory(cat)"
                size="large"
              >
                {{ $t(`categories.${cat}`) }}
              </v-chip>
            </div>
            <div class="text-subtitle-1 mb-2">{{ $t('plan.weeks') }}: {{ customForm.weeks }}</div>
            <v-slider
              v-model="customForm.weeks"
              :min="1"
              :max="12"
              :step="1"
              color="primary"
              show-ticks
            />
            <v-btn type="submit" color="primary" block size="large" :loading="planStore.loading" class="mt-4" :disabled="customForm.categories.length === 0">
              {{ $t('common.create') }}
            </v-btn>
          </v-form>
        </v-card-text>
      </v-card>
    </v-dialog>
  </div>
</template>

<script setup>
import { reactive, ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { usePlanStore } from '@/stores/plan'
import { useChildStore } from '@/stores/child'

const router = useRouter()
const planStore = usePlanStore()
const childStore = useChildStore()

const showTemplateDialog = ref(false)
const showCustomDialog = ref(false)
const selectedTemplate = ref(null)
const customTitle = ref('')

const customForm = reactive({
  title: '',
  description: '',
  categories: [],
  weeks: 4
})

const allCategories = ['motor', 'coordination', 'neuro', 'sensory', 'speech', 'cognitive', 'social', 'massage']

onMounted(async () => {
  await childStore.fetchChildren()
  if (childStore.activeChild) {
    await Promise.all([
      planStore.fetchPlans(childStore.activeChild.id),
      planStore.fetchTemplates()
    ])
  }
})

function createFromTemplate(tmpl) {
  selectedTemplate.value = tmpl
  customTitle.value = tmpl.title
  showTemplateDialog.value = true
}

async function confirmTemplate() {
  await planStore.createPlan({
    title: customTitle.value,
    categories: selectedTemplate.value.categories,
    weeks: selectedTemplate.value.weeks,
    template_id: selectedTemplate.value.id,
    child_id: childStore.activeChild?.id
  })
  showTemplateDialog.value = false
  await planStore.fetchPlans(childStore.activeChild?.id)
}

function toggleCategory(cat) {
  const idx = customForm.categories.indexOf(cat)
  if (idx === -1) customForm.categories.push(cat)
  else customForm.categories.splice(idx, 1)
}

async function createCustomPlan() {
  await planStore.createPlan({
    ...customForm,
    child_id: childStore.activeChild?.id
  })
  showCustomDialog.value = false
  customForm.title = ''
  customForm.description = ''
  customForm.categories = []
  customForm.weeks = 4
  await planStore.fetchPlans(childStore.activeChild?.id)
}
</script>
