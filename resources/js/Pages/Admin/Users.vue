<template>
    <Head title="Users" />
    <AdminLayout>
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Pengaturan Pengguna</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/dashboard"><i class="feather-home"></i></a></li>
                    <li class="breadcrumb-item">Pengguna</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items">
                    <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                        <button class="btn btn-primary" @click="openModal()">
                            <i class="feather-plus me-2"></i>
                            <span class="text-uppercase fw-bold">TAMBAH PENGGUNA</span>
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
                                            <th>Pengguna</th>
                                            <th>Tanggal Bergabung</th>
                                            <th>Peran</th>
                                            <th>Status</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="user in users" :key="user.id">
                                            <td>
                                                <div class="hstack gap-3">
                                                    <div class="avatar-text avatar-md" :class="getRandomBg(user.name)">
                                                        {{ user.name.charAt(0).toUpperCase() }}
                                                    </div>
                                                    <div>
                                                        <a href="javascript:void(0);" class="d-block fw-bold text-dark">{{ user.name }}</a>
                                                        <span class="fs-12 text-muted">{{ user.email }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <a href="javascript:void(0);" class="d-block mb-1">{{ formatDate(user.created_at) }}</a>
                                                <span class="fs-12 text-muted d-block">Joined</span>
                                            </td>
                                            <td>
                                                <a href="javascript:void(0);" class="d-block mb-1">Administrator</a>
                                                <span class="fs-12 text-muted d-block">Role</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-soft-success text-success" v-if="user.email_verified_at">Active</span>
                                                <span class="badge bg-soft-warning text-warning" v-else>Pending</span>
                                            </td>
                                            <td class="text-end">
                                                <div class="hstack gap-2 justify-content-end">
                                                    <a href="javascript:void(0);" class="avatar-text avatar-md" @click="openModal(user)" data-bs-toggle="tooltip" title="Edit">
                                                        <i class="feather-edit"></i>
                                                    </a>
                                                    <a href="javascript:void(0);" class="avatar-text avatar-md" data-bs-toggle="tooltip" title="View Details">
                                                        <i class="feather-eye"></i>
                                                    </a>
                                                    <a href="javascript:void(0);" class="avatar-text avatar-md" @click="deleteItem(user.id)" data-bs-toggle="tooltip" title="Delete">
                                                        <i class="feather-trash-2"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr v-if="!users.length">
                                            <td colspan="5" class="text-center text-muted py-5">No users found.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer">
                            <ul class="list-unstyled d-flex align-items-center gap-2 mb-0 pagination-common-style">
                                <li>
                                    <a href="javascript:void(0);"><i class="bi bi-arrow-left"></i></a>
                                </li>
                                <li><a href="javascript:void(0);" class="active">1</a></li>
                                <li><a href="javascript:void(0);">2</a></li>
                                <li>
                                    <a href="javascript:void(0);"><i class="bi bi-dot"></i></a>
                                </li>
                                <li><a href="javascript:void(0);">8</a></li>
                                <li><a href="javascript:void(0);">9</a></li>
                                <li>
                                    <a href="javascript:void(0);"><i class="bi bi-arrow-right"></i></a>
                                </li>
                            </ul>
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
                                <h5 class="modal-title text-uppercase fw-bold">{{ form.id ? 'Edit' : 'Tambah' }} Pengguna</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Nama Lengkap</label>
                                    <input type="text" class="form-control form-control-sm" v-model="form.name" placeholder="Masukkan nama lengkap" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Alamat Email</label>
                                    <input type="email" class="form-control form-control-sm" v-model="form.email" placeholder="Masukkan alamat email" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Kata Sandi <span v-if="form.id" class="text-muted fs-11">(kosongkan jika tidak ingin mengubah)</span></label>
                                    <input type="password" class="form-control form-control-sm" v-model="form.password" placeholder="Masukkan kata sandi" :required="!form.id">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light-brand" data-bs-dismiss="modal">BATAL</button>
                                <button type="submit" class="btn btn-primary" :disabled="form.processing">
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                    <span class="text-uppercase fw-bold">SIMPAN PERUBAHAN</span>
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
    users: Array
})

const modalRef = ref(null)
let bsModal = null

const form = useForm({
    id: null,
    name: '',
    email: '',
    password: ''
})

onMounted(() => {
    if (window.bootstrap) {
        bsModal = new window.bootstrap.Modal(modalRef.value)
        
        // Initialize tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new window.bootstrap.Tooltip(tooltipTriggerEl)
        })
    }
})

function openModal(item = null) {
    if (item) {
        form.id = item.id
        form.name = item.name
        form.email = item.email
        form.password = ''
    } else {
        form.reset()
        form.id = null
    }
    bsModal.show()
}

function submit() {
    if (form.id) {
        form.put(`/manage/users/${form.id}`, {
            onSuccess: () => bsModal.hide()
        })
    } else {
        form.post('/manage/users', {
            onSuccess: () => bsModal.hide()
        })
    }
}

function deleteItem(id) {
    Swal.fire({
        title: 'Hapus Pengguna?',
        text: 'Apakah Anda yakin ingin menghapus pengguna ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: { confirmButton: 'btn btn-danger me-2', cancelButton: 'btn btn-light' },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/manage/users/${id}`);
        }
    });
}

function formatDate(dateString) {
    if (!dateString) return '-'
    const date = new Date(dateString)
    return date.toLocaleDateString('en-US', { day: '2-digit', month: '2-digit', year: 'numeric' })
}

function getRandomBg(name) {
    const bgs = ['bg-soft-primary text-primary', 'bg-soft-success text-success', 'bg-soft-danger text-danger', 'bg-soft-warning text-warning', 'bg-soft-info text-info']
    const index = name.length % bgs.length
    return bgs[index]
}
</script>

