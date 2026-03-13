<template>
    <Head title="Popup Banners" />
    <AdminLayout>
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Popup Banner</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/dashboard"><i class="feather-home"></i></a></li>
                    <li class="breadcrumb-item">Popup Banner</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items">
                    <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                        <button class="btn btn-primary" @click="openCreateModal">
                            <i class="feather-plus me-2"></i>
                            <span class="text-uppercase fw-bold">TAMBAH BANNER</span>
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
                                            <th>BANNER</th>
                                            <th>LINK</th>
                                            <th>STATUS</th>
                                            <th class="text-end">AKSI</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="banner in banners" :key="banner.id">
                                            <td>
                                                <div class="hstack gap-3">
                                                    <div class="avatar-image avatar-md">
                                                        <img :src="'/storage/' + banner.image" alt="" class="img-fluid" style="object-fit: cover;">
                                                    </div>
                                                    <div>
                                                        <a href="javascript:void(0);" class="d-block fw-bold text-dark">{{ banner.title || '-' }}</a>
                                                        <span class="fs-12 text-muted">Judul Banner</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <a :href="banner.link" target="_blank" v-if="banner.link" class="text-primary d-block mb-1 text-truncate" style="max-width: 200px;">{{ banner.link }}</a>
                                                <span v-else class="text-muted d-block mb-1">-</span>
                                                <span class="fs-12 text-muted d-block">Link URL</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-soft-success text-success" v-if="banner.is_active">Aktif</span>
                                                <span class="badge bg-soft-secondary text-secondary" v-else>Non-Aktif</span>
                                            </td>
                                            <td class="text-end">
                                                <div class="hstack gap-2 justify-content-end">
                                                    <a href="javascript:void(0);" class="avatar-text avatar-md" @click="openPreview(banner)" data-bs-toggle="tooltip" title="Pratinjau">
                                                        <i class="feather-eye"></i>
                                                    </a>
                                                    <a href="javascript:void(0);" class="avatar-text avatar-md" @click="openEditModal(banner)" data-bs-toggle="tooltip" title="Edit">
                                                        <i class="feather-edit"></i>
                                                    </a>
                                                    <a href="javascript:void(0);" class="avatar-text avatar-md" @click="deleteBanner(banner.id)" data-bs-toggle="tooltip" title="Hapus">
                                                        <i class="feather-trash-2"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr v-if="banners.length === 0">
                                            <td colspan="5" class="text-center py-5 text-muted">Data banner tidak ditemukan.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Preview Modal -->
            <Teleport to="body">
                <div v-if="showPreviewModal" class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.8); z-index: 9999;">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content border-0 bg-transparent">
                            <div class="modal-body p-0 position-relative">
                                <button type="button" class="btn-close btn-close-white position-absolute" style="top: -40px; right: 0; filter: invert(1);" @click="showPreviewModal = false"></button>
                                <div class="popup-preview-wrapper text-center">
                                    <h4 class="text-white mb-3" v-if="previewBanner.title">{{ previewBanner.title }}</h4>
                                    <img :src="'/storage/' + previewBanner.image" class="img-fluid rounded shadow-lg" style="max-height: 80vh;">
                                    <div class="mt-4" v-if="previewBanner.link">
                                        <a :href="previewBanner.link" target="_blank" class="btn btn-primary px-5 py-3 rounded-pill fw-bold">Kunjungi Link</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </Teleport>

            <!-- Form Modal -->
            <Teleport to="body">
                <div v-if="showModal" class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5)">
                    <div class="modal-dialog modal-dialog-centered" style="max-width: 60%;">
                        <div class="modal-content border-0 shadow">
                            <div class="modal-header">
                                <h5 class="modal-title">{{ isEditing ? 'Edit' : 'Tambah' }} Banner</h5>
                                <button type="button" class="btn-close" @click="closeModal"></button>
                            </div>
                            <form @submit.prevent="submit">
                                <div class="modal-body p-4">
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Banner Image</label>
                                        <div v-if="imagePreview" class="mb-3">
                                            <img :src="imagePreview" class="img-fluid rounded border" style="max-height: 200px; width: 100%; object-fit: contain;">
                                        </div>
                                        <input type="file" @input="onFileChange" class="form-control" accept="image/*" :required="!isEditing">
                                        <div v-if="form.errors.image" class="text-danger mt-1 small">{{ form.errors.image }}</div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold small">Judul (Opsional)</label>
                                        <input v-model="form.title" type="text" class="form-control form-control-sm" placeholder="Flash Sale!">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold small">Link URL (Opsional)</label>
                                        <input v-model="form.link" type="text" class="form-control form-control-sm" placeholder="https://...">
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold small">Frekuensi Tampilan</label>
                                            <select v-model="form.display_frequency" class="form-select form-select-sm">
                                                <option value="once_per_session">Sekali per Sesi</option>
                                                <option value="always">Setiap Refresh Halaman</option>
                                                <option value="timed">Interval Waktu</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3" v-if="form.display_frequency === 'timed'">
                                            <label class="form-label fw-bold small">Interval (Menit)</label>
                                            <input v-model="form.display_interval_minutes" type="number" class="form-control form-control-sm" placeholder="10">
                                        </div>
                                    </div>
                                    <div class="form-check form-switch pt-2">
                                        <input v-model="form.is_active" class="form-check-input" type="checkbox" id="flexSwitchCheckDefault">
                                        <label class="form-check-label fw-bold small" for="flexSwitchCheckDefault">Status Aktif</label>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light-brand" @click="closeModal">BATAL</button>
                                    <button type="submit" class="btn btn-primary" :disabled="form.processing">
                                        {{ isEditing ? 'SIMPAN PERUBAHAN' : 'TAMBAH BANNER' }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </Teleport>
        </div>
    </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';

const props = defineProps({
    banners: Array
});

const showModal = ref(false);
const showPreviewModal = ref(false);
const previewBanner = ref(null);
const isEditing = ref(false);
const editingId = ref(null);
const imagePreview = ref(null);

const form = useForm({
    image: null,
    title: '',
    link: '',
    is_active: true,
    display_frequency: 'once_per_session',
    display_interval_minutes: 10,
});

const openPreview = (banner) => {
    previewBanner.value = banner;
    showPreviewModal.value = true;
};

const openCreateModal = () => {
    isEditing.value = false;
    editingId.value = null;
    form.reset();
    imagePreview.value = null;
    showModal.value = true;
};

const openEditModal = (banner) => {
    isEditing.value = true;
    editingId.value = banner.id;
    form.image = null; // Don't prefill file input
    form.title = banner.title || '';
    form.link = banner.link || '';
    form.is_active = banner.is_active;
    form.display_frequency = banner.display_frequency || 'once_per_session';
    form.display_interval_minutes = banner.display_interval_minutes || 10;
    imagePreview.value = '/storage/' + banner.image;
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
};

const onFileChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.image = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};

const submit = () => {
    if (isEditing.value) {
        // Inertia doesn't support PUT/PATCH with files easily in some versions, 
        // using POST with manual ID in URL or _method is safer.
        form.post(`/manage/popup-banners/${editingId.value}/update`, {
            onSuccess: () => closeModal(),
            forceFormData: true,
        });
    } else {
        form.post('/manage/popup-banners', {
            onSuccess: () => closeModal(),
        });
    }
};

const deleteBanner = (id) => {
    Swal.fire({
        title: 'Hapus Banner?',
        text: 'Apakah Anda yakin ingin menghapus banner ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: { confirmButton: 'btn btn-danger me-2', cancelButton: 'btn btn-light' },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/manage/popup-banners/${id}`);
        }
    });
};
</script>
