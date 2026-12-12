import { createApp } from 'vue'
import './style.css'
import App from './App.vue'
import { startAnalytics } from './composables/useAnalytics'

createApp(App).mount('#app')
startAnalytics()
