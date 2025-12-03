<template>
  <div class="cv-block experience" id="block-experience">
    <!-- PREVIEW MODE -->
    <div v-if="preview">
      <div class="wrap-sec">
        <div class="sec-title-wrap">
          <h3 class="sec-title">
            {{ block.heading || "EXPERIENCE" }}
          </h3>
        </div>

        <div
          v-for="(row, rIndex) in (block?.block_data || [])"
          :key="rIndex"
          class="exp-row"
        >
          <div class="edu-det-wrap">
            <div class="left"><strong class="had-top">{{ row[0] || "" }}</strong></div>
            <div class="right date-display">{{ row[1] || "" }}</div>
          </div>
          <div class="edu-det-wrap">
            <div class="left edu-det-2">{{ row[2] || "" }}</div>
          </div>

          <ul class="skill-list">
            <li v-for="(point, pIndex) in row.slice(3)" :key="pIndex">
              {{ point }}
            </li>
          </ul>
        </div>
      </div>
    </div>

    <!-- EDIT MODE -->
    <div v-else>
      <div class="wrap-sec">
        <!-- Editable title -->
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

        <!-- Editable Experience Rows -->
        <div
          v-for="(row, rIndex) in (block?.block_data || [])"
          :key="rIndex"
          class="exp-row"
        >
          <!-- Job Title + Duration -->
          <div class="edu-det-wrap">
            <div
              class="left had-top editable"
              contenteditable="true"
              :data-placeholder="getPlaceholder(0)"
              @input="onInput($event, rIndex, 0)"
              @blur="onBlur"
              @focus="$emit('editable-focus', $event, blockIndex)"
            ></div>
            <div
              class="right editable date-display"
              contenteditable="true"
              :data-placeholder="getPlaceholder(1)"
              @input="onInput($event, rIndex, 1)"
              @blur="onBlur"
              @focus="$emit('editable-focus', $event, blockIndex)"
            ></div>
          </div>

          <!-- Company + Location -->
          <div class="edu-det-wrap">
            <div
              class="left edu-det-2 editable"
              contenteditable="true"
              :data-placeholder="getPlaceholder(2)"
              @input="onInput($event, rIndex, 2)"
              @blur="onBlur"
              @focus="$emit('editable-focus', $event, blockIndex)"
            ></div>
          </div>

          <!-- Bullet Points with ENTER & BACKSPACE Behavior -->
          <ul class="skill-list">
            <li
              v-for="(point, pIndex) in row.slice(3)"
              :key="pIndex"
              class="skill-item editable"
              contenteditable="true"
              :data-placeholder="'Enter point...'"
              @input="onInput($event, rIndex, pIndex + 3)"
              @blur="onBlur"
              @keydown="onListKeyDown($event, rIndex, pIndex)"
              @focus="$emit('editable-focus', $event, blockIndex)"
            ></li>
          </ul>

          <!-- Clone Row -->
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
  name: "Experience",
  props: {
    block: { type: Object, default: () => ({ block_data: [] }) },
    defaultTitle: { type: String, default: "EXPERIENCE" },
    preview: { type: Boolean, default: false },
    blockIndex: { type: Number, default: -1 },
  },
  mounted() {
    if (!this.block.block_data || this.block.block_data.length === 0) {
      this.block.block_data = [["", "", "", ""]];
    }
  },
  methods: {
    getPlaceholder(index) {
      const placeholders = [
        "Job Title",
        "Start - End",
        "Company, Location",
      ];
      return placeholders[index] || "Enter text";
    },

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

    isRowFilled(row) {
      return row.some((cell) => cell && cell.trim() !== "");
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

    // 🟢 Handle Enter & Backspace for list (bullet points)
    onListKeyDown(event, rIndex, pIndex) {
      const row = this.block.block_data[rIndex];
      if (!row) return;

      // ENTER → add new point below
      if (event.key === "Enter") {
        event.preventDefault();
        row.splice(pIndex + 4, 0, ""); // +4 because points start from index 3
        this.$nextTick(() => {
          const lists = event.target.parentNode.querySelectorAll("li");
          if (lists[pIndex + 1]) lists[pIndex + 1].focus();
        });
      }

      // BACKSPACE → remove current point (if empty)
      if (
        event.key === "Backspace" &&
        event.target.innerText.trim() === "" &&
        row.length > 4
      ) {
        event.preventDefault();
        row.splice(pIndex + 3, 1); // remove from block_data
        this.$nextTick(() => {
          const lists = event.target.parentNode.querySelectorAll("li");
          if (lists[pIndex - 1]) lists[pIndex - 1].focus();
        });
      }
    },
  },
};
</script>

<style scoped>
/* .editable.is-empty::before {
  content: attr(data-placeholder);
  color: #bbb;
  pointer-events: none;
}
.exp-row {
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
