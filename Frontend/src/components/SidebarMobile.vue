<template>
  <!-- Mobile sidebar + menu toggle button -->
  <div>
    <!-- Menu toggle button -->
    <v-app-bar-nav-icon
      @click.stop="drawer = !drawer"
      class="menu-btn"
    ></v-app-bar-nav-icon>

    <!-- Mobile navigation drawer -->
    <v-navigation-drawer v-model="drawer" temporary class="mobile-sidebar">
      <!-- Drawer logo -->
      <div class="logo">Salon Admin</div>

      <!-- Menu list inside drawer -->
      <v-list density="compact" nav class="menu-list">
        <!-- Dashboard menu item -->
        <v-list-item
          prepend-icon="mdi-view-dashboard"
          title="Dashboard"
          @click="$router.push('/admin/dashboard')"
        />

        <!-- Users menu item -->
        <v-list-item
          prepend-icon="mdi-account-tie"
          title="Users"
          @click="$router.push('/admin/users')"
        />

        <!-- Customers menu item -->
        <v-list-item
          prepend-icon="mdi-account-multiple"
          title="Customers"
          @click="$router.push('/admin/customers')"
        />

        <!-- Report Management with Sub Menu -->
        <v-list-group value="reports">
          <template v-slot:activator="{ props }">
            <v-list-item
              v-bind="props"
              prepend-icon="mdi-chart-bar"
              title="Report Management"
            />
          </template>

          <!-- Sub Menu Items -->
          <v-list-item
            title="Customer Report"
            @click="$router.push('/admin/reports/customers')"
          />
          <v-list-item
            title="Employee Report"
            @click="$router.push('/admin/reports/employees')"
          />
          <v-list-item
            title="Daily Appointment"
            @click="$router.push('/admin/reports/daily-appointments')"
          />
          <v-list-item
            title="Monthly Appointment"
            @click="$router.push('/admin/reports/monthly-appointments')"
          />
          <v-list-item
            title="Monthly Income"
            @click="$router.push('/admin/reports/monthly-income')"
          />
          <v-list-item
            title="Payment Status"
            @click="$router.push('/admin/reports/payment-status')"
          />
        </v-list-group>

      </v-list>
    </v-navigation-drawer>
  </div>
</template>

<script>
export default {
  data() {
    return {
      drawer: false, // Drawer open/close state
    };
  },
};
</script>
