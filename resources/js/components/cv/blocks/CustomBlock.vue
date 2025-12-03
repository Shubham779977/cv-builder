<template>
  <div class="cv-block border p-4 bg-white shadow rounded relative">
    <button @click="$emit('delete-block', index)"
            class="absolute top-2 right-2 text-red-600 hover:text-red-800 font-bold text-xl">
      &times;
    </button>

    <h3 class="font-semibold mb-2">Custom Section</h3>

    <textarea v-model="data.content" @input="updateBlock" placeholder="Custom Content" class="border p-2 w-full"></textarea>
  </div>
</template>

<script>
export default {
  props: ['block', 'index'],
  data() {
    return {
      data: this.block.block_data || { content: '' }
    }
  },
  methods: {
    updateBlock() {
      this.$emit('update-block', this.index, this.data);
    }
  }
}
</script>
