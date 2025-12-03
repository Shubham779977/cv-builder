<template>
  <div class="cv-block certificates1" id="block-certificates">
    <!-- PREVIEW MODE -->
    <div v-if="preview">
      <div class="wrap-sec">
        <div class="sec-title-wrap">
          <h3 class="sec-title">
            {{ block.heading || "CERTIFICATES AND SHORT COURSES" }}
          </h3>
        </div>

        <div
          v-for="(row, rIndex) in (block?.block_data || [])"
          :key="rIndex"
          class="sh-cou-li-wrap"
        >
          <div
            v-for="(item, cIndex) in row"
            :key="cIndex"
            class="sh-cou-li-item"
            :class="[{ 'date-display': cIndex === 2 }, `cert-col-${cIndex}`]"
          >
            {{ item }}
          </div>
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

        <!-- Editable Rows -->
        <div
          v-for="(row, rIndex) in (block?.block_data || [])"
          :key="rIndex"
          class="sh-cou-li-wrap"
        >
          <div
            v-for="(item, cIndex) in row"
            :key="cIndex"
            class="sh-cou-li-item editable"
            :class="[
              { 'date-display': cIndex === 2 },
              `pro-dev-${cIndex}`,
              { 'is-empty': !item }
            ]"
            contenteditable="true"
            :data-placeholder="getPlaceholder(cIndex)"
            @input="onInput($event, rIndex, cIndex)"
            @blur="onBlur"
            @focus="$emit('editable-focus', $event, blockIndex)"
          ></div>

          <!-- Clone Button -->
          <button
            v-if="isRowFilled(row)"
            class="control-btn clone-row-btn"
            @click="emitInnerClone(rIndex)"
          >
            ➕
          </button>

          <!-- Remove Button -->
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
  name: "Certificates",
  props: {
    block: { type: Object, default: () => ({ block_data: [] }) },
    defaultTitle: { type: String, default: "CERTIFICATES AND SHORT COURSES" },
    blockData: { type: [Array, Object], default: () => [] },
    preview: { type: Boolean, default: false },
    blockIndex: { type: Number, default: -1 },
  },
  mounted() {
    if (!this.block.block_data || this.block.block_data.length === 0) {
      // Default empty 3-column row: Course Name, Institute, Date
      this.block.block_data = [["", "", ""]];
    }
  },
  methods: {
    // Custom placeholders per column
    getPlaceholder(index) {
      const placeholders = [
        "Course Name",
        "Institute / Organization",
        "Date Here",
      ];
      return placeholders[index] || "Enter text";
    },

    onInput(e, rIndex, cIndex) {
      const text = e.target.innerText.trim();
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
  },
};
</script>

<style scoped>
/* Same behavior as ProfDevelopment, just kept structure intact */
/* .editable.is-empty::before {
  content: attr(data-placeholder);
  color: #aaa;
  pointer-events: none;
  display: block;
}

.sh-cou-li-item {
  text-align: left;
  direction: ltr;
} */
</style>
