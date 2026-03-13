<template>
    <Head title="FAQs" />
    <AdminLayout>
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title"><h5 class="m-b-10">Pengaturan FAQ</h5></div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/dashboard"><i class="feather-home"></i></a></li>
                    <li class="breadcrumb-item">FAQ</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <button class="btn btn-primary" @click="openModal()">
                    <i class="feather-plus me-2"></i> 
                    <span class="text-uppercase fw-bold">TAMBAH FAQ</span>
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
                                    <th>PERTANYAAN</th>
                                    <th>JAWABAN</th>
                                    <th>STATUS</th>
                                    <th class="text-end">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="f in faqs" :key="f.id">
                                    <td>{{ f.id }}</td>
                                    <td class="fw-bold">{{ f.question }}</td>
                                    <td class="text-muted text-truncate" style="max-width: 400px;">{{ f.answer }}</td>
                                    <td><span class="badge" :class="f.is_active ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger'">{{ f.is_active ? 'Aktif' : 'Non-Aktif' }}</span></td>
                                    <td class="text-end">
                                        <div class="hstack gap-2 justify-content-end">
                                            <a href="javascript:void(0);" class="avatar-text avatar-md" @click="duplicateItem(f.id)" title="Duplikat">
                                                <i class="feather-copy"></i>
                                            </a>
                                            <a href="javascript:void(0);" class="avatar-text avatar-md" @click="openModal(f)">
                                                <i class="feather-edit"></i>
                                            </a>
                                            <a href="javascript:void(0);" class="avatar-text avatar-md" @click="deleteItem(f.id)">
                                                <i class="feather-trash-2"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="!faqs.length"><td colspan="5" class="text-center text-muted py-4">Data FAQ tidak ditemukan.</td></tr>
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
                                <h5 class="modal-title text-uppercase fw-bold">{{ form.id ? 'Edit' : 'Tambah' }} FAQ</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Pertanyaan</label>
                                    <input type="text" class="form-control form-control-sm" v-model="form.question" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Jawaban</label>
                                    <textarea class="form-control form-control-sm" v-model="form.answer" rows="4" required></textarea>
                                </div>
                                <div class="form-check form-switch pt-2">
                                    <input type="checkbox" class="form-check-input" v-model="form.is_active" id="isActive">
                                    <label class="form-check-label fw-bold small" for="isActive">Status Aktif</label>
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
const props = defineProps({ faqs: Array })
const modalRef = ref(null)
let bsModal = null
const form = useForm({ id: null, question: '', answer: '', is_active: true })
onMounted(() => { bsModal = new window.bootstrap.Modal(modalRef.value) })
function openModal(item = null) {
    if (item) { form.id = item.id; form.question = item.question; form.answer = item.answer; form.is_active = item.is_active }
    else { form.reset(); form.is_active = true }
    bsModal.show()
}
function submit() {
    if (form.id) { form.put(`/manage/faqs/${form.id}`, { onSuccess: () => bsModal.hide() }) }
    else { form.post('/manage/faqs', { onSuccess: () => bsModal.hide() }) }
}
function deleteItem(id) { 
    Swal.fire({
        title: 'Hapus FAQ?',
        text: 'Apakah Anda yakin ingin menghapus FAQ ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: { confirmButton: 'btn btn-danger me-2', cancelButton: 'btn btn-light' },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/manage/faqs/${id}`);
        }
    });
}
function duplicateItem(id) {
    Swal.fire({
        title: 'Duplikasi FAQ?',
        text: 'Apakah Anda yakin ingin menduplikasi FAQ ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Duplikasi!',
        cancelButtonText: 'Batal',
        customClass: { confirmButton: 'btn btn-primary me-2', cancelButton: 'btn btn-light' },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed || result.value) {
            router.post(`/manage/faqs/${id}/clone`);
        }
    });
}
</script>
