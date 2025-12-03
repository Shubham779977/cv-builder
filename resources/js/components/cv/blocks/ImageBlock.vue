<template>
  <div class="cv-block border p-4 bg-white shadow rounded relative">
    <button @click="$emit('delete-block', index)"
            class="absolute top-2 right-2 text-red-600 hover:text-red-800 font-bold text-xl">
      &times;
    </button>

    <h3 class="font-semibold mb-2">Image Block</h3>

    <div v-if="imagePreview" class="mb-4">
      <img :src="imagePreview" alt="Image" class="max-w-full h-auto rounded" />
    </div>

    <input type="file" @change="handleImageUpload" class="mb-2" />

    <div contenteditable="true" class="mb-2 border p-2 w-full min-h-[40px]"
         @input="updateBlock" ref="captionField"
         v-html="data.caption || 'Enter Caption Here'"></div>
  </div>
</template>

<script>
export default {
  props: ['block', 'index'],
  data() {
    return {
      data: this.block.block_data || { imageUrl: '', caption: '' },
      imagePreview: this.block.block_data?.imageUrl || ''
    }
  },
  methods: {
    handleImageUpload(e) {
      const file = e.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = (e) => {
          this.imagePreview = e.target.result;
          this.data.imageUrl = e.target.result;
          this.updateBlock();
        };
        reader.readAsDataURL(file);
      }
    },
    updateBlock() {
      this.data.caption = this.$refs.captionField.innerHTML.trim();
      this.$emit('update-block', this.index, this.data);
    }
  }
}
</script>
