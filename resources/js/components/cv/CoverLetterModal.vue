<!-- CoverLetterModal.vue -->
<template>
  <div class="modal fade show cover-letter-pre-mod" v-if="show" style="display: block;" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h3 class="modal-title">Edit Cover Letter</h3>
          <button type="button" class="btn-close" @click="$emit('close')"></button>
        </div>
        <div class="modal-body">
          <textarea v-model="editableLetter" class="form-control" rows="15"></textarea>
        </div>
        <div class="modal-footer">
          <div class="footer-btn-wrap">
            <div class="footer-btn-item">
              <button class="btn btn-outline-primary" @click="$emit('close')">Close</button>
            </div>
            <div class="footer-btn-item">
              <button class="btn btn-primary" @click="saveLetter">Save to Dashboard</button>
            </div>
            
          </div>
              
              
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  props: ["letter", "show", "id"],
  data() {
    return {
      editableLetter: this.letter
    }
  },
  watch: {
    letter(newVal) {
      this.editableLetter = newVal
    }
  },
  mounted() {
    // yaha API call karke cover letter content fetch karo
    console.log("Cover letter ID:", this.id)
  },
  methods: {
    saveLetter() {
      this.$emit("save", this.editableLetter);
    }
  }
}
</script>
<style>
.cover-letter-pre-mod .modal-dialog .modal-header {
  padding: 15px 17px 15px;
}
.cover-letter-pre-mod  .modal-dialog {
  max-width: 882px;
}
.cover-letter-pre-mod.modal .form-control {
  height: 640px !important;
}

@media (min-width: 576px) {
  .cover-letter-pre-mod.modal .modal-dialog {
    max-width: 582px;
    margin: 30px auto 0px;
  }
}
</style>
