<template>
    <Head title="Header Settings" />
    <AdminLayout>
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title"><h5 class="m-b-10">Header & Social Settings</h5></div>
                <ul class="breadcrumb"><li class="breadcrumb-item"><a href="/dashboard"><i class="feather-home"></i></a></li><li class="breadcrumb-item">Header Settings</li></ul>
            </div>
        </div>
        <div class="main-content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">General Contact & Promotional Info</h5>
                        </div>
                        <div class="card-body">
                            <form @submit.prevent="submit">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email Address</label>
                                        <input type="email" class="form-control" v-model="form.email" placeholder="e.g. info@example.com">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Phone Number</label>
                                        <input type="text" class="form-control" v-model="form.phone" placeholder="e.g. +208-6666-0112">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Address</label>
                                        <input type="text" class="form-control" v-model="form.address" placeholder="e.g. Main Street, Melbourne, Australia">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Working Hours</label>
                                        <input type="text" class="form-control" v-model="form.working_hours" placeholder="e.g. Mon-Friday, 09am - 05pm">
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Get A Quote Link (Optional)</label>
                                        <input type="text" class="form-control" v-model="form.quote_link" placeholder="e.g. /contact">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Promotional / Offer Text</label>
                                    <textarea class="form-control" v-model="form.offer_text" rows="2" placeholder="e.g. Special Offer: Starting at $3.49/mo for a Limited time"></textarea>
                                </div>
                                
                                <hr class="my-4">
                                <h5 class="mb-3">Social Media Links</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label"><i class="fab fa-facebook me-2 text-primary"></i> Facebook URL</label>
                                        <input type="url" class="form-control" v-model="form.facebook_url">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label"><i class="fab fa-twitter me-2 text-info"></i> Twitter URL</label>
                                        <input type="url" class="form-control" v-model="form.twitter_url">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label"><i class="fab fa-linkedin me-2 text-primary"></i> LinkedIn URL</label>
                                        <input type="url" class="form-control" v-model="form.linkedin_url">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label"><i class="fab fa-youtube me-2 text-danger"></i> YouTube URL</label>
                                        <input type="url" class="form-control" v-model="form.youtube_url">
                                    </div>
                                </div>
                                
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary" :disabled="form.processing">
                                        <i class="feather-save me-2"></i> Save Settings
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'

const props = defineProps({
    settings: Object
})

const form = useForm({
    email: props.settings.email || '',
    phone: props.settings.phone || '',
    address: props.settings.address || '',
    working_hours: props.settings.working_hours || '',
    offer_text: props.settings.offer_text || '',
    quote_link: props.settings.quote_link || '',
    facebook_url: props.settings.facebook_url || '',
    twitter_url: props.settings.twitter_url || '',
    linkedin_url: props.settings.linkedin_url || '',
    youtube_url: props.settings.youtube_url || '',
})

function submit() {
    form.post(route('admin.header-settings.update'), {
        preserveScroll: true
    })
}
</script>
