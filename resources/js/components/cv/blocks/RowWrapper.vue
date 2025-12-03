<template>
  <div class="row-wrapper">
    <!-- Row Content -->
    <slot></slot>

    <!-- Common Row Clone Button -->
    <button class="control-btn clone-btn" @click="$emit('clone-row')">
      ⧉ Clone Row
    </button>
  </div>
</template>

<script>
export default {
  name: "RowWrapper",
};
</script>

<style scoped>
.row-wrapper {
  position: relative;
  margin-bottom: 12px;
  padding: 6px;
  border: 1px dashed #ddd;
  border-radius: 6px;
}
.clone-btn {
  margin-top: 5px;
  font-size: 12px;
  padding: 3px 8px;
  cursor: pointer;
  background: #f3f3f3;
  border: 1px solid #ccc;
  border-radius: 4px;
}
</style>
