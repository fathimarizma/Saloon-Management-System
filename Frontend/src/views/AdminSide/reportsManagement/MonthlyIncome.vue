<template>
  <v-container fluid>
    <!-- Header -->
    <v-row class="mb-4" align="center">
      <v-col cols="12" md="6">
        <h2>Monthly Income Report</h2>
        <p class="text-grey">View your salon's monthly income by service</p>
      </v-col>
      <v-col cols="12" md="6" class="d-flex justify-md-end justify-start">
        <v-btn class="add_button" @click="generateReport">Generate New Report</v-btn>
      </v-col>
    </v-row>

    <!-- Filters -->
    <v-row class="mb-6" dense>
      <v-col cols="12" md="4">
        <v-select
          v-model="selectedMonth"
          :items="months"
          label="Select Month"
          outlined
          dense
          clearable
        />
      </v-col>
      <v-col cols="12" md="4">
        <v-select
          v-model="selectedCategory"
          :items="categories"
          label="Category"
          outlined
          dense
          clearable
        />
      </v-col>
      <v-col cols="12" md="4">
        <v-text-field
          v-model="filters.search"
          label="Search services..."
          outlined
          dense
          clearable
        />
      </v-col>
    </v-row>

    <!-- Monthly Income Table -->
    <v-data-table
      :headers="headers"
      :items="filteredIncome"
      class="elevation-1"
      dense
      :items-per-page="5"
      show-empty
    >
      <template #item.price="{ item }">
        ₨ {{ item.price.toLocaleString() }}
      </template>
      <template #item.totalIncome="{ item }">
        ₨ {{ item.totalIncome.toLocaleString() }}
      </template>
    </v-data-table>

    <!-- Grand Total -->
    <v-row class="mt-2">
      <v-col cols="12" class="text-right">
        <strong>
          Grand Total: ₨ {{ grandTotal.toLocaleString() }}
        </strong>
      </v-col>
    </v-row>

    <!-- Service-wise Summary Table -->
    <v-row class="mt-6">
      <v-col cols="12">
        <h3>Service-wise Summary</h3>
        <v-data-table
          :headers="serviceSummaryHeaders"
          :items="serviceSummary"
          class="elevation-1"
          dense
          hide-default-footer
        >
          <template #item.totalIncome="{ item }">
            ₨ {{ item.totalIncome.toLocaleString() }}
          </template>
        </v-data-table>
      </v-col>
    </v-row>

    <!-- Category-wise Breakdown Table -->
    <v-row class="mt-6">
      <v-col cols="12">
        <h3>Category-wise Breakdown</h3>
        <v-data-table
          :headers="categorySummaryHeaders"
          :items="categorySummary"
          class="elevation-1"
          dense
          hide-default-footer
        >
          <template #item.totalIncome="{ item }">
            ₨ {{ item.totalIncome.toLocaleString() }}
          </template>
        </v-data-table>
      </v-col>
    </v-row>
  </v-container>
</template>

<script>
import haircut from '@/assets/haircut.jpg'
import facial from '@/assets/facial.jpg'
import manicure from '@/assets/manicure.jpg'
import haircoloring from '@/assets/haircoloring.jpg'
import makeup from '@/assets/makeup.jpg'
import spa from '@/assets/spa.jpg'

export default {
  data() {
    return {
      categories: ['Hair', 'Skin', 'Nails', 'Beauty', 'Relax'],
      months: [
        'January','February','March','April','May','June','July','August','September','October','November','December'
      ],
      selectedMonth: '',
      selectedCategory: '',
      filters: { search: '' },
      services: [
        { id: 1, name: 'Haircut', image: haircut, category: 'Hair', price: 2000 },
        { id: 2, name: 'Facial', image: facial, category: 'Skin', price: 3500 },
        { id: 3, name: 'Manicure', image: manicure, category: 'Nails', price: 2500 },
        { id: 4, name: 'Hair Coloring', image: haircoloring, category: 'Hair', price: 5000 },
        { id: 5, name: 'Makeup', image: makeup, category: 'Beauty', price: 2500 },
        { id: 6, name: 'Spa', image: spa, category: 'Relax', price: 5500 }
      ],
      monthlyIncome: [],
      serviceSummary: [],
      categorySummary: [],
      // Headers for Monthly Income Table
      headers: [
        { text: 'Service', value: 'name' },
        { text: 'Category', value: 'category' },
        { text: 'Price (LKR)', value: 'price' },
        { text: 'Units Sold', value: 'salesCount' },
        { text: 'Total Income (LKR)', value: 'totalIncome' }
      ],
      // Headers for Service-wise Summary Table
      serviceSummaryHeaders: [
        { text: 'Service', value: 'service' },
        { text: 'Total Bookings', value: 'totalBookings' },
        { text: 'Total Income (LKR)', value: 'totalIncome' }
      ],
      // Headers for Category-wise Breakdown Table
      categorySummaryHeaders: [
        { text: 'Category', value: 'category' },
        { text: 'Total Bookings', value: 'totalBookings' },
        { text: 'Total Income (LKR)', value: 'totalIncome' }
      ]
    }
  },
  computed: {
    filteredIncome() {
      return this.monthlyIncome.filter(s => {
        const searchMatch = s.name.toLowerCase().includes(this.filters.search.toLowerCase())
        const categoryMatch = !this.selectedCategory || s.category === this.selectedCategory
        return searchMatch && categoryMatch
      })
    },
    grandTotal() {
      return this.filteredIncome.reduce((sum, item) => sum + item.totalIncome, 0)
    }
  },
  methods: {
    generateReport() {
      this.monthlyIncome = [] // clear previous
      this.services.forEach(service => {
        const salesCount = Math.floor(Math.random() * 20) + 1
        const totalIncome = service.price * salesCount
        this.monthlyIncome.push({
          ...service,
          salesCount,
          totalIncome
        })
      })

      // Service-wise summary
      this.serviceSummary = this.monthlyIncome.map(s => ({
        service: s.name,
        totalBookings: s.salesCount,
        totalIncome: s.totalIncome
      }))

      // Category-wise breakdown
      const categoryMap = {}
      this.monthlyIncome.forEach(s => {
        if (!categoryMap[s.category]) categoryMap[s.category] = { totalBookings: 0, totalIncome: 0 }
        categoryMap[s.category].totalBookings += s.salesCount
        categoryMap[s.category].totalIncome += s.totalIncome
      })
      this.categorySummary = Object.keys(categoryMap).map(cat => ({
        category: cat,
        totalBookings: categoryMap[cat].totalBookings,
        totalIncome: categoryMap[cat].totalIncome
      }))
    }
  }
}
</script>

<style scoped>
.text-grey { color: #757575; }
.add_button {
  min-width: 140px;
  height: 45px;
  background: linear-gradient(135deg, #ac1754, #e53888);
  border-radius: 10px;
  color: white;
  font-weight: 600;
  box-shadow: 0 4px 12px rgba(172,23,84,0.3);
  text-transform: capitalize;
}
.add_button:hover { transform: scale(1.08); }
.page-title { font-size: 24px; font-weight: bold; color: #ac1754; }

/* Header styling */
.service-table :deep(.v-data-table__th) {
  font-size: 15px;
  font-weight: 600;
  color: #ac1754 !important;
  padding: 6px 12px !important;
  background-color: #f8dcef !important;
}
</style>
