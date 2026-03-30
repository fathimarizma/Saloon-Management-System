<template>
  <!-- Customer table container -->
  <v-container fluid class="table-container">
    <v-card class="table-card" elevation="0">
      <!-- Data table display karana section -->
      <v-data-table
        :items="items"
        :headers="headers"
        :loading="loading"
        class="custom-table"
        density="comfortable"
      >
        <!-- Name column -->
        <template v-slot:item.name="{ item }">
          <div class="cell-text">{{ item.name }}</div>
        </template>

        <!-- Email column -->
        <template v-slot:item.email="{ item }">
          <div class="cell-text">{{ item.email }}</div>
        </template>

        <!-- Phone column -->
        <template v-slot:item.phone="{ item }">
          <div class="cell-text">{{ item.phone }}</div>
        </template>

        <!-- Registered Date column -->
        <template v-slot:item.registered_date="{ item }">
          <div class="cell-text">{{ item.registered_date }}</div>
        </template>

        <!-- Status column with color chips -->
        <template v-slot:item.status="{ item }">
          <v-chip
            :class="
              item.status === 'Active' ? 'status-active' : 'status-inactive'
            "
            size="small"
            label
          >
            {{ item.status }}
          </v-chip>
        </template>

        <!-- Actions column (Edit / Delete buttons) -->
        <template v-slot:item.actions="{ item }">
          <div class="action-buttons">
            <v-btn icon class="edit_button" @click="openEditForm(item)">
              <v-icon>mdi-pencil</v-icon>
            </v-btn>

            <v-btn icon class="delete_button" @click="closeEditForm(item.id)">
              <v-icon>mdi-delete</v-icon>
            </v-btn>
          </div>
        </template>
      </v-data-table>
    </v-card>
  </v-container>
</template>

<script lang="ts">
/* Customer Table component - Vue + Vuetify */
import UpdateCustomer from "./updateCustomer.vue";

export default {
  name: "CustomerTable",

  /* Child components used */
  components: {
    UpdateCustomer,
  },

  /* Local component state */
  data() {
    return {
      loading: false, // Table loading state
      showEditForm: false, // Edit form visibility
      selectedItem: {}, // Selected customer for editing

      /* Sample customer data */
      items: [
        {
          id: 1,
          name: "Nimal Perera",
          email: "nimal@gmail.com",
          phone: "0771234567",
          registered_date: "2025-12-01",
          status: "Active",
        },
        {
          id: 2,
          name: "Kamal Silva",
          email: "kamal@gmail.com",
          phone: "0719876543",
          registered_date: "2025-11-20",
          status: "Inactive",
        },
        {
          id: 3,
          name: "Saman Kumara",
          email: "saman@gmail.com",
          phone: "0754567890",
          registered_date: "2025-10-15",
          status: "Active",
        },
      ],

      /* Table column headers */
      headers: [
        { title: "Name", value: "name" },
        { title: "Email", value: "email" },
        { title: "Phone", value: "phone" },
        { title: "Registered Date", value: "registered_date" },
        { title: "Status", value: "status" },
        {
          title: "Actions",
          value: "actions",
          sortable: false,
          width: 110,
          align: "center",
        },
      ],
    };
  },

  /* Component methods */
  methods: {
    /* Edit button click karama form open karana function */
    openEditForm(item: any) {
      this.selectedItem = item;
      this.showEditForm = true;
    },

    /* Delete / close form function */
    closeEditForm(id: number) {
      this.showEditForm = false;
    },
  },
};

// import UpdateCustomer from "./updateCustomer.vue";

// export default {
//   name: "CustomerTable",

//   // Props received from parent component
//   props: {
//     items: {
//       type: Array,
//       required: true,
//     },
//   },

//   // Child components used in this component
//   components: {
//     UpdateCustomer,
//   },

//   // Local component state
//   data() {
//     return {
//       items: [], // Customer list
//       loading: false, // Loading state for table
//       showEditForm: false, // Control edit form visibility
//       selectedItem: {}, // Selected customer for editing

//       // Table column headers
//       headers: [
//         { title: "Name", value: "name" },
//         { title: "Email", value: "email" },
//         { title: "Phone", value: "phone" },
//         { title: "Registered Date", value: "registered_date" },
//         { title: "Status", value: "status" },
//       ],

//     };
//   },

//   // Lifecycle hook: runs when component is created
//   async created() {
//     await this.getCustomers();
//   },

//   // Component methods
//   methods: {
//     // Open edit form and set selected customer
//     openEditForm(item) {
//       this.selectedItem = item;
//       this.showEditForm = true;
//     },

//     // Close edit form and refresh customer list
//     closeEditForm(id) {
//       this.showEditForm = false;
//       this.getCustomers();
//     },
//   },
// };
</script>
