<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    debts: Array
});

const formatRupiah = (number) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
};

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' });
};

const showPaymentModal = ref(false);
const selectedDebt = ref(null);

const form = useForm({
    payment: 0
});

const openPaymentModal = (debt) => {
    selectedDebt.value = debt;
    form.payment = debt.remaining_amount; // Default to full payoff
    showPaymentModal.value = true;
};

const closePaymentModal = () => {
    showPaymentModal.value = false;
    selectedDebt.value = null;
    form.reset();
};

const submitPayment = () => {
    form.patch(route('admin.debts.update', selectedDebt.value.id), {
        onSuccess: () => closePaymentModal()
    });
};
</script>

<template>
    <Head title="Buku Hutang" />
    <AdminLayout>
        <div class="debts-container">
            <div class="header-section">
                <h2>Buku Hutang Pelanggan</h2>
                <p>Catatan tagihan pelanggan yang belum lunas (Bon).</p>
            </div>
            
            <div class="debts-grid">
                <div v-if="debts.length === 0" class="empty-state">
                    Belum ada catatan hutang.
                </div>
                
                <div v-for="debt in debts" :key="debt.id" class="debt-card" :class="{'is-paid': debt.status === 'PAID'}">
                    <div class="debt-header">
                        <span class="customer">{{ debt.customer_name }}</span>
                        <span class="badge" :class="debt.status.toLowerCase()">{{ debt.status === 'PAID' ? 'LUNAS' : 'BELUM LUNAS' }}</span>
                    </div>
                    
                    <div class="debt-body">
                        <div class="info-row">
                            <span>Total Hutang</span>
                            <strong>{{ formatRupiah(debt.total_amount) }}</strong>
                        </div>
                        <div class="info-row">
                            <span>Sudah Dibayar</span>
                            <strong>{{ formatRupiah(debt.paid_amount) }}</strong>
                        </div>
                        <div class="info-row highlight">
                            <span>Sisa Tagihan</span>
                            <strong>{{ formatRupiah(debt.remaining_amount) }}</strong>
                        </div>
                        <div class="info-row date">
                            <span>Tanggal Bon</span>
                            <span>{{ formatDate(debt.created_at) }}</span>
                        </div>
                    </div>
                    
                    <div class="debt-footer" v-if="debt.status === 'UNPAID'">
                        <button @click="openPaymentModal(debt)" class="btn-pay">Bayar Hutang</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Modal -->
        <div v-if="showPaymentModal" class="modal-overlay">
            <div class="modal-content">
                <h3>Bayar Hutang - {{ selectedDebt.customer_name }}</h3>
                <p>Sisa hutang saat ini: <strong>{{ formatRupiah(selectedDebt.remaining_amount) }}</strong></p>
                
                <form @submit.prevent="submitPayment" class="payment-form">
                    <div class="form-group">
                        <label>Nominal Pembayaran</label>
                        <input type="number" v-model="form.payment" min="1" :max="selectedDebt.remaining_amount" class="form-control" />
                    </div>
                    
                    <div class="modal-actions">
                        <button type="button" @click="closePaymentModal" class="btn-cancel">Batal</button>
                        <button type="submit" class="btn-submit" :disabled="form.processing">Simpan Pembayaran</button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>
.debts-container { max-width: 1000px; margin: 0 auto; }
.header-section { margin-bottom: 24px; }
.header-section h2 { color: #fff; font-size: 1.8rem; font-weight: 800; margin: 0 0 8px 0; }
.header-section p { color: #94a3b8; margin: 0; }

.debts-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
.empty-state { grid-column: 1 / -1; background: #0f172a; padding: 40px; text-align: center; border-radius: 16px; border: 1px dashed #334155; color: #64748b; }

.debt-card { background: #0f172a; border: 1px solid #1e293b; border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; }
.debt-card.is-paid { opacity: 0.7; }
.debt-header { padding: 16px 20px; border-bottom: 1px solid #1e293b; display: flex; justify-content: space-between; align-items: center; background: rgba(30,41,59,0.5); }
.customer { font-weight: 700; color: #f8fafc; font-size: 1.1rem; }
.badge { padding: 4px 10px; border-radius: 99px; font-size: 0.75rem; font-weight: 700; }
.badge.unpaid { background: rgba(239,68,68,0.1); color: #ef4444; }
.badge.paid { background: rgba(16,185,129,0.1); color: #10b981; }

.debt-body { padding: 20px; display: flex; flex-direction: column; gap: 12px; }
.info-row { display: flex; justify-content: space-between; align-items: center; }
.info-row span { color: #94a3b8; font-size: 0.9rem; }
.info-row strong { color: #e2e8f0; font-weight: 600; }
.info-row.highlight { margin-top: 8px; padding-top: 12px; border-top: 1px dashed #334155; }
.info-row.highlight span { color: #f8fafc; font-weight: 600; }
.info-row.highlight strong { color: #ef4444; font-size: 1.2rem; font-weight: 800; }
.info-row.date { margin-top: 12px; font-size: 0.8rem; }

.debt-footer { padding: 16px 20px; border-top: 1px solid #1e293b; }
.btn-pay { width: 100%; padding: 12px; background: rgba(59,130,246,0.1); color: #3b82f6; border: 1px solid rgba(59,130,246,0.2); border-radius: 8px; font-weight: 700; cursor: pointer; transition: 0.2s; }
.btn-pay:hover { background: #3b82f6; color: white; }

/* Modal */
.modal-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); display: flex; align-items: center; justify-content: center; z-index: 100; backdrop-filter: blur(4px); }
.modal-content { background: #0f172a; border: 1px solid #1e293b; border-radius: 16px; padding: 24px; width: 100%; max-width: 400px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.5); }
.modal-content h3 { color: #fff; margin: 0 0 8px 0; }
.modal-content p { color: #94a3b8; margin: 0 0 24px 0; }
.form-group { margin-bottom: 20px; }
.form-group label { display: block; color: #94a3b8; font-size: 0.85rem; margin-bottom: 8px; }
.form-control { width: 100%; padding: 12px; background: #1e293b; border: 1px solid #334155; border-radius: 8px; color: white; font-size: 1.1rem; font-weight: 700; }
.modal-actions { display: flex; gap: 12px; justify-content: flex-end; }
.btn-cancel { padding: 10px 16px; background: transparent; border: 1px solid #334155; color: #94a3b8; border-radius: 8px; cursor: pointer; }
.btn-submit { padding: 10px 16px; background: #3b82f6; border: none; color: white; border-radius: 8px; cursor: pointer; font-weight: 600; }
.btn-submit:disabled { opacity: 0.5; }
</style>
