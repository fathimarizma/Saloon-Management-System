<template>
  <div class="reports-container pa-5">

    <!-- Header -->
    <div class="reports-header mb-4">
      <div>
        <h2 class="reports-title">{{ title }}</h2>
        <p class="reports-subtitle">{{ description }}</p>
      </div>
    </div>

    <v-card class="filters-buttons-card pa-4" elevation="0">
  <v-row dense>
    <!-- Filters -->
    <v-col cols="12" md="8" class="d-flex gap-1 flex-wrap align-center">
      <v-text-field
        v-model="filters.name"
        label="Search Name"
        variant="outlined"
        density="comfortable"
        clearable
        class="filter-input"
      />
      <v-text-field
        v-model="filters.total"
        label="Total"
        variant="outlined"
        density="comfortable"
        clearable
        class="filter-input"
      />
      <v-text-field
        v-model="filters.date"
        label="Date"
        type="date"
        variant="outlined"
        density="comfortable"
        clearable
        class="filter-input"
      />
    </v-col>

    <!-- Buttons -->
    <v-col cols="12" md="4" class="d-flex justify-end align-center gap-1">
      <v-btn class="add_button" @click="generateReport">
        <v-icon start>mdi-chart-box</v-icon>
        Generate Report
      </v-btn>
      <v-btn class="add_button" @click="exportReport">
        <v-icon start>mdi-download</v-icon>
        Export PDF
      </v-btn>
    </v-col>
  </v-row>
</v-card>

    <!-- Table -->
    <v-card class="table-card" elevation="0">
      <v-data-table
        :headers="headers"
        :items="filteredItems"
        class="custom-table"
        dense
        height="300"
      >
        <template v-slot:item.status="{ item }">
          <v-chip
            :class="item.status === 'Completed' ? 'status-complete' : 'status-pending'"
            size="small"
            label
          >
            {{ item.status }}
          </v-chip>
        </template>
      </v-data-table>
    </v-card>

  </div>
</template>


<script>
export default {
  name: "ReportsCommon",

  props: {
    title: String,
    description: String,
  },

  data() {
    return {
      filters: {
        name: "",
        date: "",
        total: "",
      },
      headers: [
        { title: "#", value: "id" },
        { title: "Name", value: "name" },
        { title: "Total", value: "total" },
        { title: "Date", value: "date" },
        { title: "Status", value: "status" },
      ],
      items: [
        { id: 1, name: "Nimal Perera", total: 5, date: "2026-01-01", status: "Completed" },
        { id: 2, name: "Kamal Silva", total: 3, date: "2026-01-05", status: "Pending" },
        { id: 3, name: "Saman Kumara", total: 8, date: "2026-01-10", status: "Completed" },
      ],
    };
  },

  computed: {
    filteredItems() {
      return this.items.filter((item) => {
        const byName = item.name.toLowerCase().includes(this.filters.name.toLowerCase());
        const byTotal = this.filters.total === "" || item.total.toString() === this.filters.total;
        const byDate = this.filters.date === "" || item.date === this.filters.date;
        return byName && byTotal && byDate;
      });
    },
  },

  methods: {
    generateReport() {
      alert("Report Generated!");
    },
    exportReport() {
      alert("Report Exported!");
    },
  },
};
</script>
