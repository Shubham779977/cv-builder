<template>
    <div class="cv-block referees" id="block-referees">
        <div v-if="preview">
            <div class="wrap-sec">
                <div class="sec-title-wrap">
                    <h3 class="sec-title">
                        REFEREES
                    </h3>
                    <div class="short-courses">
                        <div class="sh-cou-li-wrap">
                            <div class="sh-cou-li-item  first-item">{{ blockData[0] || '' }}</div>
                            <div class="sh-cou-li-item secu-item">{{ blockData[1] || '' }}</div>
                        </div>
                        <div class="sh-cou-li-wrap">
                            <div class="sh-cou-li-item  first-item">{{ blockData[2] || '' }}</div>
                            <div class="sh-cou-li-item secu-item">{{ blockData[3] || '' }}</div>
                        </div>
                        <div class="sh-cou-li-wrap">
                            <div class="sh-cou-li-item  first-item">{{ blockData[4] || '' }}</div>
                            <div class="sh-cou-li-item secu-item">{{ blockData[5] || ''}}</div>
                        </div>
                        <div class="sh-cou-li-wrap">
                            <div class="sh-cou-li-item  first-item">{{ blockData[6] || '' }}</div>
                            <div class="sh-cou-li-item secu-item">{{ blockData[7] || '' }}</div>
                        </div>
                        <div class="sh-cou-li-wrap">
                            <div class="sh-cou-li-item  first-item">{{ blockData[8] || '' }}</div>
                            <div class="sh-cou-li-item secu-item">{{ blockData[9] || '' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div v-else>
            <div class="wrap-sec">
                <div class="sec-title-wrap">
                    <h3 class="sec-title editable" contenteditable="true">
                        REFEREES
                    </h3>
                    <div class="short-courses">
                        <div class="sh-cou-li-wrap">
                            <div class="sh-cou-li-item  first-item editable" contenteditable="true"
                                :data-placeholder="'Danielle Somerset'" @input="onInput" @blur="onBlur"
                                @focus="$emit('editable-focus', $event)">{{ blockData && blockData[0] ? blockData[0] : '' }}</div>
                            <div class="sh-cou-li-item secu-item editable" contenteditable="true"
                                :data-placeholder="'David Huffington'" @input="onInput" @blur="onBlur"
                                @focus="$emit('editable-focus', $event)">{{ blockData && blockData[1] ? blockData[1] : '' }}</div>
                        </div>
                        <div class="sh-cou-li-wrap">
                            <div class="sh-cou-li-item  first-item editable" contenteditable="true"
                                :data-placeholder="'Supervisor – Dendrobium Colliery'" @input="onInput" @blur="onBlur"
                                @focus="$emit('editable-focus', $event)">{{ blockData && blockData[2] ? blockData[2] : '' }}</div>
                            <div class="sh-cou-li-item secu-item editable" contenteditable="true"
                                :data-placeholder="'Store Manager'" @input="onInput" @blur="onBlur"
                                @focus="$emit('editable-focus', $event)">{{ blockData && blockData[3] ? blockData[3] : '' }}</div>
                        </div>
                        <div class="sh-cou-li-wrap">
                            <div class="sh-cou-li-item  first-item editable" contenteditable="true"
                                :data-placeholder="'BHP Billiton'" @input="onInput" @blur="onBlur"
                                @focus="$emit('editable-focus', $event)">{{ blockData && blockData[4] ? blockData[4] : '' }}</div>
                            <div class="sh-cou-li-item secu-item editable" contenteditable="true"
                                :data-placeholder="'Lowes'" @input="onInput" @blur="onBlur"
                                @focus="$emit('editable-focus', $event)">{{ blockData && blockData[5] ? blockData[5] : '' }}</div>
                        </div>
                        <div class="sh-cou-li-wrap">
                            <div class="sh-cou-li-item  first-item editable" contenteditable="true"
                                :data-placeholder="'(02) 9615 2145'" @input="onInput" @blur="onBlur"
                                @focus="$emit('editable-focus', $event)">{{ blockData && blockData[6] ? blockData[6] : '' }}</div>
                            <div class="sh-cou-li-item secu-item editable" contenteditable="true"
                                :data-placeholder="'(02) 4241 5125'" @input="onInput" @blur="onBlur"
                                @focus="$emit('editable-focus', $event)">{{ blockData && blockData[7] ? blockData[7] : '' }}</div>
                        </div>
                        <div class="sh-cou-li-wrap">
                            <div class="sh-cou-li-item  first-item editable" contenteditable="true"
                                :data-placeholder="'danielle.somerset@bhpbilliton.com.au'" @input="onInput"
                                @blur="onBlur" @focus="$emit('editable-focus', $event)">{{ blockData && blockData[8] ? blockData[8] : '' }}</div>
                            <div class="sh-cou-li-item secu-item editable" contenteditable="true"
                                :data-placeholder="'dhuffington@hotmail.com'" @input="onInput" @blur="onBlur"
                                @focus="$emit('editable-focus', $event)">{{ blockData && blockData[9] ? blockData[9] : '' }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <ul class="d-none-for-this d-none-for-this-cv1">
                <li v-for="(b, i) in bullets" :key="i">{{ b }}</li>
            </ul>
            <button @click="rewrite" class="d-none-for-this d-none-for-this-cv1">Rewrite Bullets (AI)</button>
        </div>


    </div>
</template>

<script>
import { rewriteBullets } from '../../../services/ai.js';
export default {
    name: "Experience",
    data() {
        return {
            bullets: [
                "Closed deals with 5 SMB clients",
                "Managed CRM entries",
                "Prepared weekly reports"
            ]
        }
    },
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
        async rewrite() {
            try {
                const res = await rewriteBullets("Business Development Executive", this.bullets)
                console.log("AI output:", res.text)
                // agar response text ko split karke array banana ho to:
                // this.bullets = res.text.split("\n")
            } catch (err) {
                console.error("AI error:", err)
            }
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