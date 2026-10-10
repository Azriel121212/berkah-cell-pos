<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    canResetPassword: { type: Boolean },
    status: { type: String },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const showPassword = ref(false);

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Login — BerkahHub Admin" />

    <div class="login-bg">
        <!-- Animated background blobs -->
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>

        <div class="login-wrapper">
            <!-- Left Panel -->
            <div class="left-panel">
                <div class="brand">
                    <div class="brand-icon">
                        <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="40" height="40" rx="12" fill="url(#grad1)"/>
                            <path d="M12 20C12 15.58 15.58 12 20 12C24.42 12 28 15.58 28 20" stroke="white" stroke-width="2.5" stroke-linecap="round"/>
                            <circle cx="20" cy="20" r="4" fill="white"/>
                            <path d="M20 24V29" stroke="white" stroke-width="2.5" stroke-linecap="round"/>
                            <path d="M15 26.5L20 29L25 26.5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <defs>
                                <linearGradient id="grad1" x1="0" y1="0" x2="40" y2="40" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#6366f1"/>
                                    <stop offset="1" stop-color="#8b5cf6"/>
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>
                    <div>
                        <h1 class="brand-name">BerkahHub</h1>
                        <p class="brand-tagline">Management System</p>
                    </div>
                </div>

                <div class="left-content">
                    <h2 class="welcome-title">Selamat Datang<br>di BerkahHub 👋</h2>
                    <p class="welcome-sub">Masuk untuk belanja pulsa, PPOB, gas, dan galon dengan harga terbaik dan proses instan.</p>

                    <div class="feature-list">
                        <div class="feature-item">
                            <div class="feature-dot"></div>
                            <span>Beli Pulsa & Token Listrik 24 Jam</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-dot"></div>
                            <span>Pesan Gas & Galon Cepat Sampai</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-dot"></div>
                            <span>Transaksi Aman & Real-Time</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-dot"></div>
                            <span>Riwayat Transaksi Tersimpan Rapi</span>
                        </div>
                    </div>
                </div>

                <div class="left-footer">
                    <p>© 2025 BerkahHub. All rights reserved.</p>
                </div>
            </div>

            <!-- Right Panel (Form) -->
            <div class="right-panel">
                <div class="form-card">
                    <div class="form-header">
                        <h3 class="form-title">Login Akun</h3>
                        <p class="form-subtitle">Masukkan email dan password Anda</p>
                    </div>

                    <div v-if="status" class="status-msg">
                        {{ status }}
                    </div>

                    <form @submit.prevent="submit" class="login-form">
                        <!-- Email -->
                        <div class="field-group">
                            <label for="email" class="field-label">Email / Username</label>
                            <div class="input-wrapper">
                                <span class="input-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                        <polyline points="22,6 12,13 2,6"/>
                                    </svg>
                                </span>
                                <input
                                    id="email"
                                    type="email"
                                    v-model="form.email"
                                    class="field-input"
                                    placeholder="email@anda.com"
                                    required
                                    autofocus
                                    autocomplete="username"
                                />
                            </div>
                            <InputError :message="form.errors.email" />
                        </div>

                        <!-- Password -->
                        <div class="field-group">
                            <label for="password" class="field-label">Password</label>
                            <div class="input-wrapper">
                                <span class="input-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                    </svg>
                                </span>
                                <input
                                    id="password"
                                    :type="showPassword ? 'text' : 'password'"
                                    v-model="form.password"
                                    class="field-input"
                                    placeholder="••••••••"
                                    required
                                    autocomplete="current-password"
                                />
                                <button type="button" class="toggle-password" @click="showPassword = !showPassword">
                                    <svg v-if="!showPassword" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <svg v-else viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                                        <line x1="1" y1="1" x2="23" y2="23"/>
                                    </svg>
                                </button>
                            </div>
                            <InputError :message="form.errors.password" />
                        </div>

                        <!-- Remember me -->
                        <div class="remember-row">
                            <label class="remember-label">
                                <Checkbox name="remember" v-model:checked="form.remember" class="remember-check" />
                                <span>Ingat saya</span>
                            </label>
                        </div>

                        <!-- Submit -->
                        <button
                            type="submit"
                            class="btn-login"
                            :class="{ 'loading': form.processing }"
                            :disabled="form.processing"
                        >
                            <span v-if="!form.processing">Masuk ke Dashboard</span>
                            <span v-else class="btn-loading">
                                <svg class="spin" viewBox="0 0 24 24" fill="none">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                                </svg>
                                Memproses...
                            </span>
                        </button>
                    </form>

                    <div class="form-hint">
                        <p>Belum punya akun? <a :href="route('register')" class="text-indigo-400 hover:text-indigo-300">Daftar sekarang</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

* { box-sizing: border-box; margin: 0; padding: 0; }

.login-bg {
    min-height: 100vh;
    background: #0a0a1a;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Inter', sans-serif;
    position: relative;
    overflow: hidden;
}

/* Animated blobs */
.blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    opacity: 0.15;
    animation: blobFloat 8s ease-in-out infinite alternate;
}
.blob-1 { width: 500px; height: 500px; background: #6366f1; top: -150px; left: -150px; animation-delay: 0s; }
.blob-2 { width: 400px; height: 400px; background: #8b5cf6; bottom: -100px; right: -100px; animation-delay: 2s; }
.blob-3 { width: 300px; height: 300px; background: #06b6d4; top: 50%; left: 50%; transform: translate(-50%, -50%); animation-delay: 4s; }

@keyframes blobFloat {
    from { transform: scale(1) translate(0, 0); }
    to   { transform: scale(1.1) translate(20px, -20px); }
}

.login-wrapper {
    display: flex;
    width: 100%;
    max-width: 960px;
    min-height: 580px;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 40px 100px rgba(0,0,0,0.5);
    position: relative;
    z-index: 1;
    margin: 24px;
}

/* LEFT PANEL */
.left-panel {
    flex: 1.1;
    background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #1a1a2e 100%);
    padding: 48px 40px;
    display: flex;
    flex-direction: column;
    position: relative;
    overflow: hidden;
}

.left-panel::before {
    content: '';
    position: absolute;
    top: -50px; right: -50px;
    width: 250px; height: 250px;
    background: rgba(99,102,241,0.3);
    border-radius: 50%;
    filter: blur(60px);
}

.brand { display: flex; align-items: center; gap: 14px; margin-bottom: 48px; }
.brand-icon svg { width: 44px; height: 44px; }
.brand-name { font-size: 1.4rem; font-weight: 800; color: #fff; letter-spacing: -0.5px; }
.brand-tagline { font-size: 0.75rem; color: #a5b4fc; font-weight: 500; letter-spacing: 0.05em; text-transform: uppercase; }

.left-content { flex: 1; }

.welcome-title {
    font-size: 2rem;
    font-weight: 800;
    color: #fff;
    line-height: 1.25;
    margin-bottom: 16px;
    letter-spacing: -0.5px;
}

.welcome-sub {
    color: #c7d2fe;
    font-size: 0.9rem;
    line-height: 1.65;
    margin-bottom: 36px;
}

.feature-list { display: flex; flex-direction: column; gap: 14px; }
.feature-item {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #e0e7ff;
    font-size: 0.875rem;
}
.feature-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: linear-gradient(135deg, #a78bfa, #60a5fa);
    flex-shrink: 0;
    box-shadow: 0 0 8px rgba(167,139,250,0.6);
}

.left-footer { color: #6366f1; font-size: 0.75rem; opacity: 0.6; }

/* RIGHT PANEL */
.right-panel {
    flex: 1;
    background: #0f0f1a;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 32px;
}

.form-card {
    width: 100%;
    max-width: 380px;
}

.form-header { margin-bottom: 32px; }
.form-title {
    font-size: 1.6rem;
    font-weight: 800;
    color: #fff;
    margin-bottom: 6px;
    letter-spacing: -0.5px;
}
.form-subtitle { color: #6b7280; font-size: 0.875rem; }

.status-msg {
    background: rgba(16, 185, 129, 0.1);
    border: 1px solid rgba(16, 185, 129, 0.3);
    color: #10b981;
    padding: 10px 14px;
    border-radius: 10px;
    font-size: 0.85rem;
    margin-bottom: 20px;
}

.login-form { display: flex; flex-direction: column; gap: 20px; }

.field-group { display: flex; flex-direction: column; gap: 7px; }
.field-label {
    font-size: 0.8rem;
    font-weight: 600;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: 0.06em;
}

.input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.input-icon {
    position: absolute;
    left: 14px;
    color: #4b5563;
    display: flex;
    align-items: center;
}
.input-icon svg { width: 16px; height: 16px; }

.field-input {
    width: 100%;
    background: #1a1a2e;
    border: 1px solid #2d2d4e;
    color: #f9fafb;
    padding: 12px 40px 12px 42px;
    border-radius: 12px;
    font-size: 0.9rem;
    font-family: 'Inter', sans-serif;
    transition: border-color 0.2s, box-shadow 0.2s;
    outline: none;
}
.field-input::placeholder { color: #4b5563; }
.field-input:focus {
    border-color: #6366f1;
    box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
}

.toggle-password {
    position: absolute;
    right: 12px;
    background: none;
    border: none;
    color: #4b5563;
    cursor: pointer;
    padding: 4px;
    display: flex;
    align-items: center;
    transition: color 0.2s;
}
.toggle-password:hover { color: #9ca3af; }
.toggle-password svg { width: 16px; height: 16px; }

.remember-row { display: flex; align-items: center; justify-content: space-between; }
.remember-label {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #9ca3af;
    font-size: 0.85rem;
    cursor: pointer;
}

.btn-login {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-size: 0.95rem;
    font-weight: 700;
    font-family: 'Inter', sans-serif;
    cursor: pointer;
    transition: opacity 0.2s, transform 0.15s, box-shadow 0.2s;
    box-shadow: 0 4px 20px rgba(99,102,241,0.4);
    letter-spacing: 0.02em;
}
.btn-login:hover:not(:disabled) {
    opacity: 0.92;
    transform: translateY(-1px);
    box-shadow: 0 8px 28px rgba(99,102,241,0.5);
}
.btn-login:active:not(:disabled) { transform: translateY(0); }
.btn-login:disabled { opacity: 0.6; cursor: not-allowed; }

.btn-loading {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.spin {
    width: 18px; height: 18px;
    animation: spin 1s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

.form-hint {
    margin-top: 24px;
    text-align: center;
    color: #4b5563;
    font-size: 0.8rem;
}
.form-hint strong { color: #6366f1; }

@media (max-width: 640px) {
    .login-wrapper { flex-direction: column; min-height: auto; margin: 16px; }
    .left-panel { padding: 32px 24px; }
    .welcome-title { font-size: 1.5rem; }
    .right-panel { padding: 32px 24px; }
}
</style>
