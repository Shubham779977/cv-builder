<template>
  <div class="cv-block profdevelopment" id="block-profdevelopment">
    <!-- PREVIEW MODE -->
    <div v-if="preview">
      <div class="wrap-sec">
        <div class="sec-title-wrap">
          <h3 class="sec-title">
            {{ block.heading || 'PROFESSIONAL DEVELOPMENT' }}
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
            :class="[{ 'date-display': cIndex === 2 }, `pro-dev-${cIndex}`]"
          >
            {{ item }}
          </div>
        </div>
      </div>
    </div>

    <!-- EDIT MODE -->
    <div v-else>
      <div class="wrap-sec">
        <!-- Title -->
        <div class="sec-title-wrap">
          <h3
  class="sec-title editable"
  contenteditable
  :data-placeholder="defaultTitle"
  :class="{ 'is-empty': !block.block_title }"
  @blur="onTitleBlur(block)"
  @input="onTitleInput(block, $event)"
  ref="titleElm"
>
</h3>
        </div>

        <!-- Rows -->
        <div
          v-for="(row, rIndex) in (block?.block_data || [])"
          :key="rIndex"
          class="sh-cou-li-wrap"
        >
          <div
  v-for="(item, cIndex) in row"
  :key="cIndex"
  class="sh-cou-li-item editable"
  :class="[{ 'date-display': cIndex === 2 }, `pro-dev-${cIndex}`, { 'is-empty': !item }]"
  contenteditable="true"
  :data-placeholder="getPlaceholder(cIndex)"
  @input="onInput($event, rIndex, cIndex)"
  @blur="onBlur"
  @focus="$emit('editable-focus', $event, blockIndex)"
>
</div>


          <!-- Clone -->
          <button
            v-if="isRowFilled(row)"   
            class="control-btn clone-row-btn"
            @click="emitInnerClone(rIndex)"
          >
            ➕
          </button>

          <!-- Remove -->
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
  name: "ProfDevelopment",
  props: {
    block: { type: Object, default: () => ({ block_data: [] }) },
    defaultTitle: { type: String, default: "PROFESSIONAL DEVELOPMENT" },
    blockData: { type: [Array, Object], default: () => [] },
    preview: { type: Boolean, default: false },
    blockIndex: { type: Number, default: -1 }
  },
  mounted() {
  if (!this.block.block_data || this.block.block_data.length === 0) {
    this.block.block_data = [["", "", ""]];
  }
},
  methods: {
  getPlaceholder(index) {
    const placeholders = ["Company Name", "Designation", "Date Here"];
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
      axios.patch(`/api/blocks/${block.id}/title`, {
        block_title: block.block_title
      }).catch(() => {});
    },
    emitInnerClone(rowIndex) {
  const currentRow = this.block.block_data[rowIndex] || [];
  const newRow = currentRow.map(() => "");
  this.block.block_data.splice(rowIndex + 1, 0, newRow);
}

  }
};
</script>

<style scoped>
/* .editable.is-empty:before {
  content: attr(data-placeholder);
  color: #aaa;
  pointer-events: none;
  display: block;
} */
</style>