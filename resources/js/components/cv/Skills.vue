<template>
  <div class="cv-block border p-4 bg-white shadow rounded relative">
    <button @click="$emit('delete-block', index)"
            class="absolute top-2 right-2 text-red-600 hover:text-red-800 font-bold text-xl">
      &times;
    </button>

    <h3 class="font-semibold mb-2">Experience</h3>

    <input v-model="data.job_title" @input="updateBlock" placeholder="Job Title" class="mb-2 border p-2 w-full" />
    <input v-model="data.company" @input="updateBlock" placeholder="Company" class="mb-2 border p-2 w-full" />
    <input v-model="data.start_date" @input="updateBlock" placeholder="Start Date" class="mb-2 border p-2 w-full" />
    <input v-model="data.end_date" @input="updateBlock" placeholder="End Date" class="mb-2 border p-2 w-full" />
    <textarea v-model="data.description" @input="updateBlock" placeholder="Description" class="border p-2 w-full" />
  </div>
</template>

<script>
export default {
  props: ['block', 'index'],
  data() {
    return {
      data: this.block.block_data || { job_title: '', company: '', start_date: '', end_date: '', description: '' }
    }
  },
  methods: {
    updateBlock() {
      this.$emit('update-block', this.index, this.data);
    }
  }
}
</script>
