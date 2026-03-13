<template>
    <Head title="General Settings" />
    <AdminLayout>
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title"><h5 class="m-b-10">Pengaturan Umum</h5></div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/dashboard"><i class="feather-home"></i></a></li>
                    <li class="breadcrumb-item">Pengaturan Umum</li>
                </ul>
            </div>
        </div>
        <div class="main-content">
            <div class="row">
                <div class="col-lg-12">
                    <form @submit.prevent="submit">
                        <!-- Site Identity Card -->
                        <div class="card stretch stretch-full mb-4">
                            <div class="card-header">
                                <h5 class="card-title">Site Identity</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label fw-bold small">Application Name</label>
                                        <input type="text" class="form-control form-control-sm" v-model="form.app_name" placeholder="e.g. Digitalinity">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold small">Site Logo</label>
                                        <div v-if="logoPreview" class="mb-2">
                                            <img :src="logoPreview" class="img-fluid rounded border p-2 bg-light" style="max-height: 60px;">
                                        </div>
                                        <input type="file" class="form-control form-control-sm" @input="onLogoChange" accept="image/*">
                                        <small class="text-muted fs-11">Recommended: Transparent PNG, Max 2MB</small>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold small">Favicon</label>
                                        <div v-if="faviconPreview" class="mb-2">
                                            <img :src="faviconPreview" class="rounded border p-1" style="width: 32px; height: 32px;">
                                        </div>
                                        <input type="file" class="form-control form-control-sm" @input="onFaviconChange" accept="image/x-icon,image/png">
                                        <small class="text-muted fs-11">Recommended: 32x32px .ico or .png</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Contact & Promo Card -->
                        <div class="card stretch stretch-full mb-4">
                            <div class="card-header">
                                <h5 class="card-title">Contact & Promotional Info</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold small">Email Address</label>
                                        <input type="email" class="form-control form-control-sm" v-model="form.email" placeholder="e.g. info@digitalinity.com">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold small">Phone Number</label>
                                        <input type="text" class="form-control form-control-sm" v-model="form.phone" placeholder="e.g. +62 8xx xxxx xxxx">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold small">Address</label>
                                        <input type="text" class="form-control form-control-sm" v-model="form.address" placeholder="Physical Address">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold small">Working Hours</label>
                                        <input type="text" class="form-control form-control-sm" v-model="form.working_hours" placeholder="e.g. Mon-Sat, 08:00 - 17:00">
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label fw-bold small text-primary">Main Action / Quote Link</label>
                                        <input type="text" class="form-control form-control-sm border-primary" v-model="form.quote_link" placeholder="e.g. https://wa.me/...">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Social Media Card -->
                        <div class="card stretch stretch-full mb-4">
                            <div class="card-header">
                                <h5 class="card-title">Social Media Links</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold small"><i class="fab fa-facebook me-2 text-primary"></i> Facebook URL</label>
                                        <input type="url" class="form-control form-control-sm" v-model="form.facebook_url">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold small"><i class="fab fa-instagram me-2 text-danger"></i> Instagram URL</label>
                                        <input type="url" class="form-control form-control-sm" v-model="form.instagram_url">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold small"><i class="fab fa-twitter me-2 text-info"></i> Twitter URL</label>
                                        <input type="url" class="form-control form-control-sm" v-model="form.twitter_url">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold small"><i class="fab fa-linkedin me-2 text-primary"></i> LinkedIn URL</label>
                                        <input type="url" class="form-control form-control-sm" v-model="form.linkedin_url">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold small"><i class="fab fa-youtube me-2 text-danger"></i> YouTube URL</label>
                                        <input type="url" class="form-control form-control-sm" v-model="form.youtube_url">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <button type="submit" class="btn btn-primary" :disabled="form.processing">
                                <span class="text-uppercase fw-bold">SIMPAN PENGATURAN</span>
                            </button>
                            <span v-if="form.recentlySuccessful" class="text-success ms-3 animate__animated animate__fadeIn small">Pengaturan berhasil disimpan!</span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { ref } from 'vue'

const props = defineProps({
    settings: Object
})

const logoPreview = ref(props.settings.logo ? '/storage/' + props.settings.logo : null)
const faviconPreview = ref(props.settings.favicon ? '/storage/' + props.settings.favicon : null)

const form = useForm({
    app_name: props.settings.app_name || '',
    logo: null,
    favicon: null,
    email: props.settings.email || '',
    phone: props.settings.phone || '',
    address: props.settings.address || '',
    working_hours: props.settings.working_hours || '',
    quote_link: props.settings.quote_link || '',
    facebook_url: props.settings.facebook_url || '',
    twitter_url: props.settings.twitter_url || '',
    linkedin_url: props.settings.linkedin_url || '',
    youtube_url: props.settings.youtube_url || '',
    instagram_url: props.settings.instagram_url || '',
})

function onLogoChange(e) {
    const file = e.target.files[0]
    if (file) {
        form.logo = file
        logoPreview.value = URL.createObjectURL(file)
    }
}

function onFaviconChange(e) {
    const file = e.target.files[0]
    if (file) {
        form.favicon = file
        faviconPreview.value = URL.createObjectURL(file)
    }
}

function submit() {
    form.post('/manage/general-settings', {
        preserveScroll: true,
        forceFormData: true,
    })
}
</script>
