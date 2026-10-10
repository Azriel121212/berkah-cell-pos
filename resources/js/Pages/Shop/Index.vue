<script setup>
import ShopLayout from '@/Layouts/ShopLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    featured_digital: Array,
    featured_physical: Array,
});

const formatRp = (v) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(v);
</script>

<template>
    <Head title="BerkahHub - Pulsa & Gas 24 Jam" />
    <ShopLayout>
        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-bg">
                <div class="glow-1"></div>
                <div class="glow-2"></div>
            </div>
            <div class="hero-content">
                <span class="hero-badge">Melayani 24 Jam</span>
                <h1 class="hero-title">Satu Klik Untuk Semua<br>Kebutuhan Warung Anda</h1>
                <p class="hero-desc">Beli pulsa otomatis detik itu juga masuk, atau pesan Gas & Galon langsung diantar ke depan rumah. Solusi cepat tanpa ribet.</p>
                <div class="hero-actions">
                    <Link :href="route('shop.digital')" class="btn-primary">Beli Pulsa Sekarang</Link>
                    <Link :href="route('shop.physical')" class="btn-secondary">Pesan Gas / Galon</Link>
                </div>
            </div>
        </section>

        <div class="shop-container">
            <!-- Digital Section -->
            <section class="product-section">
                <div class="section-header">
                    <h2>🔥 Layanan Digital Terlaris</h2>
                    <Link :href="route('shop.digital')" class="see-all">Lihat Semua</Link>
                </div>
                <div class="product-grid digital-grid">
                    <div v-for="prod in featured_digital" :key="prod.id" class="product-card digital-card">
                        <div class="digital-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/>
                            </svg>
                        </div>
                        <h3 class="prod-name">{{ prod.name }}</h3>
                        <p class="prod-price">{{ formatRp(prod.price) }}</p>
                        <button class="btn-buy mt-4">Beli</button>
                    </div>
                </div>
            </section>

            <!-- Physical Section -->
            <section class="product-section mt-12">
                <div class="section-header">
                    <h2>🚚 Kebutuhan Rumah Tangga</h2>
                    <Link :href="route('shop.physical')" class="see-all">Lihat Semua</Link>
                </div>
                <div class="product-grid physical-grid">
                    <div v-for="prod in featured_physical" :key="prod.id" class="product-card physical-card">
                        <div class="physical-img">
                            <img v-if="prod.image" :src="'/storage/' + prod.image" :alt="prod.name">
                            <div v-else class="img-placeholder">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/>
                                </svg>
                            </div>
                            <div class="stock-badge">Stok: {{ prod.stock }}</div>
                        </div>
                        <div class="card-body">
                            <h3 class="prod-name">{{ prod.name }}</h3>
                            <p class="prod-price">{{ formatRp(prod.price) }}</p>
                            <button class="btn-buy mt-4 w-full">Pesan Sekarang</button>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </ShopLayout>
</template>

<style scoped>
.hero {
    position: relative;
    padding: 100px 24px;
    text-align: center;
    overflow: hidden;
    border-bottom: 1px solid #1e293b;
}
.hero-bg { position: absolute; inset: 0; z-index: 0; pointer-events: none; }
.glow-1 { position: absolute; width: 600px; height: 600px; background: #0ea5e9; border-radius: 50%; filter: blur(150px); opacity: 0.15; top: -200px; left: 50%; transform: translateX(-50%); }
.glow-2 { position: absolute; width: 400px; height: 400px; background: #8b5cf6; border-radius: 50%; filter: blur(120px); opacity: 0.15; bottom: -100px; left: 20%; }

.hero-content { position: relative; z-index: 1; max-width: 800px; margin: 0 auto; }
.hero-badge { display: inline-block; padding: 6px 14px; background: rgba(56, 189, 248, 0.1); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.2); border-radius: 99px; font-size: 0.85rem; font-weight: 600; margin-bottom: 24px; }
.hero-title { font-size: 3.5rem; font-weight: 800; color: #fff; line-height: 1.1; letter-spacing: -1px; margin-bottom: 24px; }
.hero-desc { font-size: 1.1rem; color: #94a3b8; line-height: 1.6; margin-bottom: 40px; max-width: 600px; margin-left: auto; margin-right: auto; }

.hero-actions { display: flex; justify-content: center; gap: 16px; flex-wrap: wrap; }
.btn-primary { padding: 14px 28px; background: linear-gradient(135deg, #0ea5e9, #3b82f6); color: #fff; border-radius: 12px; font-size: 1rem; font-weight: 600; text-decoration: none; box-shadow: 0 8px 25px rgba(14, 165, 233, 0.3); transition: 0.2s; }
.btn-primary:hover { transform: translateY(-2px); box-shadow: 0 12px 30px rgba(14, 165, 233, 0.4); }
.btn-secondary { padding: 14px 28px; background: #1e293b; color: #fff; border-radius: 12px; font-size: 1rem; font-weight: 600; text-decoration: none; border: 1px solid #334155; transition: 0.2s; }
.btn-secondary:hover { background: #334155; }

.shop-container { max-width: 1200px; margin: 0 auto; padding: 60px 24px; }

.section-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 24px; }
.section-header h2 { font-size: 1.5rem; font-weight: 800; color: #fff; }
.see-all { color: #38bdf8; text-decoration: none; font-size: 0.9rem; font-weight: 600; }
.see-all:hover { text-decoration: underline; }

.product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 20px; }

.product-card { background: #111827; border: 1px solid #1f2937; border-radius: 16px; padding: 24px; transition: transform 0.2s, border-color 0.2s; }
.product-card:hover { transform: translateY(-4px); border-color: #38bdf8; }

.digital-icon { width: 56px; height: 56px; background: rgba(56, 189, 248, 0.1); color: #38bdf8; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px; }
.digital-icon svg { width: 28px; height: 28px; }

.prod-name { font-size: 1.1rem; font-weight: 700; color: #f1f5f9; margin-bottom: 8px; }
.prod-price { font-size: 1.2rem; font-weight: 800; color: #38bdf8; }

.btn-buy { width: 100%; padding: 10px; background: rgba(56, 189, 248, 0.1); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.2); border-radius: 8px; font-weight: 600; cursor: pointer; transition: 0.2s; }
.btn-buy:hover { background: #38bdf8; color: #0f172a; }

.physical-card { padding: 0; overflow: hidden; display: flex; flex-direction: column; }
.physical-img { height: 200px; background: #1e293b; position: relative; }
.physical-img img { width: 100%; height: 100%; object-fit: cover; }
.img-placeholder { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #475569; }
.img-placeholder svg { width: 48px; height: 48px; }
.stock-badge { position: absolute; top: 12px; right: 12px; background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(4px); color: #fff; padding: 4px 10px; border-radius: 6px; font-size: 0.8rem; font-weight: 700; }
.card-body { padding: 20px; flex: 1; display: flex; flex-direction: column; }

.mt-4 { margin-top: 16px; }
.mt-12 { margin-top: 48px; }
.w-full { width: 100%; }

@media (max-width: 640px) {
    .hero-title { font-size: 2.5rem; }
}
</style>
