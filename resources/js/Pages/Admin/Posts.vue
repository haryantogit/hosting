<template>
    <Head title="Berita" />
    <AdminLayout>
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Manajemen Berita</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/dashboard"><i class="feather-home"></i></a></li>
                    <li class="breadcrumb-item">Berita</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items">
                    <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                        <Link href="/manage/posts/create" class="btn btn-primary text-uppercase fw-bold">
                            <i class="feather-plus me-2"></i>
                            TAMBAH BERITA
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <div class="main-content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card stretch stretch-full">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Berita</th>
                                            <th>Kategori</th>
                                            <th>Status</th>
                                            <th>Tanggal</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="post in posts" :key="post.id">
                                            <td>
                                                <div class="hstack gap-3">
                                                    <div class="avatar-image avatar-md rounded" v-if="post.image">
                                                        <img :src="'/storage/' + post.image" alt="post" class="img-fluid">
                                                    </div>
                                                    <div class="avatar-text avatar-md bg-soft-primary text-primary rounded" v-else>
                                                        <i class="feather-file-text"></i>
                                                    </div>
                                                    <div>
                                                        <span class="d-block fw-bold text-dark">{{ post.title }}</span>
                                                        <span class="fs-12 text-muted">Author: {{ post.user ? post.user.name : 'System' }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-soft-secondary text-secondary">{{ post.category ? post.category.name : 'Uncategorized' }}</span>
                                            </td>
                                            <td>
                                                <span v-if="post.is_published" class="badge bg-soft-success text-success">Published</span>
                                                <span v-else class="badge bg-soft-warning text-warning">Draft</span>
                                            </td>
                                            <td>
                                                <span class="fs-12 d-block">{{ post.is_published ? formatDate(post.published_at) : '-' }}</span>
                                                <span class="fs-11 text-muted">{{ post.is_published ? 'Published At' : 'Draft' }}</span>
                                            </td>
                                            <td class="text-end">
                                                <div class="hstack gap-2 justify-content-end">
                                                    <a href="javascript:void(0);" @click="duplicateItem(post.id)" class="avatar-text avatar-md" data-bs-toggle="tooltip" title="Copy/Duplicate">
                                                        <i class="feather-copy"></i>
                                                    </a>
                                                    <Link :href="`/manage/posts/${post.id}/edit`" class="avatar-text avatar-md" data-bs-toggle="tooltip" title="Edit">
                                                        <i class="feather-edit"></i>
                                                    </Link>
                                                    <a href="javascript:void(0);" @click="deleteItem(post.id)" class="avatar-text avatar-md" data-bs-toggle="tooltip" title="Delete">
                                                        <i class="feather-trash-2"></i>
                                                    </a>
                                                    <a :href="`/news/${post.slug}`" target="_blank" class="avatar-text avatar-md" data-bs-toggle="tooltip" title="View Publicly">
                                                        <i class="feather-external-link"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr v-if="!posts.length">
                                            <td colspan="5" class="text-center text-muted py-5">Belum ada berita.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '../../Layouts/AdminLayout.vue'
import { onMounted } from 'vue'

const props = defineProps({
    posts: Array
})

onMounted(() => {
    if (window.bootstrap) {
        // Initialize tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new window.bootstrap.Tooltip(tooltipTriggerEl)
        })
    }
})

function deleteItem(id) {
    Swal.fire({
        title: 'Hapus Berita?',
        text: 'Apakah Anda yakin ingin menghapus berita ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: { confirmButton: 'btn btn-danger me-2', cancelButton: 'btn btn-light' },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/manage/posts/${id}`);
        }
    });
}

function duplicateItem(id) {
    router.post(`/manage/posts/${id}/duplicate`, {}, {
        onSuccess: () => {
            Swal.fire({
                title: 'Berhasil!',
                text: 'Berita berhasil dicopy.',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        }
    });
}

function formatDate(dateString) {
    if (!dateString) return '-'
    const date = new Date(dateString)
    return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' })
}
</script>
