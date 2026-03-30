/**
 * main.js
 * Bootstraps Vuetify and other plugins then mounts the App
 */

// Vue
import { createApp } from "vue"
import App from "./App.vue"

// Router
import router from "@/router"

// Plugins
import commonmixins from "@/Mixins/commonmixins"
import { registerPlugins } from "@/plugins"

// Vuetify
import vuetify from "@/plugins/vuetify"  // ✅ Use pre-configured Vuetify instance

// Styles
import "vuetify/styles"
import '@mdi/font/css/materialdesignicons.css'
//import "vuetify/styles"    // this loads all Vuetify SASS/CSS
import "@/styles/settings.scss"
import "@/assets/scss/sidebar.scss"
import "@/assets/scss/admin.scss"
import "@/assets/scss/home.scss"
import "@/assets/scss/header.scss"
import "@/assets/scss/global_styles.scss"
import "@/assets/scss/user_management.scss"
import "@/assets/scss/customerManegement.scss"
import "@/assets/scss/tableStyle.scss"
import "@/assets/scss/footer.scss"
import "@/assets/scss/filters.scss"
import "@/assets/scss/reports.scss"
import "@/assets/scss/serviceManagement.scss"

// Create app
const app = createApp(App)

// Global mixin
app.mixin(commonmixins)

// Register other plugins (Pinia, Axios, etc.)
registerPlugins(app)

// Use router & Vuetify
app.use(router)
app.use(vuetify)

// Mount app
app.mount("#app")
