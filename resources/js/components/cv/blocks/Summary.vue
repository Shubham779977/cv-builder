<template>
  <div>
    <textarea v-model="summary" rows="5" class="border p-2 w-full"></textarea>
    <button @click="improveSummary" class="bg-blue-500 text-white px-3 py-1 rounded">
      Improve with AI
    </button>
  </div>
</template>

<script>
import { aiSuggest } from '../../../services/ai.js'

export default {
  name: "PersonalDetails",
  data() {
    return {
      summary: "Hardworking fresher with good communication skills..."
    }
  },
  methods: {
    async improveSummary() {
      try {
        const res = await aiSuggest(`Rewrite this resume summary: ${this.summary}`)
        this.summary = res.text   // jo AI ne return kiya usko replace kar do
      } catch (err) {
        console.error("AI error:", err)
      }
    }
  }
}
</script>
