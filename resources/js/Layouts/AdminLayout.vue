<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
const sidebarOpen = ref(true);

const navItems = [
    {
        label: 'Dashboard',
        icon: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>`,
        route: 'admin.dashboard',
    },
    {
        label: 'Produk Digital',
        icon: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>`,
        route: 'admin.digital-products.index',
    },
    {
        label: 'Produk Fisik',
        icon: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>`,
        route: 'admin.physical-products.index',
    },
    {
        label: 'Transaksi',
        icon: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>`,
        route: 'admin.transactions.index',
    },
    {
        label: 'Kalkulator Kasir',
        icon: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="2" width="16" height="20" rx="2" ry="2"/><line x1="8" y1="6" x2="16" y2="6"/><line x1="16" y1="14" x2="16.01" y2="14"/><line x1="12" y1="14" x2="12.01" y2="14"/><line x1="8" y1="14" x2="8.01" y2="14"/><line x1="16" y1="18" x2="16.01" y2="18"/><line x1="12" y1="18" x2="12.01" y2="18"/><line x1="8" y1="18" x2="8.01" y2="18"/></svg>`,
        route: 'admin.pos.index',
    },
    {
        label: 'Buku Hutang',
        icon: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>`,
        route: 'admin.debts.index',
    },
];

const isActive = (routeName) => {
    try { return route().current(routeName); } catch { return false; }
};
</script>

<template>
    <div class="admin-shell">
        <!-- Sidebar -->
        <aside class="sidebar" :class="{ collapsed: !sidebarOpen }">
            <!-- Logo -->
            <div class="sidebar-brand">
                <div class="brand-icon-wrap">
                    <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="40" height="40" rx="12" fill="url(#sbGrad)"/>
                        <path d="M12 20C12 15.58 15.58 12 20 12C24.42 12 28 15.58 28 20" stroke="white" stroke-width="2.5" stroke-linecap="round"/>
                        <circle cx="20" cy="20" r="4" fill="white"/>
                        <path d="M20 24V29" stroke="white" stroke-width="2.5" stroke-linecap="round"/>
                        <path d="M15 26.5L20 29L25 26.5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <defs>
                            <linearGradient id="sbGrad" x1="0" y1="0" x2="40" y2="40">
                                <stop stop-color="#6366f1"/><stop offset="1" stop-color="#8b5cf6"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
                <span v-if="sidebarOpen" class="brand-text">BerkahHub</span>
            </div>

            <!-- Nav -->
            <nav class="sidebar-nav">
                <Link
                    v-for="item in navItems"
                    :key="item.label"
                    :href="route(item.route)"
                    class="nav-item"
                    :class="{ active: isActive(item.route) }"
                >
                    <span class="nav-icon" v-html="item.icon"></span>
                    <span v-if="sidebarOpen" class="nav-label">{{ item.label }}</span>
                </Link>
            </nav>

            <!-- User + Logout -->
            <div class="sidebar-footer">
                <div v-if="sidebarOpen" class="user-info">
                    <div class="user-avatar">{{ user?.name?.charAt(0) ?? 'A' }}</div>
                    <div class="user-meta">
                        <p class="user-name">{{ user?.name }}</p>
                        <p class="user-role">Administrator</p>
                    </div>
                </div>
                <Link :href="route('logout')" method="post" as="button" class="logout-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    <span v-if="sidebarOpen">Logout</span>
                </Link>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Topbar -->
            <header class="topbar">
                <button class="toggle-btn" @click="sidebarOpen = !sidebarOpen">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>
                <div class="topbar-right">
                    <div class="topbar-avatar">{{ user?.name?.charAt(0) ?? 'A' }}</div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="page-body">
                <slot />
            </main>
        </div>
    </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

* { box-sizing: border-box; }

.admin-shell {
    display: flex;
    min-height: 100vh;
    background: #08080f;
    font-family: 'Inter', sans-serif;
    color: #e5e7eb;
}

/* SIDEBAR */
.sidebar {
    width: 240px;
    background: #0d0d1a;
    border-right: 1px solid #1e1e30;
    display: flex;
    flex-direction: column;
    transition: width 0.25s ease;
    flex-shrink: 0;
    position: sticky;
    top: 0;
    height: 100vh;
    overflow: hidden;
}
.sidebar.collapsed { width: 68px; }

.sidebar-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 20px 16px;
    border-bottom: 1px solid #1e1e30;
    min-height: 68px;
}
.brand-icon-wrap svg { width: 36px; height: 36px; flex-shrink: 0; }
.brand-text {
    font-size: 1.1rem;
    font-weight: 800;
    color: #fff;
    white-space: nowrap;
    letter-spacing: -0.3px;
}

.sidebar-nav {
    display: flex;
    flex-direction: column;
    gap: 4px;
    padding: 16px 10px;
    flex: 1;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 12px;
    border-radius: 10px;
    color: #6b7280;
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 500;
    transition: background 0.15s, color 0.15s;
    white-space: nowrap;
    cursor: pointer;
}
.nav-item:hover { background: #1a1a2e; color: #c4b5fd; }
.nav-item.active {
    background: linear-gradient(135deg, rgba(99,102,241,0.2), rgba(139,92,246,0.15));
    color: #a78bfa;
    border: 1px solid rgba(99,102,241,0.2);
}

.nav-icon { display: flex; flex-shrink: 0; }
.nav-icon :deep(svg) { width: 18px; height: 18px; }
.nav-label { white-space: nowrap; }

.sidebar-footer {
    padding: 12px 10px;
    border-top: 1px solid #1e1e30;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px;
}
.user-avatar {
    width: 32px; height: 32px;
    border-radius: 50%;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: #fff;
    font-weight: 700;
    font-size: 0.85rem;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.user-name { font-size: 0.8rem; font-weight: 600; color: #e5e7eb; }
.user-role { font-size: 0.7rem; color: #6b7280; }

.logout-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 10px;
    background: none;
    border: none;
    color: #6b7280;
    font-size: 0.875rem;
    font-weight: 500;
    font-family: 'Inter', sans-serif;
    cursor: pointer;
    text-decoration: none;
    transition: background 0.15s, color 0.15s;
    white-space: nowrap;
    width: 100%;
    text-align: left;
}
.logout-btn:hover { background: rgba(239,68,68,0.1); color: #f87171; }
.logout-btn svg { width: 17px; height: 17px; flex-shrink: 0; }

/* MAIN */
.main-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.topbar {
    height: 68px;
    background: #0d0d1a;
    border-bottom: 1px solid #1e1e30;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 24px;
    position: sticky;
    top: 0;
    z-index: 10;
}

.toggle-btn {
    background: none;
    border: none;
    color: #6b7280;
    cursor: pointer;
    padding: 8px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    transition: background 0.15s, color 0.15s;
}
.toggle-btn:hover { background: #1a1a2e; color: #a78bfa; }
.toggle-btn svg { width: 20px; height: 20px; }

.topbar-right { display: flex; align-items: center; gap: 12px; }
.topbar-avatar {
    width: 36px; height: 36px;
    border-radius: 50%;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: #fff;
    font-weight: 700;
    font-size: 0.9rem;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
}

.page-body { flex: 1; padding: 28px 24px; overflow-y: auto; }
</style>
