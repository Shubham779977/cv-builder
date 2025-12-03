<template>
  <div class="mb-4">
    <h3 class="text-xl font-semibold mb-2">{{ blockData.name || 'Your Name' }}</h3>
    <p>{{ blockData.email || 'Your Email' }}</p>
    <p>{{ blockData.phone || 'Your Phone' }}</p>
  </div>
</template>

<script>
export default {
  props: ['blockData']
}
</script>
