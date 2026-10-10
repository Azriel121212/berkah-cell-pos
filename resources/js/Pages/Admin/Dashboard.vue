<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    stats: Object,
    recentTransactions: Array,
});

const formatRp = (v) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(v);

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
    <Head title="Admin Dashboard" />

    <AdminLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Overview</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <!-- Stats Row -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="stat-card">
                        <div class="stat-icon revenue-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                            </svg>
                        </div>
                        <div class="stat-info">
                            <p>Total Pendapatan</p>
                            <h3>{{ formatRp(stats.revenue) }}</h3>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon trx-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                            </svg>
                        </div>
                        <div class="stat-info">
                            <p>Total Transaksi</p>
                            <h3>{{ stats.transactions }}</h3>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon digi-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/>
                            </svg>
                        </div>
                        <div class="stat-info">
                            <p>Produk Digital</p>
                            <h3>{{ stats.digital_products }}</h3>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon phys-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/>
                            </svg>
                        </div>
                        <div class="stat-info">
                            <p>Produk Fisik</p>
                            <h3>{{ stats.physical_products }}</h3>
                        </div>
                    </div>
                </div>

                <!-- Recent Transactions -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-lg font-bold">Transaksi Terbaru</h3>
                        <Link :href="route('admin.transactions.index')" class="text-blue-500 hover:underline">Lihat Semua</Link>
                    </div>
                    <div class="p-0">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200 text-sm text-gray-500">
                                    <th class="p-4">ID Transaksi</th>
                                    <th class="p-4">Pelanggan</th>
                                    <th class="p-4">Produk</th>
                                    <th class="p-4">Nominal</th>
                                    <th class="p-4">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="trx in recentTransactions" :key="trx.id" class="border-b border-gray-100 hover:bg-gray-50 transition">
                                    <td class="p-4 font-mono text-xs text-gray-600">TRX-{{ trx.id }}</td>
                                    <td class="p-4">
                                        <div class="font-semibold">{{ trx.user.name }}</div>
                                        <div class="text-xs text-gray-500">{{ trx.user.email }}</div>
                                    </td>
                                    <td class="p-4">
                                        <div>{{ trx.product ? trx.product.name : 'Unknown' }}</div>
                                        <div class="text-xs text-gray-500 capitalize">{{ trx.product_type }}</div>
                                    </td>
                                    <td class="p-4 font-bold text-gray-700">{{ formatRp(trx.amount) }}</td>
                                    <td class="p-4">
                                        <span class="badge" :class="getStatusColor(trx.status)">{{ trx.status }}</span>
                                    </td>
                                </tr>
                                <tr v-if="recentTransactions.length === 0">
                                    <td colspan="5" class="p-8 text-center text-gray-500">Belum ada transaksi.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>
.stat-card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    display: flex;
    align-items: center;
    gap: 20px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    transition: transform 0.2s;
}
.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
}
.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.stat-icon svg { width: 30px; height: 30px; }
.revenue-icon { background: rgba(16, 185, 129, 0.1); color: #10b981; }
.trx-icon { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
.digi-icon { background: rgba(139, 92, 246, 0.1); color: #8b5cf6; }
.phys-icon { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }

.stat-info p {
    margin: 0;
    color: #64748b;
    font-size: 0.9rem;
    font-weight: 600;
}
.stat-info h3 {
    margin: 4px 0 0 0;
    color: #1e293b;
    font-size: 1.5rem;
    font-weight: 800;
}

.badge {
    padding: 4px 10px; border-radius: 99px; font-size: 0.75rem; font-weight: 700; display: inline-block;
}
.status-success { background: rgba(16, 185, 129, 0.1); color: #10b981; }
.status-warning { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
.status-danger { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
.status-secondary { background: #e2e8f0; color: #475569; }
</style>
