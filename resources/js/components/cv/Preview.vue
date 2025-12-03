<template>
  <div class="preview p-5 bg-white shadow rounded min-h-[500px]">
    <h2 class="text-center text-2xl font-bold mb-4">Live CV Preview</h2>
    <div v-for="block in blocks" :key="block.id" class="mb-4">
      <component :is="getComponent(block.block_type)" :blockData="block.block_data" />
    </div>
  </div>
</template>

<script>
import PersonalPreview from './preview/PersonalPreview.vue'
import ExperiencePreview from './preview/ExperiencePreview.vue'
import EducationPreview from './preview/EducationPreview.vue'
import SkillsPreview from './preview/SkillsPreview.vue'

export default {
  props: ['blocks'],
  components: { PersonalPreview, ExperiencePreview, EducationPreview, SkillsPreview },
  methods: {
    getComponent(type) {
      switch (type) {
        case 'personal_details': return 'PersonalPreview'
        case 'experience': return 'ExperiencePreview'
        case 'education': return 'EducationPreview'
        case 'skills': return 'SkillsPreview'
        default: return 'div'
      }
    }
  }
}
</script>
