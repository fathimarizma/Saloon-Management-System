<template>
  <v-app>
    <v-row class="fill-height ma-0 sidebar_l  ">

      <!-- Desktop Sidebar -->
      <v-col cols="12" lg="2" class="d-none d-lg-flex pa-0 "> 
        <Sidebar />
      </v-col>

      <!-- Main -->
      <v-col cols="12" lg="10" class="horizantal-bar pa-0">

        <!-- Mobile Menu -->
        <div class="d-flex d-lg-none">
          <SidebarMobile />
        </div>

        <div class="page-container">

          <HorizantlBar />

          <h2 class="page-title">
            {{ $route.meta.pageTitle }}
          </h2>

          <router-view />

        </div>

      </v-col>

    </v-row>
  </v-app>
</template>

<script>
import Sidebar from "@/components/SideBar.vue";
import SidebarMobile from "@/components/SidebarMobile.vue";
import HorizantlBar from "@/components/HorizantalBar.vue";

export default {
  components: {
    Sidebar,
    SidebarMobile,
    HorizantlBar,
  },
};
</script>

<style scoped>

</style>
