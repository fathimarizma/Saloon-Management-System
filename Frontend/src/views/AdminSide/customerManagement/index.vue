<template>
  <v-container fluid>
    <!-- Top Row: Filters + Add Customer -->
    <div
      class="customer-actions d-flex align-center justify-space-between pa-5"
    >
      <!-- Filters Left Side -->
      <div class="filters d-flex gap-4 align-center">
        <v-text-field
          class="search-input"
          v-model="filters.name"
          label="Search Name"
          dense
          hide-details
          clearable
        ></v-text-field>

        <v-text-field
          v-model="filters.phone"
          class="search-input"
          label="Phone"
          dense
          hide-details
          clearable
        ></v-text-field>

        <v-select
          class="search-input"
          v-model="filters.status"
          :items="['All', 'Active', 'Inactive']"
          label="Visit Status"
          dense
          hide-details
        ></v-select>
      </div>

      <!-- Add Customer Button Right Side -->
      <div>
        <v-btn color="primary" class="add_button" @click="openCreateForm()">
          <span class="text">Add Customer</span>
        </v-btn>
      </div>
    </div>

    <!-- Customer Table -->
    <CustomerTable ref="customerTable" :filters="filters" />

    <!-- Add Customer Dialog -->
    <v-dialog v-model="showForm" max-width="500px" persistent>
      <v-card class="form">
        <v-card-title class="d-flex justify-space-between align-center">
          <span class="header">Add Customer</span>
          <v-btn icon @click="closeAddForm">
            <v-icon color="primary">mdi-close</v-icon>
          </v-btn>
        </v-card-title>

        <v-card-text>
          <AddCustomer @closeForm="closeAddForm" />
        </v-card-text>
      </v-card>
    </v-dialog>
  </v-container>
</template>

<script>
import CustomerTable from "@/views/AdminSide/customerManagement/components/table.vue";
import AddCustomer from "@/views/AdminSide/customerManagement/components/addCustomer.vue";

export default {
  components: {
    CustomerTable,
    AddCustomer,
  },

  data() {
    return {
      showForm: false,
      filters: {
        name: "",
        phone: "",
        status: "All",
      },
    };
  },

  methods: {
    openCreateForm() {
      this.showForm = true;
    },
    closeAddForm() {
      this.showForm = false;
      this.$refs.customerTable.getCustomers();
    },
  },
};
</script>
