<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    products: Array
});

// Color Themes
const colorThemes = [
    { id: 'red', name: 'Merah (Telkomsel)', bg: '#fef2f2', border: '#fca5a5', text: '#dc2626', headerBg: '#ef4444', headerText: '#fff' },
    { id: 'yellow', name: 'Kuning (Indosat)', bg: '#fffbe5', border: '#fcd34d', text: '#d97706', headerBg: '#fcd34d', headerText: '#92400e' },
    { id: 'blue', name: 'Biru (XL/Axis)', bg: '#eff6ff', border: '#93c5fd', text: '#2563eb', headerBg: '#3b82f6', headerText: '#fff' },
    { id: 'purple', name: 'Ungu (Tri)', bg: '#faf5ff', border: '#d8b4fe', text: '#9333ea', headerBg: '#a855f7', headerText: '#fff' },
    { id: 'pink', name: 'Pink (Smartfren)', bg: '#fff5f5', border: '#fecaca', text: '#e11d48', headerBg: '#fb7185', headerText: '#fff' },
    { id: 'dark', name: 'Gelap (Token/PLN)', bg: '#f8fafc', border: '#94a3b8', text: '#334155', headerBg: '#334155', headerText: '#fff' },
    { id: 'green', name: 'Hijau (Gojek/Grab)', bg: '#f0fdf4', border: '#86efac', text: '#16a34a', headerBg: '#22c55e', headerText: '#fff' },
];

const getTheme = (id) => colorThemes.find(c => c.id === id) || colorThemes[5];

// State
const storeName = ref('BERKAH CELL');
const posterTitle = ref('DAFTAR HARGA PULSA & KUOTA');
const groups = ref([
    { id: 1, title: 'Telkomsel', theme: 'red', items: [{ name: 'Pulsa 10.000', price: 12000 }] }
]);

const formatRupiah = (number) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
};

// Actions
const addGroup = () => {
    groups.value.push({
        id: Date.now(),
        title: 'Kategori Baru',
        theme: 'blue',
        items: []
    });
};

const removeGroup = (index) => {
    groups.value.splice(index, 1);
};

const addItem = (groupIndex) => {
    groups.value[groupIndex].items.push({ name: 'Item Baru', price: 0 });
};

const removeItem = (groupIndex, itemIndex) => {
    groups.value[groupIndex].items.splice(itemIndex, 1);
};

const autoLoadFromDB = () => {
    if (!confirm('Peringatan: Ini akan menghapus semua kategori yang ada di editor dan menggantinya dengan data dari database. Lanjutkan?')) return;
    
    // Group logic: check the first word of the product name, or specific keywords
    const tempGroups = {};
    props.products.forEach(p => {
        const nameLower = p.name.toLowerCase();
        let provider = 'Lainnya';
        let theme = 'dark';
        
        if (nameLower.includes('telkomsel') || nameLower.includes('simpati') || nameLower.includes('as')) { provider = 'Telkomsel'; theme = 'red'; }
        else if (nameLower.includes('indosat') || nameLower.includes('im3')) { provider = 'Indosat'; theme = 'yellow'; }
        else if (nameLower.includes('xl') || nameLower.includes('axis')) { provider = 'XL / Axis'; theme = 'blue'; }
        else if (nameLower.includes('tri') || nameLower.includes('three')) { provider = 'Tri'; theme = 'purple'; }
        else if (nameLower.includes('smartfren')) { provider = 'Smartfren'; theme = 'pink'; }
        else if (nameLower.includes('token') || nameLower.includes('pln') || nameLower.includes('listrik')) { provider = 'PLN Token'; theme = 'yellow'; }
        else if (nameLower.includes('dana') || nameLower.includes('ovo') || nameLower.includes('shopee') || nameLower.includes('gopay')) { provider = 'E-Wallet'; theme = 'blue'; }

        if (!tempGroups[provider]) tempGroups[provider] = { title: provider, theme: theme, items: [] };
        tempGroups[provider].items.push({ name: p.name, price: p.price });
    });

    groups.value = Object.values(tempGroups).map((g, index) => ({
        id: Date.now() + index,
        title: g.title,
        theme: g.theme,
        items: g.items
    }));
};
</script>

<template>
    <Head title="Poster Builder" />
    
    <div class="builder-layout">
        <!-- Editor Sidebar (Hidden on Print) -->
        <div class="editor-panel no-print">
            <div class="editor-header">
                <h2>🛠️ Poster Builder</h2>
                <Link :href="route('admin.digital-products.index')" class="btn-back">Kembali</Link>
            </div>
            
            <div class="editor-actions">
                <button @click="autoLoadFromDB" class="btn-load">⚡ Muat Otomatis (Database)</button>
                <button onclick="window.print()" class="btn-print-large">🖨️ Cetak Poster</button>
            </div>

            <div class="editor-scroll">
                <div class="form-group">
                    <label>Nama Konter / Toko</label>
                    <input type="text" v-model="storeName" class="form-input" />
                </div>
                <div class="form-group">
                    <label>Judul Poster</label>
                    <input type="text" v-model="posterTitle" class="form-input" />
                </div>

                <hr class="divider" />
                
                <div class="groups-editor">
                    <div v-for="(group, gIndex) in groups" :key="group.id" class="group-card">
                        <div class="group-card-header">
                            <input type="text" v-model="group.title" class="group-title-input" />
                            <button @click="removeGroup(gIndex)" class="btn-remove" title="Hapus Kategori">✖</button>
                        </div>
                        <div class="form-group">
                            <label>Warna Kotak</label>
                            <select v-model="group.theme" class="form-input">
                                <option v-for="theme in colorThemes" :value="theme.id" :key="theme.id">{{ theme.name }}</option>
                            </select>
                        </div>
                        
                        <div class="items-list">
                            <div v-for="(item, iIndex) in group.items" :key="iIndex" class="item-edit-row">
                                <input type="text" v-model="item.name" placeholder="Nama" class="form-input input-name" />
                                <input type="text" v-model="item.price" placeholder="Harga" class="form-input input-price" />
                                <button @click="removeItem(gIndex, iIndex)" class="btn-remove-item">✖</button>
                            </div>
                        </div>
                        <button @click="addItem(gIndex)" class="btn-add-item">+ Tambah Barang</button>
                    </div>
                </div>
                <button @click="addGroup" class="btn-add-group">+ Tambah Kategori Baru</button>
            </div>
        </div>

        <!-- Live Preview Area -->
        <div class="preview-panel">
            <div class="print-container">
                <div class="poster-title">
                    <h1>{{ posterTitle }}</h1>
                    <h2>{{ storeName }}</h2>
                </div>

                <div class="poster-grid">
                    <div v-for="group in groups" :key="group.id" class="provider-box" 
                         :style="{ 
                             backgroundColor: getTheme(group.theme).bg, 
                             borderColor: getTheme(group.theme).border 
                         }">
                        <div class="provider-header" 
                             :style="{ 
                                 backgroundColor: getTheme(group.theme).headerBg, 
                                 color: getTheme(group.theme).headerText 
                             }">
                            {{ group.title }}
                        </div>
                        <div class="provider-items">
                            <div v-if="group.items.length === 0" class="empty-items">*Belum ada item*</div>
                            <div v-for="(item, idx) in group.items" :key="idx" class="item-row">
                                <span class="item-name" :style="{ color: getTheme(group.theme).text }">{{ item.name }}</span>
                                <span class="item-price">{{ formatRupiah(item.price) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="poster-footer">
                    * Harga dapat berubah sewaktu-waktu. Terima kasih telah berbelanja di {{ storeName }}.
                    <div class="mascot-container">
                        <img src="/images/mascot.png" alt="Mascot" class="mascot-img" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap');

/* Builder Layout */
.builder-layout {
    display: flex;
    flex-direction: column;
    height: 100vh;
    overflow: hidden;
    background: #f1f5f9;
}
@media (min-width: 768px) {
    .builder-layout { flex-direction: row; }
}

/* Editor Panel */
.editor-panel {
    width: 100%;
    background: #1e293b;
    color: #f8fafc;
    display: flex;
    flex-direction: column;
    border-right: 1px solid #334155;
    z-index: 10;
}
@media (min-width: 768px) {
    .editor-panel { width: 400px; }
}
.editor-header {
    padding: 16px 20px;
    border-bottom: 1px solid #334155;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.editor-header h2 { margin: 0; font-size: 1.2rem; }
.btn-back { color: #94a3b8; text-decoration: none; font-size: 0.9rem; border: 1px solid #334155; padding: 4px 10px; border-radius: 6px; }
.btn-back:hover { color: #fff; background: #334155; }

.editor-actions {
    padding: 16px 20px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    background: #0f172a;
    border-bottom: 1px solid #334155;
}
.btn-load { background: #475569; color: white; border: none; padding: 10px; border-radius: 8px; cursor: pointer; font-weight: 600; }
.btn-load:hover { background: #64748b; }
.btn-print-large { background: #3b82f6; color: white; border: none; padding: 12px; border-radius: 8px; cursor: pointer; font-weight: 800; font-size: 1.05rem; }
.btn-print-large:hover { background: #2563eb; }

.editor-scroll {
    padding: 20px;
    overflow-y: auto;
    flex: 1;
}

.form-group { margin-bottom: 16px; }
.form-group label { display: block; font-size: 0.85rem; color: #94a3b8; margin-bottom: 6px; font-weight: 600; }
.form-input { width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #475569; background: #0f172a; color: white; }
.divider { border: 0; border-top: 1px dashed #475569; margin: 20px 0; }

.group-card { background: #334155; border-radius: 10px; padding: 16px; margin-bottom: 16px; }
.group-card-header { display: flex; gap: 10px; margin-bottom: 12px; }
.group-title-input { flex: 1; padding: 8px; border-radius: 6px; border: 1px solid #475569; background: #1e293b; color: white; font-weight: 700; }
.btn-remove { background: #ef4444; color: white; border: none; border-radius: 6px; width: 36px; cursor: pointer; }

.items-list { display: flex; flex-direction: column; gap: 8px; margin-bottom: 12px; }
.item-edit-row { display: flex; gap: 8px; }
.input-name { flex: 2; min-width: 0; }
.input-price { flex: 1; min-width: 0; }
.btn-remove-item { background: transparent; color: #ef4444; border: 1px solid #ef4444; border-radius: 4px; padding: 0 8px; cursor: pointer; }

.btn-add-item { width: 100%; padding: 8px; background: rgba(59,130,246,0.1); color: #60a5fa; border: 1px dashed #3b82f6; border-radius: 6px; cursor: pointer; }
.btn-add-group { width: 100%; padding: 12px; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; }

/* Preview Panel */
.preview-panel {
    flex: 1;
    overflow-y: auto;
    display: flex;
    justify-content: center;
    padding: 40px;
}
.print-container {
    width: 100%;
    max-width: 900px;
    background: #fff;
    font-family: 'Poppins', sans-serif;
    color: #000;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    border-radius: 4px;
    min-height: 842px; /* A4 rough min height */
}

.poster-title {
    text-align: center;
    padding: 40px 20px 20px;
}
.poster-title h1 {
    font-size: 2.5rem;
    font-weight: 800;
    margin: 0;
    color: #1e293b;
    text-transform: uppercase;
}
.poster-title h2 {
    font-size: 1.5rem;
    font-weight: 700;
    margin: 5px 0 0;
    color: #3b82f6;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.poster-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
    padding: 20px 40px;
}

.provider-box {
    border: 2px solid;
    border-radius: 12px;
    overflow: hidden;
    break-inside: avoid;
}

.provider-header {
    padding: 12px 16px;
    font-weight: 800;
    font-size: 1.2rem;
    text-align: center;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.provider-items { padding: 12px 16px; }
.empty-items { text-align: center; color: #94a3b8; font-style: italic; font-size: 0.9rem; }

.item-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px dashed rgba(0,0,0,0.1);
}
.item-row:last-child { border-bottom: none; }

.item-name { font-weight: 700; font-size: 1.1rem; }
.item-price { font-weight: 800; font-size: 1.2rem; color: #0f172a; }

.poster-footer {
    text-align: center;
    padding: 40px 20px;
    font-size: 0.9rem;
    color: #64748b;
    font-weight: 600;
    position: relative;
}

.mascot-container {
    margin-top: 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 4px;
}
.mascot-img {
    width: 90px;
    height: 90px;
    object-fit: contain;
    opacity: 0.8;
}

/* Print CSS */
@media print {
    * {
        -webkit-print-color-adjust: exact !important; 
        print-color-adjust: exact !important; 
        color-adjust: exact !important;
    }
    .no-print { display: none !important; }
    .builder-layout { display: block; height: auto; overflow: visible; background: #fff; }
    .preview-panel { padding: 0; display: block; overflow: visible; }
    .print-container { box-shadow: none; max-width: none; border-radius: 0; min-height: 0; padding: 1cm; }
    body { background: #fff; }
    @page { margin: 0; }
    .poster-grid { padding: 10px; gap: 15px; grid-template-columns: repeat(2, 1fr); }
    .poster-title { padding: 20px 0 10px; }
    .provider-box { border-width: 3px; }
}
</style>
