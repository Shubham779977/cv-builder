<template>
    <div class="cv-block references" id="block-references">
        <div v-if="preview">
            <h3 class="cv-section-title">references</h3>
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
            <div class="wrap-sec">
                <div class="sec-title-wrap">
                    <h3 class="cv-section-title sec-title editable" contenteditable="true">REFERENCES</h3>
                    <div class="edu-row">

                        <div class="edu-det-wrap">
                            <div class="left">
                                <ul class="experience-list references-list style-2">
                                    <li>
                                        <p class="content-desc editable" contenteditable="true"
                                            :data-placeholder="'Hélène Masliah-Gilkarov Technical Expert, Public Participation & Communication ICPDR Secretariat, Vienna'"
                                            @input="onInput" @blur="onBlur" @focus="$emit('editable-focus', $event)">{{ blockData && blockData[0] ? blockData[0] : '' }}
                                        </p>
                                        <a href="#0" class="content-desc editable" contenteditable="true"
                                            :data-placeholder="'helene.masliah.gilkarov@icpdr.org'" @input="onInput"
                                            @blur="onBlur" @focus="$emit('editable-focus', $event)">{{ blockData && blockData[1] ? blockData[1] : '' }}</a>
                                        <!-- <a href="#0" class="content-desc editable" contenteditable="true"
                                            :data-placeholder="'+43 1 26060 4373'" @input="onInput" @blur="onBlur"
                                            @focus="$emit('editable-focus', $event)"></a> -->
                                    </li>
                                    <!-- <li>
                                        <p class="content-desc editable" contenteditable="true"
                                            :data-placeholder="'John Doran Author / Editor / Co-Founder The Quietus, London talktodoran'"
                                            @input="onInput" @blur="onBlur" @focus="$emit('editable-focus', $event)">

                                        </p>
                                        <a href="#0" class="content-desc editable" contenteditable="true"
                                            :data-placeholder="'google@googlemail.com'" @input="onInput" @blur="onBlur"
                                            @focus="$emit('editable-focus', $event)"></a>
                                    </li> -->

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
.references-list {
    flex-wrap: wrap !important;
}
</style>