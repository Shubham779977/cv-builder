<template>
  <div v-if="visible" class="modal-backdrop ai-cover-letter">
    <div class="modal-box">
      <div class="popup-info">
        <h2 class="popup-title">Confirm Delete</h2>
        <p class="popup-desc">
          Are you sure you want to delete this CV?
        </p>
      </div>

      <div class="footer-btn-wrap">
        <div class="footer-btn-item">
          <button @click="onConfirm" class="btn btn-primary">
            Yes, Delete
          </button>
        </div>
        <div class="footer-btn-item">
          <button @click="$emit('close')" class="btn btn-outline-primary">
            Cancel
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "ConfirmDelete",
  props: {
    visible: { type: Boolean, default: false },
    cvId: { type: Number, required: true }
  },
  methods: {
    async onConfirm() {
      try {
        await axios.delete(`/api/cvs/${this.cvId}`);
        this.$emit("deleted"); // parent ko notify kar do
        this.$emit("close");
      } catch (err) {
        console.error("Failed to delete CV:", err);
      }
    }
  }
};
</script>
