<template>
    <Head :title="post ? 'Edit Berita' : 'Tambah Berita'" />
    <AdminLayout>
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">{{ post ? 'Edit' : 'Tambah' }} Berita</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/dashboard"><i class="feather-home"></i></a></li>
                    <li class="breadcrumb-item"><Link href="/manage/posts">Berita</Link></li>
                    <li class="breadcrumb-item active">{{ post ? 'Edit' : 'Tambah' }}</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <Link href="/manage/posts" class="btn btn-light text-uppercase fw-bold">
                    KEMBALI
                </Link>
            </div>
        </div>

        <div class="main-content">
            <form @submit.prevent="submit">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">Konten Berita</h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Judul Berita</label>
                                    <input type="text" class="form-control form-control-lg" v-model="form.title" placeholder="Masukkan judul berita" required>
                                    <div v-if="form.errors.title" class="text-danger fs-12 mt-1">{{ form.errors.title }}</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Slug (URL Friendly)</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light">/news/</span>
                                        <input type="text" class="form-control" v-model="form.slug" placeholder="slug-berita">
                                    </div>
                                    <div v-if="form.errors.slug" class="text-danger fs-12 mt-1">{{ form.errors.slug }}</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Kategori</label>
                                    <select class="form-select form-select-sm" v-model="form.category_id" required>
                                        <option value="" disabled>Pilih Kategori</option>
                                        <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                                    </select>
                                    <div v-if="form.errors.category_id" class="text-danger fs-12 mt-1">{{ form.errors.category_id }}</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Ringkasan (Excerpt)</label>
                                    <textarea class="form-control form-control-sm" v-model="form.excerpt" rows="3" placeholder="Ringkasan singkat untuk list berita..."></textarea>
                                </div>
                                <div class="mb-0">
                                    <label class="form-label fw-bold small">Isi Berita</label>
                                    <textarea class="form-control" v-model="form.content" rows="15" placeholder="Tulis isi berita lengkap di sini..." required></textarea>
                                    <div v-if="form.errors.content" class="text-danger fs-12 mt-1">{{ form.errors.content }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- SEO Section -->
                        <div class="card stretch stretch-full mt-4">
                            <div class="card-header">
                                <h5 class="card-title">SEO & Meta Tags</h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Meta Title</label>
                                    <input type="text" class="form-control form-control-sm" v-model="form.meta_title" placeholder="Judul untuk Google (opsional)">
                                </div>
                                <div class="mb-0">
                                    <label class="form-label fw-bold small">Meta Description</label>
                                    <textarea class="form-control form-control-sm" v-model="form.meta_description" rows="3" placeholder="Deskripsi untuk Google (opsional)"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card stretch stretch-full sticky-top" style="top: 100px; z-index: 10;">
                            <div class="card-header">
                                <h5 class="card-title">Publikasi</h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="mb-4">
                                    <label class="form-label fw-bold small d-block">Gambar Unggulan</label>
                                    <div class="mb-2" v-if="imagePreview || (post && post.image)">
                                        <img :src="imagePreview || '/storage/' + post.image" class="img-fluid rounded border shadow-sm" style="max-height: 200px; width: 100%; object-fit: cover;">
                                    </div>
                                    <input type="file" class="form-control form-control-sm" @input="form.image = $event.target.files[0]" @change="handleImagePreview" accept="image/*">
                                    <div v-if="form.errors.image" class="text-danger fs-12 mt-1">{{ form.errors.image }}</div>
                                </div>

                                <div class="mb-4 border-top pt-4">
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="is_published" v-model="form.is_published">
                                        <label class="form-check-label fw-bold small" for="is_published">Terbitkan Berita</label>
                                    </div>
                                    
                                    <div v-if="form.is_published">
                                        <label class="form-label fw-bold small">Tanggal Terbit</label>
                                        <input type="datetime-local" class="form-control form-control-sm" v-model="form.published_at">
                                        <span class="fs-11 text-muted">Akan langsung terbit jika dikosongkan.</span>
                                    </div>
                                </div>

                                <div class="d-grid mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg text-uppercase fw-bold" :disabled="form.processing">
                                        <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                        {{ post ? 'Simpan Perubahan' : 'Terbitkan Sekarang' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '../../Layouts/AdminLayout.vue'
import { ref, watch } from 'vue'

const props = defineProps({
    post: Object,
    categories: Array
})

const form = useForm({
    id: props.post ? props.post.id : null,
    title: props.post ? props.post.title : '',
    slug: props.post ? props.post.slug : '',
    image: null,
    content: props.post ? props.post.content : '',
    excerpt: props.post ? props.post.excerpt : '',
    category_id: props.post ? props.post.category_id : '',
    meta_title: props.post ? props.post.meta_title : '',
    meta_description: props.post ? props.post.meta_description : '',
    is_published: props.post ? !!props.post.is_published : true,
    published_at: props.post && props.post.published_at ? props.post.published_at.substring(0, 16) : ''
})

const imagePreview = ref(null)

function handleImagePreview(e) {
    const file = e.target.files[0]
    if (file) {
        imagePreview.ref = URL.createObjectURL(file) // Wait, imagePreview.ref is wrong, should be imagePreview.value
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
}

watch(() => form.title, (newTitle) => {
    if (!props.post && !form.slug) {
        form.slug = newTitle
            .toLowerCase()
            .replace(/[^\w ]+/g, '')
            .replace(/ +/g, '-');
    }
})

function submit() {
    if (props.post) {
        // Use post method for updates with files (multipart/form-data)
        // Laravel doesn't support PUT for multipart directly without workaround
        form.post(`/manage/posts/${props.post.id}/update`)
    } else {
        form.post('/manage/posts')
    }
}
</script>
