<script setup>
import ShopLayout from '@/Layouts/ShopLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    products: Array,
});

const formatRp = (v) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(v);
const showModal = ref(false);
const selectedProduct = ref(null);
const phoneNumber = ref('');

const buyProduct = (product) => {
    selectedProduct.value = product;
    showModal.value = true;
};

const checkout = () => {
    import('@inertiajs/vue3').then(({ router }) => {
        router.post(route('checkout'), {
            product_id: selectedProduct.value.id,
            product_type: 'digital',
            target_number: phoneNumber.value,
        });
        showModal.value = false;
    });
};
</script>

<template>
    <Head title="Pulsa & e-Wallet - BerkahHub" />
    <ShopLayout>
        <div class="page-header">
            <h1>Pulsa & e-Wallet</h1>
            <p>Isi ulang pulsa, kuota, dan e-Wallet otomatis 24 Jam.</p>
        </div>
        
        <div class="shop-container">
            <div class="product-grid">
                <div v-for="prod in products" :key="prod.id" class="product-card digital-card">
                    <div class="digital-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/>
                        </svg>
                    </div>
                    <h3 class="prod-name">{{ prod.name }}</h3>
                    <p class="prod-price">{{ formatRp(prod.price) }}</p>
                    <button class="btn-buy mt-4" @click="buyProduct(prod)">Beli</button>
                </div>
            </div>
            
            <div v-if="products.length === 0" class="empty-state">
                <p>Belum ada produk digital yang tersedia.</p>
            </div>
        </div>

        <!-- Checkout Modal -->
        <Teleport to="body">
            <div v-if="showModal" class="modal-overlay" @click.self="showModal = false">
                <div class="modal-box">
                    <h2>Beli {{ selectedProduct?.name }}</h2>
                    <p class="price-tag">{{ formatRp(selectedProduct?.price) }}</p>
                    
                    <div class="input-group mt-6">
                        <label>Nomor HP / ID Tujuan</label>
                        <input type="text" v-model="phoneNumber" placeholder="Contoh: 081234567890" autofocus />
                    </div>
                    
                    <div class="modal-actions mt-6">
                        <button class="btn-cancel" @click="showModal = false">Batal</button>
                        <button class="btn-checkout" @click="checkout" :disabled="!phoneNumber">Lanjut Pembayaran</button>
                    </div>
                </div>
            </div>
        </Teleport>
    </ShopLayout>
</template>

<style scoped>
.page-header { background: #111827; padding: 60px 24px; text-align: center; border-bottom: 1px solid #1f2937; }
.page-header h1 { font-size: 2.5rem; font-weight: 800; color: #fff; margin-bottom: 10px; }
.page-header p { color: #94a3b8; font-size: 1.1rem; }

.shop-container { max-width: 1200px; margin: 0 auto; padding: 60px 24px; min-height: 50vh; }
.product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px; }
.product-card { background: #111827; border: 1px solid #1f2937; border-radius: 16px; padding: 24px; transition: 0.2s; text-align: center; }
.product-card:hover { transform: translateY(-4px); border-color: #38bdf8; }

.digital-icon { width: 56px; height: 56px; background: rgba(56, 189, 248, 0.1); color: #38bdf8; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto; }
.digital-icon svg { width: 28px; height: 28px; }

.prod-name { font-size: 1.1rem; font-weight: 700; color: #f1f5f9; margin-bottom: 8px; }
.prod-price { font-size: 1.2rem; font-weight: 800; color: #38bdf8; }

.btn-buy { width: 100%; padding: 10px; background: rgba(56, 189, 248, 0.1); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.2); border-radius: 8px; font-weight: 600; cursor: pointer; transition: 0.2s; }
.btn-buy:hover { background: #38bdf8; color: #0f172a; }
.mt-4 { margin-top: 16px; }
.mt-6 { margin-top: 24px; }

.empty-state { text-align: center; padding: 40px; color: #64748b; }

/* Modal */
.modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.8); display: flex; align-items: center; justify-content: center; z-index: 100; padding: 20px; }
.modal-box { background: #111827; border: 1px solid #1f2937; border-radius: 16px; padding: 32px; width: 100%; max-width: 400px; text-align: center; }
.modal-box h2 { font-size: 1.4rem; color: #fff; margin-bottom: 8px; }
.price-tag { font-size: 1.6rem; font-weight: 800; color: #38bdf8; }

.input-group { text-align: left; }
.input-group label { display: block; font-size: 0.85rem; color: #94a3b8; margin-bottom: 8px; }
.input-group input { width: 100%; background: #0b0f19; border: 1px solid #334155; color: #fff; padding: 12px 16px; border-radius: 8px; outline: none; }
.input-group input:focus { border-color: #38bdf8; }

.modal-actions { display: flex; gap: 12px; }
.btn-cancel { flex: 1; padding: 12px; background: #1e293b; color: #cbd5e1; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
.btn-checkout { flex: 2; padding: 12px; background: #0ea5e9; color: #fff; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
.btn-checkout:disabled { opacity: 0.5; cursor: not-allowed; }
</style>
