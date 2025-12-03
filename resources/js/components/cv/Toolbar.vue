<template>
  <div class="toolbar flex space-x-4 p-4 bg-gray-100 rounded">
    <button v-for="type in blockTypes" :key="type.value" @click="$emit('add-block', type.value)"
      class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-800">
      Add {{ type.label }}
    </button>
    <button @click="$emit('save')" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-800">
      Save CV
    </button>
  </div>
</template>

<script>
export default {
  props: ['blockTypes']
}
</script>
