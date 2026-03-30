<template>
  <v-card>
    <v-card-title class="form-header">
      <h3 class="form-title">Update Service</h3>
      <v-icon class="close-icon" @click="$emit('cancel')">mdi-close</v-icon>
    </v-card-title>

    <v-card-text>
      <v-form ref="formRef" v-model="isFormValid" @submit.prevent="submitUpdate">
        <v-row dense>
          <v-col cols="12">
            <v-text-field v-model="form.name" label="Service Name *" :rules="[required]" variant="outlined" density="compact"/>
          </v-col>
          <v-col cols="12">
            <v-select v-model="form.category" :items="categories" label="Category *" variant="outlined" density="compact"/>
          </v-col>
          <v-col cols="6">
            <v-text-field v-model.number="form.duration" label="Duration (min) *" type="number" :rules="[required, positiveNumber]" variant="outlined" density="compact"/>
          </v-col>
          <v-col cols="6">
            <v-text-field v-model.number="form.price" label="Price (Rs.) *" type="number" :rules="[required, positiveNumber]" variant="outlined" density="compact"/>
          </v-col>
          <v-col cols="12">
            <v-text-field v-model.number="form.discount" label="Discount (%)" type="number" :rules="[discountRule]" variant="outlined" density="compact"/>
          </v-col>
          <v-col cols="12">
            <v-textarea v-model="form.description" label="Description" rows="2" variant="outlined" density="compact"/>
          </v-col>
          <v-col cols="12">
            <v-file-input v-model="form.image" label="Service Image" accept="image/*" variant="outlined" density="compact" prepend-icon="mdi-camera" @change="handleImageChange"/>
            <v-img v-if="form.imagePreview" :src="form.imagePreview" width="120" height="120" class="mt-3 rounded" cover/>
            <v-btn v-if="form.imagePreview" color="red" size="small" class="mt-2" @click="removeImage">Remove Image</v-btn>
          </v-col>
          <v-col cols="12">
            <v-radio-group v-model="form.status" inline>
              <v-radio label="Active" value="Active"/>
              <v-radio label="Inactive" value="Inactive"/>
            </v-radio-group>
          </v-col>
        </v-row>
      </v-form>
    </v-card-text>

    <v-card-actions>
      <v-spacer/>
      <v-btn text @click="$emit('cancel')">Cancel</v-btn>
      <v-btn class="update_button" @click="submitUpdate">Update</v-btn>
    </v-card-actions>
  </v-card>
</template>

<script>
export default {
  name:'UpdateService',
  props:{service:Object},
  data(){ return {
    categories:['Hair','Skin','Nails','Beauty','Relax'],
    form:{id:null,name:'',category:'',duration:0,price:0,discount:0,description:'',status:'Active',image:null,imagePreview:null},
    isFormValid:false
  }},
  watch:{ service:{ immediate:true, handler(val){ if(val){ this.form={...val,image:null,imagePreview:val.image||null} }else{ this.resetForm() } } } },
  methods:{
    required(v){ return !!v || 'This field is required'},
    positiveNumber(v){ return v>0||'Must be greater than 0'},
    discountRule(v){ return v>=0 && v<=100||'0-100 only'},
    handleImageChange(){ if(this.form.image){ this.form.imagePreview=URL.createObjectURL(this.form.image) }},
    removeImage(){ this.form.image=null; this.form.imagePreview=null },
    submitUpdate(){ const formData=new FormData(); for(const key in this.form){ if(this.form[key]!==null) formData.append(key,this.form[key]) } this.$emit('update-service',formData) },
    resetForm(){ this.form={id:null,name:'',category:'',duration:0,price:0,discount:0,description:'',status:'Active',image:null,imagePreview:null} }
  }
}
</script>

<style scoped>
.form{ background:#fff; border-radius:16px; padding:10px 25px; max-width:600px; margin:auto; box-shadow:0 10px 30px rgba(0,0,0,0.08); border:1px solid #f3d6e2;}
.form-header{ display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;}
.form-title{ margin:0; font-size:20px; font-weight:600; color:#ac1754;}
.close-icon{ cursor:pointer; font-size:26px; color:#ac1754; transition:0.2s;}
.close-icon:hover{ color:#e53888; transform:scale(1.2);}
.update_button{ background: linear-gradient(135deg,#ac1754,#e53888); color:#fff; border-radius:12px; height:44px; font-weight:600; padding:0 24px; letter-spacing:0.5px; transition:all 0.25s ease;}
.update_button:hover{ transform:translateY(-2px); box-shadow:0 8px 20px rgba(172,23,84,0.35);}
</style>
