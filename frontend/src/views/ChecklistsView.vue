<template>
  <div>
    <h1 class="text-h4 mb-4">{{ $t('checklist.title') }}</h1>
    <v-alert type="warning" variant="tonal" class="mb-4" icon="mdi-information">
      {{ $t('checklist.disclaimer') }}
    </v-alert>

    <v-expansion-panels v-if="groups.length">
      <v-expansion-panel v-for="group in groups" :key="group.age_group">
        <v-expansion-panel-title>
          {{ $t(`ageGroups.${group.age_group}`) }}
          <v-chip class="ml-2" size="small">
            {{ group.items.filter(i => i.achieved).length }}/{{ group.items.length }}
          </v-chip>
        </v-expansion-panel-title>
        <v-expansion-panel-text>
          <v-list>
            <v-list-item v-for="item in group.items" :key="item.id">
              <v-list-item-title>{{ item.description }}</v-list-item-title>
              <v-list-item-subtitle>{{ $t(`categories.${item.category}`) }}</v-list-item-subtitle>
              <template #append>
                <v-switch
                  :model-value="item.achieved"
                  color="success"
                  @update:model-value="toggleItem(item)"
                />
              </template>
            </v-list-item>
          </v-list>
        </v-expansion-panel-text>
      </v-expansion-panel>
    </v-expansion-panels>
    <v-alert v-else type="info" variant="tonal">{{ $t('common.noData') }}</v-alert>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '@/api'
import { useChildStore } from '@/stores/child'

const childStore = useChildStore()
const groups = ref([])

onMounted(async () => {
  await childStore.fetchChildren()
  const childId = childStore.activeChild?.id
  try {
    const { data } = await api.get('/checklists', { params: { child_id: childId } })
    groups.value = data
  } catch {}
})

async function toggleItem(item) {
  try {
    const { data } = await api.post(`/checklists/${item.id}/toggle`, { child_id: childStore.activeChild?.id })
    item.achieved = data.achieved
  } catch {}
}
</script>
