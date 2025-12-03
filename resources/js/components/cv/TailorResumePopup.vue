<template>
    <div class="popup-overlay ai-cover-letter modal-backdrop">
        <div class="popup modal-box">
            <div class="popup-info">
                <h2 class="popup-title">Tailor Resume for a Job</h2>
                <p class="popup-desc">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
                    Ipsum has been the industry's standard dummy text ever since the 1500s,</p>
            </div>
            <div class="cover-letter-inner">
                <div class="cover-letter-area">
                    <div class="cover-letter-header">
                        <h3 class="letter-title-h">job descriptions</h3>
                        <a href="#0" class="btn-link le-ti-bt" @click.prevent="clearJobDescription">clear</a>
                    </div>
                    <textarea v-model="jobDescription" placeholder="Paste Job Description here..." rows="6"
                        class="jd-input form-control"></textarea>
                </div>
                <div class="footer-btn-wrap">
                    <div class="footer-btn-item">
                        <button @click="generateTailoredResume" :disabled="loading" class="btn btn-primary">
                            {{ loading ? "Tailoring..." : "Generate Tailored Resume" }}
                        </button>
                    </div>
                    <div class="footer-btn-item">
                        <button class="btn btn-outline-primary" @click="$emit('close')">Close</button>
                    </div>
                </div>

                <div v-if="tailoredResume" class="resume-preview">
                    <h3>Tailored Resume</h3>
                    <pre>{{ tailoredResume }}</pre>
                </div>
            </div>


        </div>
    </div>
</template>

<script>
import { tailorResume } from "@/services/ai.js";

export default {
    props: ["blocks"],
    data() {
        return {
            jobDescription: "",
            tailoredResume: null,
            loading: false,
        };
    },
    methods: {
        async generateTailoredResume() {
            if (!this.jobDescription.trim()) {
                alert("Please paste a Job Description first!");
                return;
            }
            this.loading = true;
            try {
                const res = await tailorResume(this.blocks, this.jobDescription);
                this.tailoredResume = res.tailored_resume;
            } catch (e) {
                console.error("Error tailoring resume:", e);
                alert("Failed to generate tailored resume.");
            } finally {
                this.loading = false;
            }
        },
        clearJobDescription() {
            this.jobDescription = '';
        }
    },
};
</script>

<style>
.popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.6);
    display: flex;
    justify-content: center;
    align-items: center;
}

.popup {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    width: 600px;
    max-height: 90vh;
    overflow-y: auto;
}

.jd-input {
    width: 100%;
    margin: 10px 0;
    padding: 10px;
}

.resume-preview {
    margin-top: 20px;
    background: #f8f8f8;
    padding: 10px;
    border-radius: 5px;
}

.close-btn {
    margin-top: 10px;
}

.modal-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
}

.modal-box {
    background: #fff;
    padding: 20px 25px 35px;
    border-radius: 8px;
    width: 700px !important;
}

.modal-backdrop.ai-cover-letter .modal-box .popup-info .popup-title {
    font-size: 28px;
    margin-bottom: 0;
}

.modal-backdrop.ai-cover-letter .modal-box .popup-info p.popup-desc {
    font-size: 15px;
    max-width: 500px;
}

.modal-backdrop.ai-cover-letter .modal-box .popup-info p.popup-desc {
    font-size: 15px;
    max-width: 570px;
    margin: 0 auto 29px;
}

.modal-backdrop.ai-cover-letter .modal-box .popup-info {
    text-align: center;
}

.cover-letter-inner .cover-letter-area .text-area.form-control {
    min-height: 190px !important;
    border-color: #000;
}

.footer-btn-wrap .btn {
    padding: 11px 14px !important;
    font-size: 16px !important;
    width: 241px !important;
}

.footer-btn-wrap {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    margin-top: 25px;
}


.footer-btn-wrap .footer-btn-item {
    padding: 0 6px;
}

.cover-letter-header {
    display: flex;
    justify-content: space-between;
    align-items: end;
}

.cover-letter-header h3.letter-title-h {
    font-size: 14px;
    line-height: 16px;
    margin-bottom: 3px;
    font-weight: 500;
    color: #777575;
    text-transform: capitalize;
}

.cover-letter-header .btn-link {
    text-decoration: none;
    line-height: 18px;
    color: #000;
    font-size: 15px;
    margin-right: 4px;
}
</style>