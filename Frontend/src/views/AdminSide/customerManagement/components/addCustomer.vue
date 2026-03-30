<template>
  <!-- Customer add form container -->
  <v-container class="form">
    <!-- Form validation setup -->
    <v-form v-model="isFormValid">
      <v-row dense="">
        <!-- Customer Name field -->
        <v-col cols="12">
          <label class="label">Customer Name</label>
          <div class="mt-2"></div>
          <v-text-field
            class="input"
            variant="outlined"
            v-model="form.name"
            :rules="[required]"
          />
        </v-col>

        <!-- Phone field -->
        <v-col cols="12">
          <label class="label">Phone</label>
          <div class="mt-2"></div>
          <v-text-field
            class="input"
            variant="outlined"
            v-model="form.phone"
            :rules="[required, phone]"
          />
        </v-col>

        <!-- Email field -->
        <v-col cols="12">
          <label class="label">Email</label>
          <div class="mt-2"></div>
          <v-text-field
            class="input"
            variant="outlined"
            v-model="form.email"
            :rules="[required, email]"
          />
        </v-col>

        <!-- Registered Date field -->
        <v-col cols="12">
          <label class="label">Registered Date</label>
          <div class="mt-2"></div>
          <v-text-field
            class="input"
            type="date"
            variant="outlined"
            v-model="form.registered_date"
            :rules="[required]"
          />
        </v-col>

        <!-- Status select field -->
        <v-col cols="12">
          <label class="label">Status</label>
          <div class="mt-2"></div>
          <v-select
            class="input"
            variant="outlined"
            v-model="form.status"
            :items="[0, 1]"
            :rules="[required]"
          />
        </v-col>

        <!-- Submit button -->
        <v-col cols="12">
          <v-btn
            variant="none"
            block
            class="submit_button"
            @click="storeCustomer()"
            :loading="showloader"
            :disabled="!isFormValid"
          >
            <span class="text">Submit</span>
          </v-btn>
        </v-col>
      </v-row>
    </v-form>
  </v-container>
</template>

<script setup>
/* Form data reactive state */
import { ref } from "vue";

const form = ref({
  name: "",
  phone: "",
  email: "",
  registered_date: "",
  status: null,
});

/* Form validation & loader states */
const isFormValid = ref(false);
const showloader = ref(false);

/* Validation rules */
const required = (v) => !!v || "Field is required";
const phone = (v) => /^[0-9]{10,12}$/.test(v) || "Invalid phone";
const email = (v) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) || "Invalid email";

/* Submit form function */
const storeCustomer = () => {
  if (!isFormValid.value) return;

  showloader.value = true;

  setTimeout(() => {
    alert(`Customer "${form.value.name}" added successfully!`);
    showloader.value = false;
  }, 1000);
};
</script>
