<template>
  <div class="cover-letter-wrap">
    <div class="cover-letter-header">
      <div class="heading-letter">
        <h3 class="letter-title">{{ user.name }}</h3>
        <p class="letter-desc">{{ user.title }}</p>
        <ul class="shocial-link">
          <li class="shocial-item">
            <a href="#0" style="background-image: url(/imgs/phone.png);">
              {{ user.phone }}
            </a>
          </li>
          <li class="shocial-item">
            <a href="#0" style="background-image: url(/imgs/mail.png);">
              {{ user.email }}
            </a>
          </li>
          <li class="shocial-item">
            <a href="#0" style="background-image: url(/imgs/link.png);">
              {{ user.linkedin }}
            </a>
          </li>
          <li class="shocial-item">
            <a href="#0" style="background-image: url(/imgs/location.png);">
              {{ user.location }}
            </a>
          </li>
        </ul>
      </div>

      <div class="letar-wrap-top">
        <!-- <div class="top-let-title">
          <h4 class="let-tit">Cover Letter</h4>
        </div> -->

        <div class="let-tbody">
          <!-- Top section -->
          <div class="body-top">
            <span class="body-top-title">{{ letterData.hiringManager }}</span>
            <span class="body-top-title">{{ letterData.companyName }}</span>
            <span class="body-top-title">{{ letterData.companyAddress }}</span>
            <span class="body-top-title">{{ letterData.cityStateZip }}</span>
          </div>

          <!-- Middle section (AI-generated text / dynamic content) -->
          <div class="body-mid" v-html="letter"></div>

          <!-- Bottom -->
          <div class="body-bottom">
            <span>Sincerely,</span>
            <span>{{ user.name }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "CoverLetter",
  props: {
    user: {
      type: Object,
      required: true,
      default: () => ({
        name: "[Your Name]",
        title: "[Your Title]",
        phone: "Phone",
        email: "Email",
        linkedin: "linkedin/portfolio",
        location: "Location",
      }),
    },
    letterData: {
      type: Object,
      required: false,
      default: () => ({
        hiringManager: "[Hiring Manager’s Name]",
        companyName: "[Company Name]",
        companyAddress: "[Company Address]",
        cityStateZip: "[City, State, ZIP]",
      }),
    },
    letter: {
      type: String,
      default: `
        <p>Dear [Hiring Manager’s Name],</p>
        <p>I am writing to express my interest in the position ...</p>
      `,
    },
  },
};
</script>

<style scoped>
body {
  font-family: arial;
}
.cover-letter-wrap {
  padding: 20px;
}
.shocial-link {
  display: flex;
  padding-left: 0;
}
.shocial-link a {
  background-repeat: no-repeat;
  background-position: left center;
  padding-left: 18px;
  background-size: 12px;
  font-size: 15px;
  text-decoration: none;
  color: #a4a4a4;
}
.shocial-link .shocial-item {
  margin-right: 15px;
  list-style: none;
}
.cover-letter-wrap .heading-letter .letter-title {
  font-size: 50px;
  margin-top: 0;
  margin-bottom: 11px;
}
.cover-letter-wrap .heading-letter p.letter-desc {
  font-size: 26px;
  margin-top: 0;
  color: #9acdff;
  margin-bottom: 6px;
}
.cover-letter-wrap .letar-wrap-top .top-let-title {
  border-bottom: solid 1px #000000;
  padding-bottom: 10px;
  margin-bottom: 22px;
  margin-top: 60px;
}
.cover-letter-wrap .letar-wrap-top .top-let-title .let-tit {
  margin-bottom: 2px;
  font-size: 22px;
}
.cover-letter-wrap .letar-wrap-top .let-tbody .body-top .body-top-title {
  display: block;
  margin-bottom: 5px;
  font-size: 15px;
  color: #818181;
}
.cover-letter-header .letar-wrap-top .body-top {
  margin-bottom: 35px;
}
.cover-letter-header .letar-wrap-top .body-mid p {
  color: #818181;
  font-size: 15px;
  margin-bottom: 18px;
  margin-top: 0;
  line-height: 22px;
}
.cover-letter-header .letar-wrap-top .body-mid ul {
  padding: 0;
  margin-left: 16px;
  color: #818181;
  margin-bottom: 23px;
  font-size: 15px;
  margin-top: 24px;
}
.cover-letter-header .letar-wrap-top .body-mid ul li {
  margin-bottom: 7px;
}
.cover-letter-header .letar-wrap-top .body-bottom span {
  display: block;
  margin-bottom: 5px;
  font-size: 15px;
  color: #818181;
}
.cover-letter-header {
    display: block !important;
}
.cover-letter-wrap .body-mid {
  margin-bottom: 37px;
  line-height: 25px;
  text-align: justify;

}
</style>