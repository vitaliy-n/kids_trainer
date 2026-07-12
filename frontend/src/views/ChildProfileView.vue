<template>
  <v-container max-width="600">
    <v-card>
      <v-card-item>
        <v-card-title class="text-h5">
          <v-icon class="mr-2">mdi-account-child</v-icon>
          {{ $t('child.title') }}
        </v-card-title>
      </v-card-item>
      <v-card-text>
        <v-form @submit.prevent="saveChild">
          <v-text-field
            v-model="form.name"
            :label="$t('child.name')"
            prepend-inner-icon="mdi-account"
            :rules="[v => !!v || 'Required']"
            required
          />
          <v-text-field
            v-model="form.birth_date"
            :label="$t('child.birthDate')"
            type="date"
            prepend-inner-icon="mdi-calendar"
            :rules="[v => !!v || 'Required']"
            required
          />
          <div v-if="childStore.child?.age_group" class="mt-4">
            <v-chip color="primary">
              {{ $t('child.ageGroup') }}: {{ $t(`ageGroups.${childStore.child.age_group}`) }}
            </v-chip>
          </div>
          <v-btn
            type="submit"
            color="primary"
            block
            size="large"
            :loading="childStore.loading"
            class="mt-4"
          >
            {{ childStore.hasChild ? $t('child.update') : $t('child.create') }}
          </v-btn>
        </v-form>
      </v-card-text>
    </v-card>
  </v-container>
</template>

<script setup>
import { reactive, onMounted } from 'vue'
import { useChildStore } from '@/stores/child'

const childStore = useChildStore()

const form = reactive({
  name: '',
  birth_date: ''
})

onMounted(async () => {
  await childStore.fetchChild()
  if (childStore.child) {
    form.name = childStore.child.name
    form.birth_date = childStore.child.birth_date
  }
})

async function saveChild() {
  if (childStore.hasChild) {
    await childStore.updateChild(form)
  } else {
    await childStore.createChild(form)
  }
}
</script>
