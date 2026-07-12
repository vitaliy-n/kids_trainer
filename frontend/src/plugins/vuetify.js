import 'vuetify/styles'
import '@mdi/font/css/materialdesignicons.css'
import { createVuetify } from 'vuetify'

export default createVuetify({
  theme: {
    defaultTheme: 'light',
    themes: {
      light: {
        colors: {
          primary: '#6750A4',
          secondary: '#625B71',
          accent: '#7D5260',
          background: '#FFFBFE',
          surface: '#FFFBFE',
          success: '#386A20',
          warning: '#7E5700',
          error: '#BA1A1A',
          info: '#2B6B80'
        }
      }
    }
  },
  icons: {
    defaultSet: 'mdi'
  }
})
