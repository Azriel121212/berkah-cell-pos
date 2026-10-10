<script setup>
import ShopLayout from '@/Layouts/ShopLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    transactions: {
        type: Array,
        default: () => []
    }
});

const formatRupiah = (number) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(number);
};

const getStatusColor = (status) => {
    switch (status) {
        case 'SUCCESS': return 'status-success';
        case 'PAID': return 'status-success';
        case 'PENDING': return 'status-warning';
        case 'FAILED': return 'status-danger';
        default: return 'status-secondary';
    }
};
</script>

<template>
    <Head title="Riwayat Transaksi" />
    <ShopLayout>
        <div class="transactions-container">
            <h2 class="page-title">Riwayat Transaksi</h2>
            
            <div v-if="transactions.length === 0" class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                </svg>
                <p>Belum ada transaksi sama sekali nih.</p>
                <Link :href="route('shop.index')" class="btn-primary">Mulai Belanja</Link>
            </div>

            <div v-else class="transactions-list">
                <Link v-for="trx in transactions" :key="trx.id" :href="route('transactions.show', trx.id)" class="transaction-card">
                    <div class="trx-header">
                        <span class="trx-id">TRX-{{ trx.id }}</span>
                        <span class="badge" :class="getStatusColor(trx.status)">{{ trx.status }}</span>
                    </div>
                    <div class="trx-body">
                        <div class="trx-info">
                            <h4>{{ trx.product ? trx.product.name : 'Produk Tidak Diketahui' }}</h4>
                            <p class="trx-date">{{ new Date(trx.created_at).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' }) }}</p>
                        </div>
                        <div class="trx-price">
                            {{ formatRupiah(trx.amount) }}
                        </div>
                    </div>
                </Link>
            </div>
        </div>
    </ShopLayout>
</template>

<style scoped>
.transactions-container {
    max-width: 800px;
    margin: 40px auto;
    padding: 0 20px;
}
.page-title {
    color: #fff; font-size: 2rem; font-weight: 800; margin-bottom: 24px;
}
.empty-state {
    text-align: center; padding: 60px 20px; background: #0f172a; border-radius: 20px; border: 1px solid #1e293b;
}
.empty-state svg {
    width: 64px; height: 64px; color: #334155; margin-bottom: 16px;
}
.empty-state p {
    color: #94a3b8; margin-bottom: 24px;
}
.btn-primary {
    display: inline-block; padding: 12px 24px; background: linear-gradient(135deg, #0ea5e9, #3b82f6); color: white; text-decoration: none; border-radius: 12px; font-weight: 600; transition: 0.2s;
}
.btn-primary:hover {
    box-shadow: 0 4px 15px rgba(14,165,233,0.4); transform: translateY(-2px);
}
.transactions-list {
    display: flex; flex-direction: column; gap: 16px;
}
.transaction-card {
    background: #0f172a; border: 1px solid #1e293b; border-radius: 16px; padding: 20px; text-decoration: none; display: block; transition: 0.2s;
}
.transaction-card:hover {
    border-color: #38bdf8; box-shadow: 0 4px 20px rgba(0,0,0,0.3); transform: translateY(-2px);
}
.trx-header {
    display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #1e293b;
}
.trx-id {
    color: #64748b; font-size: 0.85rem; font-weight: 600;
}
.badge {
    padding: 4px 10px; border-radius: 99px; font-size: 0.75rem; font-weight: 700;
}
.status-success { background: rgba(16, 185, 129, 0.1); color: #10b981; }
.status-warning { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
.status-danger { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
.status-secondary { background: #334155; color: #f8fafc; }

.trx-body {
    display: flex; justify-content: space-between; align-items: center;
}
.trx-info h4 {
    color: #f8fafc; margin: 0 0 4px 0; font-size: 1.1rem;
}
.trx-date {
    color: #94a3b8; font-size: 0.85rem; margin: 0;
}
.trx-price {
    color: #38bdf8; font-weight: 800; font-size: 1.2rem;
}
</style>
