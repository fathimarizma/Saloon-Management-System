<template>
  <div class="report-page">

    <!-- HEADER -->
    <div class="report-card">

      <div class="header-section">
        <h1 class="page-title">Service Income Report</h1>
        <h4 class="subtitle">Date Range, Monthly & Service-wise Overview</h4>
      </div>

      <!-- FILTERS -->
      <div class="filters">

        <input type="date" v-model="fromDate" class="input" />
        <input type="date" v-model="toDate" class="input" />

        <select v-model="viewMode" class="input">
          <option value="range">Date Range</option>
          <option value="monthly">Monthly</option>
          <option value="yearly">Yearly</option>
        </select>

        <select v-if="viewMode==='monthly'" v-model="selectedMonth" class="input">
          <option v-for="(month,index) in monthNames" :key="index" :value="index">
            {{ month }}
          </option>
        </select>

        <select v-if="viewMode!=='range'" v-model="selectedYear" class="input">
          <option v-for="year in years" :key="year" :value="year">
            {{ year }}
          </option>
        </select>

        <select v-model="selectedService" class="input">
          <option value="">All Services</option>
          <option v-for="s in serviceList" :key="s" :value="s">
            {{ s }}
          </option>
        </select>

        <button class="btn-primary" @click="generateReport">
          Generate Report
        </button>

        <button class="btn-outline" @click="exportPDF">
          Export PDF
        </button>

      </div>

      <!-- SUMMARY -->
      <div v-if="reportGenerated" class="summary-grid">

        <div class="summary-card">
          <h3>Total Bookings</h3>
          <h2>{{ summary.totalBookings }}</h2>
        </div>

        <div class="summary-card">
          <h3>Total Income</h3>
          <h2>Rs. {{ summary.totalIncome.toLocaleString() }}</h2>
        </div>

        <div class="summary-card">
          <h3>Average Service Price</h3>
          <h2>Rs. {{ summary.averagePrice.toFixed(2) }}</h2>
        </div>

      </div>

      <!-- DETAILED TABLE -->
      <div v-if="reportGenerated" class="table-section">
        <h3 class="section-title">Detailed Income Records</h3>

        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Date</th>
              <th>Service</th>
              <th>Category</th>
              <th>Price (Rs.)</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="(item,index) in filteredData" :key="index">
              <td>{{ index+1 }}</td>
              <td>{{ formatDate(item.date) }}</td>
              <td>{{ item.serviceName }}</td>
              <td>{{ item.category }}</td>
              <td class="text-right">{{ item.price.toLocaleString() }}</td>
            </tr>

            <tr v-if="filteredData.length===0">
              <td colspan="5" class="no-data">No records found</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- SERVICE SUMMARY -->
      <div v-if="reportGenerated" class="table-section">
        <h3 class="section-title">Service-wise Summary</h3>

        <table>
          <thead>
            <tr>
              <th>Service</th>
              <th>Total Bookings</th>
              <th>Total Income (Rs.)</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="item in serviceSummary" :key="item.name">
              <td>{{ item.name }}</td>
              <td>{{ item.count }}</td>
              <td class="text-right">{{ item.total.toLocaleString() }}</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- CATEGORY SUMMARY -->
      <div v-if="reportGenerated" class="table-section">
        <h3 class="section-title">Category-wise Breakdown</h3>

        <table>
          <thead>
            <tr>
              <th>Category</th>
              <th>Total Bookings</th>
              <th>Total Income (Rs.)</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="item in categorySummary" :key="item.name">
              <td>{{ item.name }}</td>
              <td>{{ item.count }}</td>
              <td class="text-right">{{ item.total.toLocaleString() }}</td>
            </tr>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

/* Sample Data */
const bookings = ref([
  { serviceName:'Haircut', category:'Hair', price:2000, date:'2026-02-01' },
  { serviceName:'Haircut', category:'Hair', price:2000, date:'2026-02-02' },
  { serviceName:'Facial', category:'Skin', price:3500, date:'2026-02-03' },
  { serviceName:'Spa', category:'Relax', price:5500, date:'2026-02-05' },
  { serviceName:'Makeup', category:'Beauty', price:2500, date:'2026-02-06' }
])

const fromDate = ref('')
const toDate = ref('')
const selectedService = ref('')
const viewMode = ref('range')
const selectedMonth = ref(new Date().getMonth())
const selectedYear = ref(new Date().getFullYear())
const reportGenerated = ref(false)

const monthNames = ['January','February','March','April','May','June','July','August','September','October','November','December']
const years = Array.from({length:5},(_,i)=>new Date().getFullYear()-i)

const serviceList = computed(()=>[...new Set(bookings.value.map(b=>b.serviceName))])

const filteredData = computed(()=>{
  let data = bookings.value

  if(viewMode.value==='range'){
    if(fromDate.value) data = data.filter(b=>b.date>=fromDate.value)
    if(toDate.value) data = data.filter(b=>b.date<=toDate.value)
  }

  if(viewMode.value==='monthly'){
    data = data.filter(b=>{
      const d = new Date(b.date)
      return d.getMonth()===selectedMonth.value && d.getFullYear()===selectedYear.value
    })
  }

  if(viewMode.value==='yearly'){
    data = data.filter(b=>new Date(b.date).getFullYear()===selectedYear.value)
  }

  if(selectedService.value){
    data = data.filter(b=>b.serviceName===selectedService.value)
  }

  return data
})

const summary = computed(()=>{
  const totalIncome = filteredData.value.reduce((sum,b)=>sum+b.price,0)
  return {
    totalBookings: filteredData.value.length,
    totalIncome,
    averagePrice: filteredData.value.length ? totalIncome/filteredData.value.length : 0
  }
})

const serviceSummary = computed(()=>{
  const map={}
  filteredData.value.forEach(b=>{
    if(!map[b.serviceName]) map[b.serviceName]={name:b.serviceName,count:0,total:0}
    map[b.serviceName].count++
    map[b.serviceName].total+=b.price
  })
  return Object.values(map)
})

const categorySummary = computed(()=>{
  const map={}
  filteredData.value.forEach(b=>{
    if(!map[b.category]) map[b.category]={name:b.category,count:0,total:0}
    map[b.category].count++
    map[b.category].total+=b.price
  })
  return Object.values(map)
})

const generateReport = ()=> reportGenerated.value=true
const exportPDF = ()=> window.print()
const formatDate = (d)=> new Date(d).toLocaleDateString()
</script>

<style scoped>
.report-page {
  padding: 30px;
  background: #fdf2f8;
  min-height: 100vh;
}

.report-card {
  background: white;
  padding: 30px;
  border-radius: 20px;
  border: 1px solid #f3d6e2;
}

.header-section {
  margin-bottom: 20px;
}

.page-title {
  font-size: 24px;
  font-weight: 700;
  color: #ac1754;
}

.subtitle {
  color: #777;
}

.filters {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  margin-bottom: 25px;
}

.input {
  padding: 8px 12px;
  border-radius: 10px;
  border: 1px solid #ddd;
}

.btn-primary {
  background: linear-gradient(135deg, #ac1754, #e53888);
  color: white;
  padding: 8px 18px;
  border-radius: 10px;
}

.btn-outline {
  border: 1px solid #ac1754;
  color: #ac1754;
  padding: 8px 18px;
  border-radius: 10px;
  background: white;
}

.summary-grid {
  display: flex;
  gap: 20px;
  margin-bottom: 30px;
}

.summary-card {
  flex: 1;
  padding: 20px;
  border-radius: 15px;
  background: #fff5f8;
  text-align: center;
}

.table-section {
  margin-top: 30px;
}

.section-title {
  margin-bottom: 10px;
  font-weight: 600;
  color: #ac1754;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th {
  background: #fce4ec;
  padding: 10px;
  color: #ac1754;
}

td {
  padding: 10px;
  text-align: center;
}

.text-right {
  text-align: right;
}

.no-data {
  padding: 20px;
  color: gray;
}
</style>
