<script setup>
import ShopLayout from '@/Layouts/ShopLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    products: Array,
});

const formatRp = (v) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(v);
const showModal = ref(false);
const selectedProduct = ref(null);
const deliveryMethod = ref('pickup');
const address = ref('');

const buyProduct = (product) => {
    selectedProduct.value = product;
    showModal.value = true;
};

const checkout = () => {
    import('@inertiajs/vue3').then(({ router }) => {
        router.post(route('checkout'), {
            product_id: selectedProduct.value.id,
            product_type: 'physical',
            delivery_option: deliveryMethod.value,
            target_number: address.value, // we store address in target_number for physical
        });
        showModal.value = false;
    });
};
</script>

<template>
    <Head title="Gas & Galon - BerkahHub" />
    <ShopLayout>
        <div class="page-header">
            <h1>Gas & Galon</h1>
            <p>Pesan kebutuhan rumah tangga, ambil sendiri atau diantar ke rumah.</p>
        </div>
        
        <div class="shop-container">
            <div class="product-grid">
                <div v-for="prod in products" :key="prod.id" class="product-card physical-card">
                    <div class="physical-img">
                        <img v-if="prod.image" :src="'/storage/' + prod.image" :alt="prod.name">
                        <div v-else class="img-placeholder">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/>
                            </svg>
                        </div>
                        <div class="stock-badge" :class="{ 'out': prod.stock === 0 }">
                            {{ prod.stock > 0 ? 'Stok: ' + prod.stock : 'Habis' }}
                        </div>
                    </div>
                    <div class="card-body">
                        <h3 class="prod-name">{{ prod.name }}</h3>
                        <p class="prod-price">{{ formatRp(prod.price) }}</p>
                        <button class="btn-buy mt-4 w-full" @click="buyProduct(prod)" :disabled="prod.stock === 0">
                            {{ prod.stock > 0 ? 'Pesan Sekarang' : 'Stok Habis' }}
                        </button>
                    </div>
                </div>
            </div>
            
            <div v-if="products.length === 0" class="empty-state">
                <p>Belum ada produk fisik yang tersedia.</p>
            </div>
        </div>

        <!-- Checkout Modal -->
        <Teleport to="body">
            <div v-if="showModal" class="modal-overlay" @click.self="showModal = false">
                <div class="modal-box">
                    <h2>Pesan {{ selectedProduct?.name }}</h2>
                    <p class="price-tag">{{ formatRp(selectedProduct?.price) }}</p>
                    
                    <div class="input-group mt-6">
                        <label>Metode Pengambilan</label>
                        <select v-model="deliveryMethod">
                            <option value="pickup">Ambil Sendiri di Warung</option>
                            <option value="delivery">Diantar ke Rumah</option>
                        </select>
                    </div>

                    <div v-if="deliveryMethod === 'delivery'" class="input-group mt-4">
                        <label>Alamat Lengkap / Blok</label>
                        <textarea v-model="address" rows="2" placeholder="Contoh: Blok B2 No. 15, titip di pos satpam"></textarea>
                    </div>
                    
                    <div class="modal-actions mt-6">
                        <button class="btn-cancel" @click="showModal = false">Batal</button>
                        <button class="btn-checkout" @click="checkout" :disabled="deliveryMethod === 'delivery' && !address">Lanjut Pembayaran</button>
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
.product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 20px; }

.physical-card { background: #111827; border: 1px solid #1f2937; border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; transition: 0.2s; }
.physical-card:hover { transform: translateY(-4px); border-color: #38bdf8; }

.physical-img { height: 200px; background: #1e293b; position: relative; }
.physical-img img { width: 100%; height: 100%; object-fit: cover; }
.img-placeholder { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #475569; }
.img-placeholder svg { width: 48px; height: 48px; }

.stock-badge { position: absolute; top: 12px; right: 12px; background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(4px); color: #fff; padding: 4px 10px; border-radius: 6px; font-size: 0.8rem; font-weight: 700; }
.stock-badge.out { background: rgba(239, 68, 68, 0.9); }

.card-body { padding: 20px; flex: 1; display: flex; flex-direction: column; text-align: center; }
.prod-name { font-size: 1.1rem; font-weight: 700; color: #f1f5f9; margin-bottom: 8px; }
.prod-price { font-size: 1.2rem; font-weight: 800; color: #38bdf8; }

.btn-buy { padding: 10px; background: rgba(56, 189, 248, 0.1); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.2); border-radius: 8px; font-weight: 600; cursor: pointer; transition: 0.2s; }
.btn-buy:hover:not(:disabled) { background: #38bdf8; color: #0f172a; }
.btn-buy:disabled { opacity: 0.5; cursor: not-allowed; }

.w-full { width: 100%; }
.mt-4 { margin-top: 16px; }
.mt-6 { margin-top: 24px; }

.empty-state { text-align: center; padding: 40px; color: #64748b; }

/* Modal */
.modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.8); display: flex; align-items: center; justify-content: center; z-index: 100; padding: 20px; }
.modal-box { background: #111827; border: 1px solid #1f2937; border-radius: 16px; padding: 32px; width: 100%; max-width: 440px; text-align: center; }
.modal-box h2 { font-size: 1.4rem; color: #fff; margin-bottom: 8px; }
.price-tag { font-size: 1.6rem; font-weight: 800; color: #38bdf8; }

.input-group { text-align: left; }
.input-group label { display: block; font-size: 0.85rem; color: #94a3b8; margin-bottom: 8px; }
.input-group input, .input-group select, .input-group textarea { width: 100%; background: #0b0f19; border: 1px solid #334155; color: #fff; padding: 12px 16px; border-radius: 8px; outline: none; font-family: inherit; }
.input-group input:focus, .input-group select:focus, .input-group textarea:focus { border-color: #38bdf8; }

.modal-actions { display: flex; gap: 12px; }
.btn-cancel { flex: 1; padding: 12px; background: #1e293b; color: #cbd5e1; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
.btn-checkout { flex: 2; padding: 12px; background: #0ea5e9; color: #fff; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
.btn-checkout:disabled { opacity: 0.5; cursor: not-allowed; }
</style>
