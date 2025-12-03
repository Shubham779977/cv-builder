<template>
  <div>
    <draggable v-model="blocks" item-key="id" @end="$emit('reorder', blocks)" class="space-y-4">
      <template #item="{ element, index }">
        <component :is="getComponent(element.block_type)"
                   :block="element"
                   :index="index"
                   @update-block="updateBlock"
                   @delete-block="deleteBlock" />
      </template>
    </draggable>
  </div>
</template>

<script>
import draggable from 'vuedraggable'
import PersonalDetails from './blocks/PersonalDetails.vue'
import Experience from './blocks/Experience.vue'
import Education from './blocks/Education.vue'
import Skills from './blocks/Skills.vue'
import CustomBlock from './blocks/CustomBlock.vue'

export default {
  components: { draggable, PersonalDetails, Experience, Education, Skills, CustomBlock },
  props: ['blocks'],
  methods: {
    getComponent(type) {
      switch (type) {
        case 'personal_details': return 'PersonalDetails'
        case 'experience': return 'Experience'
        case 'education': return 'Education'
        case 'skills': return 'Skills'
        default: return 'CustomBlock'
      }
    },
    updateBlock(index, data) {
      this.$emit('update-block', index, data)
    },
    deleteBlock(index) {
      this.$emit('delete-block', index)
    }
  }
}
</script>
