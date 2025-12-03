<template>
    <div class="cv-block additional_information" id="block-additional_information">
        <div v-if="preview">
            <h3 class="cv-section-title">Additional Information</h3>
            <div class="edu-row">
                <span class="edu-degree">{{ blockData[0] || '' }}</span> –
                <span class="edu-institute">{{ blockData[1] || '' }}</span>
                <span class="edu-duration">{{ blockData[2] || '' }}</span>
            </div>
        </div>
        <div v-else>
            <!-- <div class="wrap-sec">
                <div class="sec-title-wrap">


                  <div class="edu-det-wrap">
                    <div class="left">
                      <span class="edu-det-2" style="font-size: 14px; color: #000000; display: block;">University of Wollongong</span>
                      <span class="edu-det-2" style="font-size: 14px; color: #000000; display: block;">Achievements: Distinction Average, UOWx Award</span>
                    </div>
                  </div>
                </div>
              </div> -->

            <!-- canada Old -->

            <div class="wrap-sec">
                <div class="sec-title-wrap">
                    <h3 class="cv-section-title sec-title editable" contenteditable="true">Additional Information</h3>
                    <div class="edu-row">
                        <div class="edu-det-wrap  experience-list-wrap cv-2">
                            <div class="left">
                                <span class="edu-degree had-top editable experience-title" contenteditable="true"
                                    :data-placeholder="'Bachelor of Engineering (Mining) | Honours'" @input="onInput"
                                    @blur="onBlur" @focus="$emit('editable-focus', $event)"></span>
                                <!-- <span class="edu-institute editable" contenteditable="true" :data-placeholder="'University Name'"
                                  @input="onInput" @blur="onBlur" @focus="$emit('editable-focus', $event)"></span>
                                <span class="edu-duration editable" contenteditable="true" :data-placeholder="'2019 - 2023'" @input="onInput"
                                  @blur="onBlur" @focus="$emit('editable-focus', $event)"></span> -->
                            </div>
                            <div class="right">
                                <span class="editable date-display" contenteditable="true" :data-placeholder="'2019 - 2023'"
                                    @input="onInput" @blur="onBlur" @focus="$emit('editable-focus', $event)"></span>
                                <!-- <span class="editable edu-col-year cv-2" contenteditable="true" :data-placeholder="'2019 - 2023'" @input="onInput"
                  @blur="onBlur" @focus="$emit('editable-focus', $event)"></span> -->
                            </div>
                        </div>
                        <div class="edu-det-wrap">
                            <div class="left">
                                <span class="edu-det-2 editable cv-2" contenteditable="true"
                                    :data-placeholder="'University of Wollongong'" @input="onInput" @blur="onBlur"
                                    @focus="$emit('editable-focus', $event)"></span>
                                <span class="edu-det-2 editable cv-2" contenteditable="true"
                                    :data-placeholder="'Achievements- Distinction Average, UOWx Award'" @input="onInput"
                                    @blur="onBlur" @focus="$emit('editable-focus', $event)"></span>
                                <ul class="experience-list" contenteditable="true" @keydown="handleListKeydown($event)" @input="handleListInput($event)">
                                    <li style="list-style: disc; margin-bottom: 3px;" class="editable"
                                        contenteditable="true" :data-placeholder="'GPA:3.50/4.00'" @input="onInput"
                                        @blur="onBlur" @focus="$emit('editable-focus', $event)"></li>
                                    <li style="list-style: disc; margin-bottom: 3px;" class="editable"
                                        contenteditable="true"
                                        :data-placeholder="'Nexen Undergraduate Scholarship(2016)'" @input="onInput"
                                        @blur="onBlur" @focus="$emit('editable-focus', $event)"></li>
                                    <li style="list-style: disc; margin-bottom: 5px;" class="editable"
                                        contenteditable="true" :data-placeholder="'JasonLang Scholarship(2015)'"
                                        @input="onInput" @blur="onBlur" @focus="$emit('editable-focus', $event)"></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


</template>

<script>
export default {
    props: {
        blockData: { type: Array, default: () => [] },
        preview: { type: Boolean, default: false }
    },
    methods: {
        onInput(event) {
            if (event.target.innerHTML === '<br>' || event.target.innerHTML === '&nbsp;') {
                event.target.innerHTML = '';
            }
        },
        onBlur(event) {
            if (event.target.innerHTML === '<br>' || event.target.innerHTML === '&nbsp;') {
                event.target.innerHTML = '';
            }
        },
        onEditableFocus(e) {
            this.selectedEditable = e.target;
        },
        handleListKeydown(e) {
    if (e.key === "Enter") {
      e.preventDefault()
      const li = document.createElement("li")
      li.setAttribute("data-placeholder", "Enter item")
      e.target.closest("li").after(li)
      this.placeCaretAtStart(li)
    }
  },

  handleListInput(e) {
    const li = e.target.closest("li")
    if (li && li.innerText.trim() === "") {
      // agar list khali hai to remove karo
      const ul = li.parentNode
      li.remove()
      if (ul && ul.children.length === 0) {
        ul.remove()
      }
    }
  },

  placeCaretAtStart(el) {
    const range = document.createRange()
    const sel = window.getSelection()
    range.setStart(el, 0)
    range.collapse(true)
    sel.removeAllRanges()
    sel.addRange(range)
  }
    }
}
</script>

<style scoped>
/* You may add block-specific CSS here if needed */
.editable:empty:before {
    content: attr(data-placeholder);
    color: #bbb;
    pointer-events: none;
}
</style>