import { createApp } from 'vue'
import { createPinia } from 'pinia'
import { createI18n } from 'vue-i18n'
import vuetify from './plugins/vuetify'
import router from './router'
import App from './App.vue'
import messages from './locales'

const app = createApp(App)

app.use(createPinia())
app.use(router)
app.use(vuetify)
app.use(createI18n({
  legacy: false,
  locale: localStorage.getItem('locale') || 'uk',
  fallbackLocale: 'uk',
  messages
}))

app.mount('#app')
