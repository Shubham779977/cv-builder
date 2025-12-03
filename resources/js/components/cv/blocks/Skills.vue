<template>
  <div class="cv-block skills" id="block-skills">
    <!-- PREVIEW MODE -->
    <div v-if="preview">
      <div class="wrap-sec">
        <div class="sec-title-wrap">
          <h3 class="sec-title">{{ block.heading || "KEY SKILLS" }}</h3>
        </div>

        <div
          v-for="(row, rIndex) in block.block_data || []"
          :key="rIndex"
          class="skill-row"
        >
          <div class="left">
            <strong class="had-top">{{ row[0] }}</strong>
          </div>
          <ul class="skill-list">
            <li
              v-for="(skill, sIndex) in row.slice(1)"
              :key="sIndex"
              class="skill-item"
            >
              {{ skill }}
            </li>
          </ul>
        </div>
      </div>
    </div>

    <!-- EDIT MODE -->
    <div v-else>
      <div class="wrap-sec">
        <!-- Editable Section Title -->
        <div class="sec-title-wrap">
          <h3
            class="sec-title editable"
            contenteditable
            :data-placeholder="defaultTitle"
            :class="{ 'is-empty': !block.block_title }"
            @blur="onTitleBlur(block)"
            @input="onTitleInput(block, $event)"
            ref="titleElm"
          ></h3>
        </div>

        <!-- Skill Rows -->
        <div
          v-for="(row, rIndex) in block.block_data || []"
          :key="rIndex"
          class="skill-row"
        >
          <!-- Category Title -->
          <div
            class="skill-title editable"
            contenteditable="true"
            :data-placeholder="'Skill Category (e.g., Communication & Teamwork)'"
            @input="onInput($event, rIndex, 0)"
            @blur="onBlur"
            @focus="$emit('editable-focus', $event)"
          ></div>

          <!-- Skill List -->
          <ul class="skill-list">
            <li
              v-for="(skill, sIndex) in row.slice(1)"
              :key="sIndex"
              class="skill-item editable"
              contenteditable="true"
              :data-placeholder="'Enter skill...'"
              @input="onInput($event, rIndex, sIndex + 1)"
              @blur="onBlur"
              @keydown="onSkillKeyDown($event, rIndex, sIndex)"
              @focus="$emit('editable-focus', $event, blockIndex)"
            ></li>
          </ul>

          <!-- ✅ Clone Button (only after typing something) -->
          <button
            v-if="isRowFilled(row)"
            class="control-btn clone-btn"
            @click="emitInnerClone(rIndex)"
          >
            ➕
          </button>

          <!-- Remove Row -->
          <button
            v-if="rIndex > 0"
            class="control-btn remove-row-btn"
            @click="$emit('row-remove', { blockIndex, rowIndex: rIndex })"
          >
            ✖
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "Skills",
  props: {
    block: { type: Object, default: () => ({ block_data: [] }) },
    defaultTitle: { type: String, default: "KEY SKILLS" },
    preview: { type: Boolean, default: false },
    blockIndex: { type: Number, default: -1 },
  },
  data() {
    return {
      // Default placeholder data (will not count as "filled")
      defaultPlaceholders: ["Communication & Teamwork", "Good listener"],
    };
  },
  mounted() {
    if (!this.block.block_data || this.block.block_data.length === 0) {
      // Set empty placeholders, but not actual content
      this.block.block_data = [["", ""]];
    }
  },
  methods: {
    onInput(e, rIndex, cIndex) {
      const text = e.target.innerText.trim();
      if (!this.block.block_data[rIndex]) this.block.block_data[rIndex] = [];
      this.block.block_data[rIndex][cIndex] = text;
      e.target.classList.toggle("is-empty", !text);
    },

    onBlur(e) {
      if (e.target.innerHTML === "<br>" || e.target.innerHTML === "&nbsp;") {
        e.target.innerHTML = "";
        e.target.classList.add("is-empty");
      }
    },

    // ENTER → add skill | BACKSPACE → delete empty skill
    onSkillKeyDown(event, rIndex, sIndex) {
      const row = this.block.block_data[rIndex];
      if (!row) return;

      // Add new skill below
      if (event.key === "Enter") {
        event.preventDefault();
        row.splice(sIndex + 2, 0, "");
        this.$nextTick(() => {
          const skills = event.target.parentNode.querySelectorAll("li");
          if (skills[sIndex + 1]) skills[sIndex + 1].focus();
        });
      }

      // Remove empty skill (always keep at least one)
      if (
        event.key === "Backspace" &&
        event.target.innerText.trim() === "" &&
        row.length > 2
      ) {
        event.preventDefault();
        row.splice(sIndex + 1, 1);
        this.$nextTick(() => {
          const skills = event.target.parentNode.querySelectorAll("li");
          if (skills[sIndex - 1]) skills[sIndex - 1].focus();
        });
      }
    },

    // ✅ Hide + button until user types any value (no placeholders)
    isRowFilled(row) {
      return row.some(
        (cell) => cell && cell.trim() !== "" && !this.defaultPlaceholders.includes(cell)
      );
    },

    onTitleInput(block, e) {
      const text = e.target.innerText.trim();
      block.block_title = text;
      e.target.classList.toggle("is-empty", !text);
    },

    onTitleBlur(block) {
      if (!block.id) return;
      axios
        .patch(`/api/blocks/${block.id}/title`, {
          block_title: block.block_title,
        })
        .catch(() => {});
    },

    emitInnerClone(rowIndex) {
      const currentRow = this.block.block_data[rowIndex] || [];
      const newRow = currentRow.map(() => "");
      this.block.block_data.splice(rowIndex + 1, 0, newRow);
    },
  },
};
</script>

<style scoped>
/* .editable.is-empty::before {
  content: attr(data-placeholder);
  color: #bbb;
  pointer-events: none;
  display: block;
}

.skill-row {
  margin-bottom: 16px;
}

.skill-list {
  list-style: disc;
  margin-left: 20px;
}

.clone-btn,
.remove-row-btn {
  border: 1px solid #ddd;
  padding: 2px 6px;
  margin: 4px;
  border-radius: 4px;
  cursor: pointer;
} */
</style>
