<script setup>
import { ref, computed } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    digitalProducts: Array,
    physicalProducts: Array,
});

const searchQuery = ref('');
const activeTab = ref('digital'); // 'digital' or 'physical'

const cart = ref([]);
const customerName = ref('');
const paidAmount = ref(0);
const isDebt = ref(false);

const filteredProducts = computed(() => {
    const query = searchQuery.value.toLowerCase();
    const products = activeTab.value === 'digital' ? props.digitalProducts : props.physicalProducts;
    
    return products.filter(p => p.name.toLowerCase().includes(query) || (p.provider && p.provider.toLowerCase().includes(query)));
});

const addToCart = (product, type) => {
    const existing = cart.value.find(item => item.id === product.id && item.type === type);
    if (existing) {
        existing.quantity++;
    } else {
        cart.value.push({
            id: product.id,
            name: product.name,
            price: product.price,
            type: type,
            quantity: 1
        });
    }
};

const removeFromCart = (index) => {
    cart.value.splice(index, 1);
};

const totalAmount = computed(() => {
    return cart.value.reduce((total, item) => total + (item.price * item.quantity), 0);
});

const changeAmount = computed(() => {
    return paidAmount.value - totalAmount.value;
});

const formatRupiah = (number) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
};

const form = useForm({
    customer_name: '',
    items: [],
    paid_amount: 0,
    is_debt: false,
});

const receiptData = ref(null);
const showReceiptModal = ref(false);

const checkout = () => {
    if (cart.value.length === 0) return alert('Keranjang kosong!');
    if (!isDebt.value && paidAmount.value < totalAmount.value) return alert('Uang bayar kurang!');
    
    // Save current cart details for the receipt before clearing
    const currentCart = [...cart.value];
    const receiptTotal = totalAmount.value;
    const receiptPaid = paidAmount.value;
    const receiptChange = changeAmount.value;
    const receiptDebt = isDebt.value;
    const receiptCustomer = customerName.value;
    
    form.customer_name = customerName.value;
    form.items = cart.value;
    form.paid_amount = paidAmount.value;
    form.is_debt = isDebt.value;
    
    form.post(route('admin.pos.store'), {
        onSuccess: () => {
            // Set receipt data and open modal
            receiptData.value = {
                items: currentCart,
                total: receiptTotal,
                paid: receiptPaid,
                change: receiptChange,
                isDebt: receiptDebt,
                customer: receiptCustomer,
                date: new Date().toLocaleString('id-ID')
            };
            showReceiptModal.value = true;
            
            // Clear cart
            cart.value = [];
            customerName.value = '';
            paidAmount.value = 0;
            isDebt.value = false;
        }
    });
};

const printReceipt = () => {
    window.print();
};

const closeReceiptModal = () => {
    showReceiptModal.value = false;
    receiptData.value = null;
};
</script>

<template>
    <Head title="Kalkulator Kasir" />
    <AdminLayout>
        <div class="pos-container">
            <!-- Left Panel: Products -->
            <div class="products-panel">
                <div class="panel-header">
                    <h2>Produk Toko</h2>
                    <input type="text" v-model="searchQuery" placeholder="Cari produk..." class="search-input" />
                </div>
                
                <div class="tabs">
                    <button @click="activeTab = 'digital'" :class="{ active: activeTab === 'digital' }">Digital (Pulsa/Data)</button>
                    <button @click="activeTab = 'physical'" :class="{ active: activeTab === 'physical' }">Fisik (Gas/Galon)</button>
                </div>
                
                <div class="products-grid">
                    <div v-for="product in filteredProducts" :key="product.id" class="product-card" @click="addToCart(product, activeTab)">
                        <div class="product-icon" :class="activeTab">
                            <span v-if="activeTab === 'digital'">📱</span>
                            <span v-else>📦</span>
                        </div>
                        <div class="product-info">
                            <h4 class="product-name">{{ product.name }}</h4>
                            <p class="product-provider" v-if="product.provider">{{ product.provider }}</p>
                            <p class="product-price">{{ formatRupiah(product.price) }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Panel: Cart -->
            <div class="cart-panel">
                <h2>Keranjang Belanja</h2>
                
                <div class="customer-input">
                    <label>Nama Pelanggan (Opsional)</label>
                    <input type="text" v-model="customerName" placeholder="Contoh: Budi" />
                </div>
                
                <div class="cart-items">
                    <div v-if="cart.length === 0" class="empty-cart">Keranjang kosong.</div>
                    <div v-for="(item, index) in cart" :key="index" class="cart-item">
                        <div class="item-details">
                            <h5>{{ item.name }}</h5>
                            <p>{{ formatRupiah(item.price) }} x {{ item.quantity }}</p>
                        </div>
                        <div class="item-actions">
                            <strong>{{ formatRupiah(item.price * item.quantity) }}</strong>
                            <button @click="removeFromCart(index)" class="btn-remove">🗑️</button>
                        </div>
                    </div>
                </div>
                
                <div class="cart-summary">
                    <div class="summary-row total">
                        <span>Total Tagihan:</span>
                        <span>{{ formatRupiah(totalAmount) }}</span>
                    </div>
                    
                    <div class="payment-section">
                        <label>Uang Diterima:</label>
                        <input type="number" v-model="paidAmount" min="0" class="money-input" />
                    </div>
                    
                    <div class="summary-row change" v-if="!isDebt">
                        <span>Kembalian:</span>
                        <span :class="{'text-red': changeAmount < 0}">{{ formatRupiah(changeAmount) }}</span>
                    </div>
                    
                    <div class="debt-toggle">
                        <label>
                            <input type="checkbox" v-model="isDebt" />
                            Masuk Buku Hutang (Bon)
                        </label>
                        <small v-if="isDebt" class="debt-warning">Kekurangan {{ formatRupiah(Math.abs(changeAmount < 0 ? changeAmount : 0)) }} akan dicatat sebagai hutang.</small>
                    </div>
                    
                    <button @click="checkout" class="btn-checkout" :disabled="form.processing || cart.length === 0">
                        {{ form.processing ? 'Menyimpan...' : (isDebt ? 'Simpan & Catat Bon' : 'Bayar & Selesai') }}
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Receipt Modal -->
        <div v-if="showReceiptModal" class="modal-overlay no-print">
            <div class="modal-content text-center">
                <div class="success-icon mb-4">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2" class="w-16 h-16 mx-auto"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Transaksi Berhasil!</h3>
                <p class="text-gray-400 mb-6">Kasir berhasil menyimpan transaksi belanja.</p>
                
                <div class="flex gap-4 justify-center">
                    <button @click="printReceipt" class="btn-print-receipt">
                        🖨️ Cetak Struk
                    </button>
                    <button @click="closeReceiptModal" class="btn-close-receipt">
                        Tutup
                    </button>
                </div>
            </div>
        </div>

        <!-- Hidden Printable Receipt (Only visible on print) -->
        <div v-if="receiptData" class="printable-receipt">
            <div class="receipt-header">
                <h2>BERKAH CELL</h2>
                <p>Jl. Contoh Alamat No. 123</p>
                <p>Telp: 0812-xxxx-xxxx</p>
                <div class="receipt-divider">================================</div>
            </div>
            
            <div class="receipt-info">
                <p>Tanggal: {{ receiptData.date }}</p>
                <p>Pelanggan: {{ receiptData.customer || 'Umum' }}</p>
                <p>Kasir: Admin</p>
                <div class="receipt-divider">--------------------------------</div>
            </div>
            
            <div class="receipt-items">
                <div v-for="(item, idx) in receiptData.items" :key="idx" class="receipt-item-row">
                    <div class="item-name">{{ item.name }}</div>
                    <div class="item-calc">
                        <span>{{ item.quantity }} x {{ formatRupiah(item.price) }}</span>
                        <span>{{ formatRupiah(item.price * item.quantity) }}</span>
                    </div>
                </div>
                <div class="receipt-divider">--------------------------------</div>
            </div>
            
            <div class="receipt-summary">
                <div class="summary-line">
                    <span>Total Belanja</span>
                    <span>{{ formatRupiah(receiptData.total) }}</span>
                </div>
                <div class="summary-line">
                    <span>Tunai</span>
                    <span>{{ formatRupiah(receiptData.paid) }}</span>
                </div>
                <div class="summary-line" v-if="!receiptData.isDebt">
                    <span>Kembali</span>
                    <span>{{ formatRupiah(receiptData.change) }}</span>
                </div>
                <div class="summary-line debt-line" v-if="receiptData.isDebt">
                    <span>Kekurangan (HUTANG)</span>
                    <span>{{ formatRupiah(Math.abs(receiptData.change)) }}</span>
                </div>
            </div>
            
            <div class="receipt-footer">
                <div class="receipt-divider">================================</div>
                <p>Terima Kasih</p>
                <p>Barang yang dibeli tidak dapat ditukar</p>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>
.pos-container { display: flex; flex-direction: column; gap: 24px; min-height: calc(100vh - 100px); }
@media (min-width: 768px) {
    .pos-container { flex-direction: row; height: calc(100vh - 100px); }
}
.products-panel { flex: 2; background: #0f172a; border: 1px solid #1e293b; border-radius: 16px; padding: 20px; display: flex; flex-direction: column; overflow: hidden; }
.cart-panel { flex: 1; background: #0f172a; border: 1px solid #1e293b; border-radius: 16px; padding: 20px; display: flex; flex-direction: column; min-width: 0; }
@media (min-width: 768px) {
    .cart-panel { min-width: 350px; }
}

.panel-header { display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.panel-header h2, .cart-panel h2 { color: #f8fafc; font-size: 1.25rem; font-weight: 700; margin: 0; }
.search-input { padding: 10px 16px; border-radius: 8px; border: 1px solid #334155; background: #1e293b; color: white; width: 100%; max-width: 250px; }

.tabs { display: flex; gap: 10px; margin-bottom: 20px; }
.tabs button { flex: 1; padding: 12px; border-radius: 8px; border: none; background: #1e293b; color: #94a3b8; font-weight: 600; cursor: pointer; transition: 0.2s; }
.tabs button.active { background: #3b82f6; color: white; }

.products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px; overflow-y: auto; padding-right: 8px; }
.product-card { background: #1e293b; border: 1px solid #334155; border-radius: 12px; padding: 16px; cursor: pointer; transition: 0.2s; display: flex; align-items: center; gap: 12px; }
.product-card:hover { border-color: #3b82f6; transform: translateY(-2px); }
.product-icon { width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
.product-icon.digital { background: rgba(59,130,246,0.1); }
.product-icon.physical { background: rgba(16,185,129,0.1); }
.product-info h4 { color: #f8fafc; font-size: 0.95rem; margin: 0 0 4px 0; }
.product-provider { color: #94a3b8; font-size: 0.75rem; margin: 0 0 4px 0; }
.product-price { color: #38bdf8; font-weight: 700; font-size: 1rem; margin: 0; }

.customer-input { margin-bottom: 20px; }
.customer-input label { display: block; color: #94a3b8; font-size: 0.85rem; margin-bottom: 6px; }
.customer-input input { width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #334155; background: #1e293b; color: white; }

.cart-items { flex: 1; overflow-y: auto; border-top: 1px dashed #334155; border-bottom: 1px dashed #334155; padding: 16px 0; margin-bottom: 20px; }
.empty-cart { color: #64748b; text-align: center; font-style: italic; }
.cart-item { display: flex; justify-content: space-between; align-items: center; background: #1e293b; padding: 12px; border-radius: 8px; margin-bottom: 8px; }
.item-details h5 { color: #f8fafc; margin: 0 0 4px 0; font-size: 0.9rem; }
.item-details p { color: #94a3b8; margin: 0; font-size: 0.8rem; }
.item-actions { display: flex; align-items: center; gap: 12px; }
.item-actions strong { color: #fff; font-size: 0.95rem; }
.btn-remove { background: none; border: none; cursor: pointer; opacity: 0.6; transition: 0.2s; }
.btn-remove:hover { opacity: 1; }

.cart-summary { margin-top: auto; }
.summary-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
.summary-row.total { font-size: 1.25rem; font-weight: 800; color: #fff; }
.summary-row.change { font-size: 1.1rem; font-weight: 700; color: #10b981; }
.text-red { color: #ef4444 !important; }

.payment-section { margin-bottom: 16px; }
.payment-section label { display: block; color: #94a3b8; font-size: 0.85rem; margin-bottom: 6px; }
.money-input { width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #334155; background: #1e293b; color: white; font-size: 1.25rem; font-weight: 700; }

.debt-toggle { margin-bottom: 20px; background: rgba(245,158,11,0.1); padding: 12px; border-radius: 8px; border: 1px solid rgba(245,158,11,0.2); }
.debt-toggle label { display: flex; align-items: center; gap: 8px; color: #f59e0b; font-weight: 600; cursor: pointer; }
.debt-warning { display: block; color: #d97706; margin-top: 6px; font-size: 0.8rem; }

.btn-checkout { width: 100%; padding: 16px; border-radius: 12px; border: none; background: linear-gradient(135deg, #0ea5e9, #3b82f6); color: white; font-size: 1.1rem; font-weight: 800; cursor: pointer; transition: 0.2s; }
.btn-checkout:hover:not(:disabled) { box-shadow: 0 4px 15px rgba(14,165,233,0.4); transform: translateY(-2px); }
.btn-checkout:disabled { opacity: 0.5; cursor: not-allowed; }
.modal-overlay {
    position: fixed; inset: 0; background: rgba(0,0,0,0.7); backdrop-filter: blur(4px);
    display: flex; align-items: center; justify-content: center; z-index: 100;
}
.modal-content {
    background: #1e293b; border: 1px solid #334155; border-radius: 16px; padding: 32px; width: 400px; max-width: 90%;
    box-shadow: 0 20px 40px rgba(0,0,0,0.5);
}
.w-16 { width: 64px; } .h-16 { height: 64px; } .mx-auto { margin-left: auto; margin-right: auto; }
.mb-4 { margin-bottom: 16px; } .mb-2 { margin-bottom: 8px; } .mb-6 { margin-bottom: 24px; }
.text-center { text-align: center; } .text-xl { font-size: 1.25rem; } .font-bold { font-weight: 700; }
.text-white { color: #fff; } .text-gray-400 { color: #9ca3af; }
.flex { display: flex; } .gap-4 { gap: 16px; } .justify-center { justify-content: center; }

.btn-print-receipt {
    background: #3b82f6; color: white; border: none; padding: 12px 20px; border-radius: 8px; font-weight: 600; cursor: pointer;
}
.btn-print-receipt:hover { background: #2563eb; }
.btn-close-receipt {
    background: #334155; color: white; border: none; padding: 12px 20px; border-radius: 8px; font-weight: 600; cursor: pointer;
}
.btn-close-receipt:hover { background: #475569; }

/* Printable Receipt (Hidden Normally) */
.printable-receipt { display: none; }

@media print {
    .no-print { display: none !important; }
    .pos-container { display: none !important; }
    header, aside, .sidebar { display: none !important; }
    
    body { background: #fff; color: #000; margin: 0; padding: 0; }
    @page { margin: 0; } /* Remove margins for receipt printer */
    
    .printable-receipt {
        display: block;
        width: 58mm; /* Standard thermal receipt width */
        font-family: monospace;
        font-size: 12px;
        line-height: 1.2;
        padding: 5mm;
    }
    
    .receipt-header, .receipt-footer { text-align: center; }
    .receipt-header h2 { font-size: 16px; margin: 0 0 4px; }
    .receipt-header p { margin: 0; font-size: 10px; }
    
    .receipt-divider { margin: 6px 0; font-size: 10px; white-space: pre; text-align: center; }
    
    .receipt-info p { margin: 2px 0; font-size: 11px; }
    
    .receipt-item-row { margin-bottom: 6px; }
    .item-name { font-weight: bold; margin-bottom: 2px; }
    .item-calc { display: flex; justify-content: space-between; }
    
    .receipt-summary { margin-top: 10px; }
    .summary-line { display: flex; justify-content: space-between; margin-bottom: 4px; }
    .debt-line { font-weight: bold; }
}
</style>
