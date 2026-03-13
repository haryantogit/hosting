<template>
    <Head title="Testimonials" />
    <AdminLayout>
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title"><h5 class="m-b-10">Pengaturan Testimoni</h5></div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/dashboard"><i class="feather-home"></i></a></li>
                    <li class="breadcrumb-item">Testimoni</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <button class="btn btn-primary" @click="openModal()">
                    <i class="feather-plus me-2"></i> 
                    <span class="text-uppercase fw-bold">TAMBAH TESTIMONI</span>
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
                                    <th>KLIEN</th>
                                    <th>PERUSAHAAN</th>
                                    <th>RATING</th>
                                    <th>KONTEN</th>
                                    <th class="text-end">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="t in testimonials" :key="t.id">
                                    <td>{{ t.id }}</td>
                                    <td>
                                        <div class="hstack gap-3">
                                            <div class="avatar-image avatar-md">
                                                <img v-if="t.avatar" :src="'/storage/' + t.avatar" alt="" class="img-fluid" style="object-fit: cover;">
                                                <div v-else class="avatar-text avatar-md bg-soft-primary text-primary">
                                                    {{ t.client_name.charAt(0).toUpperCase() }}
                                                </div>
                                            </div>
                                            <div>
                                                <span class="d-block fw-bold text-dark">{{ t.client_name }}</span>
                                                <span class="fs-12 text-muted">{{ t.company || 'Personal' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="fw-bold">{{ t.company }}</td>
                                    <td>
                                        <div class="hstack gap-1">
                                            <span v-for="i in 5" :key="i"><i :class="i <= t.rating ? 'fas fa-star text-warning' : 'far fa-star text-muted'" class="fs-11"></i></span>
                                        </div>
                                    </td>
                                    <td class="text-muted text-truncate" style="max-width: 300px;">{{ t.content }}</td>
                                    <td class="text-end">
                                        <div class="hstack gap-2 justify-content-end">
                                            <a href="javascript:void(0);" class="avatar-text avatar-md" @click="duplicateItem(t.id)" title="Duplikat">
                                                <i class="feather-copy"></i>
                                            </a>
                                            <a href="javascript:void(0);" class="avatar-text avatar-md" @click="openModal(t)">
                                                <i class="feather-edit"></i>
                                            </a>
                                            <a href="javascript:void(0);" class="avatar-text avatar-md" @click="deleteItem(t.id)">
                                                <i class="feather-trash-2"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="!testimonials.length"><td colspan="6" class="text-center text-muted py-4">Data testimoni tidak ditemukan.</td></tr>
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
                                <h5 class="modal-title text-uppercase fw-bold">{{ form.id ? 'Edit' : 'Tambah' }} Testimoni</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Nama Klien</label>
                                    <input type="text" class="form-control form-control-sm" v-model="form.client_name" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Perusahaan</label>
                                    <input type="text" class="form-control form-control-sm" v-model="form.company">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Konten Testimoni</label>
                                    <textarea class="form-control form-control-sm" v-model="form.content" rows="3" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Foto Klien</label>
                                    <div v-if="form.avatar_url || (form.id && testimonials.find(t => t.id === form.id)?.avatar)" class="mb-2">
                                        <img :src="form.avatar_url || '/storage/' + testimonials.find(t => t.id === form.id).avatar" 
                                             class="img-thumbnail" style="height: 100px; width: 100px; object-fit: cover;">
                                    </div>
                                    <input type="file" class="form-control form-control-sm" @input="handleFileUpload" accept="image/*">
                                    <div v-if="form.avatar" class="mt-2 text-primary small">File terpilih: {{ form.avatar.name }}</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small d-block">Rating</label>
                                    <div class="hstack gap-2 mt-1">
                                        <i v-for="i in 5" :key="i" 
                                           class="fa-star fs-4 cursor-pointer" 
                                           :class="i <= form.rating ? 'fas text-warning' : 'far text-muted'"
                                           @click="form.rating = i"
                                           style="cursor: pointer;"></i>
                                        <span class="ms-2 fw-bold text-dark">{{ form.rating }}/5</span>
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
const props = defineProps({ testimonials: Array })
const modalRef = ref(null)
let bsModal = null
const form = useForm({ id: null, client_name: '', company: '', content: '', rating: 5, avatar: '', avatar_url: null })
onMounted(() => { bsModal = new window.bootstrap.Modal(modalRef.value) })
function openModal(item = null) {
    if (item) { 
        form.id = item.id; 
        form.client_name = item.client_name; 
        form.company = item.company || ''; 
        form.content = item.content; 
        form.rating = item.rating; 
        form.avatar = null;
        form.avatar_url = null;
    }
    else { 
        form.reset(); 
        form.rating = 5;
        form.avatar_url = null;
    }
    bsModal.show()
}
function handleFileUpload(e) {
    const file = e.target.files[0]
    if (file) {
        form.avatar = file
        form.avatar_url = URL.createObjectURL(file)
    }
}
function submit() {
    const options = {
        onSuccess: () => bsModal.hide(),
        forceFormData: true
    };
    
    if (form.id) { 
        // Use POST with _method spoofing for file uploads in Laravel/Inertia update
        form.transform((data) => ({
            ...data,
            _method: 'put',
        })).post(`/manage/testimonials/${form.id}`, options) 
    }
    else { form.post('/manage/testimonials', options) }
}
function deleteItem(id) { 
    Swal.fire({
        title: 'Hapus Testimoni?',
        text: 'Apakah Anda yakin ingin menghapus testimoni ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: { confirmButton: 'btn btn-danger me-2', cancelButton: 'btn btn-light' },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/manage/testimonials/${id}`);
        }
    });
}
function duplicateItem(id) {
    Swal.fire({
        title: 'Duplikasi Testimoni?',
        text: 'Apakah Anda yakin ingin menduplikasi testimoni ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Duplikasi!',
        cancelButtonText: 'Batal',
        customClass: { confirmButton: 'btn btn-primary me-2', cancelButton: 'btn btn-light' },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed || result.value) {
            router.post(`/manage/testimonials/${id}/clone`);
        }
    });
}
</script>
