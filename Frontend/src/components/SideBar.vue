<template>
  <!-- Sidebar container -->
  <div class="sidebar">
    <div class="logo">Salon Admin</div>

    <v-list density="compact" nav class="menu-list">

      <!-- Dashboard -->
      <v-list-item
        prepend-icon="mdi-view-dashboard"
        title="Dashboard"
        @click="$router.push('/admin/dashboard')"
      />

      <!-- Users -->
      <v-list-item
        prepend-icon="mdi-account-tie"
        title="Users"
        @click="$router.push('/admin/users')"
      />

      <!-- Customers -->
      <v-list-item
        prepend-icon="mdi-account-multiple"
        title="Customers"
        @click="$router.push('/admin/customers')"
      />

      <!-- Services -->
<v-list-item
  prepend-icon="mdi-content-cut"
  title="Services"
  @click="$router.push('/admin/services')"
/>


      <!-- Report Management with Sub Menu -->
      <v-list-group value="reports">
        <template v-slot:activator="{ props }">

        <!-- Report Management -->
          <v-list-item
            v-bind="props"
            prepend-icon="mdi-chart-bar"
            title="Report Management"
          />
        </template>

        <!-- Sub Menu Items -->

        <!-- Customer Report -->
        <v-list-item
          title="Customer Report"
          @click="$router.push('/admin/reports/customers')"
        />

        <!-- Employee Report -->
        <v-list-item
          title="Employee Report"
          @click="$router.push('/admin/reports/employees')"
        />

        <!-- Daily Appointment -->
        <v-list-item
          title="Daily Appointment"
          @click="$router.push('/admin/reports/daily-appointments')"
        />

        <!-- Monthly Appointment -->
        <v-list-item
          title="Monthly Appointment"
          @click="$router.push('/admin/reports/monthly-appointments')"
        />

        <!-- Monthly Income -->
        <v-list-item
          title="Monthly Income"
          @click="$router.push('/admin/reports/monthly-income')"
        />

        <!-- Payment Status -->
        <v-list-item
          title="Payment Status"
          @click="$router.push('/admin/reports/payment-status')"
        />
      </v-list-group>

    </v-list>
  </div>
</template>

<script>
export default {};
</script>
