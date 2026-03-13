<template>
    <Head title="Products" />
    <AdminLayout>
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title"><h5 class="m-b-10">Pengaturan Produk</h5></div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/dashboard"><i class="feather-home"></i></a></li>
                    <li class="breadcrumb-item">Produk</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <button class="btn btn-primary" @click="openModal()">
                    <i class="feather-plus me-2"></i> 
                    <span class="text-uppercase fw-bold">TAMBAH PRODUK</span>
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
                                    <th>NAMA PRODUK</th>
                                    <th>HARGA BULANAN</th>
                                    <th>HARGA TAHUNAN</th>
                                    <th>STATUS</th>
                                    <th>POPULER</th>
                                    <th class="text-end">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="p in products" :key="p.id">
                                    <td>{{ p.id }}</td>
                                    <td>
                                        <div class="hstack gap-3">
                                            <div>
                                                <span class="d-block fw-bold text-dark">{{ p.name }}</span>
                                                <span class="fs-12 text-muted">{{ p.description || 'No description' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-dark">Rp {{ p.price_monthly }}</span>
                                        <span class="fs-12 text-muted d-block">per bulan</span>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-dark">Rp {{ p.price_yearly }}</span>
                                        <span class="fs-12 text-muted d-block">per tahun</span>
                                    </td>
                                    <td><span class="badge" :class="p.is_active ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger'">{{ p.is_active ? 'Aktif' : 'Non-Aktif' }}</span></td>
                                    <td><span v-if="p.is_popular" class="badge bg-soft-warning text-warning">Populer</span></td>
                                    <td class="text-end">
                                        <div class="hstack gap-2 justify-content-end">
                                            <a href="javascript:void(0);" class="avatar-text avatar-md" @click="duplicateItem(p)" title="Duplikat Produk">
                                                <i class="feather-copy"></i>
                                            </a>
                                            <a href="javascript:void(0);" class="avatar-text avatar-md" @click="openModal(p)" title="Edit Produk">
                                                <i class="feather-edit"></i>
                                            </a>
                                            <a href="javascript:void(0);" class="avatar-text avatar-md" @click="deleteItem(p.id)" title="Hapus Produk">
                                                <i class="feather-trash-2"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="!products.length"><td colspan="7" class="text-center text-muted py-4">Data produk tidak ditemukan.</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <Teleport to="body">
            <div class="modal fade" id="formModal" tabindex="-1" ref="modalRef">
                <div class="modal-dialog modal-lg" style="max-width: 60%;">
                    <div class="modal-content">
                        <form @submit.prevent="submit">
                            <div class="modal-header">
                                <h5 class="modal-title text-uppercase fw-bold">{{ form.id ? 'Edit' : 'Tambah' }} Produk</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="row">
                                    <!-- Baris Pertama: Info Dasar & Gambar -->
                                    <div class="col-md-6 mb-3 border-end">
                                        <label class="form-label fw-bold small">Nama Produk</label>
                                        <input type="text" class="form-control form-control-sm" v-model="form.name" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold small">Deskripsi Singkat</label>
                                        <input type="text" class="form-control form-control-sm" v-model="form.description">
                                    </div>
                                    <!-- Monthly Pricing block -->
                                    <div class="col-md-6 mb-3 border-end">
                                        <h6 class="fw-bold text-primary mb-2">Biaya Bulanan</h6>
                                        <div class="mb-2">
                                            <label class="form-label small mb-0">Harga Asli (Coret)</label>
                                            <input type="number" step="0.01" class="form-control form-control-sm" v-model="form.original_price_monthly">
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label fw-bold small mb-0">Harga Diskon (Aktif)*</label>
                                            <input type="number" step="0.01" class="form-control form-control-sm" v-model="form.price_monthly" required>
                                        </div>
                                        <div>
                                            <label class="form-label small mb-0">Teks Syarat / Perpanjangan</label>
                                            <input type="text" class="form-control form-control-sm" v-model="form.terms_monthly" placeholder="Biaya perpanjangan Rp.../bln">
                                        </div>
                                    </div>

                                    <!-- Yearly Pricing block -->
                                    <div class="col-md-6 mb-3">
                                        <h6 class="fw-bold text-primary mb-2">Biaya Tahunan</h6>
                                        <div class="mb-2">
                                            <label class="form-label small mb-0">Harga Asli (Coret)</label>
                                            <input type="number" step="0.01" class="form-control form-control-sm" v-model="form.original_price_yearly">
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label fw-bold small mb-0">Harga Diskon (Aktif)*</label>
                                            <input type="number" step="0.01" class="form-control form-control-sm" v-model="form.price_yearly" required>
                                        </div>
                                        <div>
                                            <label class="form-label small mb-0">Teks Syarat / Perpanjangan</label>
                                            <input type="text" class="form-control form-control-sm" v-model="form.terms_yearly" placeholder="Biaya perpanjangan Rp.../thn">
                                        </div>
                                    </div>

                                    <!-- Promos -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold small">Teks Badge (Kanan Atas)</label>
                                        <input type="text" class="form-control form-control-sm" v-model="form.discount_badge" placeholder="Contoh: Diskon 75%">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold small">Teks Promo Spesial</label>
                                        <input type="text" class="form-control form-control-sm" v-model="form.promo_text" placeholder="Contoh: +3 bulan gratis">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold small">Teks Tombol</label>
                                        <input type="text" class="form-control form-control-sm" v-model="form.button_text" placeholder="Contoh: Pilih paket">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label fw-bold small">Fitur (1 fitur per baris)</label>
                                        <span class="d-block text-muted small mb-1">
                                            Isi fitur per baris.
                                        </span>
                                        <textarea class="form-control form-control-sm" v-model="form.features" rows="6" placeholder="fa-brands fa-js | 5 Aplikasi Managed [BARU]&#10;~ Tanpa aplikasi web&#10;fa-solid fa-envelope | 5 Mailbox [GRATIS]&#10;! Semua bonus premium, plus:&#10;- Fitur yang termasuk&#10;x Fitur tidak termasuk"></textarea>
                                    </div>
                                    <div class="col-6 pt-2">
                                        <div class="form-check form-switch"><input type="checkbox" class="form-check-input" v-model="form.is_active" id="isActive"><label class="form-check-label fw-bold small" for="isActive">Status Aktif</label></div>
                                    </div>
                                    <div class="col-6 pt-2">
                                        <div class="form-check form-switch"><input type="checkbox" class="form-check-input" v-model="form.is_popular" id="isPopular"><label class="form-check-label fw-bold small" for="isPopular">Produk Populer</label></div>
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
const props = defineProps({ products: Array })
const modalRef = ref(null)
let bsModal = null
const form = useForm({ 
    id: null, name: '', description: '', 
    price_monthly: '', price_yearly: '', 
    original_price_monthly: '', original_price_yearly: '',
    discount_badge: '', promo_text: '', button_text: 'Pilih paket',
    terms_monthly: '', terms_yearly: '',
    features: '', is_active: true, is_popular: false 
})
onMounted(() => { bsModal = new window.bootstrap.Modal(modalRef.value) })
function openModal(item = null) {
    if (item) {
        form.id = item.id; form.name = item.name; form.description = item.description || '';
        form.price_monthly = item.price_monthly; form.price_yearly = item.price_yearly;
        form.original_price_monthly = item.original_price_monthly || '';
        form.original_price_yearly = item.original_price_yearly || '';
        form.discount_badge = item.discount_badge || '';
        form.promo_text = item.promo_text || '';
        form.button_text = item.button_text || 'Pilih paket';
        form.terms_monthly = item.terms_monthly || '';
        form.terms_yearly = item.terms_yearly || '';
        form.features = Array.isArray(item.features) ? item.features.join('\n') : (item.features || '');
        form.is_active = !!item.is_active; form.is_popular = !!item.is_popular;
    } else {
        form.id = null; form.name = ''; form.description = ''; 
        form.price_monthly = ''; form.price_yearly = ''; 
        form.original_price_monthly = ''; form.original_price_yearly = '';
        form.discount_badge = ''; form.promo_text = ''; form.button_text = 'Pilih paket';
        form.terms_monthly = ''; form.terms_yearly = '';
        form.features = ''; form.is_active = true; form.is_popular = false;
    }
    bsModal.show()
}
function duplicateItem(p) {
    Swal.fire({
        title: 'Duplikasi Produk?',
        text: 'Apakah Anda yakin ingin menduplikasi produk ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Duplikasi!',
        cancelButtonText: 'Batal',
        customClass: { confirmButton: 'btn btn-primary me-2', cancelButton: 'btn btn-light' },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed || result.value) {
            router.post(`/manage/products/${p.id}/clone`);
        }
    });
}
function submit() {
    const opts = { forceFormData: true, onSuccess: () => bsModal.hide() }
    if (form.id) { 
        form.post(`/manage/products/${form.id}/update`, opts) 
    }
    else { form.post('/manage/products', opts) }
}
function deleteItem(id) { 
    Swal.fire({
        title: 'Hapus Produk?',
        text: 'Apakah Anda yakin ingin menghapus produk ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: { confirmButton: 'btn btn-danger me-2', cancelButton: 'btn btn-light' },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/manage/products/${id}`);
        }
    });
}
</script>
