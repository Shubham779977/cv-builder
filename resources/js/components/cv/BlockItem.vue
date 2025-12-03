<template>
  <div class="cv-editor p-5">
    <h2 class="text-2xl font-bold mb-4">CV Editor (Block Type Selector)</h2>

    <draggable v-model="blocks" item-key="id" class="space-y-4">
      <template #item="{ element, index }">
        <div class="cv-block border p-4 bg-white shadow rounded" contenteditable="true"
             @input="updateBlock($event, index)" :data-placeholder="element.placeholder">
          {{ element.content || element.placeholder }}
        </div>
      </template>
    </draggable>

    <div class="flex space-x-4 mt-4">
      <select v-model="selectedBlockType" class="border p-2 rounded">
        <option disabled value="">Select Block Type</option>
        <option v-for="type in blockTypes" :key="type.value" :value="type.value">{{ type.label }}</option>
      </select>

      <button @click="addBlock" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-800">
        Add Section
      </button>

      <button @click="saveCv" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-800">
        Save CV
      </button>
    </div>
  </div>
</template>

<script>
import draggable from 'vuedraggable';
import axios from 'axios';

export default {
  components: { draggable },
  data() {
    return {
      templateId: this.$route.params.template_id,
      cvId: this.$route.query.cv_id,
      blocks: [],
      selectedBlockType: '',
      blockTypes: [
        { value: 'personal_details', label: 'Personal Details' },
        { value: 'about', label: 'About' },
        { value: 'experience', label: 'Experience' },
        { value: 'education', label: 'Education' },
        { value: 'skills', label: 'Skills' },
        { value: 'custom', label: 'Custom Section' }
      ]
    }
  },
  methods: {
    updateBlock(e, index) {
      this.blocks[index].content = e.target.innerText.trim();
    },
    addBlock() {
      if (!this.selectedBlockType) {
        alert('Please select a block type!');
        return;
      }

      const newId = this.blocks.length + 1;
      const placeholder = 'Enter ' + this.selectedBlockType.replace('_', ' ');

      this.blocks.push({
        id: newId,
        block_type: this.selectedBlockType,
        content: '',
        placeholder: placeholder
      });

      this.selectedBlockType = '';
    },
    saveCv() {
      const filledBlocks = this.blocks.filter(block => block.content && block.content !== block.placeholder);

      if (filledBlocks.length === 0) {
        alert('Please fill at least one section!');
        return;
      }

      axios.post('http://127.0.0.1:8000/api/cvs', {
        template_id: this.templateId,
        cv_id: this.cvId,
        blocks: filledBlocks
      })
        .then(response => {
          alert('CV Saved Successfully!');
          this.$router.push('/dashboard');
        })
        .catch(error => {
          console.error('Error saving CV:', error);
        });
    }
  }
}
</script>

<style scoped>
.cv-block {
  min-height: 50px;
  border: 1px dashed #333;
  padding: 10px;
}

.cv-block:empty:before {
  content: attr(data-placeholder);
  color: #999;
}

.cv-block:focus {
  outline: 2px solid #4A90E2;
}
</style>
