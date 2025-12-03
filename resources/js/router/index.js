import { createRouter, createWebHistory } from 'vue-router'

import CountryList from '../components/country/CountryList.vue'
import TemplateSelection from '../components/template/TemplateSelection.vue'
import TemplatePreview from '../components/template/TemplatePreview.vue'
import CVEditor from '../components/cv/CVEditor.vue'
import CVDashboard from '../components/cv/CVDashboard.vue';
import CoverLetterModal from '../components/cv/CoverLetterModal.vue'


const routes = [
    { path: '/select-country', component: CountryList },
    { path: '/select-template/:country_id', component: TemplateSelection },
    { path: '/preview-template/:template_id', component: TemplatePreview },
    { path: '/editor/:template_id', name: 'CVEditor', component: CVEditor },
    { path: '/dashboard', component: CVDashboard },
    { path: '/download-cover-letter/:id', name: 'DownloadCoverLetter', component: CoverLetterModal, props: true },
]

const router = createRouter({
    history: createWebHistory(),
    routes
})

export default router
