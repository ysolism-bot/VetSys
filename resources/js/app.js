import { createApp } from 'vue';
import App from './App.vue';
import router from './router';

// Vuetify
import 'vuetify/styles'
import { createVuetify } from 'vuetify'
import * as components from 'vuetify/components'
import * as directives from 'vuetify/directives'
import '@mdi/font/css/materialdesignicons.css' // Ensure you are using css-loader

const vuetify = createVuetify({
  components,
  directives,
  theme: {
    defaultTheme: 'light',
    themes: {
      light: {
        colors: {
          primary: '#0D47A1', // High contrast Blue (WCAG AAA)
          secondary: '#37474F', // Dark Blue Grey
          accent: '#00BFA5',
          error: '#B71C1C', // High contrast Red
          info: '#01579B',
          success: '#1B5E20',
          warning: '#E65100',
          background: '#FFFFFF',
          surface: '#FAFAFA',
        }
      }
    }
  }
})

const app = createApp(App);
app.use(vuetify);
app.use(router);
app.mount('#app');
