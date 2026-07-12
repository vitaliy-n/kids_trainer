<template>
  <v-menu v-if="childStore.hasChildren" offset="10">
    <template #activator="{ props }">
      <v-btn v-bind="props" variant="text" class="text-none">
        <v-avatar size="32" class="mr-2" :color="avatarColor(childStore.activeChild)">
          <span class="text-body-2">{{ childStore.activeChild?.avatar || childStore.activeChild?.name?.[0]?.toUpperCase() || '?' }}</span>
        </v-avatar>
        <span class="d-none d-sm-inline">{{ childStore.activeChild?.name }}</span>
        <v-icon end>mdi-chevron-down</v-icon>
      </v-btn>
    </template>
    <v-list min-width="220">
      <v-list-subheader>{{ $t('children.switchChild') }}</v-list-subheader>
      <v-list-item
        v-for="child in childStore.children"
        :key="child.id"
        @click="switchChild(child.id)"
        :active="child.is_active"
      >
        <template #prepend>
          <v-avatar size="32" :color="avatarColor(child)">
            <span class="text-body-2">{{ child.avatar || child.name?.[0]?.toUpperCase() || '?' }}</span>
          </v-avatar>
        </template>
        <v-list-item-title>{{ child.name }}</v-list-item-title>
        <v-list-item-subtitle>{{ $t(`ageGroups.${child.age_group}`) }}</v-list-item-subtitle>
        <template #append>
          <v-icon v-if="child.is_active" color="primary" size="small">mdi-check-circle</v-icon>
        </template>
      </v-list-item>
      <v-divider />
      <v-list-item to="/children" prepend-icon="mdi-account-multiple-plus">
        <v-list-item-title>{{ $t('children.manage') }}</v-list-item-title>
      </v-list-item>
    </v-list>
  </v-menu>
</template>

<script setup>
import { useChildStore } from '@/stores/child'

const childStore = useChildStore()

function avatarColor(child) {
  const colors = ['primary', 'secondary', 'accent', 'success', 'warning', 'info', 'error']
  if (!child) return 'primary'
  const idx = (child.id || 0) % colors.length
  return colors[idx]
}

async function switchChild(id) {
  if (id !== childStore.activeChild?.id) {
    await childStore.activateChild(id)
  }
}
</script>
