<template>
    <Head title="Servers" />
    <AdminLayout>
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Pengaturan Server</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/dashboard"><i class="feather-home"></i></a></li>
                    <li class="breadcrumb-item">Server</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <button class="btn btn-primary" @click="openModal()">
                    <i class="feather-plus me-2"></i> 
                    <span class="text-uppercase fw-bold">TAMBAH SERVER</span>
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
                                    <th>NAMA SERVER</th>
                                    <th>URL PANEL</th>
                                    <th>STATUS</th>
                                    <th class="text-end">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="server in servers" :key="server.id">
                                    <td>{{ server.id }}</td>
                                    <td>
                                        <div class="hstack gap-3">
                                            <div>
                                                <span class="d-block fw-bold text-dark">{{ server.name }}</span>
                                                <span class="fs-12 text-muted truncate-1" style="max-width: 250px;">{{ server.panel_url }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td><code>{{ server.panel_url }}</code></td>
                                    <td>
                                        <span class="badge" :class="server.is_active ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger'">
                                            {{ server.is_active ? 'Aktif' : 'Non-Aktif' }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="hstack gap-2 justify-content-end">
                                            <a href="javascript:void(0);" class="avatar-text avatar-md" @click="openModal(server)">
                                                <i class="feather-edit"></i>
                                            </a>
                                            <a href="javascript:void(0);" class="avatar-text avatar-md" @click="deleteItem(server.id)">
                                                <i class="feather-trash-2"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="!servers.length">
                                    <td colspan="5" class="text-center text-muted py-4">No servers found.</td>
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

        <!-- Modal -->
        <Teleport to="body">
            <div class="modal fade" id="formModal" tabindex="-1" ref="modalRef">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form @submit.prevent="submit">
                            <div class="modal-header">
                                <h5 class="modal-title text-uppercase fw-bold">{{ form.id ? 'Edit' : 'Tambah' }} Server</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Nama Server</label>
                                    <input type="text" class="form-control form-control-sm" v-model="form.name" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">URL Panel</label>
                                    <input type="url" class="form-control form-control-sm" v-model="form.panel_url" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">API Key</label>
                                    <input type="text" class="form-control form-control-sm" v-model="form.api_key" required>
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
import { ref, onMounted, nextTick } from 'vue'

const props = defineProps({ servers: Array })
const modalRef = ref(null)
let bsModal = null

const form = useForm({
    id: null,
    name: '',
    panel_url: '',
    api_key: '',
    is_active: true,
})

onMounted(() => {
    bsModal = new window.bootstrap.Modal(modalRef.value)
})

function openModal(item = null) {
    if (item) {
        form.id = item.id
        form.name = item.name
        form.panel_url = item.panel_url
        form.api_key = item.api_key
        form.is_active = item.is_active
    } else {
        form.reset()
        form.is_active = true
    }
    bsModal.show()
}

function submit() {
    if (form.id) {
        form.put(`/manage/servers/${form.id}`, { onSuccess: () => bsModal.hide() })
    } else {
        form.post('/manage/servers', { onSuccess: () => bsModal.hide() })
    }
}

function deleteItem(id) { 
    Swal.fire({
        title: 'Hapus Server?',
        text: 'Apakah Anda yakin ingin menghapus server ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: { confirmButton: 'btn btn-danger me-2', cancelButton: 'btn btn-light' },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/manage/servers/${id}`);
        }
    });
}
</script>
