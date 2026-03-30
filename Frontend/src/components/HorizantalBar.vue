<template>
  <!-- Header card  (System name, icon saha user section) -->
  <v-card elevation="2" class="pa-4 card header-bar">
    <v-row align="center">
      <!-- LEFT SIDE : System name + scissors icon -->
      <v-col cols="6">
        <div class="d-flex align-center">
          <!-- Scissors icon display  -->
          <HiScissors class="mr-2 salon-icon" />

          <!-- System title display text -->
          <span class="system-title"> Salon Management </span>
        </div>
      </v-col>

      <!-- RIGHT SIDE : User info + profile menu -->
      <v-col cols="6">
        <div class="d-flex align-center justify-end user-section">
          <!-- User name and role display  -->
          <div class="text-right mr-2">
            <div class="name_text_user">Test User</div>
            <div class="role_text">Admin</div>
          </div>

          <!-- Profile menu (icon + dropdown) -->
          <v-menu>
            <template v-slot:activator="{ props }" class="aaa">
              <v-btn icon class="profile_menu mr-2" v-bind="props">
                <v-icon>mdi-account</v-icon>
              </v-btn>
            </template>

            <!-- Menu items (Logout) -->
            <v-list>
              <v-list-item @click="$router.push('/admin')">
                <v-list-item-title>Logout</v-list-item-title>
              </v-list-item>
            </v-list>
          </v-menu>
        </div>
      </v-col>
    </v-row>
  </v-card>
</template>

<script>
/* Icons import  section */
import { HiScissors } from "vue-icons-plus/hi";

export default {
  /* Component use child components */
  components: {
    HiScissors,
  },
};
</script>
