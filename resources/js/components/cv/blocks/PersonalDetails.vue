<template>
  <div class="cv-block personal-details" id="block-personal_details">
    <!-- PREVIEW MODE -->
    <div v-if="preview">
      <div class="wrap-sec">
        <!-- Title -->
        <div class="sec-title-wrap">
          <h6 class="cv-title sec-title-main">
            {{ block.block_data?.[0]?.[0] || '' }}
          </h6>
        </div>

        <!-- Details -->
        <div class="ditaile-info-wrap">
          <div class="left">
            <p class="personal-desc">{{ block.block_data?.[0]?.[1] || '' }}</p>
            <p class="personal-desc">{{ block.block_data?.[0]?.[2] || '' }}</p>
          </div>
          <div class="right">
            <p class="personal-desc">{{ block.block_data?.[0]?.[3] || '' }}</p>
            <p class="personal-desc">{{ block.block_data?.[0]?.[4] || '' }}</p>
          </div>
        </div>

        <!-- Optional Extra Row -->
        <p
          v-if="block.block_data?.[1]"
          class="resume-mail-desc cv-2 d-none-for-this-cv1"
        >
          <a href="#0">{{ block.block_data?.[1]?.[0] }}</a>,
          <a href="#0">{{ block.block_data?.[1]?.[1] }}</a>,
          <a href="#0">{{ block.block_data?.[1]?.[2] }}</a>,
          <span>{{ block.block_data?.[1]?.[3] }}</span>
        </p>
      </div>
    </div>

    <!-- EDIT MODE -->
    <div v-else>
      <div class="wrap-sec">
        <!-- Title -->
        <div class="sec-title-wrap">
          <h6
            class="cv-title editable sec-title-main"
            contenteditable
            :data-placeholder="'Your Name'"
            @input="onInput($event, 0, 0)"
            @blur="onBlur"
            @focus="$emit('editable-focus', $event, blockIndex)"
          ></h6>
        </div>

        <!-- Primary Info -->
        <div class="ditaile-info-wrap">
          <div class="left">
            <p
              class="personal-desc editable"
              contenteditable="true"
              :data-placeholder="'Your Address'"
              @input="onInput($event, 0, 1)"
              @blur="onBlur"
              @focus="$emit('editable-focus', $event, blockIndex)"
            ></p>
            <p
              class="personal-desc editable"
              contenteditable="true"
              :data-placeholder="'Your LinkedIn URL'"
              @input="onInput($event, 0, 2)"
              @blur="onBlur"
              @focus="$emit('editable-focus', $event, blockIndex)"
            ></p>
          </div>
          <div class="right">
            <p
              class="personal-desc editable"
              contenteditable="true"
              :data-placeholder="'Phone Number'"
              @input="onInput($event, 0, 3)"
              @blur="onBlur"
              @focus="$emit('editable-focus', $event, blockIndex)"
            ></p>
            <p
              class="personal-desc editable"
              contenteditable="true"
              :data-placeholder="'Email Address'"
              @input="onInput($event, 0, 4)"
              @blur="onBlur"
              @focus="$emit('editable-focus', $event, blockIndex)"
            ></p>
          </div>
        </div>

        <!-- Secondary Info Row -->
        <p class="resume-mail-desc cv-2 d-none-for-this-cv1">
          <a
            href="#0"
            class="editable"
            contenteditable="true"
            :data-placeholder="'+91-XXXXXXXXXX'"
            @input="onInput($event, 1, 0)"
            @blur="onBlur"
            @focus="$emit('editable-focus', $event, blockIndex)"
          ></a>,
          <a
            href="#0"
            class="editable"
            contenteditable="true"
            :data-placeholder="'Alternate Email'"
            @input="onInput($event, 1, 1)"
            @blur="onBlur"
            @focus="$emit('editable-focus', $event, blockIndex)"
          ></a>,
          <a
            href="#0"
            class="editable"
            contenteditable="true"
            :data-placeholder="'Website'"
            @input="onInput($event, 1, 2)"
            @blur="onBlur"
            @focus="$emit('editable-focus', $event, blockIndex)"
          ></a>,
          <span
            class="editable"
            contenteditable="true"
            :data-placeholder="'Full Address'"
            @input="onInput($event, 1, 3)"
            @blur="onBlur"
            @focus="$emit('editable-focus', $event, blockIndex)"
          ></span>
        </p>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "PersonalDetails",
  props: {
    block: { type: Object, default: () => ({ block_data: [] }) },
    preview: { type: Boolean, default: false },
    blockIndex: { type: Number, default: -1 },
  },
  mounted() {
    // Initialize default structure if empty
    if (!this.block.block_data || this.block.block_data.length === 0) {
      this.block.block_data = [
        ["", "", "", "", ""], // Name, Address, LinkedIn, Phone, Email
        ["", "", "", ""], // Alt contact row
      ];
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
      if (["<br>", "&nbsp;"].includes(e.target.innerHTML)) {
        e.target.innerHTML = "";
        e.target.classList.add("is-empty");
      }
    },
  },
};
</script>

<style scoped>
.editable.is-empty::before {
  content: attr(data-placeholder);
  color: #bbb;
  pointer-events: none;
  display: block;
}

.personal-desc {
  margin-bottom: 6px;
  line-height: 1.4;
}

.resume-mail-desc {
  margin-top: 10px;
  font-size: 0.95em;
  color: #444;
}

.ditaile-info-wrap {
  display: flex;
  justify-content: space-between;
}

.left,
.right {
  width: 48%;
}

a.editable {
  color: inherit;
  text-decoration: none;
}
</style>
