<template>
  <v-card>
    <v-data-table
      :headers="headers"
      :items="services"
      item-value="id"
      class="elevation-1 service-table"
      dense
      disable-sort
    >
      <template #item.name="{ item }">{{ item.name }}</template>
      <template #item.image="{ item }">
        <v-img :src="item.image" width="40" height="40" cover class="rounded"/>
      </template>
      <template #item.category="{ item }">{{ item.category }}</template>
      <template #item.duration="{ item }">{{ item.duration }} min</template>
      <template #item.price="{ item }">Rs {{ item.price }}</template>
      <template #item.status="{ item }">
        <v-btn size="small" class="rounded-lg" :class="item.status==='Active'?'status-active':'status-inactive'" @click="$emit('toggle-status',item)">{{ item.status }}</v-btn>
      </template>
      <template #item.mode="{ item }">
        <v-btn size="small" class="rounded-lg" :class="item.mode==='Enabled'?'status-active':'status-inactive'" @click="$emit('toggle-mode',item)">{{ item.mode }}</v-btn>
      </template>
      <template #item.actions="{ item }">
        <div class="action-buttons">
          <v-btn icon class="edit_button" @click="$emit('edit-service',item)"><v-icon>mdi-pencil</v-icon></v-btn>
          <v-btn icon class="delete_button" @click="$emit('delete-service',item)"><v-icon>mdi-delete</v-icon></v-btn>
        </div>
      </template>
    </v-data-table>
  </v-card>
</template>

<script setup>
defineProps({ services:{ type:Array, required:true }})
defineEmits(['edit-service','delete-service','toggle-status','toggle-mode'])
const headers=[
  { title:"Service Name", key:"name" },
  { title:"Service Image", key:"image" },
  { title:"Category", key:"category" },
  { title:"Duration", key:"duration" },
  { title:"Price", key:"price" },
  { title:"Status", key:"status" },
  { title:"Mode", key:"mode" },
  { title:"Actions", key:"actions" }
]
</script>

<style scoped>
.service-table :deep(.v-data-table__th){ font-size:15px; font-weight:600; color:#ac1754 !important; padding:6px 12px !important; background-color:#f8dcef !important; }
.status-active{ background: rgba(76, 175, 80, 0.12)!important; color:#4caf50 !important; font-weight:600 }
.status-inactive{ background: rgba(158,158,158,0.15)!important; color:#757575 !important; font-weight:600 }
</style>
