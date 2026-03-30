<template>
  <!-- Main wrapper with padding and margin -->
  <div class="pl-5 pr-5 mt-1 category">
    <!-- Container for the update form -->
    <v-container class="form">
      <!-- Vuetify form with validation binding -->
      <v-form v-model="isFormValid">
        <v-row>
          <!-- Customer Name Field -->
          <v-col lg="12" cols="12">
            <label class="label">Customer Name</label>
            <div class="mt-2"></div>
            <v-text-field
              class="input"
              variant="outlined"
              v-model="form.name"
              :rules="[required]"
            ></v-text-field>
          </v-col>

          <!-- Phone Number Field -->
          <v-col lg="12" cols="12">
            <label class="label">Phone</label>
            <div class="mt-2"></div>
            <v-text-field
              class="input"
              variant="outlined"
              v-model="form.phone"
              :rules="[required, phone]"
            ></v-text-field>
          </v-col>

          <!-- Email Address Field -->
          <v-col lg="12" cols="12">
            <label class="label">Email</label>
            <div class="mt-2"></div>
            <v-text-field
              class="input"
              variant="outlined"
              v-model="form.email"
              :rules="[required, email]"
            ></v-text-field>
          </v-col>

          <!-- Customer Status Dropdown -->
          <v-col lg="12" cols="12">
            <label class="label">Status</label>
            <div class="mt-2"></div>
            <v-select
              :items="[0, 1]"
              variant="outlined"
              v-model="form.status"
              :rules="[required]"
            ></v-select>
          </v-col>

          <!-- Update Button -->
          <v-col>
            <v-btn
              variant="none"
              block
              class="update_button"
              :loading="showloader"
              @click="updateCustomer()"
              :disabled="!isFormValid"
            >
              <span class="text">Update</span>
            </v-btn>
          </v-col>
        </v-row>
      </v-form>
    </v-container>
  </div>
</template>

<script>
export default {
  // Component local state
  data() {
    return {
      // Form data object
      form: {
        name: "", // Customer name
        phone: "", // Customer phone number
        email: "", // Customer email address
        status: "", // Customer status (active/inactive)
      },

      isFormValid: false, // Form validation state
      showloader: false, // Loading indicator for button

      // Validation rule: required field
      required: (v) => !!v || "This field is required",

      // Validation rule: email format
      email: (v) => /.+@.+\..+/.test(v) || "E-mail must be valid",

      // Validation rule: phone number format
      phone: (v) => /^\d{10,15}$/.test(v) || "Phone number must be valid",
    };
  },

  // Component methods
  methods: {
    // updateCustomer method will be implemented here
  },
};
</script>
