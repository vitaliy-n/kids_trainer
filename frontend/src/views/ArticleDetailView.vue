<template>
  <div v-if="article">
    <v-btn :to="{ name: 'articles' }" variant="text" prepend-icon="mdi-arrow-left" class="mb-4">
      {{ $t('common.back') }}
    </v-btn>
    <v-card>
      <v-card-item>
        <v-card-title class="text-h4">{{ article.title }}</v-card-title>
        <v-card-subtitle v-if="article.category">{{ $t(`categories.${article.category}`) }}</v-card-subtitle>
      </v-card-item>
      <v-card-text>
        <div v-html="article.content" />
      </v-card-text>
    </v-card>
  </div>
  <v-progress-circular v-else indeterminate color="primary" />
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import api from '@/api'

const route = useRoute()
const article = ref(null)

onMounted(async () => {
  try {
    const { data } = await api.get(`/articles/${route.params.id}`)
    article.value = data
  } catch {}
})
</script>
