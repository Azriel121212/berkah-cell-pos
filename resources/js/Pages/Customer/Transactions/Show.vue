<script setup>
import ShopLayout from '@/Layouts/ShopLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { onMounted } from 'vue';

const props = defineProps({
    transaction: Object,
    product: Object,
    clientKey: String,
    isProduction: Boolean,
});

const formatRupiah = (number) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(number);
};

const pay = () => {
    window.snap.pay(props.transaction.snap_token, {
        onSuccess: function(result){
            alert("Pembayaran berhasil!");
            router.reload();
        },
        onPending: function(result){
            alert("Menunggu pembayaran Anda!");
        },
        onError: function(result){
            alert("Pembayaran gagal!");
        },
        onClose: function(){
            alert('Anda menutup popup tanpa menyelesaikan pembayaran.');
        }
    });
};

onMounted(() => {
    const script = document.createElement('script');
    script.src = props.isProduction 
        ? "https://app.midtrans.com/snap/snap.js" 
        : "https://app.sandbox.midtrans.com/snap/snap.js";
    script.setAttribute('data-client-key', props.clientKey);
    document.head.appendChild(script);
});
</script>

<template>
    <Head title="Detail Transaksi" />
    <ShopLayout>
        <div class="transaction-detail-container">
            <div class="detail-card">
                <div class="detail-header">
                    <h2>Detail Transaksi</h2>
                    <span class="badge" :class="{
                        'success': transaction.status === 'SUCCESS' || transaction.status === 'PAID',
                        'warning': transaction.status === 'PENDING',
                        'danger': transaction.status === 'FAILED'
                    }">{{ transaction.status }}</span>
                </div>
                
                <div class="detail-body">
                    <div class="info-row">
                        <span>Nomor Transaksi</span>
                        <strong>TRX-{{ transaction.id }}</strong>
                    </div>
                    <div class="info-row">
                        <span>Tanggal</span>
                        <strong>{{ new Date(transaction.created_at).toLocaleString('id-ID') }}</strong>
                    </div>
                    <div class="info-row">
                        <span>Produk</span>
                        <strong>{{ product ? product.name : 'Produk Tidak Ditemukan' }}</strong>
                    </div>
                    
                    <div v-if="transaction.target_number" class="info-row">
                        <span>Nomor Tujuan (Pulsa/Wallet)</span>
                        <strong>{{ transaction.target_number }}</strong>
                    </div>
                    
                    <div v-if="transaction.delivery_option" class="info-row">
                        <span>Opsi Pengiriman</span>
                        <strong style="text-transform: capitalize;">{{ transaction.delivery_option }}</strong>
                    </div>

                    <div class="info-row total-row">
                        <span>Total Pembayaran</span>
                        <strong class="total-price">{{ formatRupiah(transaction.amount) }}</strong>
                    </div>
                </div>

                <div class="detail-footer">
                    <button v-if="transaction.status === 'PENDING'" @click="pay" class="btn-pay">
                        Bayar Sekarang
                    </button>
                    <p v-else-if="transaction.status === 'SUCCESS' || transaction.status === 'PAID'" class="success-message">
                        Transaksi telah berhasil diselesaikan. Terima kasih!
                    </p>
                </div>
            </div>
        </div>
    </ShopLayout>
</template>

<style scoped>
.transaction-detail-container { max-width: 600px; margin: 60px auto; padding: 0 20px; }
.detail-card { background: #0f172a; border: 1px solid #1e293b; border-radius: 24px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.4); }
.detail-header { background: linear-gradient(135deg, #1e293b, #0f172a); padding: 24px 32px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #1e293b; }
.detail-header h2 { color: #fff; font-size: 1.4rem; font-weight: 800; margin: 0; }

.badge { padding: 6px 14px; border-radius: 99px; font-size: 0.8rem; font-weight: 700; }
.badge.success { background: rgba(16, 185, 129, 0.1); color: #10b981; }
.badge.warning { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
.badge.danger { background: rgba(239, 68, 68, 0.1); color: #ef4444; }

.detail-body { padding: 32px; display: flex; flex-direction: column; gap: 20px; }
.info-row { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed #334155; padding-bottom: 12px; }
.info-row span { color: #94a3b8; font-size: 0.95rem; }
.info-row strong { color: #f8fafc; font-size: 1rem; text-align: right; }
.total-row { border-bottom: none; margin-top: 10px; padding-top: 10px; border-top: 2px solid #334155; }
.total-row span { font-weight: 700; color: #fff; font-size: 1.1rem; }
.total-price { color: #38bdf8 !important; font-size: 1.4rem !important; font-weight: 800; }

.detail-footer { padding: 0 32px 32px; }
.btn-pay { width: 100%; padding: 16px; background: linear-gradient(135deg, #0ea5e9, #3b82f6); color: white; border: none; border-radius: 12px; font-weight: 800; font-size: 1.1rem; cursor: pointer; transition: 0.2s; box-shadow: 0 8px 20px rgba(14,165,233,0.3); }
.btn-pay:hover { transform: translateY(-2px); box-shadow: 0 12px 25px rgba(14,165,233,0.5); }
.success-message { text-align: center; color: #10b981; font-weight: 600; padding: 16px; background: rgba(16,185,129,0.1); border-radius: 12px; margin: 0; }
</style>
