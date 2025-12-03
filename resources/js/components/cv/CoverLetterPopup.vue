  <template>
    <div v-if="visible" class="modal-backdrop ai-cover-letter">
      <div class="modal-box">
        <div class="popup-info">
          <h2 class="popup-title">Generate AI Cover Letter</h2>
          <p class="popup-desc">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
            Ipsum has been the industry's standard dummy text ever since the 1500s,</p>
        </div>
        <div class="cover-letter-inner">
          <!-- NEW MODE (Job Description based generation) -->
          <div v-if="!initialLetter" class="cover-letter-area">
            <div class="cover-letter-header">
              <h3 class="letter-title-h">Job Description</h3>
              <a href="#0" class="btn-link le-ti-bt" @click.prevent="clearJobDescription">clear</a>
            </div>
            <textarea v-model="jobDescription" placeholder="Paste the job description here..."
              class="text-area form-control" :disabled="loading"></textarea>
          </div>

          <!-- EDIT MODE -->
          <div v-else class="cover-letter-area">
            <div class="cover-letter-header">
              <h3 class="letter-title-h">Edit Cover Letter</h3>
            </div>
            <textarea v-model="result" placeholder="Edit your cover letter here..."
              class="text-area form-control"></textarea>
          </div>

          <div v-if="loading" class="progress-container">
            <div class="progress-bar" :style="{ width: progress + '%' }">
              {{ progress }}%
            </div>
          </div>
          <div class="footer-btn-wrap">
            <div class="footer-btn-item">
              <button @click="generate" class="btn btn-primary" :disabled="loading">
                {{ loading ? "Generating..." : "Generate Cover Letter" }}
              </button>
            </div>
            <div class="footer-btn-item">
              <button @click="$emit('close')" class="btn btn-outline-primary" :disabled="loading">Close</button>
            </div>
          </div>
        </div>

        
      </div>
    </div>
    <div v-if="result" class="result">
          <!-- <h3>Your Cover Letter</h3>
          <pre>{{ result }}</pre>
          <CoverLetter v-if="result" :letter="result" :user="personal_details" />
          <div style="margin-top: 15px; text-align: center;">
            <button @click="saveToDashboard" class="btn btn-success">Save to Dashboard</button>
            <button @click="navigator.clipboard.writeText(result)" class="btn btn-outline-dark">Copy</button>
          </div> -->
          <CoverLetterModal :letter="result" :show="showModal" @close="showModal = false" @save="handleSave" />
        </div>
  </template>

<script>
import { generateCoverLetter } from '../../services/ai.js';
import CoverLetter from "./CoverLetter.vue";
import CoverLetterModal from "./CoverLetterModal.vue";
import Swal from "sweetalert2";


export default {
   components: { CoverLetterModal },
  props: ["visible", "skills", "experience", "personal_details", "initialLetter"],
  emits: ["close", "saved"],
  data() {
    return {
      jobDescription: "",
      result: this.initialLetter || "",
      showModal: false,
      loading: false,
      progress: 0,
      progressTimer: null,
    };
  },
  watch: {
  initialLetter: {
    immediate: true,
    handler(val) {
      if (val && !this.result) {   // ✅ सिर्फ जब result खाली हो तब overwrite करो
        this.jobDescription = val.jd || "";
        this.result = val.cover_letter || "";
      }
    },
  },
},
  methods: {
    async handleSave(updatedLetter) {
    try {
      // 👈 modal se aaya updatedLetter use karo, not this.result
      const payload = {
        cv_id: this.selectedCvId,
        cover_letter: updatedLetter,
      };

      await axios.post("/api/save-cover-letter", payload);

      // local state update
      this.result = updatedLetter;

      // modal band karo
      this.showModal = false;

      // reload karwana chaho to
      this.$nextTick(() => {
        window.location.reload();
      });
    } catch (err) {
      console.error("Error saving updated letter:", err);
    }
  },
  clearJobDescription() {
      this.jobDescription = "";
    },
    async generate() {
  if (!this.jobDescription.trim()) {
    Swal.fire({
      title: "Job Description Missing",
      text: "⚠️ Please paste a job description before generating.",
      icon: "warning",
    });
    return;
  }
  try {
    this.loading = true;
    this.result = "";
    this.progress = 0;
    this.startProgress();

    const response = await generateCoverLetter(
      this.skills,
      this.experience,
      this.personal_details,
      this.jobDescription
    );

    this.result = response;

   
    this.showModal = true;
    this.$emit("close");

  } catch (err) {
    console.error("Error generating cover letter:", err);
    Swal.fire("Error", "Failed to generate cover letter. Try again.", "error");
  } finally {
    this.stopProgress();
    this.loading = false;
  }
},

//     async saveToDashboard() {
//       try {
//     const payload = {
//       cv_id: this.cvId || null,
//       jd: this.jobDescription || "N/A",
//       cover_letter: this.result,
//     };

//     if (this.initialLetter?.id) {
//       // Edit mode → update
//       await axios.put(`/api/cover-letters/${this.initialLetter.id}`, payload);
//     } else {
//       // New → create
//       await axios.post("/api/cover-letters", payload);
//     }

//     this.$emit("saved");
//     this.$emit("close");
//   } catch (err) {
//     console.error("Save error:", err);
//   }
// },
openCoverLetterModal() {
    this.showModal = true;
    this.$emit("close"); // close parent popup
  },
async saveToDashboard() {
  try {
    const payload = {
      cv_id: this.cvId || null,
      jd: this.jobDescription || "N/A",
      cover_letter: this.result.trim(), // ✅ latest text
    };

    if (this.initialLetter?.id) {
      // Edit mode → update
      await axios.put(`/api/cover-letters/${this.initialLetter.id}`, payload);
    } else {
      // New → create
      await axios.post("/api/cover-letters", payload);
    }

    localStorage.setItem("openCoverLettersTab", "true");
    window.location.reload();
  } catch (err) {
    console.error("Save error:", err);
  }
},

    startProgress() {
      this.progressTimer = setInterval(() => {
        if (this.progress < 95) {
          this.progress += 2; // increase slowly
        }
      }, 300);
    },
    stopProgress() {
      clearInterval(this.progressTimer);
      this.progress = 100;
    },
  }
};
</script>

<style>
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
  padding: 20px;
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
  padding: 9px 14px !important;
  font-size: 16px !important;
  width: 221px !important;
}

.footer-btn-wrap {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  margin-top: 26px;
}


.footer-btn-wrap .footer-btn-item {
  padding: 0 6px;
}

.cover-letter-header {
  display: flex;
  justify-content: space-between;
  align-items: end;
  margin-bottom: 13px;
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

.loader-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(255, 255, 255, 0.7);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 100;
}

.spinner {
  width: 30px;
  height: 30px;
  border: 4px solid #ccc;
  border-top-color: #007bff;
  border-radius: 50%;
  animation: spin 0.6s linear infinite;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

.progress-container {
  margin: 12px 0;
  background: #eaeaea;
  border-radius: 5px;
  overflow: hidden;
  height: 22px;
}

.progress-bar {
  height: 100%;
  background: #007bff;
  color: #fff;
  font-size: 12px;
  text-align: center;
  line-height: 22px;
  transition: width 0.3s ease;
}
</style>