<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    transactions: Array,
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

const form = useForm({
    status: ''
});

const updateStatus = (id, newStatus) => {
    if (confirm(`Ubah status menjadi ${newStatus}?`)) {
        form.status = newStatus;
        form.put(route('admin.transactions.update', id));
    }
};
</script>

<template>
    <Head title="Manajemen Transaksi" />

    <AdminLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Transaksi</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200 text-sm text-gray-500">
                                    <th class="p-4">Tgl</th>
                                    <th class="p-4">ID Transaksi</th>
                                    <th class="p-4">Pelanggan</th>
                                    <th class="p-4">Produk</th>
                                    <th class="p-4">Nominal</th>
                                    <th class="p-4">Status</th>
                                    <th class="p-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="trx in transactions" :key="trx.id" class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="p-4 text-xs text-gray-500">{{ new Date(trx.created_at).toLocaleDateString('id-ID') }}</td>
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
                                    <td class="p-4 text-right">
                                        <select 
                                            class="status-select" 
                                            :value="trx.status" 
                                            @change="updateStatus(trx.id, $event.target.value)"
                                        >
                                            <option value="PENDING">PENDING</option>
                                            <option value="PAID">PAID</option>
                                            <option value="SUCCESS">SUCCESS</option>
                                            <option value="FAILED">FAILED</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr v-if="transactions.length === 0">
                                    <td colspan="7" class="p-8 text-center text-gray-500">Belum ada transaksi.</td>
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
.badge {
    padding: 4px 10px; border-radius: 99px; font-size: 0.75rem; font-weight: 700; display: inline-block;
}
.status-success { background: rgba(16, 185, 129, 0.1); color: #10b981; }
.status-warning { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
.status-danger { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
.status-secondary { background: #e2e8f0; color: #475569; }

.status-select {
    font-size: 0.8rem;
    padding: 4px 8px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    background: #f8fafc;
    color: #334155;
    outline: none;
    cursor: pointer;
}
.status-select:focus {
    border-color: #3b82f6;
}
</style>
