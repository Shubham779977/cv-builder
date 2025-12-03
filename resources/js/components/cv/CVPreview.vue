<template>
  <div class="cv-preview p-5 bg-white shadow rounded">
    <h2 class="text-2xl font-bold mb-4 text-center">Live CV Preview</h2>

    <div v-for="(block, index) in blocks" :key="block.id" class="mb-4"
         :style="block.block_style">

      <component :is="getComponent(block.block_type)" :blockData="block.block_data" />
    </div>
  </div>
</template>

<script>
import PersonalPreview from './preview/PersonalPreview.vue';
import ExperiencePreview from './preview/ExperiencePreview.vue';
import EducationPreview from './preview/EducationPreview.vue';
import SkillsPreview from './preview/SkillsPreview.vue';

export default {
  props: ['blocks'],
  components: {
    PersonalPreview,
    ExperiencePreview,
    EducationPreview,
    SkillsPreview
  },
  methods: {
    getComponent(type) {
      switch (type) {
        case 'personal_details': return 'PersonalPreview';
        case 'experience': return 'ExperiencePreview';
        case 'education': return 'EducationPreview';
        case 'skills': return 'SkillsPreview';
        default: return 'div';
      }
    }
  }
}
</script>

<style scoped>
.cv-preview {
  min-height: 600px;
}
</style>
