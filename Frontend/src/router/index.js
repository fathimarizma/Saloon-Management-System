import { createRouter, createWebHistory } from "vue-router"

import Home from "./modules/home"
import Users from "./modules/users"
import Customers from "./modules/customers"
import Reports from "./modules/reports"
import Services from "./modules/services"

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    ...Home,
    ...Users,
    ...Customers,
    ...Reports,
    ...Services,
  ],
})

export default router
