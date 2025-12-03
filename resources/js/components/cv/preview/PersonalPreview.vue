<template>
  <div>
    <h3 class="text-lg font-semibold mb-2">Personal Details</h3>
    <p><strong>Name:</strong> {{ blockData.name }}</p>
    <p><strong>Email:</strong> {{ blockData.email }}</p>
    <p><strong>Phone:</strong> {{ blockData.phone }}</p>
  </div>
</template>

<script>
export default {
  props: ['blockData']
}
</script>
