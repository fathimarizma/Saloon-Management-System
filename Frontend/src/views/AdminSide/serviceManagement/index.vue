<template>
  <v-container fluid>
    <v-row class="mb-6" align="center" no-gutters>
      <v-col cols="auto" class="mr-3">
        <v-text-field v-model="filters.search" label="Search services..." variant="outlined" density="compact" clearable hide-details style="width:220px"/>
      </v-col>
      <v-col cols="auto" class="mr-3">
        <v-select v-model="filters.category" :items="categories" label="Category" variant="outlined" density="compact" clearable hide-details style="width:170px"/>
      </v-col>
      <v-col cols="auto">
        <v-select v-model="filters.status" :items="statuses" label="Status" variant="outlined" density="compact" clearable hide-details style="width:150px"/>
      </v-col>
      <v-spacer/>
      <v-col cols="auto">
        <v-btn class="add_button" @click="dialogs.showAdd=true">+ Add Service</v-btn>
      </v-col>
    </v-row>

    <ServiceTable
      :services="filteredServices"
      @edit-service="openEdit"
      @delete-service="deleteService"
      @toggle-status="toggleStatus"
      @toggle-mode="toggleMode"
    />

    <v-dialog v-model="dialogs.showAdd" max-width="700">
      <AddService @submit-form="createService" @cancel="dialogs.showAdd=false"/>
    </v-dialog>

    <v-dialog v-model="dialogs.showEdit" max-width="700">
      <UpdateService :service="selectedService" @update-service="updateService" @cancel="closeEditDialog"/>
    </v-dialog>
  </v-container>
</template>

<script>
import ServiceTable from './components/serviceTable.vue'
import AddService from './components/addService.vue'
import UpdateService from './components/updateService.vue'
import { getServices, createService, updateService, deleteService } from '@/services/api'

export default {
  name:'ServiceManagement',
  components:{ServiceTable,AddService,UpdateService},
  data(){ return{
    categories:['Hair','Skin','Nails','Beauty','Relax'],
    statuses:['Active','Inactive'],
    services:[],
    filters:{search:'',category:'',status:''},
    dialogs:{showAdd:false,showEdit:false},
    selectedService:null
  }},
  computed:{ filteredServices(){ return this.services.filter(s=>s.name.toLowerCase().includes(this.filters.search.toLowerCase()) && (!this.filters.category||s.category===this.filters.category) && (!this.filters.status||s.status===this.filters.status)) }},
  methods:{
    //async fetchServices(){ try{ const res=await getServices(); this.services=res.data.map(s=>({...s,image:s.image?s.image.startsWith('http')?s.image:`${import.meta.env.VITE_API_BASE_URL}/uploads/${s.image}`:null,mode:s.mode||(s.status==='Active'?'Enabled':'Disabled')})) }catch(e){ console.error('Error fetching services:',e)} },

    async fetchServices() {
  try {
    const res = await getServices();

    this.services = res.data.map(s => ({
      ...s,
      image: s.image
        ? s.image.startsWith('http')
          ? s.image
          : `http://127.0.0.1:8000/storage/${s.image}`
        : null,
      mode: s.mode || (s.status === 'Active' ? 'Enabled' : 'Disabled')
    }));

  } catch (e) {
    console.error('Error fetching services:', e);
  }
},
    async createService(data){ if(!(data instanceof FormData)){ const formData=new FormData(); for(const k in data) formData.append(k,data[k]); data=formData } await createService(data); await this.fetchServices(); this.dialogs.showAdd=false },
    openEdit(service){ this.selectedService={...service}; this.dialogs.showEdit=true },
    closeEditDialog(){ this.dialogs.showEdit=false },
    async updateService(data){ if(!(data instanceof FormData)){ const formData=new FormData(); for(const k in data) formData.append(k,data[k]); data=formData } await updateService(data.get('id'),data); await this.fetchServices(); this.dialogs.showEdit=false },
    async deleteService(service){ await deleteService(service.id); await this.fetchServices() },
    toggleStatus(service){ service.status=service.status==='Active'?'Inactive':'Active'; service.mode=service.status==='Active'?'Enabled':'Disabled' },
    toggleMode(service){ service.mode=service.mode==='Enabled'?'Disabled':'Enabled'; service.status=service.mode==='Enabled'?'Active':'Inactive' }
  },
  mounted(){ this.fetchServices() }
}
</script>
