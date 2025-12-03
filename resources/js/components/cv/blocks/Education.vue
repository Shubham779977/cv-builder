<template>
  <div class="cv-block education" id="block-education">
    <!-- PREVIEW MODE -->
    <div v-if="preview">
      <div class="wrap-sec">
        <div class="sec-title-wrap">
          <h3 class="cv-section-title sec-title">
            {{ block.heading || "EDUCATION" }}
          </h3>
        </div>

        <div
          v-for="(row, rIndex) in block.block_data || []"
          :key="rIndex"
          class="edu-det-wrap"
        >
          <div class="edu-left">
            <div class="degree-name">{{ row[0] }}</div>
            <div class="institute-name">{{ row[2] }}</div>
          </div>
          <div class="edu-right date-display">{{ row[1] }}</div>
        </div>
      </div>
    </div>

    <!-- EDIT MODE -->
    <div v-else>
      <div class="wrap-sec">
        <div class="sec-title-wrap">
          <h3
            class="cv-section-title sec-title editable"
            contenteditable
            :data-placeholder="defaultTitle"
            :class="{ 'is-empty': !block.block_title }"
            @input="onTitleInput(block, $event)"
            @blur="onTitleBlur(block)"
          ></h3>
        </div>

        <div
          v-for="(row, rIndex) in block.block_data || []"
          :key="rIndex"
          class="edu-det-wrap"
        >
          <div class="edu-left">
            <div
              class="sh-cou-li-item editable degree-name"
              contenteditable="true"
              :data-placeholder="getPlaceholder(0)"
              @input="onInput($event, rIndex, 0)"
              @blur="onBlur"
              @focus="$emit('editable-focus', $event, blockIndex)"
            ></div>

            <div
              class="sh-cou-li-item editable institute-name"
              contenteditable="true"
              :data-placeholder="getPlaceholder(2)"
              @input="onInput($event, rIndex, 2)"
              @blur="onBlur"
              @focus="$emit('editable-focus', $event, blockIndex)"
            ></div>
          </div>

          <div
            class="edu-right sh-cou-li-item editable date-display"
            contenteditable="true"
            :data-placeholder="getPlaceholder(1)"
            @input="onInput($event, rIndex, 1)"
            @blur="onBlur"
            @focus="$emit('editable-focus', $event, blockIndex)"
          ></div>

          <button
            v-if="isRowFilled(row)"
            class="control-btn clone-row-btn"
            @click="emitInnerClone(rIndex)"
          >
            ➕
          </button>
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
  name: "Education",
  props: {
    block: { type: Object, default: () => ({ block_data: [] }) },
    defaultTitle: { type: String, default: "EDUCATION" },
    preview: { type: Boolean, default: false },
    blockIndex: { type: Number, default: -1 },
  },
  mounted() {
    if (!this.block.block_data || this.block.block_data.length === 0) {
      this.block.block_data = [["", "", ""]];
    }
  },
  methods: {
    getPlaceholder(i) {
      const placeholders = [
        "Degree / Course Name",
        "Year / Duration",
        "Institute / University",
      ];
      return placeholders[i] || "Enter text";
    },
    onInput(e, rIndex, cIndex) {
      const text = e.target.innerText.trim();
      this.block.block_data[rIndex][cIndex] = text;
      e.target.classList.toggle("is-empty", !text);
    },
    onBlur(e) {
      if (["<br>", "&nbsp;"].includes(e.target.innerHTML)) {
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
      axios.patch(`/api/blocks/${block.id}/title`, {
        block_title: block.block_title,
      }).catch(() => {});
    },
    emitInnerClone(rowIndex) {
      const newRow = ["", "", ""];
      this.block.block_data.splice(rowIndex + 1, 0, newRow);
    },
  },
};
</script>

<style scoped>
.edu-det-wrap {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 12px;
  gap: 12px;
}

.edu-left {
  flex: 1;
}

.degree-name {
  font-weight: 500;
}

.institute-name {
  font-size: 0.9em;
  color: #555;
}

.edu-right {
  min-width: 120px;
  text-align: right;
}

/* .editable.is-empty:before {
  content: attr(data-placeholder);
  color: #aaa;
  pointer-events: none;
  display: block;
} */

.clone-row-btn,
.remove-row-btn {
  border: 1px solid #ddd;
  padding: 2px 6px;
  margin-left: 6px;
  border-radius: 4px;
  cursor: pointer;
}

.date-display {
  font-style: italic;
  color: #444;
}
</style>
