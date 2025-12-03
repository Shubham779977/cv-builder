<template>
  <div class="cv-block border p-4 bg-white shadow rounded relative">
    <button @click="$emit('delete-block', index)"
            class="absolute top-2 right-2 text-red-600 hover:text-red-800 font-bold text-xl">
      &times;
    </button>

    <h3 class="font-semibold mb-2">Personal Details</h3>

    <!-- Formatting Toolbar -->
    <div class="flex space-x-2 mb-2">
      <button @click="formatText('bold')" class="px-2 py-1 bg-gray-300 rounded">B</button>
      <button @click="formatText('italic')" class="px-2 py-1 bg-gray-300 rounded">I</button>
      <button @click="formatText('underline')" class="px-2 py-1 bg-gray-300 rounded">U</button>
    </div>

    <!-- Editable Fields -->
    <div contenteditable="true" class="mb-2 border p-2 w-full min-h-[40px]"
         @input="updateBlock" ref="nameField"
         v-html="data.name || 'Enter Name'"></div>

    <div contenteditable="true" class="mb-2 border p-2 w-full min-h-[40px]"
         @input="updateBlock" ref="emailField"
         v-html="data.email || 'Enter Email'"></div>

    <div contenteditable="true" class="mb-2 border p-2 w-full min-h-[40px]"
         @input="updateBlock" ref="phoneField"
         v-html="data.phone || 'Enter Phone'"></div>
  </div>
</template>

<script>
export default {
  props: ['block', 'index'],
  data() {
    return {
      data: this.block.block_data || { name: '', email: '', phone: '' }
    }
  },
  methods: {
    updateBlock() {
      this.data.name = this.$refs.nameField.innerHTML.trim();
      this.data.email = this.$refs.emailField.innerHTML.trim();
      this.data.phone = this.$refs.phoneField.innerHTML.trim();
      this.$emit('update-block', this.index, this.data);
    },
    formatText(command) {
      document.execCommand(command, false, null);
    }
  }
}
</script>
