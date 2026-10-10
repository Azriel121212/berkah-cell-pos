<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    products: { type: Array, default: () => [] },
});

// Modal state
const showModal = ref(false);
const showStockModal = ref(false);
const editMode = ref(false);
const selectedProduct = ref(null);

const form = useForm({
    name: '',
    description: '',
    price: '',
    stock: '',
    image: null,
});

const stockForm = useForm({
    stock: '',
});

const openCreate = () => {
    form.reset();
    editMode.value = false;
    selectedProduct.value = null;
    showModal.value = true;
};

const openEdit = (product) => {
    editMode.value = true;
    selectedProduct.value = product;
    form.name = product.name;
    form.description = product.description ?? '';
    form.price = product.price;
    form.stock = product.stock;
    form.image = null;
    showModal.value = true;
};

const openStockModal = (product) => {
    selectedProduct.value = product;
    stockForm.stock = product.stock;
    showStockModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    showStockModal.value = false;
    form.reset();
    stockForm.reset();
};

const handleImageUpload = (e) => {
    form.image = e.target.files[0];
};

const submit = () => {
    if (editMode.value) {
        form.post(route('admin.physical-products.update', selectedProduct.value.id), {
            preserveScroll: true,
            onSuccess: closeModal,
            forceFormData: true,
            headers: { 'X-HTTP-Method-Override': 'PUT' }, // Laravel form pseudo-method
        });
    } else {
        form.post(route('admin.physical-products.store'), {
            preserveScroll: true,
            onSuccess: closeModal,
        });
    }
};

const submitStock = () => {
    stockForm.patch(route('admin.physical-products.adjust-stock', selectedProduct.value.id), {
        preserveScroll: true,
        onSuccess: closeModal,
    });
};

const deleteProduct = (id) => {
    if (confirm('Yakin ingin menghapus produk fisik ini?')) {
        router.delete(route('admin.physical-products.destroy', id), {
            preserveScroll: true,
        });
    }
};

const formatRp = (v) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(v);
</script>

<template>
    <Head title="Produk Fisik — Admin BerkahHub" />
    <AdminLayout>
        <!-- Page header -->
        <div class="page-header">
            <div>
                <h1 class="page-title">Produk Fisik</h1>
                <p class="page-sub">Kelola Gas, Galon, Pipa, dan produk warung lainnya</p>
            </div>
            <button class="btn-primary" @click="openCreate">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Tambah Barang
            </button>
        </div>

        <!-- Table -->
        <div class="table-card mt-6">
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Nama Barang</th>
                            <th>Harga Satuan</th>
                            <th>Stok</th>
                            <th>Status Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="products.length === 0">
                            <td colspan="6" class="empty-row">
                                <div class="empty-state">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/>
                                    </svg>
                                    <p>Belum ada produk fisik. Klik <strong>Tambah Barang</strong> untuk mulai.</p>
                                </div>
                            </td>
                        </tr>
                        <tr v-for="product in products" :key="product.id" class="data-row">
                            <td>
                                <div class="img-preview" v-if="product.image">
                                    <img :src="'/storage/' + product.image" alt="Product Image">
                                </div>
                                <div class="img-placeholder" v-else>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/>
                                    </svg>
                                </div>
                            </td>
                            <td>
                                <p class="product-name">{{ product.name }}</p>
                                <p class="product-desc">{{ product.description }}</p>
                            </td>
                            <td class="price-cell">{{ formatRp(product.price) }}</td>
                            <td>
                                <span class="stock-badge">{{ product.stock }}</span>
                            </td>
                            <td>
                                <span v-if="product.stock > 10" class="badge badge-active">Aman</span>
                                <span v-else-if="product.stock > 0" class="badge badge-warning">Menipis</span>
                                <span v-else class="badge badge-inactive">Habis</span>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <button class="btn-stock" @click="openStockModal(product)">Stok</button>
                                    <button class="btn-edit" @click="openEdit(product)">Edit</button>
                                    <button class="btn-delete" @click="deleteProduct(product.id)">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MODAL CRUD -->
        <Teleport to="body">
            <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
                <div class="modal-box">
                    <div class="modal-header">
                        <h3>{{ editMode ? 'Edit Barang' : 'Tambah Barang Fisik' }}</h3>
                        <button class="modal-close" @click="closeModal">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                            </svg>
                        </button>
                    </div>
                    <form @submit.prevent="submit" class="modal-form">
                        <div class="modal-grid">
                            <div class="mfield col-span-2">
                                <label>Nama Barang</label>
                                <input v-model="form.name" type="text" placeholder="mis: Gas Elpiji 3kg" required />
                                <span v-if="form.errors.name" class="merror">{{ form.errors.name }}</span>
                            </div>
                            <div class="mfield col-span-2">
                                <label>Deskripsi <small>(opsional)</small></label>
                                <input v-model="form.description" type="text" placeholder="Detail produk..." />
                            </div>
                            <div class="mfield">
                                <label>Harga Satuan (Rp)</label>
                                <input v-model="form.price" type="number" min="0" placeholder="20000" required />
                                <span v-if="form.errors.price" class="merror">{{ form.errors.price }}</span>
                            </div>
                            <div class="mfield">
                                <label>Stok Awal</label>
                                <input v-model="form.stock" type="number" min="0" placeholder="50" required :disabled="editMode" />
                                <span v-if="form.errors.stock" class="merror">{{ form.errors.stock }}</span>
                                <small v-if="editMode" class="text-xs text-gray-500 mt-1">Gunakan tombol "Stok" di tabel untuk mengubah stok.</small>
                            </div>
                            <div class="mfield col-span-2">
                                <label>Gambar Produk</label>
                                <input type="file" @change="handleImageUpload" accept="image/*" class="file-input" />
                                <span v-if="form.errors.image" class="merror">{{ form.errors.image }}</span>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn-cancel" @click="closeModal">Batal</button>
                            <button type="submit" class="btn-save" :disabled="form.processing">
                                {{ form.processing ? 'Menyimpan...' : 'Simpan Barang' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>

        <!-- MODAL STOCK ADJUSTMENT -->
        <Teleport to="body">
            <div v-if="showStockModal" class="modal-overlay" @click.self="closeModal">
                <div class="modal-box modal-sm">
                    <div class="modal-header">
                        <h3>Penyesuaian Stok</h3>
                        <button class="modal-close" @click="closeModal">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                            </svg>
                        </button>
                    </div>
                    <form @submit.prevent="submitStock" class="modal-form">
                        <div class="mb-4">
                            <p class="text-sm text-gray-400 mb-2">Produk: <strong>{{ selectedProduct?.name }}</strong></p>
                        </div>
                        <div class="mfield">
                            <label>Sisa Stok di Toko Fisik</label>
                            <input v-model="stockForm.stock" type="number" min="0" required />
                            <span v-if="stockForm.errors.stock" class="merror">{{ stockForm.errors.stock }}</span>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn-cancel" @click="closeModal">Batal</button>
                            <button type="submit" class="btn-stock-save" :disabled="stockForm.processing">Update Stok</button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>
    </AdminLayout>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
* { box-sizing: border-box; font-family: 'Inter', sans-serif; }

.page-header { display: flex; justify-content: space-between; align-items: flex-start; }
.page-title { font-size: 1.6rem; font-weight: 800; color: #f9fafb; letter-spacing: -0.5px; }
.page-sub { color: #6b7280; font-size: 0.875rem; margin-top: 2px; }

.btn-primary {
    display: flex; align-items: center; gap: 8px; padding: 10px 20px;
    background: linear-gradient(135deg, #10b981, #059669); color: #fff;
    border: none; border-radius: 10px; font-size: 0.875rem; font-weight: 600;
    cursor: pointer; box-shadow: 0 4px 15px rgba(16,185,129,0.3); transition: 0.2s;
}
.btn-primary svg { width: 16px; height: 16px; }
.btn-primary:hover { opacity: 0.9; transform: translateY(-1px); }

.table-card { background: #0d0d1a; border: 1px solid #1e1e30; border-radius: 16px; overflow: hidden; }
.table-wrap { overflow-x: auto; }
.data-table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
.data-table th { padding: 12px 16px; text-align: left; font-size: 0.72rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: #6b7280; border-bottom: 1px solid #1e1e30; }
.data-row td { padding: 14px 16px; border-bottom: 1px solid #111128; vertical-align: middle; }
.data-row:hover td { background: #111128; }

.img-preview { width: 44px; height: 44px; border-radius: 8px; overflow: hidden; background: #1a1a2e; }
.img-preview img { width: 100%; height: 100%; object-fit: cover; }
.img-placeholder { width: 44px; height: 44px; border-radius: 8px; background: #1a1a2e; display: flex; align-items: center; justify-content: center; color: #4b5563; }
.img-placeholder svg { width: 20px; height: 20px; }

.product-name { font-weight: 600; color: #e5e7eb; }
.product-desc { font-size: 0.78rem; color: #6b7280; margin-top: 2px; max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.price-cell { color: #e5e7eb; font-weight: 500; }
.stock-badge { background: #1e1e30; color: #fff; padding: 4px 10px; border-radius: 6px; font-weight: 700; font-family: monospace; }

.badge { padding: 3px 10px; border-radius: 999px; font-size: 0.75rem; font-weight: 600; }
.badge-active { background: rgba(16,185,129,0.12); color: #34d399; }
.badge-warning { background: rgba(245,158,11,0.12); color: #fbbf24; }
.badge-inactive { background: rgba(239,68,68,0.1); color: #f87171; }

.action-btns { display: flex; gap: 6px; }
.btn-stock, .btn-edit, .btn-delete { padding: 5px 12px; border-radius: 7px; font-size: 0.78rem; font-weight: 600; border: none; cursor: pointer; transition: opacity 0.15s; }
.btn-stock { background: rgba(59,130,246,0.15); color: #60a5fa; }
.btn-edit { background: rgba(99,102,241,0.12); color: #a78bfa; }
.btn-delete { background: rgba(239,68,68,0.1); color: #f87171; }
.btn-stock:hover, .btn-edit:hover, .btn-delete:hover { opacity: 0.8; }

.empty-row { padding: 48px 16px; }
.empty-state { display: flex; flex-direction: column; align-items: center; gap: 12px; color: #4b5563; font-size: 0.875rem; text-align: center; }
.empty-state svg { width: 40px; height: 40px; opacity: 0.4; }

/* MODAL */
.modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.7); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; z-index: 999; padding: 20px; }
.modal-box { background: #0d0d1a; border: 1px solid #2d2d4e; border-radius: 20px; width: 100%; max-width: 560px; max-height: 90vh; overflow-y: auto; box-shadow: 0 25px 60px rgba(0,0,0,0.6); }
.modal-sm { max-width: 380px; }
.modal-header { display: flex; justify-content: space-between; align-items: center; padding: 20px 24px; border-bottom: 1px solid #1e1e30; }
.modal-header h3 { font-size: 1.05rem; font-weight: 700; color: #f9fafb; }
.modal-close { background: none; border: none; color: #6b7280; cursor: pointer; padding: 4px; }
.modal-close svg { width: 18px; height: 18px; }

.modal-form { padding: 24px; }
.modal-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.col-span-2 { grid-column: span 2; }

.mfield { display: flex; flex-direction: column; gap: 6px; }
.mfield label { font-size: 0.8rem; font-weight: 600; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.06em; }
.mfield label small { text-transform: none; color: #4b5563; font-weight: 400; }
.mfield input { background: #1a1a2e; border: 1px solid #2d2d4e; color: #f9fafb; padding: 10px 14px; border-radius: 10px; font-size: 0.875rem; outline: none; transition: border-color 0.2s; width: 100%; }
.mfield input:focus { border-color: #10b981; box-shadow: 0 0 0 3px rgba(16,185,129,0.15); }
.mfield input:disabled { opacity: 0.5; cursor: not-allowed; }
.file-input { background: none !important; border: 1px dashed #4b5563 !important; padding: 14px !important; color: #9ca3af !important; cursor: pointer; }
.merror { font-size: 0.75rem; color: #f87171; }

.modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 24px; }
.btn-cancel { padding: 10px 20px; background: #1a1a2e; border: 1px solid #2d2d4e; color: #9ca3af; border-radius: 10px; font-size: 0.875rem; font-weight: 600; cursor: pointer; transition: 0.15s; }
.btn-save { padding: 10px 24px; background: linear-gradient(135deg, #10b981, #059669); color: #fff; border: none; border-radius: 10px; font-size: 0.875rem; font-weight: 600; cursor: pointer; box-shadow: 0 4px 15px rgba(16,185,129,0.3); }
.btn-stock-save { padding: 10px 24px; background: linear-gradient(135deg, #3b82f6, #2563eb); color: #fff; border: none; border-radius: 10px; font-size: 0.875rem; font-weight: 600; cursor: pointer; box-shadow: 0 4px 15px rgba(59,130,246,0.3); }
.btn-save:disabled, .btn-stock-save:disabled { opacity: 0.6; cursor: not-allowed; }
</style>
