<template>
    <div class="cv-block employement" id="block-employement">
        <div v-if="preview">
            <div class="wrap-sec">
                <div class="sec-title-wrap">
                    <div class="sec-title">
                        EMPLOYMENT
                    </div>
                    <div class="edu-det-wrap">
                        <div class="left">
                            <strong class="had-top">{{ blockData[0] || '' }}
                            </strong>
                        </div>
                        <div class="right">{{ blockData[1] || '' }}

                        </div>
                    </div>
                    <div class="edu-det-wrap">
                        <div class="left">
                            <span class="edu-det-2" style="font-size: 14px; color: #000000; display: block;"
                                >{{ blockData[2] || '' }}</span>
                        </div>
                    </div>
                    <ul class="skill-list">
                        <li class="skill-item">{{ blockData[3] || '' }}</li>
                    </ul>
                            <strong class="had-top">{{ blockData[4] || '' }}
                                
                            </strong>
                        <div class="short-courses">
                            <div class="sh-cou-li-wrap">
                                <div class="sh-cou-li-item heading first-item">{{ blockData[5] || '' }}</div>
                                <div class="sh-cou-li-item secu-item">{{ blockData[6] || '' }}</div>
                                <div class="sh-cou-li-item three-item">{{ blockData[7] || '' }}</div>
                            </div>
                            <div class="sh-cou-li-wrap">
                                <div class="sh-cou-li-item heading first-item">{{ blockData[8] || '' }}</div>
                                <div class="sh-cou-li-item secu-item">{{ blockData[9] || '' }}</div>
                                <div class="sh-cou-li-item three-item">{{ blockData[10] || '' }}</div>
                            </div>
                            <div class="sh-cou-li-wrap">
                                <div class="sh-cou-li-item heading first-item">{{ blockData[11] || '' }}</div>
                                <div class="sh-cou-li-item secu-item">{{ blockData[12] || '' }}</div>
                                <div class="sh-cou-li-item three-item">{{ blockData[13] || '' }}</div>
                            </div>
                        </div>
                </div>
            </div>
        </div>
        <div v-else>


            <div class="wrap-sec">
                <div class="sec-title-wrap">
                    <div class="sec-title editable" contenteditable="true">
                        EMPLOYMENT
                    </div>
                    <div class="edu-det-wrap">
                        <div class="left">
                            <strong class="had-top editable" contenteditable="true"
                                :data-placeholder="'Assistant Store Manager'" @input="onInput" @blur="onBlur"
                                @focus="$emit('editable-focus', $event)">{{ blockData && blockData[0] ? blockData[0] : '' }}
                            </strong>
                        </div>
                        <div class="right editable" contenteditable="true" :data-placeholder="'XXXX - Current'"
                            @input="onInput" @blur="onBlur" @focus="$emit('editable-focus', $event)">{{ blockData && blockData[1] ? blockData[1] : '' }}

                        </div>
                    </div>
                    <div class="edu-det-wrap">
                        <div class="left">
                            <span class="edu-det-2 editable" style="font-size: 14px; color: #000000; display: block;"
                                contenteditable="true" :data-placeholder="'Lowes, Wollongong NSW'" @input="onInput"
                                @blur="onBlur" @focus="$emit('editable-focus', $event)">{{ blockData && blockData[2] ? blockData[2] : '' }}</span>
                        </div>
                    </div>
                    <ul class="skill-list">
                        <li class="skill-item editable" contenteditable="true"
                            :data-placeholder="'Management of 12 casual staff incorporating induction program, customer service training, weekly rosters and motivating and developing all team members'"
                            @input="onInput" @blur="onBlur" @focus="$emit('editable-focus', $event)">{{ blockData && blockData[3] ? blockData[3] : '' }}</li>
                    </ul>
                            <strong class="had-top editable" contenteditable="true"
                                :data-placeholder="'CO-CURRICULAR AND VOLUNTARY EXPERIENCE'" @input="onInput" @blur="onBlur"
                                @focus="$emit('editable-focus', $event)">{{ blockData && blockData[4] ? blockData[4] : '' }}
                                
                            </strong>
                        <div class="short-courses">
                            <div class="sh-cou-li-wrap">
                                <div class="sh-cou-li-item heading first-item editable" contenteditable="true"
                                :data-placeholder="'Mentor (UOWx)'" @input="onInput" @blur="onBlur"
                                @focus="$emit('editable-focus', $event)">{{ blockData && blockData[5] ? blockData[5] : '' }}</div>
                                <div class="sh-cou-li-item secu-item editable" contenteditable="true"
                                :data-placeholder="'Peer Mentoring Network'" @input="onInput" @blur="onBlur"
                                @focus="$emit('editable-focus', $event)">{{ blockData && blockData[6] ? blockData[6] : '' }}</div>
                                <div class="sh-cou-li-item three-item editable date-display" contenteditable="true"
                                :data-placeholder="'XXXX'" @input="onInput" @blur="onBlur"
                                @focus="$emit('editable-focus', $event)">{{ blockData && blockData[7] ? blockData[7] : '' }}</div>
                            </div>
                            <div class="sh-cou-li-wrap">
                                <div class="sh-cou-li-item heading first-item editable" contenteditable="true"
                                :data-placeholder="'Treasurer'" @input="onInput" @blur="onBlur"
                                @focus="$emit('editable-focus', $event)">{{ blockData && blockData[8] ? blockData[8] : '' }}</div>
                                <div class="sh-cou-li-item secu-item editable" contenteditable="true"
                                :data-placeholder="'UOW Mining Society'" @input="onInput" @blur="onBlur"
                                @focus="$emit('editable-focus', $event)">{{ blockData && blockData[9] ? blockData[9] : '' }}</div>
                                <div class="sh-cou-li-item three-item editable date-display" contenteditable="true"
                                :data-placeholder="'XXXX'" @input="onInput" @blur="onBlur"
                                @focus="$emit('editable-focus', $event)">{{ blockData && blockData[10] ? blockData[10] : '' }}</div>
                            </div>
                            <div class="sh-cou-li-wrap">
                                <div class="sh-cou-li-item heading first-item editable" contenteditable="true"
                                :data-placeholder="'Fundraiser'" @input="onInput" @blur="onBlur"
                                @focus="$emit('editable-focus', $event)">{{ blockData && blockData[11] ? blockData[11] : '' }}</div>
                                <div class="sh-cou-li-item secu-item editable" contenteditable="true"
                                :data-placeholder="'Cancer Council Australia'" @input="onInput" @blur="onBlur"
                                @focus="$emit('editable-focus', $event)">{{ blockData && blockData[12] ? blockData[12] : '' }}</div>
                                <div class="sh-cou-li-item three-item editable date-display" contenteditable="true"
                                :data-placeholder="'XXXX'" @input="onInput" @blur="onBlur"
                                @focus="$emit('editable-focus', $event)">{{ blockData && blockData[13] ? blockData[13] : '' }}</div>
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
</style>