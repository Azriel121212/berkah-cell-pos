<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref, reactive } from 'vue';

const props = defineProps({
    products: { type: Array, default: () => [] },
});

// Modal state
const showModal = ref(false);
const editMode = ref(false);
const selectedProduct = ref(null);

const form = useForm({
    code: '',
    name: '',
    description: '',
    price: '',
    provider_price: '',
    status: 'active',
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
    form.code = product.code;
    form.name = product.name;
    form.description = product.description ?? '';
    form.price = product.price;
    form.provider_price = product.provider_price;
    form.status = product.status;
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    form.reset();
};

const submit = () => {
    if (editMode.value) {
        form.put(route('admin.digital-products.update', selectedProduct.value.id), {
            onSuccess: closeModal,
        });
    } else {
        form.post(route('admin.digital-products.store'), {
            onSuccess: closeModal,
        });
    }
};

const deleteProduct = (id) => {
    if (confirm('Yakin ingin menghapus produk ini?')) {
        router.delete(route('admin.digital-products.destroy', id));
    }
};

const statusColor = (s) => s === 'active' ? 'badge-active' : 'badge-inactive';
const formatRp = (v) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(v);
</script>

<template>
    <Head title="Produk Digital — Admin BerkahHub" />
    <AdminLayout>
        <!-- Page header -->
        <div class="page-header">
            <div>
                <h1 class="page-title">Produk Digital</h1>
                <p class="page-sub">Kelola daftar pulsa, e-Wallet, dan layanan PPOB</p>
            </div>
            <div class="header-actions">
                <a :href="route('admin.digital-products.print')" target="_blank" class="btn-print">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                    Cetak Poster Harga
                </a>
                <button class="btn-primary" @click="openCreate">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    Tambah Produk
                </button>
            </div>
        </div>

        <!-- Stats row -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon purple">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/>
                    </svg>
                </div>
                <div>
                    <p class="stat-val">{{ products.length }}</p>
                    <p class="stat-label">Total Produk</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>
                <div>
                    <p class="stat-val">{{ products.filter(p => p.status === 'active').length }}</p>
                    <p class="stat-label">Aktif</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon red">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>
                    </svg>
                </div>
                <div>
                    <p class="stat-val">{{ products.filter(p => p.status === 'inactive').length }}</p>
                    <p class="stat-label">Nonaktif</p>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="table-card">
            <div class="table-header">
                <h2 class="table-title">Daftar Produk</h2>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th>Harga Jual</th>
                            <th>Harga Modal</th>
                            <th>Margin</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="products.length === 0">
                            <td colspan="7" class="empty-row">
                                <div class="empty-state">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path d="M20 12V22H4V12"/><path d="M22 7H2v5h20V7z"/><path d="M12 22V7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/>
                                    </svg>
                                    <p>Belum ada produk. Klik <strong>Tambah Produk</strong> untuk mulai.</p>
                                </div>
                            </td>
                        </tr>
                        <tr v-for="product in products" :key="product.id" class="data-row">
                            <td><span class="code-badge">{{ product.code }}</span></td>
                            <td>
                                <p class="product-name">{{ product.name }}</p>
                                <p class="product-desc">{{ product.description }}</p>
                            </td>
                            <td class="price-cell">{{ formatRp(product.price) }}</td>
                            <td class="price-cell muted">{{ formatRp(product.provider_price) }}</td>
                            <td>
                                <span class="margin-badge">+{{ formatRp(product.price - product.provider_price) }}</span>
                            </td>
                            <td>
                                <span class="badge" :class="statusColor(product.status)">
                                    {{ product.status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <button class="btn-edit" @click="openEdit(product)">Edit</button>
                                    <button class="btn-delete" @click="deleteProduct(product.id)">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MODAL -->
        <Teleport to="body">
            <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
                <div class="modal-box">
                    <div class="modal-header">
                        <h3>{{ editMode ? 'Edit Produk' : 'Tambah Produk Digital' }}</h3>
                        <button class="modal-close" @click="closeModal">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                            </svg>
                        </button>
                    </div>
                    <form @submit.prevent="submit" class="modal-form">
                        <div class="modal-grid">
                            <div class="mfield">
                                <label>Kode Produk</label>
                                <input v-model="form.code" type="text" placeholder="mis: PULSA-5K" required />
                                <span v-if="form.errors.code" class="merror">{{ form.errors.code }}</span>
                            </div>
                            <div class="mfield">
                                <label>Nama Produk</label>
                                <input v-model="form.name" type="text" placeholder="mis: Pulsa Rp 5.000" required />
                                <span v-if="form.errors.name" class="merror">{{ form.errors.name }}</span>
                            </div>
                            <div class="mfield col-span-2">
                                <label>Deskripsi <small>(opsional)</small></label>
                                <input v-model="form.description" type="text" placeholder="Deskripsi singkat produk..." />
                            </div>
                            <div class="mfield">
                                <label>Harga Jual (Rp)</label>
                                <input v-model="form.price" type="number" min="0" placeholder="51500" required />
                                <span v-if="form.errors.price" class="merror">{{ form.errors.price }}</span>
                            </div>
                            <div class="mfield">
                                <label>Harga Modal / Provider (Rp)</label>
                                <input v-model="form.provider_price" type="number" min="0" placeholder="50000" required />
                                <span v-if="form.errors.provider_price" class="merror">{{ form.errors.provider_price }}</span>
                            </div>
                            <div class="mfield">
                                <label>Status</label>
                                <select v-model="form.status">
                                    <option value="active">Aktif</option>
                                    <option value="inactive">Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn-cancel" @click="closeModal">Batal</button>
                            <button type="submit" class="btn-save" :disabled="form.processing">
                                {{ form.processing ? 'Menyimpan...' : (editMode ? 'Simpan Perubahan' : 'Tambah Produk') }}
                            </button>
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

/* Page header */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 16px;
}
.page-title { font-size: 1.6rem; font-weight: 800; color: #f9fafb; letter-spacing: -0.5px; }
.page-sub { color: #6b7280; font-size: 0.875rem; margin-top: 2px; }

.header-actions { display: flex; gap: 12px; align-items: center; }

.btn-print {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: transparent;
    color: #cbd5e1;
    border: 1px solid #334155;
    border-radius: 10px;
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s;
}
.btn-print svg { width: 16px; height: 16px; }
.btn-print:hover { background: #1e293b; color: #fff; border-color: #475569; }

.btn-primary {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(99,102,241,0.35);
    transition: opacity 0.2s, transform 0.15s;
}
.btn-primary svg { width: 16px; height: 16px; }
.btn-primary:hover { opacity: 0.9; transform: translateY(-1px); }

/* Stats */
.stats-row { display: flex; gap: 16px; margin-bottom: 24px; flex-wrap: wrap; }
.stat-card {
    flex: 1;
    min-width: 160px;
    background: #0d0d1a;
    border: 1px solid #1e1e30;
    border-radius: 14px;
    padding: 18px 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: border-color 0.2s;
}
.stat-card:hover { border-color: #6366f1; }

.stat-icon {
    width: 44px; height: 44px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.stat-icon svg { width: 20px; height: 20px; }
.stat-icon.purple { background: rgba(99,102,241,0.15); color: #a78bfa; }
.stat-icon.green { background: rgba(16,185,129,0.12); color: #34d399; }
.stat-icon.red { background: rgba(239,68,68,0.12); color: #f87171; }

.stat-val { font-size: 1.6rem; font-weight: 800; color: #f9fafb; line-height: 1; }
.stat-label { font-size: 0.75rem; color: #6b7280; margin-top: 4px; }

/* Table */
.table-card {
    background: #0d0d1a;
    border: 1px solid #1e1e30;
    border-radius: 16px;
    overflow: hidden;
}
.table-header {
    padding: 18px 22px;
    border-bottom: 1px solid #1e1e30;
}
.table-title { font-size: 0.95rem; font-weight: 700; color: #f9fafb; }
.table-wrap { overflow-x: auto; }

.data-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.875rem;
}
.data-table th {
    padding: 12px 16px;
    text-align: left;
    font-size: 0.72rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #6b7280;
    border-bottom: 1px solid #1e1e30;
    white-space: nowrap;
}
.data-row td { padding: 14px 16px; border-bottom: 1px solid #111128; }
.data-row:last-child td { border-bottom: none; }
.data-row:hover td { background: #111128; }

.code-badge {
    background: rgba(99,102,241,0.12);
    color: #a78bfa;
    padding: 3px 8px;
    border-radius: 6px;
    font-size: 0.78rem;
    font-weight: 600;
    font-family: monospace;
    white-space: nowrap;
}
.product-name { font-weight: 600; color: #e5e7eb; }
.product-desc { font-size: 0.78rem; color: #6b7280; margin-top: 2px; }
.price-cell { color: #e5e7eb; font-weight: 500; white-space: nowrap; }
.price-cell.muted { color: #6b7280; }
.margin-badge {
    background: rgba(16,185,129,0.12);
    color: #34d399;
    padding: 3px 8px;
    border-radius: 6px;
    font-size: 0.78rem;
    font-weight: 600;
    white-space: nowrap;
}

.badge {
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 600;
}
.badge-active { background: rgba(16,185,129,0.12); color: #34d399; }
.badge-inactive { background: rgba(239,68,68,0.1); color: #f87171; }

.action-btns { display: flex; gap: 6px; }
.btn-edit, .btn-delete {
    padding: 5px 12px;
    border-radius: 7px;
    font-size: 0.78rem;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: opacity 0.15s;
}
.btn-edit { background: rgba(99,102,241,0.12); color: #a78bfa; }
.btn-edit:hover { opacity: 0.8; }
.btn-delete { background: rgba(239,68,68,0.1); color: #f87171; }
.btn-delete:hover { opacity: 0.8; }

.empty-row { padding: 48px 16px; }
.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    color: #4b5563;
    font-size: 0.875rem;
    text-align: center;
}
.empty-state svg { width: 40px; height: 40px; opacity: 0.4; }
.empty-state strong { color: #a78bfa; }

/* MODAL */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.7);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 999;
    padding: 20px;
}
.modal-box {
    background: #0d0d1a;
    border: 1px solid #2d2d4e;
    border-radius: 20px;
    width: 100%;
    max-width: 560px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 25px 60px rgba(0,0,0,0.6);
}
.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 24px;
    border-bottom: 1px solid #1e1e30;
}
.modal-header h3 { font-size: 1.05rem; font-weight: 700; color: #f9fafb; }
.modal-close {
    background: none;
    border: none;
    color: #6b7280;
    cursor: pointer;
    padding: 4px;
}
.modal-close svg { width: 18px; height: 18px; }

.modal-form { padding: 24px; }
.modal-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.col-span-2 { grid-column: span 2; }

.mfield { display: flex; flex-direction: column; gap: 6px; }
.mfield label { font-size: 0.8rem; font-weight: 600; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.06em; }
.mfield label small { text-transform: none; color: #4b5563; font-weight: 400; }
.mfield input, .mfield select {
    background: #1a1a2e;
    border: 1px solid #2d2d4e;
    color: #f9fafb;
    padding: 10px 14px;
    border-radius: 10px;
    font-size: 0.875rem;
    font-family: 'Inter', sans-serif;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
    width: 100%;
}
.mfield input::placeholder { color: #4b5563; }
.mfield input:focus, .mfield select:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,0.15); }
.mfield select option { background: #1a1a2e; }
.merror { font-size: 0.75rem; color: #f87171; }

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 24px;
}
.btn-cancel {
    padding: 10px 20px;
    background: #1a1a2e;
    border: 1px solid #2d2d4e;
    color: #9ca3af;
    border-radius: 10px;
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    transition: opacity 0.15s;
}
.btn-save {
    padding: 10px 24px;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(99,102,241,0.35);
    transition: opacity 0.15s;
}
.btn-save:disabled { opacity: 0.6; cursor: not-allowed; }
</style>
