<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import ChatWidget from '@/Components/ChatWidget.vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
</script>

<template>
    <div class="shop-shell">
        <!-- Header -->
        <header class="navbar">
            <div class="nav-container">
                <Link href="/" class="brand">
                    <div class="brand-icon">
                        <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="40" height="40" rx="12" fill="url(#grad2)"/>
                            <path d="M12 20C12 15.58 15.58 12 20 12C24.42 12 28 15.58 28 20" stroke="white" stroke-width="2.5" stroke-linecap="round"/>
                            <circle cx="20" cy="20" r="4" fill="white"/>
                            <path d="M20 24V29" stroke="white" stroke-width="2.5" stroke-linecap="round"/>
                            <path d="M15 26.5L20 29L25 26.5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <defs>
                                <linearGradient id="grad2" x1="0" y1="0" x2="40" y2="40">
                                    <stop stop-color="#0ea5e9"/><stop offset="1" stop-color="#3b82f6"/>
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>
                    <span class="brand-text">BerkahHub</span>
                </Link>

                <nav class="nav-links">
                    <Link :href="route('shop.digital')" class="nav-link" :class="{ active: $page.url === '/digital' }">Pulsa & e-Wallet</Link>
                    <Link :href="route('shop.physical')" class="nav-link" :class="{ active: $page.url === '/physical' }">Gas & Galon</Link>
                </nav>

                <div class="nav-actions">
                    <template v-if="user">
                        <Link v-if="user.role === 'admin'" :href="route('admin.digital-products.index')" class="btn-outline">Dashboard Admin</Link>
                        <Link v-else :href="route('transactions.index')" class="btn-outline">Riwayat Transaksi</Link>
                    </template>
                    <template v-else>
                        <Link :href="route('login')" class="btn-login">Login</Link>
                        <Link :href="route('register')" class="btn-register">Daftar</Link>
                    </template>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <slot />
        </main>

        <!-- Footer -->
        <footer class="footer">
            <div class="footer-container">
                <div class="footer-brand">
                    <h3>BerkahHub</h3>
                    <p>Layanan Pulsa, PPOB, Gas & Galon Terpercaya 24 Jam.</p>
                </div>
                
                <div class="footer-contact">
                    <h4 class="footer-title">Hubungi Kami</h4>
                    <ul class="contact-list">
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <span>Jl. Aria Santika RT 03 RW 03 No 33 Tangerang, Banten</span>
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            <a href="https://wa.me/6281212727373" target="_blank" rel="noopener noreferrer" style="color: inherit; text-decoration: none;">+62 812-1272-7373 (WhatsApp)</a>
                        </li>
                    </ul>
                </div>
                
                <div class="footer-links">
                    <p>&copy; 2026 BerkahHub. All rights reserved.</p>
                </div>
            </div>
        </footer>

        <!-- Floating AI Chatbot -->
        <ChatWidget />
    </div>
</template>


<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
* { box-sizing: border-box; font-family: 'Inter', sans-serif; }

.shop-shell {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    background: #0b0f19;
    color: #e2e8f0;
}

.navbar {
    background: rgba(11, 15, 25, 0.85);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid #1e293b;
    position: sticky;
    top: 0;
    z-index: 50;
}
.nav-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
    height: 72px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
.brand-icon svg { width: 36px; height: 36px; }
.brand-text { font-size: 1.25rem; font-weight: 800; color: #fff; letter-spacing: -0.5px; }

.nav-links { display: flex; gap: 24px; }
.nav-link {
    color: #94a3b8;
    text-decoration: none;
    font-size: 0.95rem;
    font-weight: 500;
    transition: color 0.2s;
}
.nav-link:hover, .nav-link.active { color: #38bdf8; }

.nav-actions { display: flex; align-items: center; gap: 12px; }
.btn-outline {
    padding: 8px 16px;
    border: 1px solid #334155;
    border-radius: 99px;
    color: #cbd5e1;
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 600;
    transition: 0.2s;
}
.btn-outline:hover { background: #1e293b; color: #fff; }

.btn-login { color: #e2e8f0; text-decoration: none; font-size: 0.9rem; font-weight: 500; padding: 8px 12px; }
.btn-login:hover { color: #38bdf8; }
.btn-register {
    padding: 8px 20px;
    background: linear-gradient(135deg, #0ea5e9, #3b82f6);
    color: #fff;
    text-decoration: none;
    border-radius: 99px;
    font-size: 0.9rem;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(14, 165, 233, 0.3);
    transition: 0.2s;
}
.btn-register:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(14, 165, 233, 0.4); }

.main-content { flex: 1; }

.footer {
    background: #070a11;
    border-top: 1px solid #1e293b;
    padding: 40px 24px;
    margin-top: 60px;
}
.footer-container { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 30px; }
.footer-brand { flex: 1; min-width: 250px; }
.footer-brand h3 { font-size: 1.2rem; font-weight: 800; color: #fff; margin-bottom: 6px; }
.footer-brand p { color: #64748b; font-size: 0.9rem; }

.footer-contact { flex: 1; min-width: 250px; }
.footer-title { font-size: 1.1rem; font-weight: 700; color: #fff; margin-bottom: 16px; margin-top: 0; }
.contact-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 12px; }
.contact-list li { display: flex; align-items: flex-start; gap: 10px; color: #94a3b8; font-size: 0.9rem; line-height: 1.5; }
.contact-list svg { width: 18px; height: 18px; color: #38bdf8; flex-shrink: 0; margin-top: 2px; }

.footer-links { width: 100%; border-top: 1px solid #1e293b; padding-top: 20px; margin-top: 10px; display: flex; justify-content: center; }
.footer-links p { color: #475569; font-size: 0.85rem; margin: 0; }

@media (max-width: 768px) {
    .nav-links { display: none; }
}
</style>
