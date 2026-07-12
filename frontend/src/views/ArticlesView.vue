<template>
  <div>
    <h1 class="text-h4 mb-4">{{ $t('article.title') }}</h1>
    <v-text-field
      v-model="search"
      :label="$t('article.search')"
      prepend-inner-icon="mdi-magnify"
      density="compact"
      class="mb-4"
      @update:model-value="onSearch"
    />
    <v-row v-if="articles.length">
      <v-col v-for="article in articles" :key="article.id" cols="12" md="6" lg="4">
        <v-card :to="`/articles/${article.id}`" hover>
          <v-card-item>
            <v-card-title class="text-subtitle-1">{{ article.title }}</v-card-title>
            <v-card-subtitle v-if="article.category">{{ $t(`categories.${article.category}`) }}</v-card-subtitle>
          </v-card-item>
          <v-card-text>
            <p class="text-body-2">{{ article.excerpt }}</p>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
    <v-alert v-else type="info" variant="tonal">{{ $t('common.noData') }}</v-alert>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '@/api'

const articles = ref([])
const search = ref('')
let searchTimer = null

onMounted(async () => {
  try {
    const { data } = await api.get('/articles')
    articles.value = data.data || data
  } catch {}
})

function onSearch() {
  clearTimeout(searchTimer)
  searchTimer = setTimeout(async () => {
    try {
      const { data } = await api.get('/articles', { params: { q: search.value } })
      articles.value = data.data || data
    } catch {}
  }, 300)
}
</script>
