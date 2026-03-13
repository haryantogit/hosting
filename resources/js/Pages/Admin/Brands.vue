<template>
    <Head title="Partners & Brands" />
    <AdminLayout>
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title"><h5 class="m-b-10">Pengaturan Brand Partners</h5></div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/dashboard"><i class="feather-home"></i></a></li>
                    <li class="breadcrumb-item">Brands</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <button class="btn btn-primary" @click="openModal()">
                    <i class="feather-plus me-2"></i> 
                    <span class="text-uppercase fw-bold">TAMBAH BRAND</span>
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
                                    <th>LOGO</th>
                                    <th>NAMA BRAND</th>
                                    <th>STATUS</th>
                                    <th class="text-end">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="b in brands" :key="b.id">
                                    <td>{{ b.id }}</td>
                                    <td>
                                        <div class="avatar-image avatar-lg bg-soft-primary p-2" style="width: 80px; height: 50px;">
                                            <img :src="'/storage/' + b.logo_path" alt="" class="img-fluid" style="object-fit: contain;">
                                        </div>
                                    </td>
                                    <td>
                                        <span class="d-block fw-bold text-dark">{{ b.name || 'Unhamed Brand' }}</span>
                                    </td>
                                    <td>
                                        <span v-if="b.is_active" class="badge bg-soft-success text-success text-uppercase">Aktif</span>
                                        <span v-else class="badge bg-soft-danger text-danger text-uppercase">Non-Aktif</span>
                                    </td>
                                    <td class="text-end">
                                        <div class="hstack gap-2 justify-content-end">
                                            <a href="javascript:void(0);" class="avatar-text avatar-md" @click="duplicateItem(b.id)" title="Duplikat">
                                                <i class="feather-copy"></i>
                                            </a>
                                            <a href="javascript:void(0);" class="avatar-text avatar-md" @click="openModal(b)">
                                                <i class="feather-edit"></i>
                                            </a>
                                            <a href="javascript:void(0);" class="avatar-text avatar-md" @click="deleteItem(b.id)">
                                                <i class="feather-trash-2"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="!brands.length"><td colspan="5" class="text-center text-muted py-4">Data brand tidak ditemukan.</td></tr>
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
                                <h5 class="modal-title text-uppercase fw-bold">{{ form.id ? 'Edit' : 'Tambah' }} Brand</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Nama Brand (Opsional)</label>
                                    <input type="text" class="form-control form-control-sm" v-model="form.name">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Logo Brand</label>
                                    <div v-if="form.logo_url || (form.id && brands.find(b => b.id === form.id)?.logo_path)" class="mb-2 p-3 bg-light rounded text-center">
                                        <img :src="form.logo_url || '/storage/' + brands.find(b => b.id === form.id).logo_path" 
                                             class="img-fluid" style="max-height: 80px; object-fit: contain;">
                                    </div>
                                    <input type="file" class="form-control form-control-sm" @input="handleFileUpload" accept="image/*">
                                    <div v-if="form.logo_path" class="mt-2 text-primary small">File terpilih: {{ form.logo_path.name }}</div>
                                </div>
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" v-model="form.is_active" id="isActiveBrand">
                                        <label class="form-check-label fw-bold small" for="isActiveBrand">Aktifkan Brand</label>
                                    </div>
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
const props = defineProps({ brands: Array })
const modalRef = ref(null)
let bsModal = null
const form = useForm({ id: null, name: '', logo_path: '', is_active: true, logo_url: null })
onMounted(() => { 
    bsModal = new window.bootstrap.Modal(modalRef.value)
    modalRef.value.addEventListener('hidden.bs.modal', () => {
        form.reset();
        form.clearErrors();
        form.id = null;
        form.logo_url = null;
    })
})
function openModal(item = null) {
    if (item) { 
        form.id = item.id; 
        form.name = item.name || ''; 
        form.is_active = !!item.is_active; 
        form.logo_path = null;
        form.logo_url = null;
    }
    else { 
        form.reset(); 
        form.id = null;
        form.is_active = true;
        form.logo_url = null;
    }
    bsModal.show()
}
function handleFileUpload(e) {
    const file = e.target.files[0]
    if (file) {
        form.logo_path = file
        form.logo_url = URL.createObjectURL(file)
    }
}
function submit() {
    const options = {
        onSuccess: () => bsModal.hide(),
        forceFormData: true
    };
    
    if (form.id) { 
        form.transform((data) => ({
            ...data,
            _method: 'put',
        })).post(`/manage/brands/${form.id}`, options) 
    }
    else { form.post('/manage/brands', options) }
}
function deleteItem(id) { 
    Swal.fire({
        title: 'Hapus Brand?',
        text: 'Apakah Anda yakin ingin menghapus brand ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: { confirmButton: 'btn btn-danger me-2', cancelButton: 'btn btn-light' },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/manage/brands/${id}`);
        }
    });
}
function duplicateItem(id) {
    Swal.fire({
        title: 'Duplikasi Brand?',
        text: 'Apakah Anda yakin ingin menduplikasi brand ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Duplikasi!',
        cancelButtonText: 'Batal',
        customClass: { confirmButton: 'btn btn-primary me-2', cancelButton: 'btn btn-light' },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed || result.value) {
            router.post(`/manage/brands/${id}/clone`);
        }
    });
}
</script>
