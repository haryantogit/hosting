<template>
    <Head title="Menus" />
    <AdminLayout>
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title"><h5 class="m-b-10">Pengaturan Menu</h5></div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/dashboard"><i class="feather-home"></i></a></li>
                    <li class="breadcrumb-item">Menu</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <button class="btn btn-primary" @click="openModal()">
                    <i class="feather-plus me-2"></i> 
                    <span class="text-uppercase fw-bold">TAMBAH MENU</span>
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
                                    <th>JUDUL</th>
                                    <th>URL</th>
                                    <th>INDUK (PARENT)</th>
                                    <th>URUTAN</th>
                                    <th>STATUS</th>
                                    <th class="text-end">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(m, index) in orderedMenus" :key="m.id">
                                    <td>{{ index + 1 }}</td>
                                    <td>
                                        <div class="hstack gap-3">
                                            <div class="avatar-image avatar-md" v-if="m.icon">
                                                <img :src="'/storage/' + m.icon" alt="" class="img-fluid" style="object-fit: contain;">
                                            </div>
                                            <div class="avatar-text avatar-md" v-else>
                                                <i class="feather-link"></i>
                                            </div>
                                            <div>
                                                <span class="d-block fw-bold text-dark">{{ m.parent_id ? '— ' : '' }}{{ m.title }}</span>
                                                <span class="fs-12 text-muted" v-if="m.description">{{ m.description }}</span>
                                                <span class="fs-12 text-muted" v-else>{{ m.url || '#' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div v-if="m.url"><code>{{ m.url }}</code></div>
                                        <span class="badge bg-soft-primary text-primary" v-if="m.is_megamenu">Mega Menu</span>
                                    </td>
                                    <td>
                                        <span class="fw-bold">{{ getParentName(m.parent_id) }}</span>
                                    </td>
                                    <td>{{ m.order }}</td>
                                    <td><span class="badge" :class="m.is_active ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger'">{{ m.is_active ? 'Aktif' : 'Non-Aktif' }}</span></td>
                                    <td class="text-end">
                                        <div class="hstack gap-2 justify-content-end">
                                            <a href="javascript:void(0);" class="avatar-text avatar-md" @click="openModal(m)">
                                                <i class="feather-edit"></i>
                                            </a>
                                            <a href="javascript:void(0);" class="avatar-text avatar-md" @click="deleteItem(m.id)">
                                                <i class="feather-trash-2"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                 <tr v-if="!orderedMenus.length">
                                    <td colspan="7" class="text-center text-muted py-4">Data menu tidak ditemukan.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <Teleport to="body">
            <div class="modal fade" tabindex="-1" ref="modalRef" role="dialog" aria-modal="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form @submit.prevent="submit">
                            <div class="modal-header">
                                <h5 class="modal-title text-uppercase fw-bold">{{ form.id ? 'Edit' : 'Tambah' }} Menu</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Judul</label>
                                    <input type="text" class="form-control form-control-sm" v-model="form.title" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">URL</label>
                                    <input type="text" class="form-control form-control-sm" v-model="form.url">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Induk (Parent)</label>
                                    <select class="form-select form-select-sm" v-model="form.parent_id">
                                        <option :value="null">None (Utama/Top Level)</option>
                                        <option v-for="pm in allMenus.filter(x => !x.parent_id)" :key="pm.id" :value="pm.id">{{ pm.title }}</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Urutan</label>
                                    <input type="number" class="form-control form-control-sm" v-model="form.order">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Deskripsi (Opsional)</label>
                                    <textarea class="form-control form-control-sm" v-model="form.description" rows="2" placeholder="Dapatkan domain terbaik..."></textarea>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold small">Ikon (Upload)</label>
                                        <input type="file" class="form-control form-control-sm" @input="form.icon = $event.target.files[0]">
                                        <div class="mt-2" v-if="iconPreview">
                                            <img :src="iconPreview" style="max-height: 40px; object-fit: contain;">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3" v-if="!form.parent_id">
                                        <label class="form-label fw-bold small">Gambar Mega Menu (Side)</label>
                                        <input type="file" class="form-control form-control-sm" @input="form.megamenu_image = $event.target.files[0]">
                                        <div class="mt-2" v-if="bannerPreview">
                                            <img :src="bannerPreview" style="max-height: 40px; object-fit: contain;">
                                        </div>
                                    </div>
                                </div>
                                <div class="hstack gap-4 pt-2">
                                    <div class="form-check form-switch">
                                        <input type="checkbox" class="form-check-input" v-model="form.is_active" id="isActive">
                                        <label class="form-check-label fw-bold small" for="isActive">Status Aktif</label>
                                    </div>
                                    <div class="form-check form-switch" v-if="!form.parent_id">
                                        <input type="checkbox" class="form-check-input" v-model="form.is_megamenu" id="isMega">
                                        <label class="form-check-label fw-bold small" for="isMega">Mega Menu</label>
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
import { ref, onMounted, computed } from 'vue'
const props = defineProps({ menus: Array, allMenus: Array })

const orderedMenus = computed(() => {
    let result = [];
    const topLevel = props.allMenus.filter(m => !m.parent_id).sort((a, b) => (a.order || 0) - (b.order || 0));
    topLevel.forEach(parent => {
        result.push(parent);
        const children = props.allMenus.filter(m => m.parent_id === parent.id).sort((a, b) => (a.order || 0) - (b.order || 0));
        children.forEach(child => {
            result.push(child);
        });
    });
    return result;
})

const modalRef = ref(null)
let bsModal = null
const form = useForm({
    id: null,
    title: '',
    url: '',
    parent_id: null,
    order: 0,
    is_active: true,
    description: '',
    is_megamenu: false,
    icon: null,
    megamenu_image: null
})
const iconPreview = ref(null)
const bannerPreview = ref(null)

onMounted(() => { bsModal = new window.bootstrap.Modal(modalRef.value) })
function getParentName(parentId) { if (!parentId) return '—'; const p = props.allMenus.find(m => m.id === parentId); return p ? p.title : '—' }

function openModal(item = null) {
    iconPreview.value = null
    bannerPreview.value = null
    if (item) {
        form.id = item.id;
        form.title = item.title;
        form.url = item.url || '';
        form.parent_id = item.parent_id;
        form.order = item.order;
        form.is_active = !!item.is_active;
        form.description = item.description || '';
        form.is_megamenu = !!item.is_megamenu;
        form.icon = null;
        form.megamenu_image = null;
        if (item.icon) iconPreview.value = '/storage/' + item.icon
        if (item.megamenu_image) bannerPreview.value = '/storage/' + item.megamenu_image
    } else {
        // Explicitly reset all fields to avoid stale data from previous edit
        form.id = null;
        form.title = '';
        form.url = '';
        form.parent_id = null;
        form.description = '';
        form.is_megamenu = false;
        form.icon = null;
        form.megamenu_image = null;
        form.is_active = true;
        // Auto calculate order per the selected parent group
        // Note: parent_id is still null at this point (user hasn't selected yet),
        // so we calculate max order among top-level menus (parent_id === null)
        const sameGroup = props.allMenus.filter(m => m.parent_id === form.parent_id);
        const maxOrder = sameGroup.length > 0 ? Math.max(...sameGroup.map(m => m.order || 0)) : 0;
        form.order = maxOrder + 1;
    }
    // Blur any focused element first to avoid aria-hidden focus conflict
    if (document.activeElement) document.activeElement.blur()
    bsModal.show()
}

function submit() {
    if (form.id) {
        // Inertia post with _method: 'PUT' for file uploads on update
        form.transform((data) => ({
            ...data,
            _method: 'PUT'
        })).post(`/manage/menus/${form.id}`, {
            onSuccess: () => bsModal.hide(),
            forceFormData: true
        })
    } else {
        form.post('/manage/menus', {
            onSuccess: () => bsModal.hide()
        })
    }
}
function deleteItem(id) { 
    Swal.fire({
        title: 'Hapus Menu?',
        text: 'Apakah Anda yakin ingin menghapus menu ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: { confirmButton: 'btn btn-danger me-2', cancelButton: 'btn btn-light' },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/manage/menus/${id}`);
        }
    });
}
</script>
