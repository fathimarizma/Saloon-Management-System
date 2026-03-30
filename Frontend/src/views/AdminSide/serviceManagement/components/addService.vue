<template>
  <v-card class="form">

    <!-- HEADER -->
    <div class="form-header">
      <h3 class="form-title">Add Service</h3>
      <v-icon class="close-icon" @click="cancelForm">
        mdi-close
      </v-icon>
    </div>

    <v-form ref="formRef" @submit.prevent="submitForm">
      <v-row dense>

        <!-- Service Name -->
        <v-col cols="12">
          <v-text-field
            class="input"
            v-model="form.name"
            label="Service Name *"
            variant="outlined"
            density="compact"
            :rules="[required]"
          />
        </v-col>

        <!-- Category -->
        <v-col cols="12">
          <v-select
            class="input"
            v-model="form.category"
            :items="categories"
            label="Category"
            variant="outlined"
            density="compact"
          />
        </v-col>

        <!-- Duration -->
        <v-col cols="6">
          <v-text-field
            class="input"
            v-model.number="form.duration"
            type="number"
            label="Duration (min) *"
            variant="outlined"
            density="compact"
            :rules="[required]"
          />
        </v-col>

        <!-- Price -->
        <v-col cols="6">
          <v-text-field
            class="input"
            v-model.number="form.price"
            type="number"
            label="Price (Rs.) *"
            variant="outlined"
            density="compact"
            :rules="[required]"
          />
        </v-col>

        <!-- Discount -->
        <v-col cols="12">
          <v-text-field
            class="input"
            v-model.number="form.discount"
            type="number"
            label="Discount (%)"
            variant="outlined"
            density="compact"
            :rules="[discountRule]"
          />
        </v-col>

        <!-- Description -->
        <v-col cols="12">
          <v-textarea
            class="input"
            v-model="form.description"
            label="Description"
            variant="outlined"
            density="compact"
            rows="2"
          />
        </v-col>

        <!-- Image Upload -->
        <v-col cols="12">
          <v-file-input
            class="input"
            v-model="form.image"
            label="Service Image"
            accept="image/*"
            prepend-icon="mdi-camera"
            variant="outlined"
            density="compact"
            @change="handleImageChange"
          />
          <v-img
            v-if="form.imagePreview"
            :src="form.imagePreview"
            width="120"
            height="120"
            class="mt-2 rounded"
          />
          <v-btn
            v-if="form.imagePreview"
            size="small"
            color="red"
            class="mt-2"
            @click="removeImage"
          >
            Remove Image
          </v-btn>
        </v-col>

        <!-- Status -->
        <v-col cols="12">
          <v-radio-group class="input" v-model="form.status" row>
            <v-radio label="Active" value="Active" />
            <v-radio label="Inactive" value="Inactive" />
          </v-radio-group>
        </v-col>

        <!-- Submit Button -->
        <v-col cols="12">
          <v-btn class="submit_button" type="submit" block>
            Submit
          </v-btn>
        </v-col>

      </v-row>
    </v-form>

  </v-card>
</template>

<script>
export default {
  data() {
    return {
      categories: ["Hair", "Skin", "Nails", "Beauty", "Relax"],
      form: {
        name: "",
        category: "",
        duration: "",
        price: "",
        discount: 0,
        description: "",
        image: null,
        imagePreview: null,
        status: "Active"
      }
    }
  },
  methods: {
    cancelForm() {
      this.$emit('cancel')
      this.resetForm()
    },
    required(v) { return !!v || "Required"; },
    discountRule(v) { return (v >= 0 && v <= 100) || "Discount must be between 0-100"; },
   handleImageChange(file) {
  if (!file) return;

  // ✅ Fix: handle array or single file
  const selectedFile = Array.isArray(file) ? file[0] : file;

  // ✅ Safety check
  if (!(selectedFile instanceof Blob)) return;

  this.form.image = selectedFile;

  const reader = new FileReader();
  reader.onload = (e) => {
    this.form.imagePreview = e.target.result;
  };
  reader.readAsDataURL(selectedFile);
},
    removeImage() { this.form.image = null; this.form.imagePreview = null },
    async submitForm() {
  const valid = await this.$refs.formRef.validate();
  if (!valid) return;

  const formData = new FormData();

  formData.append("name", this.form.name);
  formData.append("category", this.form.category);
  formData.append("duration", this.form.duration);
  formData.append("price", this.form.price);
  formData.append("discount", this.form.discount);
  formData.append("description", this.form.description);
  formData.append("status", this.form.status === "Active" ? 1 : 0);

  if (this.form.image) {
    formData.append("image", this.form.image);
  }

  console.log("Submitting..."); // ✅ Debug check
  this.$emit("submit-form", formData);
  this.resetForm();
},
    resetForm() {
      this.form = {
        name: "",
        category: "",
        duration: "",
        price: "",
        discount: 0,
        description: "",
        image: null,
        imagePreview: null,
        status: "Active"
      }
    }
  }
}
</script>

<style scoped>
.form { background: #fff; border-radius: 16px; padding: 20px; max-width: 600px; margin:auto; box-shadow:0 10px 30px rgba(0,0,0,0.08);}
.form-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;}
.form-title { font-size:20px; font-weight:600; color:#ac1754; }
.close-icon { cursor:pointer; font-size:26px; color:#ac1754; transition:0.2s;}
.close-icon:hover { color:#e53888; transform:scale(1.2);}
.submit_button { background: linear-gradient(135deg, #ac1754, #e53888); color:#fff; border-radius:12px; height:44px; font-weight:600;}
</style>
