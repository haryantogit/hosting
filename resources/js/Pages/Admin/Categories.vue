<template>
    <Head title="Categories" />
    <AdminLayout>
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Kategori Berita</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/dashboard"><i class="feather-home"></i></a></li>
                    <li class="breadcrumb-item">Kategori</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items">
                    <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                        <button class="btn btn-primary" @click="openModal()">
                            <i class="feather-plus me-2"></i>
                            <span class="text-uppercase fw-bold">TAMBAH KATEGORI</span>
                        </button>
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
                                            <th>Nama Kategori</th>
                                            <th>Slug</th>
                                            <th>Jumlah Berita</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="category in categories" :key="category.id">
                                            <td>
                                                <div class="hstack gap-3">
                                                    <div class="avatar-text avatar-md bg-soft-primary text-primary">
                                                        {{ category.name.charAt(0).toUpperCase() }}
                                                    </div>
                                                    <div>
                                                        <span class="d-block fw-bold text-dark">{{ category.name }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <code class="text-primary">{{ category.slug }}</code>
                                            </td>
                                            <td>
                                                <span class="badge bg-soft-info text-info">{{ category.posts_count }} Berita</span>
                                            </td>
                                            <td class="text-end">
                                                <div class="hstack gap-2 justify-content-end">
                                                    <a href="javascript:void(0);" class="avatar-text avatar-md" @click="openModal(category)" data-bs-toggle="tooltip" title="Edit">
                                                        <i class="feather-edit"></i>
                                                    </a>
                                                    <a href="javascript:void(0);" class="avatar-text avatar-md" @click="deleteItem(category.id)" data-bs-toggle="tooltip" title="Delete">
                                                        <i class="feather-trash-2"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr v-if="!categories.length">
                                            <td colspan="4" class="text-center text-muted py-5">Belum ada kategori.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Modal -->
        <Teleport to="body">
            <div class="modal fade" id="formModal" tabindex="-1" ref="modalRef" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form @submit.prevent="submit">
                            <div class="modal-header">
                                <h5 class="modal-title text-uppercase fw-bold">{{ form.id ? 'Edit' : 'Tambah' }} Kategori</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Nama Kategori</label>
                                    <input type="text" class="form-control" v-model="form.name" placeholder="Masukkan nama kategori" required>
                                    <div v-if="form.errors.name" class="text-danger fs-12 mt-1">{{ form.errors.name }}</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Slug (Opsional)</label>
                                    <input type="text" class="form-control" v-model="form.slug" placeholder="nama-kategori-slug">
                                    <div v-if="form.errors.slug" class="text-danger fs-12 mt-1">{{ form.errors.slug }}</div>
                                    <span class="fs-11 text-muted">Biarkan kosong untuk otomatis buat dari nama.</span>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">BATAL</button>
                                <button type="submit" class="btn btn-primary" :disabled="form.processing">
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                    <span class="text-uppercase fw-bold">SIMPAN</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </Teleport>
    </AdminLayout>
</template>

<script setup>
import { Head, useForm, router } from '@inertiajs/vue3'
import AdminLayout from '../../Layouts/AdminLayout.vue'
import { ref, onMounted } from 'vue'

const props = defineProps({
    categories: Array
})

const modalRef = ref(null)
let bsModal = null

const form = useForm({
    id: null,
    name: '',
    slug: ''
})

onMounted(() => {
    if (window.bootstrap) {
        bsModal = new window.bootstrap.Modal(modalRef.value)
    }
})

function openModal(item = null) {
    if (item) {
        form.id = item.id
        form.name = item.name
        form.slug = item.slug
    } else {
        form.reset()
        form.id = null
    }
    bsModal.show()
}

function submit() {
    if (form.id) {
        form.put(`/manage/categories/${form.id}`, {
            onSuccess: () => bsModal.hide()
        })
    } else {
        form.post('/manage/categories', {
            onSuccess: () => bsModal.hide()
        })
    }
}

function deleteItem(id) {
    Swal.fire({
        title: 'Hapus Kategori?',
        text: 'Apakah Anda yakin? Berita di kategori ini akan ikut terhapus.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: { confirmButton: 'btn btn-danger me-2', cancelButton: 'btn btn-light' },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/manage/categories/${id}`);
        }
    });
}
</script>
