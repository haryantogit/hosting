<template>
    <Head title="Heroes" />
    <AdminLayout>
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title"><h5 class="m-b-10">Pengaturan Hero</h5></div>
                <ul class="breadcrumb"><li class="breadcrumb-item"><a href="/dashboard"><i class="feather-home"></i></a></li><li class="breadcrumb-item">Hero</li></ul>
            </div>
            <div class="page-header-right ms-auto">
                <button class="btn btn-primary" @click="openModal()">
                    <i class="feather-plus me-2"></i> 
                    <span class="text-uppercase fw-bold">TAMBAH HERO</span>
                </button>
            </div>
        </div>
        <div class="main-content">
            <div class="card stretch stretch-full">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>JUDUL HERO</th>
                                    <th>SUB-JUDUL</th>
                                    <th>STATUS</th>
                                    <th class="text-end">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="h in heroes" :key="h.id">
                                    <td>
                                        <div class="hstack gap-3">
                                            <div class="avatar-image avatar-md">
                                                <img :src="h.background_image || '/admin-assets/images/avatar/1.png'" alt="" class="img-fluid" style="object-fit: cover;">
                                            </div>
                                            <div>
                                                <a href="javascript:void(0);" class="d-block fw-bold text-dark">{{ h.title || 'Tanpa Judul' }}</a>
                                                <span class="fs-12 text-muted">{{ h.badge_text || 'Tanpa Lencana' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-muted text-truncate-1-line" style="max-width: 250px;">{{ h.subtitle || '-' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge" :class="h.is_active ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger'">
                                            {{ h.is_active ? 'Aktif' : 'Non-Aktif' }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="hstack gap-2 justify-content-end">
                                            <a href="javascript:void(0);" class="avatar-text avatar-md" @click="openModal(h)" title="Edit">
                                                <i class="feather-edit"></i>
                                            </a>
                                            <a href="javascript:void(0);" class="avatar-text avatar-md" @click="duplicateItem(h.id)" title="Duplikat">
                                                <i class="feather-copy"></i>
                                            </a>
                                            <a href="javascript:void(0);" class="avatar-text avatar-md" @click="deleteItem(h.id)" title="Delete">
                                                <i class="feather-trash-2"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="!heroes.length">
                                    <td colspan="4" class="text-center text-muted py-5">Data hero tidak ditemukan.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <Teleport to="body">
            <div class="modal fade" tabindex="-1" ref="modalRef">
                <div class="modal-dialog" style="max-width: 60%;">
                    <div class="modal-content">
                        <form @submit.prevent="submit">
                            <div class="modal-header">
                                <h5 class="modal-title text-uppercase fw-bold">{{ form.id ? 'Edit' : 'Tambah' }} Hero</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="row">
                                    <div class="col-md-5 mb-3">
                                        <label class="form-label fw-bold small">Teks Lencana (Badge Text)</label>
                                        <input type="text" class="form-control form-control-sm" v-model="form.badge_text" placeholder="misal: Semua Yang Anda Butuhkan...">
                                    </div>
                                    <div class="col-md-7 mb-3">
                                        <label class="form-label fw-bold small">Judul</label>
                                        <input type="text" class="form-control form-control-sm" v-model="form.title">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Sub-Judul</label>
                                    <textarea class="form-control form-control-sm" v-model="form.subtitle" rows="3"></textarea>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold small">Teks Tombol</label>
                                        <input type="text" class="form-control form-control-sm" v-model="form.button_text">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold small">Link Tombol</label>
                                        <input type="text" class="form-control form-control-sm" v-model="form.button_link">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold small">Gambar Latar (Background)</label>
                                        <input type="file" class="form-control form-control-sm" @input="form.background_image = $event.target.files[0]" accept="image/*">
                                        <small v-if="form.id" class="text-muted fs-11">Kosongkan jika tidak ingin mengubah gambar</small>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold small">Gambar Ilustrasi</label>
                                        <input type="file" class="form-control form-control-sm" @input="form.illustration_image = $event.target.files[0]" accept="image/*">
                                        <small v-if="form.id" class="text-muted fs-11">Kosongkan jika tidak ingin mengubah gambar</small>
                                    </div>
                                </div>
                                <div class="form-check form-switch pt-2">
                                    <input class="form-check-input" type="checkbox" role="switch" id="activeSwitch" v-model="form.is_active">
                                    <label class="form-check-label fw-bold small" for="activeSwitch">Atur sebagai Hero Aktif</label>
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
import { ref, onMounted, nextTick } from 'vue'
const props = defineProps({ heroes: Array })
const modalRef = ref(null)
let bsModal = null
const form = useForm({ id: null, badge_text: '', title: '', subtitle: '', button_text: '', button_link: '', background_image: null, illustration_image: null, is_active: false })
onMounted(() => { bsModal = new window.bootstrap.Modal(modalRef.value) })
function openModal(item = null) {
    if (item) { 
        form.id = item.id; 
        form.badge_text = item.badge_text || ''; 
        form.title = item.title; 
        form.subtitle = item.subtitle; 
        form.button_text = item.button_text || ''; 
        form.button_link = item.button_link || ''; 
        form.background_image = null; 
        form.illustration_image = null; 
        form.is_active = !!item.is_active;
    }
    else { form.reset(); form.id = null; }
    bsModal.show()
}
function submit() {
    if (form.id) { 
        form.transform((data) => ({
            ...data,
            _method: 'put',
        })).post(`/manage/heroes/${form.id}`, { onSuccess: () => bsModal.hide() }) 
    }
    else { form.post('/manage/heroes', { onSuccess: () => bsModal.hide() }) }
}
function deleteItem(id) { 
    Swal.fire({
        title: 'Hapus Hero?',
        text: 'Apakah Anda yakin ingin menghapus hero ini?',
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
            router.delete(`/manage/heroes/${id}`);
        }
    });
}
function duplicateItem(id) { 
    Swal.fire({
        title: 'Duplikasi Hero?',
        text: 'Apakah Anda yakin ingin menduplikasi hero ini?',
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
            router.post(`/manage/heroes/${id}/duplicate`);
        }
    });
}
</script>
