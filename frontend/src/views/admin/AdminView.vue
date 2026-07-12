<template>
  <div>
    <h1 class="text-h4 mb-4">Admin Panel</h1>
    <v-row>
      <v-col v-for="item in menuItems" :key="item.to" cols="12" sm="6" md="4">
        <v-card :to="item.to" hover>
          <v-card-text class="d-flex align-center pa-6">
            <v-icon size="40" class="mr-4" color="primary">{{ item.icon }}</v-icon>
            <div class="text-h6">{{ item.title }}</div>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
  </div>
</template>

<script setup>
const menuItems = [
  { to: '/admin/exercises', icon: 'mdi-run', title: 'Exercises' },
  { to: '/admin/programs', icon: 'mdi-format-list-bulleted', title: 'Programs' },
  { to: '/admin/articles', icon: 'mdi-book-open', title: 'Articles' },
  { to: '/admin/checklists', icon: 'mdi-clipboard-check', title: 'Checklists' },
  { to: '/admin/badges', icon: 'mdi-trophy', title: 'Badges' },
  { to: '/admin/users', icon: 'mdi-account-group', title: 'Users' }
]
</script>
