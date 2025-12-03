<!-- CvNameModal.vue -->
<template>
  <div v-if="visible" class="modal-backdrop">
    <div class="modal-box">
      <h3>{{ isEdit ? 'Edit CV Name' : 'Save CV As' }}</h3>
      <input 
        type="text" 
        v-model="localName" 
        class="form-control" 
        placeholder="Enter CV Name"
      />
      <div class="modal-actions">
        <button @click="$emit('close')" class="btn btn-secondary">Cancel</button>
        <button @click="submit" class="btn btn-primary">Save</button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  props: {
    visible: Boolean,
    value: String,   // existing CV name
    isEdit: Boolean  // edit mode?
  },
  data() {
    return {
      localName: this.value || ""
    };
  },
  methods: {
    submit() {
      if (!this.localName.trim()) {
        alert("Please enter a CV name");
        return;
      }
      this.$emit("save", this.localName.trim());
    }
  }
};
</script>

<style>
.modal-backdrop {
  position: fixed;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0,0,0,0.5);
  display: flex;
  align-items: center;
  justify-content: center;
}
.modal-box {
  background: #fff;
  padding: 20px;
  border-radius: 8px;
  width: 400px;
}
.modal-actions {
  margin-top: 15px;
  text-align: right;
}
</style>
