<template>
    <div class="choose-option new-choose-option-designe">
        <!-- Main Header -->
        <section class="main-banner inner-pag-banner"
            :style="{ backgroundImage: `url(${assetUrl('imgs/header-bg.svg')})` }">
            <header class="header main-header">
                <nav class="navbar navbar-expand-lg navbar-light bg-transparent nav-down">
                    <div class="container-xxl">
                        <div class="mob_logo">
                            <a class="navbar-brand me-0 logo-img" href="/">
                                <img :src="assetUrl('imgs/logo.svg')" alt="" class="img-fluid" />
                            </a>
                            <button class="btn-con btn">
                                <img :src="assetUrl('imgs/uk.svg')" alt="" />UK
                                <svg width="16" height="10" viewBox="0 0 16 10" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M0.046875 1.77545L1.07849 0.686523L7.68768 6.94786L14.2969 0.686523L15.3285 1.77545L7.68768 9.01411L0.046875 1.77545Z"
                                        fill="#ADB1D7" />
                                </svg>
                            </button>
                        </div>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav ms-auto">
                                <li class="nav-item">
                                    <a class="nav-link active" aria-current="page" href="#">For Universities</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#">For Employers</a>
                                </li>
                                <li class="nav-item dropdown border-left">
                                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button">
                                        Resources
                                        <svg width="16" height="9" viewBox="0 0 16 9" fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M0.230469 1.29401L1.26209 0.205078L7.87128 6.46642L14.4805 0.205078L15.5121 1.29401L7.87128 8.53267L0.230469 1.29401Z"
                                                fill="#ADB1D7" />
                                        </svg>
                                    </a>
                                    <div class="dropdown-menu mega-dropdown" aria-labelledby="navbarDropdown">
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="link_list">
                                                    <a href="">
                                                        <div class="media">
                                                            <div class="media-icon">
                                                                <img :src="`/imgs/Immigration4.svg`" alt="" />
                                                            </div>
                                                            <div class="media-body">
                                                                <p>Immigration Guides</p>
                                                                <span>For students in UK</span>
                                                            </div>
                                                        </div>
                                                    </a>
                                                    <a href="">
                                                        <div class="media">
                                                            <div class="media-icon">
                                                                <img :src="`/imgs/Immigration2.svg`" alt="" />
                                                            </div>
                                                            <div class="media-body">
                                                                <p>Career Guides</p>
                                                                <span>For home countries job market</span>
                                                            </div>
                                                        </div>
                                                    </a>
                                                    <a href="">
                                                        <div class="media">
                                                            <div class="media-icon">
                                                                <img :src="`/imgs/Immigration3.svg`" alt="" />
                                                            </div>
                                                            <div class="media-body">
                                                                <p>CV Builder</p>
                                                                <span>Download your profile details as CV</span>
                                                            </div>
                                                        </div>
                                                    </a>
                                                    <a href="">
                                                        <div class="media">
                                                            <div class="media-icon">
                                                                <img :src="`/imgs/Immigration4.svg`" alt="" />
                                                            </div>
                                                            <div class="media-body">
                                                                <p>Workshops &amp; webinars</p>
                                                                <span>for par</span>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="link_list big">
                                                    <a href="blog.html">
                                                        <div class="media">
                                                            <div class="media-icon">
                                                                <img :src="`/imgs/default2.svg`" alt="" />
                                                            </div>
                                                            <div class="media-body">
                                                                <p>Blogs</p>
                                                                <span>For students in UK</span>
                                                            </div>
                                                        </div>
                                                    </a>
                                                    <a href="">
                                                        <div class="media">
                                                            <div class="media-icon">
                                                                <img :src="`/imgs/default2.svg`" alt="" />
                                                            </div>
                                                            <div class="media-body">
                                                                <p>FAQ’s &amp; support center</p>
                                                                <span>For students in UK</span>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="mob_menu">
                            <a class="nav-link btn btn-find-job ms-3 d-sm-block d-none" href="/login">Find Jobs</a>
                            <a class="nav-link btn ms-3" href="/login">Login/Signup</a>
                            <div class="toggle-bar ms-3">
                                <button class="btn toggler-menu">
                                    <svg width="26" height="21" viewBox="0 0 26 21" fill="none">
                                        <path d="M0.123047 0H25.123V2.38616H0.123047V0Z" fill="#ADB1D7"></path>
                                        <path d="M0.123047 8.83283H25.123V11.219H0.123047V8.83283Z" fill="#ADB1D7">
                                        </path>
                                        <path d="M0.123047 17.6659H25.123V20.0521H0.123047V17.6659Z" fill="#ADB1D7">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </nav>
                <div class="fix-menuhedside">
                    <div class="top-bar">
                        <div class="left">
                            <div class="menu-top d-flex align-items-center header-user-bar">
                                <div class="user-img">
                                    <img :src="`/imgs/user-img.png`" alt="" class="img-fluid" />
                                </div>
                                <div class="user-wrap">
                                    <span class="user-name">Vishal Soni</span>
                                    <div class="d-flex align-items-center">
                                        <a href="#0">
                                            <img :src="`/imgs/edit-icon.svg`" alt="" class="me-2" />
                                        </a>
                                        <span class="edit-text">Edit Profile</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="right">
                            <a href="#0" class="close-menu-b"><img :src="`/imgs/close.svg`" alt="" class="img-fluid"
                                    width="25" /></a>
                        </div>
                    </div>
                    <div class="header-mob-ditail">
                        <div class="header-center">
                            <ul class="center-ditail">
                                <li class="ditail-mune"><a href="#0" class="menu-link">Career Ignition Hub</a></li>
                                <li class="ditail-mune"><a href="immigration-guide-australia.html"
                                        class="menu-link">Immigration
                                        Guides</a></li>
                                <li class="ditail-mune"><a href="job.html" class="menu-link">Browse Jobs</a></li>
                                <li class="ditail-mune"><a href="My-CVs.html" class="menu-link">My CVs</a></li>
                                <li class="ditail-mune"><a href="campus-ambassador.html" class="menu-link">Campus
                                        Ambassador Program</a>
                                </li>
                                <li class="ditail-mune"><a href="faq.html" class="menu-link">FAQ & Support Center</a>
                                </li>
                                <li class="ditail-mune"><a href="contact.html" class="menu-link">Get In Touch</a></li>
                            </ul>
                        </div>
                        <div class="header-bottom">
                            <div class="notific-header">
                                <a href="#0" class="notific-ope">
                                    <span>Notification</span>
                                    <span class="noti-num">50</span>
                                </a>
                            </div>
                            <div class="menu-notifi-wrap">
                                <ul class="menu-notifi">
                                    <li class="list-item"><a href="about.hmtl" class="notifi-link">About Us <img
                                                :src="`/assets/images/menu-arrow.svg`" class="menu-right" alt="" /></a>
                                    </li>
                                    <li class="list-item"><a href="privacy-policy.html" class="notifi-link">Privacy
                                            Policy <img :src="`/assets/images/menu-arrow.svg`" class="menu-right"
                                                alt="" /></a></li>
                                    <li class="list-item"><a href="#0" class="notifi-link">Logout</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="black-shedow"></div>
            </header>
            <div class="main-banner-inner">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-7">
                            <div class="banner-info wow fadeInDown mb-0" data-wow-duration="1s">
                                <h1 class="title">My CVs</h1>
                                <p class="desc mid_gray">This is your journey with the Student Circus</p>
                            </div>
                        </div>
                        <!-- <div class="col-lg-5"> ... -->
                    </div>
                </div>
            </div>
        </section>

        <!-- BUILD YOUR SECTION -->
        <section class="build-your cv-wrap-build build-last-edit">
            <div class="build-inner">
                <div class="cv-uolod-heading">
                    <h2 class="cv-uolod-title">
                        Welcome Back {{ userName }}, You have {{ cvs.length + coverLetters.length }} documents
                    </h2>
                </div>
                <!-- Tabs -->
                <div class="build-cv-tabs-wrap">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home"
                                type="button" role="tab" aria-controls="home" aria-selected="true">All
                                documents</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile"
                                type="button" role="tab" aria-controls="profile" aria-selected="false">
                                Resumes <span>({{ cvs.length }})</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact"
                                type="button" role="tab" aria-controls="contact" aria-selected="false">Cover letters
                                <span>({{ coverLetters.length }})</span>
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content build-cv-tabs-deta-wrap" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <div class="cv-uolod-section">
                                <div class="row">
                                    <div class="col-md-6 col-6">
                                        <div class="cv-uolod-item">
                                            <div class="row align-items-center">
                                                <div class="col-md-5" @click="goToSelectCountry">
                                                    <div class="cv-uolod-img">
                                                        <img :src="`/imgs/chuse-img.png`" alt="" class="img-fluid" />
                                                        <!-- <input type="file" class="file-over"> -->
                                                    </div>
                                                </div>
                                                <div class="col-md-7">
                                                    <div class="cv-uolod-info">
                                                        <h5 class="cv-uolod-title">Start from Scratch</h5>
                                                        <p class="cv-uolod-desc"><strong> TIP:</strong> Did you know
                                                            that if you tailor your resume
                                                            to the job description, you double your chances to get an
                                                            interview?</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-6 col-6">
                                        <div class="cv-uolod-item">
                                            <div class="row align-items-center">
                                                <div class="col-md-5" @click="handleGenerateCoverLetter()">
                                                    <div class="cv-uolod-img">
                                                        <img :src="`/imgs/chuse-img.png`" alt="" class="img-fluid" />
                                                    </div>
                                                </div>
                                                <div class="col-md-7">
                                                    <div class="cv-uolod-info">
                                                        <h5 class="cv-uolod-title">New Cover letters</h5>
                                                        <p class="cv-uolod-desc"><strong> TIP:</strong> 83% of hiring
                                                            managers say cover letters
                                                            have played a role in their final decision-making.</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div> -->
                                </div>
                            </div>
                            <div class="your-cvs-secton-edit">
                                <div class="cv-card-title">
                                    <h4 class="card-title">Your CVs</h4>
                                </div>
                                <div class="your-cvs-card-wrap">
                                    <div class="row">
                                        <div class="col-md-6 col-6 your-cvs-col" v-for="(cv, index) in cvs"
                                            :key="cv.id">
                                            <div class="your-cvs-card-wrap-normal">
                                                <div class="your-cvs-card">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="your-cvs-card-img">
                                                                <!-- <img :src="`/imgs/your-cvs-card.png`" alt="" class="img-fluid"/> -->
                                                                <!-- <div :id="`cv-${cv.id}`" v-html="renderCvHtml(cv.template.template_html, cv.blocks)" class="cv-wrap-new"></div> -->
                                                                <div class="cv-wrap-new">
                                                                    <component v-for="block in cv.blocks"
                                                                        :key="block.id"
                                                                        :is="blockComponents[block.block_type]"
                                                                        :block="block"
                                                                        :blockData="block.block_data"
                                                                        :preview="true" />
                                                                </div>
                                                                <!-- Hidden PDF Preview -->
                                                                <div v-if="pdfRenderCv"
                                                                    :id="`cv-preview-${pdfRenderCv.id}`"
                                                                    class="cv-preview-block a4-size"
                                                                    style="position:absolute; left:-9999px; top:0; width:794px; min-height:1123px; z-index:-1; opacity:0;">
                                                                    <component v-for="block in pdfRenderCv.blocks"
                                                                        :key="block.id"
                                                                        :is="blockComponents[block.block_type]"
                                                                        :blockData="parseBlockData(block.block_data)[0] || []"
                                                                        :preview="true" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="your-cvs-info">
                                                                <span class="cv-tage-card">Resumes#{{ index + 1
                                                                }}</span>
                                                                <h3 class="your-cvs-title">
                                                                    {{ (cv.cv_name || getCvName(cv)) + ".pdf" }}
                                                                    <span class="edit-icon"
                                                                        @click="editCvName(cv)">✎</span>
                                                                </h3>
                                                                <CvNameModal :visible="showCvNameEditModal"
                                                                    :value="selectedCv?.cv_name" :isEdit="true"
                                                                    @close="showCvNameEditModal = false"
                                                                    @save="updateCvName" />
                                                                <span class="your-cvs-edited">{{ timeAgo(cv.updated_at)
                                                                }}</span>
                                                            </div>
                                                            <ul class="your-cvs-list">
                                                                <li class="your-cvs-item">
                                                                    <button @click="editCv(cv.id, cv.template_id)">
                                                                        <img :src="`/imgs/editar-img.svg`" alt=""
                                                                            class="img-fluid" />
                                                                        <span>Edit</span>
                                                                    </button>
                                                                </li>
                                                                <!-- <li class="your-cvs-item">
                                                                        <a href="#0">
                                                                        <img :src="`/imgs/duplicate.svg`" alt="" class="img-fluid" />
                                                                        <span>Duplicate</span>
                                                                        </a>
                                                                    </li> -->
                                                                <!-- <li class="your-cvs-item">
                                                                    <a href="#0"
                                                                        @click.prevent="showTailorPopup = true">
                                                                        <img :src="`/imgs/tailor.svg`" alt=""
                                                                            class="img-fluid" />
                                                                        <span>Tailor for a job</span>
                                                                    </a>
                                                                </li> -->
                                                                <li class="your-cvs-item">
                                                                    <button @click="handleGenerateCoverLetter(cv.id)">
                                                                        <img :src="`/imgs/tailor.svg`" alt=""
                                                                            class="img-fluid" />
                                                                        <span>Generate Cover Letter</span>
                                                                    </button>
                                                                </li>
                                                                <!-- inside each CV card actions -->
                                                                <li class="your-cvs-item">
                                                                    <button @click="downloadCv(cv.id)">
                                                                        <img :src="`/imgs/download-icone.svg`" alt=""
                                                                            class="img-fluid" />
                                                                        <span>Download</span>
                                                                    </button>
                                                                </li>


                                                                <li class="your-cvs-item">
                                                                    <button @click="deleteCv(cv.id)">
                                                                        <img :src="`/imgs/delete.svg`" alt=""
                                                                            class="img-fluid" />
                                                                        <span>Delete</span>
                                                                    </button>
                                                                </li>
                                                            </ul>
                                                            <div class="your-cvs-date">
                                                                <span class="cvs-date">{{
                                                                    formatCreatedDate(cv.created_at)
                                                                }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="your-cvs-secton-edit">
                                <div class="cv-card-title">
                                    <h4 class="card-title">Your Cover Letters</h4>
                                </div>
                                <div class="cover-letter-list-wrap">
                                    <div class="row">
                                        <div v-if="coverLetters.length">
                                            <div class="row">
                                                <div v-for="(cl, index) in coverLetters" :key="cl.id"
                                                    class="col-md-6 col-6 your-cover-col">
                                                    <div class="your-cvs-card">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="your-cvs-card-img">
                                                                    <div class="cv-wrap-new">
                                                                        <CoverLetter :letter="cl.cover_letter"
                                                                            :user="personal_details" />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="your-cvs-info">
                                                                    <span class="cv-tage-card">Cover Letter #{{ index +
                                                                        1
                                                                        }}</span>
                                                                    <h3 class="your-cvs-title">
                                                                        {{ cl.cover_letter_name || "Untitled Cover Letter" }}
                                                                        <span class="edit-icon"
                                                                            @click="editCoverLetterName(cl)">✎</span>
                                                                    </h3>



                                                                    <span class="your-cvs-edited">{{
                                                                        timeAgo(cl.updated_at)
                                                                    }}</span>
                                                                </div>
                                                                <ul class="your-cvs-list">
                                                                    <!-- <li class="your-cvs-item">
                                                                        <button @click="editCoverLetter(cl)">
                                                                            <img :src="`/imgs/editar-img.svg`" alt=""
                                                                                class="img-fluid" />
                                                                            <span>Edit</span>
                                                                        </button>
                                                                    </li> -->
                                                                    <li class="your-cvs-item">
                                                                        <button @click="downloadCoverLetter(cl)">
                                                                            <img :src="`/imgs/download-icone.svg`"
                                                                                alt="" class="img-fluid" />
                                                                            <span>Download</span>
                                                                        </button>
                                                                    </li>
                                                                    <li class="your-cvs-item">
                                                                        <button @click="deleteCoverLetter(cl.id)">
                                                                            <img :src="`/imgs/delete.svg`" alt=""
                                                                                class="img-fluid" />
                                                                            <span>Delete</span>
                                                                        </button>
                                                                    </li>
                                                                </ul>
                                                                <div class="your-cvs-date">
                                                                    <span class="cvs-date">{{
                                                                        formatCreatedDate(cl.created_at)
                                                                    }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <p v-else>No cover letter saved yet.</p>

                                        <!-- Popup -->
                                        <!-- <CoverLetterPopup v-if="showPopup" :initialLetter="selectedLetter"
                                        @close="showPopup = false" @saved="fetchCoverLetters" /> -->
                                        <CoverLetterModal v-if="showModal" :letter="selectedLetter?.content"
                                            :show="showModal" @close="showModal = false" @save="saveEditedLetter" />

                                        <!-- <div class="col-md-6"> -->
                                        <!-- <div class="your-cvs-card-wrap-normal">
                                            <div class="your-cover-col">
                                                <div class="your-cvs-card">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="your-cvs-card-img"> -->
                                        <!-- <img :src="`/imgs/your-cvs-card.png`" alt="" class="img-fluid"/> -->
                                        <!-- <div :id="`cv-${cv.id}`" v-html="renderCvHtml(cv.template.template_html, cv.blocks)" class="cv-wrap-new"></div> -->
                                        <!-- <div class="cv-wrap-new">
                                                                    <CoverLetter v-if="savedLetter"
                                                                        :letter="savedLetter"
                                                                        :user="personal_details" />
                                                                    <p v-else>No cover letter saved yet.</p>
                                                                </div> -->
                                        <!-- Hidden PDF Preview -->
                                        <!-- <div v-if="pdfRenderCv"
                                                                    :id="`cv-preview-${pdfRenderCv.id}`"
                                                                    class="cv-preview-block a4-size"
                                                                    style="position:absolute; left:-9999px; top:0; width:794px; min-height:1123px; z-index:-1; opacity:0;">
                                                                    <CoverLetter v-if="savedLetter"
                                                                        :letter="savedLetter"
                                                                        :user="personal_details" />
                                                                    <p v-else>No cover letter saved yet.</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="your-cvs-info">
                                                                <span class="cv-tage-card">Cover Letter #{{ index +
                                                                    1
                                                                }}</span>
                                                                <h3 class="your-cvs-title">New Cover Letter</h3> -->
                                        <!-- <span class="your-cvs-edited">{{ timeAgo(cv.updated_at) }}</span> -->
                                        <!-- </div>
                                                            <ul class="your-cvs-list">
                                                                <li class="your-cvs-item">
                                                                    <button @click="editCoverLetter(cl)">
                                                                        <img :src="`/imgs/editar-img.svg`" alt=""
                                                                            class="img-fluid" />
                                                                        <span>Edit</span>
                                                                    </button>
                                                                </li> -->
                                        <!-- <li class="your-cvs-item">
                                                                        <a href="#0">
                                                                            <img :src="`/imgs/duplicate.svg`" alt="" class="img-fluid" />
                                                                            <span>Duplicate</span>
                                                                        </a>
                                                                        </li> -->
                                        <!-- <li class="your-cvs-item">
                                                                        <a href="#0" @click.prevent="showTailorPopup = true">
                                                                            <img :src="`/imgs/tailor.svg`" alt="" class="img-fluid" />
                                                                            <span>Tailor for a job</span>
                                                                        </a>
                                                                        </li>
                                                                        <li class="your-cvs-item">
                                                                        <button @click="handleGenerateCoverLetter(cv.id)">
                                                                            <img :src="`/imgs/tailor.svg`" alt="" class="img-fluid" />
                                                                            <span>Generate Cover Letter</span>
                                                                        </button>
                                                                        </li> -->
                                        <!-- inside each CV card actions -->
                                        <!-- <li class="your-cvs-item">
                                                                    <button @click="downloadCv(cv.id)">
                                                                        <img :src="`/imgs/download-icone.svg`" alt=""
                                                                            class="img-fluid" />
                                                                        <span>Download</span>
                                                                    </button>
                                                                </li>


                                                                <li class="your-cvs-item">
                                                                    <button @click="deleteCv(cv.id)">
                                                                        <img :src="`/imgs/delete.svg`" alt=""
                                                                            class="img-fluid" />
                                                                        <span>Delete</span>
                                                                    </button>
                                                                </li>
                                                            </ul>
                                                            <div class="your-cvs-date"> -->
                                        <!-- <span class="cvs-date">{{ formatCreatedDate(cv.created_at) }}</span> -->
                                        <!-- </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div> -->
                                    </div>
                                </div>
                                <CvNameModal :visible="showCoverLetterNameModal"
                                    :value="selectedCoverLetter?.cover_letter_name" :isEdit="true"
                                    @close="showCoverLetterNameModal = false" @save="updateCoverLetterName" />
                            </div>
                            <div class="cv-card-wrap">
                                <div class="cv-card-title">
                                    <h4 class="card-title">Role wise CV template <a href="#0"><img
                                                :src="`/imgs/i-btn.svg`" alt="" class="img-fluid" width="17" /></a></h4>
                                </div>
                                <div class="cv-card-wrap-section">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="cv-card-item-wrap">
                                                <div class="cv-card-item">
                                                    <div class="cv-item-img">
                                                        <img :src="`/imgs/cv-item-img.png`" alt=""
                                                            class="img-fluid cv-img-wrap" />
                                                        <div class="cv-btn-wrap">
                                                            <a href="#0"
                                                                class="btn btn-primary d-flex btn-lg align-items-center australia-btn justify-content-center">
                                                                Use This Template
                                                                <svg width="15" height="16" viewBox="0 0 15 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                                        d="M12.506 9.15493L1.17969 9.15493L1.17969 7.93459L12.506 7.9346L12.506 9.15493Z"
                                                                        fill="white" />
                                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                                        d="M11.9102 8.54468L8.38066 5.01527L9.24356 4.15235L13.636 8.54467L9.24356 12.9371L8.38065 12.0742L11.9102 8.54468Z"
                                                                        fill="white" />
                                                                </svg>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="cv-card-name">
                                                        Technical Skills
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="cv-card-item-wrap">
                                                <div class="cv-card-item">
                                                    <div class="cv-item-img">
                                                        <img :src="`/imgs/cv-item-img.png`" alt=""
                                                            class="img-fluid cv-img-wrap" />
                                                        <div class="cv-btn-wrap">
                                                            <a href="#0"
                                                                class="btn btn-primary d-flex btn-lg align-items-center australia-btn justify-content-center">
                                                                Use This Template
                                                                <svg width="15" height="16" viewBox="0 0 15 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                                        d="M12.506 9.15493L1.17969 9.15493L1.17969 7.93459L12.506 7.9346L12.506 9.15493Z"
                                                                        fill="white" />
                                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                                        d="M11.9102 8.54468L8.38066 5.01527L9.24356 4.15235L13.636 8.54467L9.24356 12.9371L8.38065 12.0742L11.9102 8.54468Z"
                                                                        fill="white" />
                                                                </svg>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="cv-card-name">
                                                        Project Manager
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="cv-card-item-wrap">
                                                <div class="cv-card-item">
                                                    <div class="cv-item-img">
                                                        <img :src="`/imgs/cv-item-img.png`" alt=""
                                                            class="img-fluid cv-img-wrap" />
                                                        <div class="cv-btn-wrap">
                                                            <a href="#0"
                                                                class="btn btn-primary d-flex btn-lg align-items-center australia-btn justify-content-center">
                                                                Use This Template
                                                                <svg width="15" height="16" viewBox="0 0 15 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                                        d="M12.506 9.15493L1.17969 9.15493L1.17969 7.93459L12.506 7.9346L12.506 9.15493Z"
                                                                        fill="white" />
                                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                                        d="M11.9102 8.54468L8.38066 5.01527L9.24356 4.15235L13.636 8.54467L9.24356 12.9371L8.38065 12.0742L11.9102 8.54468Z"
                                                                        fill="white" />
                                                                </svg>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="cv-card-name">
                                                        Software Developer
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="cv-card-item-wrap">
                                                <div class="cv-card-item">
                                                    <div class="cv-item-img">
                                                        <img :src="`/imgs/cv-item-img.png`" alt=""
                                                            class="img-fluid cv-img-wrap" />
                                                        <div class="cv-btn-wrap">
                                                            <a href="#0"
                                                                class="btn btn-primary d-flex btn-lg align-items-center australia-btn justify-content-center">
                                                                Use This Template
                                                                <svg width="15" height="16" viewBox="0 0 15 16"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                                        d="M12.506 9.15493L1.17969 9.15493L1.17969 7.93459L12.506 7.9346L12.506 9.15493Z"
                                                                        fill="white" />
                                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                                        d="M11.9102 8.54468L8.38066 5.01527L9.24356 4.15235L13.636 8.54467L9.24356 12.9371L8.38065 12.0742L11.9102 8.54468Z"
                                                                        fill="white" />
                                                                </svg>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="cv-card-name">
                                                        Marketing Specialist
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="build-footer">
                                <div class="right">
                                    <a href="#0"
                                        class="btn btn-primary d-flex btn-lg align-items-center australia-btn justify-content-center">
                                        Show more
                                        <svg fill="none" width="20" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M15.0378 6.34317L13.6269 7.76069L16.8972 11.0157L3.29211 11.0293L3.29413 13.0293L16.8619 13.0157L13.6467 16.2459L15.0643 17.6568L20.7079 11.9868L15.0378 6.34317Z"
                                                fill="#fff"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                            <div class="cv-uolod-section">
                                <div class="row">
                                    <div class="col-md-6 col-6">
                                        <div class="cv-uolod-item">
                                            <div class="row align-items-center">
                                                <div class="col-md-5" @click="goToSelectCountry">
                                                    <div class="cv-uolod-img">
                                                        <img :src="`/imgs/chuse-img.png`" alt="" class="img-fluid" />
                                                        <!-- <input type="file" class="file-over"> -->
                                                    </div>
                                                </div>
                                                <div class="col-md-7">
                                                    <div class="cv-uolod-info">
                                                        <h5 class="cv-uolod-title">Start from Scratch</h5>
                                                        <p class="cv-uolod-desc"><strong> TIP:</strong> Did you know
                                                            that if you tailor your resume
                                                            to the job description, you double your chances to get
                                                            an
                                                            interview?</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="your-cvs-secton-edit">
                                <div class="your-cvs-card-wrap">
                                    <div class="row">
                                        <div class="col-md-6 col-6 your-cvs-col" v-for="(cv, index) in cvs"
                                            :key="cv.id">
                                            <div class="your-cvs-card-wrap-normal">
                                                <div class="your-cvs-card">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="your-cvs-card-img">
                                                                <!-- <img :src="`/imgs/your-cvs-card.png`" alt="" class="img-fluid"/> -->
                                                                <!-- <div :id="`cv-${cv.id}`" v-html="renderCvHtml(cv.template.template_html, cv.blocks)" class="cv-wrap-new"></div> -->
                                                                <div class="cv-wrap-new">
                                                                    <component v-for="block in cv.blocks"
                                                                        :key="block.id"
                                                                        :is="blockComponents[block.block_type]"
                                                                        :block="block"
                                                                        :preview="true" />
                                                                </div>
                                                                <!-- Hidden PDF Preview -->
                                                                <div v-if="pdfRenderCv"
                                                                    :id="`cv-preview-${pdfRenderCv.id}`"
                                                                    class="cv-preview-block a4-size"
                                                                    style="position:absolute; left:-9999px; top:0; width:794px; min-height:1123px; z-index:-1; opacity:0;">
                                                                    <component v-for="block in pdfRenderCv.blocks"
                                                                        :key="block.id"
                                                                        :is="blockComponents[block.block_type]"
                                                                        :blockData="parseBlockData(block.block_data)[0] || []"
                                                                        :preview="true" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="your-cvs-info">
                                                                <span class="cv-tage-card">Resumes#{{ index + 1
                                                                }}</span>
                                                                <h3 class="your-cvs-title">New resumes</h3>
                                                                <span class="your-cvs-edited">{{
                                                                    timeAgo(cv.updated_at)
                                                                }}</span>
                                                            </div>
                                                            <ul class="your-cvs-list">
                                                                <li class="your-cvs-item">
                                                                    <button @click="editCv(cv.id, cv.template_id)">
                                                                        <img :src="`/imgs/editar-img.svg`" alt=""
                                                                            class="img-fluid" />
                                                                        <span>Edit</span>
                                                                    </button>
                                                                </li>
                                                                <!-- <li class="your-cvs-item">
                                    <a href="#0">
                                    <img :src="`/imgs/duplicate.svg`" alt="" class="img-fluid" />
                                    <span>Duplicate</span>
                                    </a>
                                </li> -->
                                                                <!-- <li class="your-cvs-item">
                                                                    <a href="#0"
                                                                        @click.prevent="showTailorPopup = true">
                                                                        <img :src="`/imgs/tailor.svg`" alt=""
                                                                            class="img-fluid" />
                                                                        <span>Tailor for a job</span>
                                                                    </a>
                                                                </li> -->
                                                                <li class="your-cvs-item">
                                                                    <button @click="handleGenerateCoverLetter(cv.id)">
                                                                        <img :src="`/imgs/tailor.svg`" alt=""
                                                                            class="img-fluid" />
                                                                        <span>Generate Cover Letter</span>
                                                                    </button>
                                                                </li>
                                                                <!-- inside each CV card actions -->
                                                                <li class="your-cvs-item">
                                                                    <button @click="downloadCv(cv.id)">
                                                                        <img :src="`/imgs/download-icone.svg`" alt=""
                                                                            class="img-fluid" />
                                                                        <span>Download</span>
                                                                    </button>
                                                                </li>


                                                                <li class="your-cvs-item">
                                                                    <button @click="deleteCv(cv.id)">
                                                                        <img :src="`/imgs/delete.svg`" alt=""
                                                                            class="img-fluid" />
                                                                        <span>Delete</span>
                                                                    </button>
                                                                </li>
                                                            </ul>
                                                            <div class="your-cvs-date">
                                                                <span class="cvs-date">{{
                                                                    formatCreatedDate(cv.created_at)
                                                                }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="build-footer">
                                <div class="right">
                                    <a href="#0"
                                        class="btn btn-primary d-flex btn-lg align-items-center australia-btn justify-content-center">
                                        Show more
                                        <svg fill="none" width="20" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M15.0378 6.34317L13.6269 7.76069L16.8972 11.0157L3.29211 11.0293L3.29413 13.0293L16.8619 13.0157L13.6467 16.2459L15.0643 17.6568L20.7079 11.9868L15.0378 6.34317Z"
                                                fill="#fff"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                            <div class="cv-uolod-section">
                                <div class="row">
                                    <!-- <div class="col-md-6 col-6">
                                        <div class="cv-uolod-item">
                                            <div class="row align-items-center">
                                                <div class="col-md-5" @click="handleGenerateCoverLetter()">
                                                    <div class="cv-uolod-img">
                                                        <img :src="`/imgs/chuse-img.png`" alt="" class="img-fluid" />
                                                    </div>
                                                </div>
                                                <div class="col-md-7">
                                                    <div class="cv-uolod-info">
                                                        <h5 class="cv-uolod-title">Generate an AI Cover Letter</h5>
                                                        <p class="cv-uolod-desc"><strong> TIP:</strong> 83% of
                                                            hiring
                                                            managers say cover letters
                                                            have played a role in their final decision-making.</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div> -->

                                </div>
                            </div>
                            <div class="your-cvs-secton-edit">
                                <div class="cv-card-title">
                                    <!-- <h4 class="card-title">Your Cover Letters</h4> -->
                                </div>
                                <div class="cover-letter-list-wrap">
                                    <div class="row">
                                        <div v-if="coverLetters.length">
                                            <div class="row">
                                                <div v-for="(cl, index) in coverLetters" :key="cl.id"
                                                    class="col-md-6 col-6 your-cover-col">
                                                    <div class="your-cvs-card">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="your-cvs-card-img">
                                                                    <div class="cv-wrap-new">
                                                                        <CoverLetter :letter="cl.cover_letter"
                                                                            :user="personal_details" />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="your-cvs-info">
                                                                    <span class="cv-tage-card">Cover Letter #{{ index +
                                                                        1
                                                                        }}</span>
                                                                    <h3 class="your-cvs-title">
                                                                        {{ (cl.cover_letter_name || "Untitled Cover Letter") + ".pdf" }}
                                                                        <span class="edit-icon"
                                                                            @click="editCoverLetterName(cl)">✎</span>
                                                                    </h3>

                                                                    <span class="your-cvs-edited">{{
                                                                        timeAgo(cl.updated_at)
                                                                    }}</span>
                                                                </div>
                                                                <ul class="your-cvs-list">
                                                                    <!-- <li class="your-cvs-item">
                                                                            <button @click="editCoverLetter(cl)">
                                                                                <img :src="`/imgs/editar-img.svg`" alt=""
                                                                                    class="img-fluid" />
                                                                                <span>Edit</span>
                                                                            </button>
                                                                        </li> -->
                                                                    <li class="your-cvs-item">
                                                                        <button @click="downloadCoverLetter(cl)">
                                                                            <img :src="`/imgs/download-icone.svg`"
                                                                                alt="" class="img-fluid" />
                                                                            <span>Download</span>
                                                                        </button>
                                                                    </li>
                                                                    <li class="your-cvs-item">
                                                                        <button @click="deleteCoverLetter(cl.id)">
                                                                            <img :src="`/imgs/delete.svg`" alt=""
                                                                                class="img-fluid" />
                                                                            <span>Delete</span>
                                                                        </button>
                                                                    </li>
                                                                </ul>
                                                                <div class="your-cvs-date">
                                                                    <span class="cvs-date">{{
                                                                        formatCreatedDate(cl.created_at)
                                                                    }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <p v-else>No cover letter saved yet.</p>

                                        <!-- Popup -->
                                        <!-- <CoverLetterPopup v-if="showPopup" :initialLetter="selectedLetter"
                                        @close="showPopup = false" @saved="fetchCoverLetters" /> -->
                                        <CoverLetterModal v-if="showModal" :letter="selectedLetter?.content"
                                            :show="showModal" @close="showModal = false" @save="saveEditedLetter" />

                                        <!-- <div class="col-md-6"> -->
                                        <!-- <div class="your-cvs-card-wrap-normal">
                                            <div class="your-cover-col">
                                                <div class="your-cvs-card">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="your-cvs-card-img"> -->
                                        <!-- <img :src="`/imgs/your-cvs-card.png`" alt="" class="img-fluid"/> -->
                                        <!-- <div :id="`cv-${cv.id}`" v-html="renderCvHtml(cv.template.template_html, cv.blocks)" class="cv-wrap-new"></div> -->
                                        <!-- <div class="cv-wrap-new">
                                                                    <CoverLetter v-if="savedLetter"
                                                                        :letter="savedLetter"
                                                                        :user="personal_details" />
                                                                    <p v-else>No cover letter saved yet.</p>
                                                                </div> -->
                                        <!-- Hidden PDF Preview -->
                                        <!-- <div v-if="pdfRenderCv"
                                                                    :id="`cv-preview-${pdfRenderCv.id}`"
                                                                    class="cv-preview-block a4-size"
                                                                    style="position:absolute; left:-9999px; top:0; width:794px; min-height:1123px; z-index:-1; opacity:0;">
                                                                    <CoverLetter v-if="savedLetter"
                                                                        :letter="savedLetter"
                                                                        :user="personal_details" />
                                                                    <p v-else>No cover letter saved yet.</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="your-cvs-info">
                                                                <span class="cv-tage-card">Cover Letter #{{ index +
                                                                    1
                                                                }}</span>
                                                                <h3 class="your-cvs-title">New Cover Letter</h3> -->
                                        <!-- <span class="your-cvs-edited">{{ timeAgo(cv.updated_at) }}</span> -->
                                        <!-- </div>
                                                            <ul class="your-cvs-list">
                                                                <li class="your-cvs-item">
                                                                    <button @click="editCoverLetter(cl)">
                                                                        <img :src="`/imgs/editar-img.svg`" alt=""
                                                                            class="img-fluid" />
                                                                        <span>Edit</span>
                                                                    </button>
                                                                </li> -->
                                        <!-- <li class="your-cvs-item">
                                                                        <a href="#0">
                                                                            <img :src="`/imgs/duplicate.svg`" alt="" class="img-fluid" />
                                                                            <span>Duplicate</span>
                                                                        </a>
                                                                        </li> -->
                                        <!-- <li class="your-cvs-item">
                                                                        <a href="#0" @click.prevent="showTailorPopup = true">
                                                                            <img :src="`/imgs/tailor.svg`" alt="" class="img-fluid" />
                                                                            <span>Tailor for a job</span>
                                                                        </a>
                                                                        </li>
                                                                        <li class="your-cvs-item">
                                                                        <button @click="handleGenerateCoverLetter(cv.id)">
                                                                            <img :src="`/imgs/tailor.svg`" alt="" class="img-fluid" />
                                                                            <span>Generate Cover Letter</span>
                                                                        </button>
                                                                        </li> -->
                                        <!-- inside each CV card actions -->
                                        <!-- <li class="your-cvs-item">
                                                                    <button @click="downloadCv(cv.id)">
                                                                        <img :src="`/imgs/download-icone.svg`" alt=""
                                                                            class="img-fluid" />
                                                                        <span>Download</span>
                                                                    </button>
                                                                </li>


                                                                <li class="your-cvs-item">
                                                                    <button @click="deleteCv(cv.id)">
                                                                        <img :src="`/imgs/delete.svg`" alt=""
                                                                            class="img-fluid" />
                                                                        <span>Delete</span>
                                                                    </button>
                                                                </li>
                                                            </ul>
                                                            <div class="your-cvs-date"> -->
                                        <!-- <span class="cvs-date">{{ formatCreatedDate(cv.created_at) }}</span> -->
                                        <!-- </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div> -->
                                    </div>
                                </div>
                                <CvNameModal
  :visible="showCoverLetterNameModal"
  :value="selectedCoverLetter?.cover_letter_name"
  :isEdit="true"
  @close="showCoverLetterNameModal = false"
  @save="updateCoverLetterName"
/>
                            </div>
                        </div>
                    </div>

                    <!-- <CoverLetter
            v-if="savedLetter"
            :letter="savedLetter"
            :user="personal_details"
          />
          <p v-else>No cover letter saved yet.</p> -->
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="footer new-updated-footer"
            :style="{ backgroundImage: `url(${assetUrl('imgs/footer-background.svg')})` }">
            <div class="container">
                <div class="row">
                    <div class="col-md-3 col-lg-3 block1">
                        <a href="index.html" class="logo"><img class="img-fluid" alt="" :src="`/imgs/logo.svg`" /></a>
                        <h3 class="mb-0">CONTACT US</h3>
                        <a href="">hello@studentcircus.com</a>
                        <ul class="list-unstyled socal">
                            <li>
                                <a href="">
                                    <svg width="10" height="20" viewBox="0 0 10 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M6.13698 19.3796H2.04598V9.88562H0.000976562V6.61263H2.04598V4.64862C2.04598 1.97962 3.20098 0.390625 6.47898 0.390625H9.20898V3.66363H7.50398C6.22598 3.66363 6.14198 4.12162 6.14198 4.97563L6.13698 6.61263H9.22898L8.86698 9.88562H6.13698V19.3796Z"
                                            fill="#ADB1D7" />
                                    </svg>
                                </a>
                            </li>
                            <li>
                                <a href="">
                                    <svg width="22" height="17" viewBox="0 0 22 17" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M21.008 2.28367C20.235 2.60567 19.404 2.82067 18.533 2.91867C19.423 2.41867 20.106 1.62667 20.428 0.684672C19.594 1.14667 18.672 1.48267 17.69 1.66467C16.905 0.878672 15.784 0.388672 14.545 0.388672C12.165 0.388672 10.234 2.19767 10.234 4.42767C10.234 4.74467 10.272 5.05367 10.346 5.34867C6.764 5.17967 3.588 3.57167 1.462 1.12867C1.091 1.72567 0.879 2.41867 0.879 3.15967C0.879 4.55967 1.64 5.79767 2.796 6.52167C2.09 6.49967 1.426 6.31867 0.844 6.01567C0.844 6.03367 0.844 6.04867 0.844 6.06767C0.844 8.02467 2.329 9.65667 4.301 10.0277C3.94 10.1197 3.558 10.1677 3.166 10.1677C2.888 10.1677 2.618 10.1437 2.355 10.0977C2.903 11.7007 4.495 12.8697 6.381 12.9027C4.906 13.9857 3.048 14.6307 1.028 14.6307C0.68 14.6307 0.337 14.6117 0 14.5747C1.907 15.7197 4.173 16.3897 6.607 16.3897C14.535 16.3897 18.87 10.2337 18.87 4.89667C18.87 4.72067 18.865 4.54767 18.857 4.37367C19.699 3.80367 20.43 3.09267 21.008 2.28367Z"
                                            fill="#ADB1D7" />
                                    </svg>
                                </a>
                            </li>
                            <li>
                                <a href="">
                                    <svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M18.5117 19.9H1.48774C0.671742 19.9 0.0107422 19.321 0.0107422 18.607V3.16895C0.0107422 2.45595 0.671742 1.87695 1.48774 1.87695H18.5117C19.3267 1.87695 19.9877 2.45595 19.9877 3.16895V18.607C19.9877 19.321 19.3267 19.9 18.5117 19.9ZM3.47274 16.931H6.41474V8.79395H3.47274V16.931ZM4.96374 4.87195C3.95674 4.87195 3.29974 5.47895 3.29974 6.27795C3.29974 7.05795 3.93774 7.68395 4.92474 7.68395H4.94374C5.96974 7.68395 6.60774 7.05795 6.60774 6.27795C6.58974 5.47895 5.96974 4.87195 4.96374 4.87195ZM17.0227 12.266C17.0227 9.76595 15.5707 8.60295 13.6357 8.60295C12.0737 8.60295 11.3757 9.39195 10.9847 9.94695V8.79395H8.04274C8.08174 9.55795 8.04274 16.931 8.04274 16.931H10.9847V12.387C10.9847 12.145 11.0037 11.901 11.0817 11.728C11.2937 11.242 11.7787 10.739 12.5907 10.739C13.6557 10.739 14.0807 11.485 14.0807 12.579V16.931H17.0227V12.266ZM10.9647 9.97395C10.9707 9.96495 10.9787 9.95595 10.9847 9.94695V9.97395H10.9647Z"
                                            fill="#ADB1D7" />
                                    </svg>
                                </a>
                            </li>
                            <li>
                                <a href="">
                                    <svg width="22" height="23" viewBox="0 0 22 23" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M6.465 0.952719C7.638 0.898719 8.012 0.886719 11 0.886719C13.988 0.886719 14.362 0.899719 15.534 0.952719C16.706 1.00572 17.506 1.19272 18.206 1.46372C18.939 1.74072 19.604 2.17372 20.154 2.73372C20.714 3.28272 21.146 3.94672 21.422 4.68072C21.694 5.38072 21.88 6.18072 21.934 7.35072C21.988 8.52572 22 8.89972 22 11.8867C22 14.8747 21.987 15.2487 21.934 16.4217C21.881 17.5917 21.694 18.3917 21.422 19.0917C21.146 19.8258 20.7133 20.4909 20.154 21.0407C19.604 21.6007 18.939 22.0327 18.206 22.3087C17.506 22.5807 16.706 22.7667 15.536 22.8207C14.362 22.8747 13.988 22.8867 11 22.8867C8.012 22.8867 7.638 22.8737 6.465 22.8207C5.295 22.7677 4.495 22.5807 3.795 22.3087C3.06092 22.0327 2.39582 21.6 1.846 21.0407C1.28638 20.4914 0.853315 19.8266 0.577 19.0927C0.306 18.3927 0.12 17.5927 0.066 16.4227C0.012 15.2477 0 14.8737 0 11.8867C0 8.89872 0.013 8.52472 0.066 7.35272C0.119 6.18072 0.306 5.38072 0.577 4.68072C0.853723 3.9468 1.28712 3.28203 1.847 2.73272C2.39604 2.17322 3.06047 1.74016 3.794 1.46372C4.494 1.19272 5.294 1.00672 6.464 0.952719H6.465ZM15.445 2.93272C14.285 2.87972 13.937 2.86872 11 2.86872C8.063 2.86872 7.715 2.87972 6.555 2.93272C5.482 2.98172 4.9 3.16072 4.512 3.31172C3.999 3.51172 3.632 3.74872 3.247 4.13372C2.88205 4.48877 2.60118 4.921 2.425 5.39872C2.274 5.78672 2.095 6.36872 2.046 7.44172C1.993 8.60172 1.982 8.94972 1.982 11.8867C1.982 14.8237 1.993 15.1717 2.046 16.3317C2.095 17.4047 2.274 17.9867 2.425 18.3747C2.601 18.8517 2.882 19.2847 3.247 19.6397C3.602 20.0047 4.035 20.2857 4.512 20.4617C4.9 20.6127 5.482 20.7917 6.555 20.8407C7.715 20.8937 8.062 20.9047 11 20.9047C13.938 20.9047 14.285 20.8937 15.445 20.8407C16.518 20.7917 17.1 20.6127 17.488 20.4617C18.001 20.2617 18.368 20.0247 18.753 19.6397C19.118 19.2847 19.399 18.8517 19.575 18.3747C19.726 17.9867 19.905 17.4047 19.954 16.3317C20.007 15.1717 20.018 14.8237 20.018 11.8867C20.018 8.94972 20.007 8.60172 19.954 7.44172C19.905 6.36872 19.726 5.78672 19.575 5.39872C19.375 4.88572 19.138 4.51872 18.753 4.13372C18.3979 3.76879 17.9657 3.48793 17.488 3.31172C17.1 3.16072 16.518 2.98172 15.445 2.93272ZM9.595 15.2777C10.3797 15.6044 11.2534 15.6484 12.0669 15.4024C12.8805 15.1564 13.5834 14.6356 14.0556 13.929C14.5278 13.2223 14.7401 12.3736 14.656 11.5278C14.572 10.6821 14.197 9.89169 13.595 9.29172C13.2112 8.9082 12.7472 8.61453 12.2363 8.43187C11.7255 8.2492 11.1804 8.18208 10.6405 8.23533C10.1006 8.28859 9.57915 8.4609 9.1138 8.73985C8.64845 9.0188 8.25074 9.39746 7.9493 9.84857C7.64786 10.2997 7.45019 10.812 7.37052 11.3487C7.29084 11.8854 7.33115 12.433 7.48854 12.9522C7.64593 13.4715 7.91648 13.9493 8.28072 14.3514C8.64496 14.7536 9.09382 15.0699 9.595 15.2777ZM7.002 7.88872C7.52702 7.36369 8.15032 6.94722 8.8363 6.66308C9.52228 6.37894 10.2575 6.23269 11 6.23269C11.7425 6.23269 12.4777 6.37894 13.1637 6.66308C13.8497 6.94722 14.473 7.36369 14.998 7.88872C15.523 8.41374 15.9395 9.03704 16.2236 9.72302C16.5078 10.409 16.654 11.1442 16.654 11.8867C16.654 12.6292 16.5078 13.3644 16.2236 14.0504C15.9395 14.7364 15.523 15.3597 14.998 15.8847C13.9377 16.9451 12.4995 17.5407 11 17.5407C9.50046 17.5407 8.06234 16.9451 7.002 15.8847C5.94166 14.8244 5.34597 13.3863 5.34597 11.8867C5.34597 10.3872 5.94166 8.94905 7.002 7.88872ZM17.908 7.07472C18.0381 6.95199 18.1423 6.8044 18.2143 6.64069C18.2863 6.47699 18.3248 6.30049 18.3274 6.12165C18.33 5.94281 18.2967 5.76527 18.2295 5.59953C18.1622 5.43379 18.0624 5.28323 17.936 5.15676C17.8095 5.03029 17.6589 4.93048 17.4932 4.86324C17.3275 4.796 17.1499 4.76269 16.9711 4.7653C16.7922 4.76791 16.6157 4.80637 16.452 4.87842C16.2883 4.95046 16.1407 5.05461 16.018 5.18472C15.7793 5.43775 15.6486 5.77384 15.6537 6.12165C15.6588 6.46946 15.7992 6.8016 16.0452 7.04756C16.2911 7.29353 16.6233 7.43395 16.9711 7.43902C17.3189 7.44409 17.655 7.31341 17.908 7.07472Z"
                                            fill="#ADB1D7" />
                                    </svg>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-3 col-lg-3 block2">
                        <h3 class="mb-4">COMPANY</h3>
                        <ul class="nav">
                            <li>
                                <a href="about.html" class="nav-link">About</a>
                            </li>
                            <li>
                                <a href="career-student-circus.html" class="nav-link">Career</a>
                            </li>
                            <li>
                                <a href="Student-Success-stories.html" class="nav-link">Student Success Stories</a>
                            </li>
                            <li>
                                <a href="Universities-case-study.html" class="nav-link">Universities case study</a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-3 col-lg-3 block3">
                        <h3 class="mb-4">RESOURCES</h3>
                        <ul class="nav">
                            <li>
                                <a href="Immigration-Guide-for-UK.html" class="nav-link">Immigiration Guides</a>
                            </li>
                            <li>
                                <a href="country-guides.html" class="nav-link">Country Guides</a>
                            </li>
                            <li>
                                <a href="job-seekers.html" class="nav-link">Job Seekers Toolkit</a>
                            </li>
                            <li>
                                <a href="workshop-and-webinars.html" class="nav-link">Workshop and webinars</a>
                            </li>
                            <li>
                                <a href="blog.html" class="nav-link">Blogs</a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-3 col-lg-3 block4">
                        <h3 class="mb-4">Connect and support</h3>
                        <ul class="nav">
                            <li>
                                <a href="faq.html" class="nav-link">FAQ’s & support center</a>
                            </li>
                            <li>
                                <a href="Contact.html" class="nav-link">Get in Touch</a>
                            </li>
                            <li>
                                <a href="partner-with-us.html" class="nav-link">Partner with us</a>
                            </li>
                            <li>
                                <a href="recruit-talent.html" class="nav-link">Recruit Talent</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="copy_right">
                    <h6 class="location-tite">Location</h6>
                    <ul class="location-card">
                        <li><a href="/jobs/london">London | </a></li>
                        <li><a href="/jobs/edinburgh">Edinburgh | </a></li>
                        <li><a href="/jobs/manchester">Manchester | </a></li>
                        <li><a href="/jobs/birmingham">Birmingham | </a></li>
                        <li><a href="/jobs/liverpool">Liverpool | </a></li>
                        <li><a href="/jobs/glasgow">Glasgow | </a></li>
                        <li><a href="/jobs/cardiff">Cardiff | </a></li>
                        <li><a href="/jobs/leeds">Leeds | </a></li>
                        <li><a href="/jobs/bristol">Bristol | </a></li>
                        <li><a href="/jobs/leicester">Leicester</a></li>
                    </ul>
                </div>
                <div class="copy_right">
                    <h6 class="location-tite">Job Type</h6>
                    <ul class="location-card">
                        <li><a href="/jobs/fulltime">Full Time | </a></li>
                        <li><a href="/jobs/placement">Placement | </a></li>
                        <li><a href="/jobs/internship">Internship</a></li>
                    </ul>
                </div>
                <div class="certificates copy_right">
                    <div class="row">
                        <div class="col-md-6">
                            <p>Copyright © 2021 Student Circus. All right reserved <a href="privacy-policy.html"
                                    class="copy_right_links ms-4">Privacy Policy</a></p>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li>CERTIFICATES :</li>
                                <li><a href=""><img :src="`/imgs/CERTIFICATES3.png`" alt="" /></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>
    <!-- Hidden sandbox where we render ONE CV for export -->
    <div id="pdf-export-sandbox"
        style="position:fixed; left:-99999px; top:-99999px; width:794px; background:#fff; padding:0; margin:0;">
    </div>
    <!-- CVDashboard.vue (template ke end me) -->
    <div id="pdf-sandbox" style="position:absolute; left:-99999px; top:-99999px; width:794px;"></div>

    <!-- Popup -->
    <CoverLetterPopup :visible="showCoverLetterPopup" :skills="selectedSkills" :experience="selectedExperience"
        :personal_details="selectedPersonalDetails" :initialLetter="editingLetter ? editingLetter.content : ''"
        @close="showCoverLetterPopup = false" />

    <TailorResumePopup v-if="showTailorPopup" :visible="showTailorPopup" :blocks="blocks"
        @close="showTailorPopup = false" />



    <!-- <div v-if="showTailorModal" class="modal">
    <div class="modal-content">
      <h3>Paste Job Description</h3>
      <textarea v-model="jobDescription" placeholder="Paste job description here..."></textarea>
      <button @click="tailorResume">Tailor My CV</button>
      <button @click="closeTailorModal">Cancel</button>
    </div>
  </div> -->
</template>

<script>
import { createApp, h, nextTick, resolveComponent } from 'vue';
import pdfMake from 'pdfmake/build/pdfmake';
import pdfFonts from 'pdfmake/build/vfs_fonts';
import { normalizeBlocks } from "../../utils/normalizeBlocks.js";
import CvNameModal from "./CvNameModal.vue";
import CoverLetter from "./CoverLetter.vue";
import CoverLetterModal from "./CoverLetterModal.vue";
import htmlToPdfmake from 'html-to-pdfmake';
import DOMPurify from 'dompurify';
import Swal from "sweetalert2";
import CoverLetterPopup from './CoverLetterPopup.vue';
import { generateCoverLetter } from '../../services/ai.js';
import TailorResumePopup from './TailorResumePopup.vue';

// Your block components:
// import PersonalDetails from '@/components/PersonalDetails.vue';
// import Experience from '@/components/Experience.vue';
// import Education from '@/components/Education.vue';
// import Skills from '@/components/Skills.vue';
// import Certificates from '@/components/Certificates.vue';

// pdfMake.vfs = pdfFonts.pdfMake.vfs;

// import pdfMake from 'pdfmake/build/pdfmake';
// import pdfFonts from 'pdfmake/build/vfs_fonts';
// pdfMake.vfs = pdfFonts.pdfMake.vfs;
import { markRaw } from 'vue'
// import { nextTick } from 'vue';
import html2pdf from "html2pdf.js";
import html2canvas from 'html2canvas';
import axios from 'axios';
import jsPDF from 'jspdf';

import PersonalDetails from './blocks/PersonalDetails.vue';
import AdditionalInformation from './blocks/AdditionalInformation.vue';
import EducationBlock from './blocks/Education.vue';
import ReferencesBlock from './blocks/References.vue';
import HobbiesBlock from './blocks/Hobbies.vue';
import ExperienceBlock from './blocks/Experience.vue';
import CoExperience from './blocks/CoExperience.vue';
import ProfDevelopmentBlock from './blocks/ProfDevelopment.vue';
import MembershipsBlock from './blocks/Memberships.vue';
import Employement from './blocks/Employement.vue';
import RefereesBlock from './blocks/Referees.vue';
import SkillsBlock from './blocks/Skills.vue';
import SummaryBlock from './blocks/Summary.vue';
import CertificatesBlock from './blocks/Certificates.vue';
export default {
    props: ['cv', 'personal_details: Object'],
    components: {
        PersonalDetails,
        AdditionalInformation,
        EducationBlock,
        ReferencesBlock,
        ExperienceBlock,
        CoExperience,
        Employement,
        ProfDevelopmentBlock,
        MembershipsBlock,
        RefereesBlock,
        SkillsBlock,
        CertificatesBlock,
        CoverLetterPopup,
        CoverLetterModal,
        TailorResumePopup,
        CoverLetter,
        CvNameModal
    },
    data() {
        return {
            showCoverLetterNameModal: false,
            selectedCoverLetter: null,
            showCvNameEditModal: false,
            selectedCv: null,
            savedLetter: localStorage.getItem("coverLetter"),
            pdfRenderCv: null,
            blockComponents: {
                personal_details: markRaw(PersonalDetails),
                education: markRaw(EducationBlock),
                work_experience: markRaw(ExperienceBlock),
                employement: markRaw(Employement),
                skills: markRaw(SkillsBlock),
                experience: markRaw(ExperienceBlock),
                certificates1: markRaw(CertificatesBlock),
                additional_information: markRaw(AdditionalInformation),
                coexperience: markRaw(CoExperience),
                hobbies: markRaw(HobbiesBlock),
                memberships: markRaw(MembershipsBlock),
                profdevelopment: markRaw(ProfDevelopmentBlock),
                referees: markRaw(RefereesBlock),
                references: markRaw(ReferencesBlock),
                // ...
            },
            cvs: [],
            blocks: [],
            userName: '',
            loading: true,
            showCoverLetterPopup: false,
            fullCV: null,
            jobDescription: '',
            selectedSkills: [],
            selectedExperience: [],
            selectedPersonalDetails: [],
            editingLetter: null,
            personal_details: {},
            showTailorPopup: false,
            coverLetters: [],
            showPopup: false,
            selectedLetter: null,
            showModal: false,
        };
    },
    mounted() {
        this.$nextTick(() => {
            this.addTemplateCssLinks();
        });
        this.fetchCvs();
        this.fetchUser();
        this.fetchCoverLetters();
        const cssLink = document.getElementById('template-dashboard-css');
        if (!cssLink) {
            const link = document.createElement('link');
            link.id = 'template-dashboard-css';
            link.rel = 'stylesheet';
            link.href = '/front/css/palak.css'; // or dynamic: cv.template.template_css_file_path
            document.head.appendChild(link);
        }

        this.cvs.forEach(cv => {
            if (!cv.title) {
                cv.title = this.getCvName(cv);
            }
        });
    },
    created() {
        this.fetchCvs();
        this.fetchCoverLetters();
    },
    methods: {
        assetUrl(path) {
            return '/' + String(path).replace(/^\/+/, '');
        },
        fetchCvs() {
      const userId = 1;
      axios.get(`/api/cvs/user/${userId}`).then(res => {
        const cvs = res.data.cvs || [];
        this.cvs = cvs.map(cv => ({
          ...cv,
          blocks: normalizeBlocks(cv.blocks)   // 🔥 यहीं normalize
        }));
        this.addTemplateCssLinks();
        this.loading = false;
        console.log("✅ Normalized CVs:", this.cvs);
      }).catch(err => {
        console.error("Failed to fetch CVs:", err);
        this.loading = false;
      });
    },
        fetchUser() {
            // Axios call for user details
            axios.get('/api/user/me').then(res => {
                this.userName = res.data.name;
            });
        },
        async fetchCoverLetters() {
            const res = await axios.get("/api/cover-letters");
            this.coverLetters = res.data;
        },
        async saveCoverLetter(letterText) {
            try {
                const res = await axios.post('/api/cover-letters', {
                    cover_letter: letterText
                });

                console.log("Saved:", res.data);
                this.fetchCoverLetters(); // refresh list
            } catch (err) {
                console.error("Save failed:", err);
            }
        },
        getCvName(cv) {
            const personalBlock = cv.blocks.find(b => b.block_type === "personal_details");
            if (personalBlock) {
                try {
                    const parsed = this.parseBlockData(personalBlock.block_data);
                    // parsed = [ ["SHubham", null, ...] ]
                    if (parsed && parsed[0] && parsed[0][0]) {
                        return parsed[0][0]; // First value = User ka naam
                    }
                } catch (e) {
                    console.error("Failed to parse personal_details:", e);
                }
            }
            return "Untitled Resume";
        },
        editCvName(cv) {
            this.selectedCv = cv;
            this.showCvNameEditModal = true;
        },
        async updateCvName(newName) {
            if (!this.selectedCv) return;
            try {
                await axios.put(`/api/cvs/${this.selectedCv.id}`, {
                    template_id: this.selectedCv.template_id,
                    blocks: this.selectedCv.blocks,
                    cv_name: newName
                });
                this.selectedCv.cv_name = newName;
                this.showCvNameEditModal = false;
            } catch (err) {
                console.error("Failed to update name:", err.response || err);
            }
        },
        editCoverLetter(cl) {
            this.selectedLetter = cl;   // jo edit karna hai wo bhej do
            this.showModal = true;     // CoverLetterModal open
        },
        async saveEditedLetter(updatedLetter) {
            try {
                await axios.put(`/api/cover-letters/${this.selectedLetter.id}`, {
                    content: updatedLetter,
                });
                this.showModal = false;
                this.fetchCoverLetters(); // list refresh
            } catch (err) {
                console.error("Error updating cover letter:", err);
            }
        },
        async deleteCoverLetter(id) {
            const result = await Swal.fire({
                title: "Are you sure?",
                text: "This cover letter will be permanently deleted!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Yes, delete it!",
            });

            if (result.isConfirmed) {
                try {
                    await axios.delete(`/api/cover-letters/${id}`);
                    await this.fetchCoverLetters();
                    Swal.fire("Deleted!", "Your cover letter has been deleted.", "success");
                } catch (error) {
                    Swal.fire("Error!", "Something went wrong while deleting.", "error");
                }
            }
        },
        downloadCoverLetter(cl) {
            window.open(`${window.location.origin}/api/cover-letter/download/${cl.id}`, '_blank');
        },
        renderCvHtml(templateHtml, blocks) {
            if (!templateHtml || !blocks) return '';
            const parser = new DOMParser();
            const doc = parser.parseFromString(templateHtml, 'text/html');

            blocks.forEach(block => {
                const blockDiv = doc.getElementById(`block-${block.block_type}`);
                if (!blockDiv) return;

                // Block data can be single array or array of arrays, standardize to array of arrays
                let data = [];
                try {
                    let blockData = block.block_data;
                    if (typeof blockData === 'string') blockData = JSON.parse(blockData);
                    if (blockData && Array.isArray(blockData) && Array.isArray(blockData[0])) {
                        data = blockData;
                    } else if (blockData && Array.isArray(blockData)) {
                        data = [blockData];
                    } else {
                        data = [];
                    }
                } catch (e) {
                    data = [];
                }

                // Find all rows inside the block (edu-row, exp-row, etc.)
                // For single-entry blocks, just use first occurrence
                const rows = blockDiv.querySelectorAll('.edu-row, .exp-row, .cv-block-row, .row');
                if (!rows.length) return;

                // If multiple data rows, clone as needed (for education/experience type blocks)
                if (data.length > 1 && rows.length === 1) {
                    const templateRow = rows[0];
                    let lastInserted = templateRow;
                    for (let i = 1; i < data.length; i++) {
                        const clone = templateRow.cloneNode(true);
                        templateRow.parentNode.insertBefore(clone, lastInserted.nextSibling);
                        lastInserted = clone;
                    }
                }

                // Re-select after possible cloning
                const allRows = blockDiv.querySelectorAll('.edu-row, .exp-row, .cv-block-row, .row');
                data.forEach((rowData, i) => {
                    const row = allRows[i];
                    if (!row) return;
                    const editables = row.querySelectorAll('.editable');
                    rowData.forEach((val, idx) => {
                        const editable = editables[idx];
                        if (editable) {
                            editable.innerText = val || '';
                            editable.classList.remove('editable');
                            editable.removeAttribute('contenteditable');
                            editable.removeAttribute('data-placeholder');
                        }
                    });
                });
            });

            // Remove all editable/contenteditable for final preview
            doc.querySelectorAll('.editable').forEach(el => {
                el.removeAttribute('contenteditable');
                el.classList.remove('editable');
                el.removeAttribute('data-placeholder');
            });

            // Return only innerHTML (not <html><body> etc.)
            return doc.body.innerHTML;
        },

        editCoverLetter(cl) {
            this.editingLetter = cl;  // jis letter pe edit dabaya
            this.showCoverLetterPopup = true;  // popup open karo
        },
        async handleGenerateCoverLetter(cvId) {
            try {
                if (cvId) {
                    // ✅ Case 1: cvId present hai → API se CV data fetch karo
                    const res = await axios.get(`/api/cvs/${cvId}`);
                    console.log("Full CV data:", res.data);

                    // Parse personal details
                    const personalBlock = res.data.blocks.find(b => b.block_type === "personal_details");
                    let personal_details = [];
                    if (personalBlock?.block_data) {
                        try {
                            personal_details = JSON.parse(personalBlock.block_data).flat();
                        } catch (e) {
                            console.error("personal_details parse error", e);
                        }
                    }

                    // Parse skills
                    const skillsBlock = res.data.blocks.find(b => b.block_type === "skills");
                    let skills = [];
                    if (skillsBlock?.block_data) {
                        try {
                            skills = JSON.parse(skillsBlock.block_data).flat();
                        } catch (e) {
                            console.error("Skills parse error", e);
                        }
                    }

                    // Parse experience
                    const expBlock = res.data.blocks.find(b => b.block_type === "experience");
                    let exp = [];
                    if (expBlock?.block_data) {
                        try {
                            exp = JSON.parse(expBlock.block_data).flat();
                        } catch (e) {
                            console.error("Exp parse error", e);
                        }
                    }

                    this.selectedSkills = skills;
                    this.selectedExperience = exp;
                    this.selectedPersonalDetails = personal_details;

                    console.log("Extracted Skills:", this.selectedSkills);
                    console.log("Extracted Experience:", this.selectedExperience);
                    console.log("Extracted Personal Details:", this.selectedPersonalDetails);
                } else {
                    // ✅ Case 2: cvId nahi hai → default empty values use karo
                    this.selectedSkills = [];
                    this.selectedExperience = [];
                    this.selectedPersonalDetails = {};
                    console.log("No CV ID provided, opening popup with empty data.");
                }

                // ✅ In dono cases me popup khulega
                this.showCoverLetterPopup = true;
            } catch (err) {
                console.error("Error fetching full CV", err);
                // Agar error hua, tab bhi popup open ho jaye job description mode me
                this.selectedSkills = [];
                this.selectedExperience = [];
                this.selectedPersonalDetails = {};
                this.showCoverLetterPopup = true;
            }
        },

        async submitCoverLetter() {
            console.log("Job Description:", this.jobDescription);
            console.log("Using CV blocks:", this.fullCV.blocks);

            // yaha tum OpenAI API call karoge
            // const response = await axios.post('/api/generate-cover-letter', {
            //   jobDescription: this.jobDescription,
            //   cv: this.fullCV
            // });

            // console.log("AI Cover Letter:", response.data);
            this.showCoverLetterPopup = false;
        },

        openTailorModal() {
            this.showTailorModal = true;
        },
        closeTailorModal() {
            this.showTailorModal = false;
            this.jobDescription = "";
        },
        async tailorResume() {
            if (!this.jobDescription || !this.jobDescription.trim()) {
                alert("Please paste a job description first.");
                return;
            }

            try {
                // ✅ Vuex se CV data fetch
                const cvData = this.$store.state.cvData;

                if (!cvData) {
                    alert("CV data not found.");
                    return;
                }

                console.log("Sending to API:", {
                    jobDescription: this.jobDescription,
                    cvData,
                });

                const response = await fetch("/api/ai/tailor-resume", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({
                        jobDescription: this.jobDescription,
                        blocks: this.$store.state.blocks || [],
                    }),
                });

                const text = await response.text(); // raw response
                console.log("API raw response:", text);

                let tailoredResume;
                try {
                    tailoredResume = JSON.parse(text);
                } catch (e) {
                    console.error("Failed to parse JSON:", e);
                    alert("Server did not return valid JSON.");
                    return;
                }

                // ✅ Resume preview update
                this.$emit("updateCVPreview", tailoredResume);
                this.closeTailorModal();
            } catch (error) {
                console.error("Error tailoring resume:", error);
                alert("Failed to generate tailored resume.");
            }
        },
        addTemplateCssLinks() {
            // Unique CSS paths, har CV ka template_css_file_path check karo
            const cssFiles = new Set(this.cvs.map(cv => cv.template.template_css_file_path));
            cssFiles.forEach(cssPath => {
                if (!document.querySelector(`link[data-cv-css="${cssPath}"]`)) {
                    const link = document.createElement('link');
                    link.rel = 'stylesheet';
                    link.href = cssPath;
                    link.setAttribute('data-cv-css', cssPath);
                    document.head.appendChild(link);
                }
            });
        },
        parseBlockData(data) {
    if (!data) return [];
    if (typeof data === "string") {
      try {
        return JSON.parse(data); // string → array
      } catch (e) {
        console.error("Failed to parse block_data:", data, e);
        return [];
      }
    }
    return Array.isArray(data) ? data : [data];
  },
        blockComponentName(type) {
            const map = {
                personal_details: 'PersonalDetails',
                education: 'EducationBlock',
                work_experience: 'ExperienceBlock',
                employement: 'EmployementBlock',
                skills: 'SkillsBlock',
                certificates1: 'CertificatesBlock',
                profdevelopment: 'ProfDevelopmentBlock',
                // ...
            };
            return map[type] || 'div';
        },

        deleteCv(id) {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to recover this CV once deleted!",
                icon: "",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel",
                customClass: {
                    popup: 'delete-popup-popup',
                    title: 'popup-title',
                    confirmButton: 'btn btn-primary me-1',
                    cancelButton: 'btn btn-outline-primary ms-1'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    axios.delete(`/api/cvs/${id}`)
                        .then(() => {
                            this.fetchCvs()  // sirf data refresh hoga
                        })
                        .catch(err => {
                            console.error("Failed to delete CV:", err)
                            Swal.fire("Error!", "Something went wrong while deleting.", "error")
                        })
                }
            })
        },
        editCv(cvId, templateId) {
            this.$router.push({ name: 'CVEditor', params: { template_id: templateId }, query: { edit: '1', cv_id: cvId } });
        },
        getCvPreviewHtml(cv) {
            // Make sure CSS is applied to this preview block in dashboard!
            if (!cv.blocks || !cv.template) return "<div>No data</div>";

            // Modern: Build HTML from blocks array (render in the same structure as in editor)
            // For simplicity, map blocks to minimal HTML. Improve as per your UI.
            return cv.template.template_blocks
                .map((blockType) => {
                    const blockData = cv.blocks.find((b) => b.block_type === blockType);
                    if (!blockData) return "";
                    let content = "";
                    // Parse block_data if needed
                    let data = [];
                    try {
                        data = typeof blockData.block_data === "string"
                            ? JSON.parse(blockData.block_data)
                            : blockData.block_data;
                    } catch (e) {
                        data = [];
                    }
                    // Simple example (customize as per your block fields)
                    if (blockType === "personal_details" && data[0]) {
                        content = `<div><strong>${data[0][0] || ""}</strong></div>`;
                    } else if (blockType === "education" && data[0]) {
                        content = `<div>${data[0][0] || ""} - ${data[0][1] || ""}</div>`;
                    }
                    // Add other blocks similarly...
                    return `<div class="cv-block-preview">${content}</div>`;
                })
                .join("");
        },

        // downloadPdf(cv) {
        //   // 1. pdfRenderCv ko set karo, taaki hidden div render ho
        //   this.pdfRenderCv = cv;

        //   // Wait for DOM update
        //   this.$nextTick(() => {
        //     const el = document.getElementById(`cv-preview-${cv.id}`);
        //     if (!el) {
        //       alert('CV preview not found!');
        //       this.pdfRenderCv = null;
        //       return;
        //     }

        //     // PDF logic (same as pehle)
        //     const pdf = new jsPDF('p', 'pt', 'a4');
        //     pdf.html(el, {
        //       callback: function (doc) {
        //         doc.save('my-cv.pdf');
        //         // Clean up: hidden div remove karo
        //         this.pdfRenderCv = null;
        //       }.bind(this),
        //       margin: [20, 20, 20, 20],
        //       autoPaging: 'text',
        //       x: 0,
        //       y: 0,
        //       width: 555,
        //       windowWidth: 794,
        //     });
        //   });
        // },
        async downloadAtsPdfFromBlocks(cv) {
            try {
                const raw = this.normalizeBlocks(cv.blocks);
                const blocks = this.shapeBlocksForComponents(raw);
                // const pdfContent = htmlToPdfmakeWithClasses(sanitized, styles);


                // HTML Render
                let html = '';
                try { html = await this.renderBlocksToHtml(blocks); }
                catch { html = this.buildPlainHtmlFromBlocks(raw); }

                const sanitized = DOMPurify.sanitize(html, { USE_PROFILES: { html: true } });
                const pdfContent = htmlToPdfmake(sanitized);


                // --- Dynamic CSS handling ---
                let styles = {};
                if (cv.template_css_file_path) {
                    try {
                        const resp = await fetch(cv.template_css_file_path);
                        const cssText = await resp.text();
                        const pdfContent = htmlToPdfmakeWithClasses(sanitized, styles);
                        styles = this.parseCssToPdfmake(cssText); // 🔑 Convert CSS → pdfMake styles
                    } catch (e) {
                        console.warn("CSS load failed", e);
                    }
                }

                // PDF generate
                pdfMake.createPdf({
                    pageSize: 'A4',
                    pageMargins: [28, 28, 28, 28],
                    content: pdfContent,
                    defaultStyle: { fontSize: 10, lineHeight: 1.2 },
                    styles
                }).download((cv.name || cv.title || 'CV') + '.pdf');

            } catch (e) {
                console.error(e);
                alert('ATS PDF generate karte waqt error aaya.');
            }
        },

        parseCssToPdfmake(cssText) {
            const styles = {};

            // Har CSS rule nikalo
            const regex = /\.([^{]+)\{([^}]+)\}/g;
            let match;
            while ((match = regex.exec(cssText)) !== null) {
                let selector = match[1].trim();   // jaise: "personal-details .ditaile-info-wrap .left"
                const body = match[2];

                // Selector ko ek usable key banao
                const key = selector
                    .replace(/\s+/g, '-')         // spaces -> -
                    .replace(/\./g, '-')          // nested dots -> -
                    .replace(/^-+/, '')           // starting dashes hatao
                    .replace(/-([a-z])/g, (_, c) => c.toUpperCase()); // kebab → camelCase

                const rules = body.split(';').map(r => r.trim()).filter(Boolean);

                const styleObj = {};
                for (const r of rules) {
                    const [prop, valRaw] = r.split(':').map(x => x.trim());
                    if (!prop || !valRaw) continue;
                    const val = valRaw.toLowerCase();

                    switch (prop) {
                        case 'font-size': styleObj.fontSize = parseInt(val); break;
                        case 'font-weight': if (val.includes('bold') || parseInt(val) >= 600) styleObj.bold = true; break;
                        case 'font-style': if (val.includes('italic')) styleObj.italics = true; break;
                        case 'color': styleObj.color = val; break;
                        case 'text-align': styleObj.alignment = val; break;
                        case 'line-height': styleObj.lineHeight = parseFloat(val); break;
                        case 'margin':
                        case 'padding': {
                            const nums = val.replace(/px/g, '').split(/\s+/).map(Number);
                            if (nums.length === 1) styleObj.margin = [nums[0], nums[0], nums[0], nums[0]];
                            if (nums.length === 2) styleObj.margin = [nums[1], nums[0], nums[1], nums[0]];
                            if (nums.length === 3) styleObj.margin = [nums[1], nums[0], nums[1], nums[2]];
                            if (nums.length === 4) styleObj.margin = nums;
                            break;
                        }
                        case 'background-color': styleObj.background = val; break;
                    }
                }

                if (Object.keys(styleObj).length) {
                    styles[key] = styleObj;
                }
            }

            return styles;
        },


        splitRange(s) {
            if (!s) return { start: '', end: '' };
            const [a = '', b = ''] = String(s).split(/\s*[-–]\s*/);
            return { start: a.trim(), end: (b || 'Present').trim() };
        },

        downloadCv(cvId) {
            console.log("Downloading CV ID:", cvId);
            const url = `/api/cv/${cvId}/pdf`;
            // simple:
            window.open(url, '_blank');
        },
        //     // 👇 helper to inject pdfMake style from class
        // htmlToPdfWithStyles(html) {
        //       const options = {
        //         htmlParserOverride: (node, element) => {
        //           if (node.nodeType === 1) {
        //             const cls = node.getAttribute("class");
        //             if (cls) {
        //               const classList = cls.split(/\s+/).map(c =>
        //                 c.replace(/-([a-z])/g, (_, ch) => ch.toUpperCase())
        //               );
        //               element.style = classList.filter(c => this.styles[c]);
        //             }
        //           }
        //           return element;
        //         }
        //       };
        //       return htmlToPdfmake(html, options);
        //     },

        // ---- BLOCK NORMALIZATION ----
        normalizeBlocks(raw) {
            if (raw && typeof raw === 'object' && !Array.isArray(raw)) return raw;

            if (typeof raw === 'string') {
                try { const d = JSON.parse(raw); if (d && typeof d === 'object') return d; } catch { }
            }

            if (Array.isArray(raw)) {
                const out = {};
                for (const row of raw) {
                    const type = (row.block_type || row.type || '').toString().toLowerCase();
                    let data = row.block_data || row.data;
                    if (typeof data === 'string') { try { data = JSON.parse(data); } catch { } }

                    const mapKey =
                        type.includes('personal') ? 'personal_details' :
                            type.includes('summary') ? 'summary' :
                                type.includes('experience') ? 'experience' :
                                    type.includes('employement') ? 'employement' :
                                        type.includes('education') ? 'education' :
                                            type.includes('skills') ? 'skills' :
                                                type.includes('certificate') ? 'certificates' : type;

                    if (['experience', 'employement', 'education', 'skills', 'certificates'].includes(mapKey)) {
                        out[mapKey] = out[mapKey] || [];
                        Array.isArray(data) ? out[mapKey].push(...data) : out[mapKey].push(data);
                    } else {
                        out[mapKey] = data;
                    }
                }
                return out;
            }

            return {};
        },

        shapeBlocksForComponents(b) {
            const shaped = {};

            // Personal details: [["Name","Title","Phone","Email","Location"]]
            if (Array.isArray(b.personal_details) && b.personal_details[0]) {
                const p = b.personal_details[0];
                shaped.personal_details = {
                    full_name: p[0] || '',
                    job_title: p[1] || '',
                    phone: p[2] || '',
                    email: p[3] || '',
                    location: p[4] || '',
                };
            } else if (b.personal_details && typeof b.personal_details === 'object') {
                shaped.personal_details = b.personal_details;
            }

            // Summary
            if (b.summary && typeof b.summary === 'object') {
                shaped.summary = { text: b.summary.text || '' };
            }

            // Experience: each ["Title","Company","Dates","Summary"]
            if (Array.isArray(b.experience)) {
                shaped.experience = b.experience.map(row => {
                    if (Array.isArray(row)) {
                        const { start, end } = this.splitRange(row[2]);   // <-- FIX
                        return {
                            title: row[0] || '',
                            company: row[1] || '',
                            start, end,
                            summary: row[3] || '',
                            bullets: [],
                        };
                    }
                    return row || {};
                });
            }

            // Employement: each ["Title","Company","Dates","Summary"]
            if (Array.isArray(b.employement)) {
                shaped.employement = b.employement.map(row => {
                    if (Array.isArray(row)) {
                        const { start, end } = this.splitRange(row[2]);   // <-- FIX
                        return {
                            title: row[0] || '',
                            company: row[1] || '',
                            start, end,
                            summary: row[3] || '',
                            bullets: [],
                        };
                    }
                    return row || {};
                });
            }

            // Education: each ["Degree","Institution","Year"]
            if (Array.isArray(b.education)) {
                shaped.education = b.education.map(row => {
                    if (Array.isArray(row)) {
                        return {
                            degree: row[0] || '',
                            institution: row[1] || '',
                            year: row[2] || '',
                            details: ''
                        };
                    }
                    return row || {};
                });
            }

            // Skills / Certificates
            shaped.skills = Array.isArray(b.skills) ? b.skills.filter(Boolean) : [];
            shaped.certificates = Array.isArray(b.certificates) ? b.certificates.filter(Boolean) : [];

            return shaped;
        },


        // ---- RENDER COMPONENTS TO HTML (no iframe, no canvas) ----
        async renderBlocksToHtml(blocks) {
            const ResumeRoot = {
                name: 'ResumeRoot',
                props: ['blocks'],
                // Register the SFCs exactly with these keys:
                components: {
                    PersonalDetails, ExperienceBlock, EmployementBlock, EducationBlock, SkillsBlock, CertificatesBlock
                },
                methods: {
                    // → map object/array items into the exact arrays your SFCs want
                    toExperienceArray(item) {
                        // If item already like ["Title","Company","Dates","Summary"] return as is
                        if (Array.isArray(item)) return item;
                        if (item && typeof item === 'object') {
                            const start = item.start || '';
                            const end = item.end || 'Present';
                            const dates = [start, end].filter(Boolean).join(' - ');
                            return [item.title || '', item.company || '', dates, item.summary || ''];
                        }
                        return ['', '', '', ''];
                    },
                    toEducationArray(item) {
                        if (Array.isArray(item)) return item;  // ["Degree","Institute","Year"]
                        if (item && typeof item === 'object') {
                            return [item.degree || '', item.institution || '', item.year || ''];
                        }
                        return ['', '', ''];
                    }
                },
                render() {
                    const b = this.blocks || {};
                    const PD = resolveComponent('PersonalDetails');
                    const ExpComp = resolveComponent('ExperienceBlock');
                    const EmpComp = resolveComponent('EmployementBlock');
                    const EduComp = resolveComponent('EducationBlock');
                    const SkillsComp = resolveComponent('SkillsBlock');
                    const CertsComp = resolveComponent('CertificatesBlock');

                    const nodes = [];

                    // --- Personal Details ---
                    // expected: first row array [name, title, phone, email, location]
                    if (Array.isArray(b.personal_details) && b.personal_details[0]) {
                        nodes.push(h(PD, { blockData: b.personal_details[0], preview: true }));
                    } else if (b.personal_details && typeof b.personal_details === 'object') {
                        const p = b.personal_details;
                        nodes.push(h(PD, {
                            blockData: [p.full_name || '', p.job_title || '', p.phone || '', p.email || '', p.location || ''],
                            preview: true
                        }));
                    }

                    // --- Summary (this one didn’t have a block component — keep simple) ---
                    if (b.summary?.text) {
                        nodes.push(h('div', { class: 'cv-block summary' }, [
                            h('h3', { class: 'cv-section-title' }, 'Professional Summary'),
                            h('div', null, b.summary.text)
                        ]));
                    }

                    // --- Experience (repeat component per item) ---
                    if (Array.isArray(b.experience) && b.experience.length) {
                        b.experience.forEach(item => {
                            const arr = this.toExperienceArray(item);
                            nodes.push(h(ExpComp, { blockData: arr, preview: true }));
                        });
                    }

                    // --- Employement (repeat component per item) ---
                    if (Array.isArray(b.employement) && b.employement.length) {
                        b.employement.forEach(item => {
                            const arr = this.toEmployementArray(item);
                            nodes.push(h(ExpComp, { blockData: arr, preview: true }));
                        });
                    }

                    // --- Education (repeat component per item) ---
                    if (Array.isArray(b.education) && b.education.length) {
                        b.education.forEach(item => {
                            const arr = this.toEducationArray(item);
                            nodes.push(h(EduComp, { blockData: arr, preview: true }));
                        });
                    }

                    // --- Skills (component 3 items dikhata hai) ---
                    if (Array.isArray(b.skills) && b.skills.length) {
                        const three = [b.skills[0] || '', b.skills[1] || '', b.skills[2] || ''];
                        nodes.push(h(SkillsComp, { blockData: three, preview: true }));
                    }

                    // --- Certificates (component 1 li dikhata hai; repeat per item) ---
                    if (Array.isArray(b.certificates) && b.certificates.length) {
                        b.certificates.forEach(item => {
                            // If raw is like ["Title","Org","Year"] pass directly, else map object
                            const arr = Array.isArray(item)
                                ? [item[0] || '', item[1] || '', item[2] || '']
                                : [item.title || '', item.org || item.organization || '', item.year || ''];
                            nodes.push(h(CertsComp, { blockData: arr, preview: true }));
                        });
                    }

                    return h('div', { class: 'resume-page ats-clean' }, nodes);
                }
            };

            const mountPoint = document.getElementById('pdf-sandbox');
            mountPoint.innerHTML = '';
            const app = createApp(ResumeRoot, { blocks });
            app.mount(mountPoint);
            await nextTick();
            const html = mountPoint.innerHTML;
            app.unmount();
            return html;
        },

        buildPlainHtmlFromBlocks(b) {
            // b = normalized blocks (but with arrays like you showed)
            let html = `<div class="resume-page">`;

            // Personal Details: expect first row: [name, title, phone, email, location]
            if (Array.isArray(b.personal_details) && b.personal_details[0]) {
                const p = b.personal_details[0];
                const fullName = p[0] || '';
                const title = p[1] || '';
                const phone = p[2] || '';
                const email = p[3] || '';
                const loc = p[4] || '';
                html += `<section class="section personal-details">
      <h1 style="margin:0 0 6px 0;">${this._esc(fullName)}</h1>
      <div style="color:#555;">
        ${[title, phone, email, loc].filter(Boolean).map(this._esc).join(' • ')}
      </div>
    </section>`;
            }

            // Summary (optional)
            if (b.summary?.text) {
                html += `<section class="section summary">
      <h2 style="margin:10px 0 4px;">Professional Summary</h2>
      <p>${this._esc(b.summary.text)}</p>
    </section>`;
            }

            // Experience: each item like ["BD","SC","feb 2025 - present","bhoot badiya h"]
            if (Array.isArray(b.experience) && b.experience.length) {
                html += `<section class="section experience">
      <h2 style="margin:10px 0 4px;">Experience</h2>`;
                b.experience.forEach(row => {
                    const title = (row && row[0]) || '';
                    const company = (row && row[1]) || '';
                    const dates = (row && row[2]) || '';
                    const summary = (row && row[3]) || '';
                    html += `<div class="item" style="margin:6px 0;">
        <strong>${this._esc(title)}</strong> — ${this._esc(company)}
        ${dates ? `<span style="color:#555;"> (${this._esc(dates)})</span>` : ''}
        ${summary ? `<div>${this._esc(summary)}</div>` : ''}
      </div>`;
                });
                html += `</section>`;
            }

            // Employement:
            if (Array.isArray(b.employement) && b.employement.length) {
                html += `<section class="section employement">
      <h2 style="margin:10px 0 4px;">Employement</h2>`;
                b.employement.forEach(row => {
                    const title = (row && row[0]) || '';
                    const company = (row && row[1]) || '';
                    const dates = (row && row[2]) || '';
                    const summary = (row && row[3]) || '';
                    html += `<div class="item" style="margin:6px 0;">
        <strong>${this._esc(title)}</strong> — ${this._esc(company)}
        ${dates ? `<span style="color:#555;"> (${this._esc(dates)})</span>` : ''}
        ${summary ? `<div>${this._esc(summary)}</div>` : ''}
      </div>`;
                });
                html += `</section>`;
            }

            // Education: each item like ["MBA","SGVU","2022-2024"]
            if (Array.isArray(b.education) && b.education.length) {
                html += `<section class="section education">
      <h2 style="margin:10px 0 4px;">Education</h2>`;
                b.education.forEach(row => {
                    const degree = (row && row[0]) || '';
                    const inst = (row && row[1]) || '';
                    const year = (row && row[2]) || '';
                    html += `<div class="item" style="margin:6px 0;">
        <strong>${this._esc(degree)}</strong> — ${this._esc(inst)}
        ${year ? `<span style="color:#555;"> (${this._esc(year)})</span>` : ''}
      </div>`;
                });
                html += `</section>`;
            }

            // Skills: ["1","2","3"]
            if (Array.isArray(b.skills) && b.skills.length) {
                html += `<section class="section skills">
      <h2 style="margin:10px 0 4px;">Skills</h2>
      <div>${b.skills.map(this._esc).join(' • ')}</div>
    </section>`;
            }

            // Certificates: ["1","2","2025"]
            if (Array.isArray(b.certificates) && b.certificates.length) {
                html += `<section class="section certificates">
      <h2 style="margin:10px 0 4px;">Certificates</h2>
      <ul style="margin:4px 0 0 16px;">
        ${b.certificates.map(c => `<li>${this._esc(c)}</li>`).join('')}
      </ul>
    </section>`;
            }

            html += `</div>`;
            return html;
        },

        _esc(s) {
            return String(s ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        },


        downloadAtsPdf(cv) {
            const dd = this._docDefinitionFromBlocks(cv); // document definition
            const fileName = (cv.name || cv.title || 'CV') + '.pdf';
            pdfMake.createPdf(dd).download(fileName);
        },

        _docDefinitionFromBlocks(cv) {
            const b = cv.blocks || {};
            const pd = b.personal_details || {};
            const summary = b.summary?.text || '';
            const exp = Array.isArray(b.experience) ? b.experience : [];
            const emp = Array.isArray(b.employement) ? b.employement : [];
            const ed = Array.isArray(b.education) ? b.education : [];
            const skills = Array.isArray(b.skills) ? b.skills.filter(Boolean) : [];
            const certs = Array.isArray(b.certificates) ? b.certificates.filter(Boolean) : [];

            const content = [];

            // Header
            const headerLine = [pd.full_name || '', pd.email || '', pd.phone || '', pd.location || '']
                .filter(Boolean).join(' • ');
            if (headerLine) content.push({ text: headerLine, style: 'header' });

            // Summary
            if (summary) {
                content.push({ text: 'Professional Summary', style: 'h2' });
                content.push({ text: summary, margin: [0, 2, 0, 8] });
            }

            // Experience
            if (exp.length) {
                content.push({ text: 'Experience', style: 'h2' });
                exp.forEach(e => {
                    const title = [e.title, e.company].filter(Boolean).join(' — ');
                    const dates = [e.start, e.end || 'Present'].filter(Boolean).join(' - ');
                    if (title) content.push({ text: title, style: 'itemTitle' });
                    if (dates) content.push({ text: dates, style: 'muted' });
                    if (e.summary) content.push({ text: e.summary, margin: [0, 2, 0, 0] });
                    if (Array.isArray(e.bullets) && e.bullets.length) {
                        content.push({
                            ul: e.bullets.filter(Boolean),
                            margin: [0, 2, 0, 6]
                        });
                    } else {
                        content.push({ text: '', margin: [0, 0, 0, 6] });
                    }
                });
            }

            // Experience
            if (emp.length) {
                content.push({ text: 'Employement', style: 'h2' });
                exp.forEach(e => {
                    const title = [e.title, e.company].filter(Boolean).join(' — ');
                    const dates = [e.start, e.end || 'Present'].filter(Boolean).join(' - ');
                    if (title) content.push({ text: title, style: 'itemTitle' });
                    if (dates) content.push({ text: dates, style: 'muted' });
                    if (e.summary) content.push({ text: e.summary, margin: [0, 2, 0, 0] });
                    if (Array.isArray(e.bullets) && e.bullets.length) {
                        content.push({
                            ul: e.bullets.filter(Boolean),
                            margin: [0, 2, 0, 6]
                        });
                    } else {
                        content.push({ text: '', margin: [0, 0, 0, 6] });
                    }
                });
            }

            // Education
            if (ed.length) {
                content.push({ text: 'Education', style: 'h2' });
                ed.forEach(e => {
                    const line = [e.degree, e.institution].filter(Boolean).join(' — ');
                    const year = e.year ? `(${e.year})` : '';
                    content.push({ text: [line, year].filter(Boolean).join(' '), style: 'itemTitle', margin: [0, 0, 0, 2] });
                    if (e.details) content.push({ text: e.details, margin: [0, 0, 0, 6] });
                });
            }

            // Skills
            if (skills.length) {
                content.push({ text: 'Skills', style: 'h2' });
                content.push({ text: skills.join(' • '), margin: [0, 2, 0, 6] });
            }

            // Certificates
            if (certs.length) {
                content.push({ text: 'Certificates', style: 'h2' });
                content.push({ ul: certs, margin: [0, 2, 0, 0] });
            }

            return {
                pageSize: 'A4',
                pageMargins: [28, 28, 28, 28],
                content,
                styles: {
                    header: { fontSize: 16, bold: true, margin: [0, 0, 0, 8] },
                    h2: { fontSize: 12, bold: true, margin: [0, 10, 0, 4] },
                    itemTitle: { bold: true },
                    muted: { color: '#666', italics: true }
                },
                defaultStyle: {
                    fontSize: 10,
                    lineHeight: 1.2
                }
            };
        },
        async downloadServerPdf(cv) {
            const res = await fetch(`/api/cv/${cv.id}/pdf`);
            if (!res.ok) { alert('PDF failed'); return; }
            const blob = await res.blob();
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url; a.download = (cv.name || cv.title || 'CV') + '.pdf';
            document.body.appendChild(a); a.click(); a.remove();
            URL.revokeObjectURL(url);
        },

        async downloadClientPdf(cv) {
            try {
                // 1) Build the filled HTML for this CV only
                const templateHtml = cv.template?.template_html || '';     // if you store raw template HTML
                const html = this.generateFilledHtml(templateHtml, cv.blocks);

                // 2) Put into hidden sandbox
                const sandbox = document.getElementById('pdf-export-sandbox');
                sandbox.innerHTML = ''; // clear
                // Wrap in a single page root to control width
                const page = document.createElement('div');
                page.className = 'resume-page'; // your CSS targets .resume-page
                page.style.width = '794px';     // A4 width (portrait) @ ~96dpi
                page.style.minHeight = '1123px';// A4 height
                page.style.background = '#fff';
                page.style.padding = '0';
                page.innerHTML = html;
                sandbox.appendChild(page);

                // 3) Ensure template/dashboard CSS is present (you already call addTemplateCssLinks)
                // If template-specific CSS path exists, optionally add it here as well:
                // await this.ensureCssLoaded(cv.template?.template_css_file_path);

                // 4) Wait for images & webfonts so layout is final
                await this._waitForAssets(page);

                // 5) Render to canvas at higher scale for sharp PDF
                const canvas = await html2canvas(page, {
                    scale: 2,           // crisp text
                    useCORS: true,      // allow template images from same origin/CDN
                    backgroundColor: '#ffffff',
                    windowWidth: 794
                });

                // 6) Slice canvas into A4 pages and push to jsPDF
                const imgData = canvas.toDataURL('image/jpeg', 0.98);
                const pdf = new jsPDF('p', 'pt', 'a4'); // 72pt per inch
                const a4w = pdf.internal.pageSize.getWidth();   // 595.28pt
                const a4h = pdf.internal.pageSize.getHeight();  // 841.89pt

                // canvas pixel size
                const pxW = canvas.width;
                const pxH = canvas.height;

                // convert px->pt for width scaling
                const ratio = a4w / pxW;
                const imgHpt = pxH * ratio;

                if (imgHpt <= a4h) {
                    // Single page
                    pdf.addImage(imgData, 'JPEG', 0, 0, a4w, imgHpt);
                } else {
                    // Multi-page slicing
                    let remaining = imgHpt;
                    let y = 0;
                    const pageHeightPx = a4h / ratio; // how many px fit per A4 page at our scale

                    while (remaining > 0) {
                        const pageCanvas = document.createElement('canvas');
                        pageCanvas.width = pxW;
                        pageCanvas.height = Math.min(pageHeightPx, pxH - (y / ratio));
                        const ctx = pageCanvas.getContext('2d');

                        // Draw slice
                        ctx.drawImage(canvas, 0, y, pxW, pageCanvas.height, 0, 0, pxW, pageCanvas.height);

                        const pageImg = pageCanvas.toDataURL('image/jpeg', 0.98);
                        if (y === 0) {
                            pdf.addImage(pageImg, 'JPEG', 0, 0, a4w, pageCanvas.height * ratio);
                        } else {
                            pdf.addPage();
                            pdf.addImage(pageImg, 'JPEG', 0, 0, a4w, pageCanvas.height * ratio);
                        }

                        y += pageCanvas.height;
                        remaining -= a4h;
                    }
                }

                pdf.save((this._safe(this._cvTitle(cv)) || 'my-cv') + '.pdf');
            } catch (e) {
                console.error('PDF export failed:', e);
                alert('PDF banate waqt error aaya.');
            }
        },

        // OPTIONAL: ensure external CSS file is loaded before capture
        async ensureCssLoaded(href) {
            if (!href) return;
            const existing = Array.from(document.styleSheets).find(s => (s.href || '').includes(href));
            if (existing) return;

            await new Promise((resolve, reject) => {
                const link = document.createElement('link');
                link.rel = 'stylesheet';
                link.href = href;
                link.onload = () => resolve();
                link.onerror = (e) => reject(e);
                document.head.appendChild(link);
            });
        },

        // Wait for images and fonts so html2canvas captures final layout
        async _waitForAssets(root) {
            const imgs = Array.from(root.querySelectorAll('img'));
            await Promise.all(imgs.map(img => {
                if (img.complete) return Promise.resolve();
                return new Promise(res => {
                    img.onload = img.onerror = () => res();
                });
            }));
            if (document.fonts && document.fonts.ready) {
                try { await document.fonts.ready; } catch { }
            }
            await this.$nextTick();
        },

        _cvTitle(cv) {
            return cv?.name || cv?.title || 'CV';
        },
        _safe(name) {
            return String(name || '').replace(/[^\w\-\.]+/g, '_').slice(0, 60);
        },
        timeAgo(dateStr) {
            if (!dateStr) return '';
            const date = new Date(dateStr);
            const now = new Date();
            const seconds = Math.floor((now - date) / 1000);

            const intervals = [
                { label: 'year', seconds: 31536000 },
                { label: 'month', seconds: 2592000 },
                { label: 'day', seconds: 86400 },
                { label: 'hour', seconds: 3600 },
                { label: 'minute', seconds: 60 },
            ];

            for (const interval of intervals) {
                const count = Math.floor(seconds / interval.seconds);
                if (count >= 1) {
                    return `Edited ${count} ${interval.label}${count > 1 ? 's' : ''} ago`;
                }
            }
            return 'Edited just now';
        },
        formatCreatedDate(dateStr) {
            if (!dateStr) return '';
            const date = new Date(dateStr);
            const options = { year: 'numeric', month: 'short', day: 'numeric' };
            // "Jun 11, 2025"
            return `Created on ${date.toLocaleDateString('en-US', options)}`;
        },
        editCoverLetterName(cl) {
            this.selectedCoverLetter = cl;
            this.showCoverLetterNameModal = true;
        },

        async updateCoverLetterName(newName) {
            if (!this.selectedCoverLetter) return;
            try {
                await axios.put(`/api/cover-letters/${this.selectedCoverLetter.id}`, {
                    cover_letter_name: newName
                });
                this.selectedCoverLetter.cover_letter_name = newName; // UI update
                this.showCoverLetterNameModal = false;
            } catch (err) {
                console.error("Failed to update cover letter name:", err);
            }
        },
        generateFilledHtml(templateHtml, blocks) {
            const parser = new DOMParser();
            const doc = parser.parseFromString(templateHtml, 'text/html');

            if (!blocks || !Array.isArray(blocks)) return doc.body.innerHTML;

            blocks.forEach(block => {
                const section = doc.getElementById('block-' + block.block_type);
                if (!section) return;

                let blockData;
                try {
                    blockData = typeof block.block_data === 'string'
                        ? JSON.parse(block.block_data)
                        : block.block_data;
                } catch (e) {
                    console.error(`Failed to parse block data for ${block.block_type}`, e);
                    return;
                }

                const wrapper = section.querySelector('ul, div');
                if (!wrapper) return;

                wrapper.innerHTML = '';

                blockData.forEach(row => {
                    if (wrapper.tagName === 'UL') {
                        row.forEach(item => {
                            const li = document.createElement('li');
                            li.textContent = item;
                            wrapper.appendChild(li);
                        });
                    } else if (wrapper.tagName === 'DIV') {
                        const rowDiv = document.createElement('div');
                        row.forEach(item => {
                            const p = document.createElement('p');
                            p.textContent = item;
                            rowDiv.appendChild(p);
                        });
                        wrapper.appendChild(rowDiv);
                    } else {
                        const p = section.querySelector('p');
                        if (p) p.textContent = row[0];
                    }
                });
            });

            return doc.body.innerHTML;
        },

        // ---- Build pdfMake docDefinition (ATS-friendly) ----
        makeATSDefinition(cv) {
            const blocks = Array.isArray(cv?.blocks) ? cv.blocks : [];
            const content = [];
            const styles = this._pdfStyles();

            // Parse helper
            const parse = (b) => {
                try { return (JSON.parse(b.block_data) || [])[0] || {}; }
                catch { return {}; }
            };

            // HEADER (assumes a header block_type; tweak as per your schema)
            const header = blocks.find(b => b.block_type === 'header');
            if (header) {
                const d = parse(header);
                const fullName = d.name || d.full_name || '';
                const title = d.title || d.role || '';
                const contacts = [
                    d.email, d.phone, d.location,
                    Array.isArray(d.links) ? d.links.join(' · ') : (d.website || '')
                ].filter(Boolean).join('  |  ');

                if (fullName) content.push({ text: fullName, style: 'name' });
                if (title) content.push({ text: title, style: 'headline' });
                if (contacts) content.push({ text: contacts, style: 'contact' });

                content.push({ text: '', margin: [0, 6] }); // small spacer
            }

            // SUMMARY
            const summary = blocks.find(b => ['summary', 'objective', 'about'].includes(b.block_type));
            if (summary) {
                const d = parse(summary);
                const text = d.text || d.summary || '';
                if (text) {
                    content.push({ text: 'SUMMARY', style: 'sectionTitle' });
                    content.push({ text, style: 'para' });
                    content.push({ text: '', margin: [0, 6] });
                }
            }

            // EXPERIENCE (array of jobs)
            const exp = blocks.find(b => ['experience', 'work', 'employment'].includes(b.block_type));
            if (exp) {
                const d = parse(exp);
                const jobs = Array.isArray(d.items) ? d.items : [];
                if (jobs.length) {
                    content.push({ text: 'EXPERIENCE', style: 'sectionTitle' });
                    jobs.forEach(job => {
                        const line1 = [job.role, job.title].find(Boolean) || '';
                        const line2 = [job.company, job.organization].filter(Boolean).join(' • ');
                        const loc = job.location ? ` • ${job.location}` : '';
                        const dates = [job.start_date, job.end_date || 'Present'].filter(Boolean).join(' – ');

                        if (line1 || line2 || dates) {
                            content.push({
                                columns: [
                                    { width: '*', text: [{ text: line1, style: 'jobTitle' }, line1 && line2 ? ' at ' : '', { text: line2, style: 'company' }, loc], margin: [0, 0, 0, 2] },
                                    { width: 'auto', text: dates, style: 'dates', alignment: 'right' }
                                ],
                                columnGap: 10
                            });
                        }

                        if (Array.isArray(job.bullets) && job.bullets.length) {
                            content.push({ ul: job.bullets.filter(Boolean), style: 'bullet' });
                        } else if (job.description) {
                            content.push({ text: job.description, style: 'para' });
                        }

                        content.push({ text: '', margin: [0, 6] });
                    });
                }
            }

            // EDUCATION
            const edu = blocks.find(b => ['education', 'academics'].includes(b.block_type));
            if (edu) {
                const d = parse(edu);
                const list = Array.isArray(d.items) ? d.items : [];
                if (list.length) {
                    content.push({ text: 'EDUCATION', style: 'sectionTitle' });
                    list.forEach(ed => {
                        const degree = [ed.degree, ed.program].find(Boolean) || '';
                        const inst = ed.institution || ed.university || '';
                        const dates = [ed.start_date, ed.end_date].filter(Boolean).join(' – ');
                        const line = [degree, inst].filter(Boolean).join(' — ');
                        if (line) content.push({ text: line, style: 'boldLine' });
                        if (ed.score || ed.grade) content.push({ text: `Score: ${ed.score || ed.grade}`, style: 'para' });
                        if (dates) content.push({ text: dates, style: 'dates' });
                        content.push({ text: '', margin: [0, 6] });
                    });
                }
            }

            // SKILLS
            const skills = blocks.find(b => ['skills', 'tech_skills'].includes(b.block_type));
            if (skills) {
                const d = parse(skills);
                const flat = Array.isArray(d.items) ? d.items : (Array.isArray(d.keywords) ? d.keywords : []);
                if (flat.length) {
                    content.push({ text: 'SKILLS', style: 'sectionTitle' });
                    content.push({ text: flat.join(' · '), style: 'para' });
                    content.push({ text: '', margin: [0, 6] });
                } else if (d.groups && Array.isArray(d.groups)) {
                    content.push({ text: 'SKILLS', style: 'sectionTitle' });
                    d.groups.forEach(g => {
                        if (!g || !g.name) return;
                        const line = `${g.name}: ${(g.items || []).join(', ')}`;
                        content.push({ text: line, style: 'para' });
                    });
                    content.push({ text: '', margin: [0, 6] });
                }
            }

            // PROJECTS (optional)
            const proj = blocks.find(b => ['projects', 'portfolio'].includes(b.block_type));
            if (proj) {
                const d = parse(proj);
                const items = Array.isArray(d.items) ? d.items : [];
                if (items.length) {
                    content.push({ text: 'PROJECTS', style: 'sectionTitle' });
                    items.forEach(p => {
                        if (!p) return;
                        const title = p.title || p.name || '';
                        const link = p.link || p.url || '';
                        if (title) {
                            content.push({ text: title, style: 'boldLine' });
                        }
                        if (link) {
                            content.push({ text: link, link, style: 'link' });
                        }
                        if (p.description) content.push({ text: p.description, style: 'para' });
                        if (Array.isArray(p.bullets) && p.bullets.length) {
                            content.push({ ul: p.bullets.filter(Boolean), style: 'bullet' });
                        }
                        content.push({ text: '', margin: [0, 6] });
                    });
                }
            }

            // FALLBACK: any remaining blocks → dump simple text (keeps ATS-safe)
            const used = new Set(['header', 'summary', 'objective', 'about', 'experience', 'work', 'employment', 'education', 'academics', 'skills', 'tech_skills', 'projects', 'portfolio']);
            blocks.filter(b => !used.has(b.block_type)).forEach(b => {
                const d = parse(b);
                const pretty = this._fallbackPrettyText(d);
                if (pretty) {
                    content.push({ text: b.block_type.toUpperCase(), style: 'sectionTitle' });
                    content.push({ text: pretty, style: 'para' });
                    content.push({ text: '', margin: [0, 6] });
                }
            });

            return {
                pageSize: 'A4',
                pageMargins: [24, 28, 24, 28],
                defaultStyle: { font: 'Roboto', fontSize: 10, lineHeight: 1.15 },
                styles,
                content
            };
        },
        goToSelectCountry() {
            this.$router.push("/select-country");
        },
        // ---- Helpers ----
        _pdfStyles() {
            return {
                name: { fontSize: 18, bold: true, margin: [0, 0, 0, 2] },
                headline: { fontSize: 11, bold: true, color: '#333', margin: [0, 0, 0, 2] },
                contact: { fontSize: 9, color: '#444' },
                sectionTitle: { fontSize: 11, bold: true, margin: [0, 6, 0, 4], color: '#111' },
                para: { fontSize: 10, color: '#111' },
                boldLine: { fontSize: 10, bold: true, margin: [0, 0, 0, 1] },
                jobTitle: { bold: true },
                company: { bold: false },
                dates: { fontSize: 9, color: '#555' },
                bullet: { margin: [0, 0, 0, 4] },
                link: { color: '#1a0dab', decoration: 'underline' }
            };
        },
        _fallbackPrettyText(obj) {
            try {
                const lines = [];
                Object.keys(obj || {}).forEach(k => {
                    const v = obj[k];
                    if (v == null || v === '') return;
                    if (Array.isArray(v)) lines.push(`${this._label(k)}: ${v.join(', ')}`);
                    else if (typeof v === 'object') lines.push(`${this._label(k)}: ${Object.values(v).join(' ')}`);
                    else lines.push(`${this._label(k)}: ${v}`);
                });
                return lines.join('\n');
            } catch { return ''; }
        },
        _label(k) { return String(k).replace(/_/g, ' ').replace(/\b\w/g, s => s.toUpperCase()); },
        _cvTitle(dd) {
            const first = dd?.content?.find?.(x => x?.style === 'name');
            return first?.text || 'My CV';
        },
        _safe(s) { return String(s || '').replace(/[^\w\-]+/g, '_'); }

    }
};

/**
 * For correct path resolving in Vite + Laravel (public assets)
 * Use the helper below for all image, css, or JS asset URLs.
 */

</script>

<!-- Style imports are handled globally in Vite. Don't import CSS here. -->
<style>
/* sirf dashboard card ke liye scale */
.your-cvs-card-img .cv-wrap-new {
    transform: scale(.2);
    /* ya translate/zoom jo bhi tha */
    transform-origin: top left;
}

.popup-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    display: flex;
    align-items: center;
    justify-content: center;
}

.popup-box {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    width: 500px;
    max-width: 90%;
}

.cv-wrap-new {
    padding: 30px;
}

.skill-list {
    padding-left: 12px !important;
    margin-left: 0 !important;
}

.your-cvs-card-wrap-normal {
    --g: 4px;
    --b: 5px
}

/*
.your-cvs-card-wrap-normal::after {
    --g: 4px;
    --b: 5px;
    --c: #1786fc;
    padding: calc(var(--g) + var(--b));
    --_c: #0000 0 25%, var(--c) 0 50%;
    --_g1: repeating-linear-gradient(90deg, var(--_c)) repeat-x;
    --_g2: repeating-linear-gradient(180deg, var(--_c)) repeat-y;
    background: var(--_g1) var(--_p, 25%) 0, var(--_g2) 0 var(--_p, 125%), var(--_g1) var(--_p, 125%) 100%, var(--_g2) 100% var(--_p, 25%);
    background-size: 200% var(--b), var(--b) 200%;
    cursor: pointer;
    filter: grayscale(50%);
    transition: .3s;
    opacity: 0;
    position: absolute;
    left: 0;
    right: 0;
    top: 0;
    bottom: 0;
    height: 100%;
    width: 100%;
    content: "";
} */

/* .your-cvs-card-wrap-normal {
    padding: 4px;
    position: relative;
} */

.your-cvs-card-wrap-normal:hover::after {
    --_p: 75%;
    filter: grayscale(0%);
    opacity: 1;
}

.build-your.cv-wrap-build.build-last-edit .cv-card-wrap .cv-card-wrap-section .cv-card-item {
    transition: .8s;
}

.build-your.cv-wrap-build.build-last-edit .cv-card-wrap .cv-card-wrap-section .cv-card-item:hover {
    box-shadow: 0 0 0 .2rem #3e55f975;
    border-color: #3e55f94d !important;
}

.your-cvs-card {
    transition: all .8s;
}

.your-cvs-card:hover {
    box-shadow: 0 0 0 .2rem #3e55f975;
    border-color: #3e55f975 !important;
}

.your-cvs-card .your-cvs-info {
    margin-bottom: 15px;
}

.cover-letter-list-wrap .your-cover-col {
    margin-bottom: 22px;
}


.delete-popup-popup .popup-title {
    font-size: 28px;
    margin-bottom: 0;
    font-weight: 700;
    font-family: "Red Hat Display";
    color: #000;
}
 
.delete-popup-popup .swal2-html-container {
    padding-top: 5px;
    color: #000;
}
 
.delete-popup-popup .btn-outline-primary {
    padding: 11px 30px;
}
 
.delete-popup-popup {
    padding: 10px 0 40px;
    border-radius: 13px;
}
 
.delete-popup-popup .swal2-actions {
    margin-top: 30px;
}
</style>