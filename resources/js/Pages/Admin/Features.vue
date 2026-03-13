<template>
    <Head title="Features" />
    <AdminLayout>
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title"><h5 class="m-b-10">Pengaturan Fitur</h5></div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/dashboard"><i class="feather-home"></i></a></li>
                    <li class="breadcrumb-item">Fitur</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <button class="btn btn-primary" @click="openModal()">
                    <i class="feather-plus me-2"></i> 
                    <span class="text-uppercase fw-bold">TAMBAH FITUR</span>
                </button>
            </div>
        </div>
        <div class="main-content">
            <div class="card stretch stretch-full">
                <div class="card-body custom-card-action p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>JUDUL FITUR</th>
                                    <th>PENEMPATAN</th>
                                    <th>DESKRIPSI</th>
                                    <th class="text-end">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="f in features" :key="f.id">
                                    <td>{{ f.id }}</td>
                                    <td>
                                        <div class="hstack gap-3">
                                            <div class="avatar-image avatar-md">
                                                <img v-if="f.icon" :src="'/storage/' + f.icon" alt="" class="img-fluid" style="object-fit: contain;">
                                                <img v-else src="/admin-assets/images/avatar/1.png" alt="" class="img-fluid" style="object-fit: cover;">
                                            </div>
                                            <div>
                                                <span class="d-block fw-bold text-dark">{{ f.title }}</span>
                                                <span v-if="f.link" class="fs-12 text-muted text-truncate-1-line" style="max-width: 150px;">{{ f.link }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span v-if="f.section === 'posisi_2'" class="badge bg-soft-success text-success">Section 2-Col</span>
                                        <span v-else class="badge bg-soft-primary text-primary">Grid Utama</span>
                                    </td>
                                    <td class="text-muted text-truncate" style="max-width: 400px;">{{ f.description }}</td>
                                    <td class="text-end">
                                        <div class="hstack gap-2 justify-content-end">
                                            <a href="javascript:void(0);" class="avatar-text avatar-md" @click="duplicateItem(f.id)" title="Duplicate">
                                                <i class="feather-copy"></i>
                                            </a>
                                            <a href="javascript:void(0);" class="avatar-text avatar-md" @click="openModal(f)" title="Edit">
                                                <i class="feather-edit"></i>
                                            </a>
                                            <a href="javascript:void(0);" class="avatar-text avatar-md" @click="deleteItem(f.id)" title="Delete">
                                                <i class="feather-trash-2"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="!features.length"><td colspan="4" class="text-center text-muted py-4">No features found.</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <Teleport to="body">
            <div class="modal fade" tabindex="-1" ref="modalRef">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form @submit.prevent="submit">
                            <div class="modal-header">
                                <h5 class="modal-title text-uppercase fw-bold">{{ form.id ? 'Edit' : 'Tambah' }} Fitur</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Judul Fitur</label>
                                    <input type="text" class="form-control form-control-sm" v-model="form.title" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Deskripsi</label>
                                    <textarea class="form-control form-control-sm" v-model="form.description" rows="3"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Ling/URL (Optional)</label>
                                    <input type="text" class="form-control form-control-sm" v-model="form.link" placeholder="misal: /hosting">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Penempatan (Section)</label>
                                    <select class="form-select form-select-sm" v-model="form.section">
                                        <option value="posisi_1">Grid Utama (Best Hosting)</option>
                                        <option value="posisi_2">Section 2-Column (Bawah Support)</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Icon (Image)</label>
                                    <input type="file" class="form-control form-control-sm" @input="form.icon = $event.target.files[0]" accept="image/*">
                                    <small v-if="form.id" class="text-muted fs-11">Kosongkan jika tidak ingin mengubah gambar</small>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light-brand" data-bs-dismiss="modal">BATAL</button>
                                <button type="submit" class="btn btn-primary" :disabled="form.processing">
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
const props = defineProps({ features: Array })
const modalRef = ref(null)
let bsModal = null
const form = useForm({ id: null, title: '', description: '', icon: null, link: '', section: 'posisi_1' })
onMounted(() => { bsModal = new window.bootstrap.Modal(modalRef.value) })
function openModal(item = null) {
    if (item) { 
        form.id = item.id; 
        form.title = item.title; 
        form.description = item.description || ''; 
        form.icon = null; 
        form.link = item.link || '';
        form.section = item.section || 'posisi_1';
    }
    else { form.reset(); form.id = null; }
    bsModal.show()
}
function submit() {
    if (form.id) { 
        form.transform((data) => ({
            ...data,
            _method: 'put',
        })).post(`/manage/features/${form.id}`, { onSuccess: () => bsModal.hide() }) 
    }
    else { form.post('/manage/features', { onSuccess: () => bsModal.hide() }) }
}
function duplicateItem(id) { 
    Swal.fire({
        title: 'Duplikasi Fitur?',
        text: 'Apakah Anda yakin ingin menduplikasi fitur ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Duplikasi!',
        cancelButtonText: 'Batal',
        customClass: {
            confirmButton: 'btn btn-primary me-2',
            cancelButton: 'btn btn-light'
        },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed || result.value) {
            router.post(`/manage/features/${id}/clone`, {}, {
                onSuccess: () => {
                    // Optional: add success notification if needed
                }
            });
        }
    });
}
function deleteItem(id) { 
    Swal.fire({
        title: 'Hapus Fitur?',
        text: 'Apakah Anda yakin ingin menghapus fitur ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: {
            confirmButton: 'btn btn-danger me-2',
            cancelButton: 'btn btn-light'
        },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/manage/features/${id}`);
        }
    });
}
</script>
