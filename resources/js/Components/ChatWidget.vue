<script setup>
import { ref, nextTick, onMounted } from 'vue';
import axios from 'axios';

const isOpen = ref(false);
const messages = ref([
    { role: 'ai', text: 'Halo! Saya AI Asisten BerkahHub. Ada yang bisa dibantu soal pulsa atau pesanan gas hari ini?' }
]);
const inputMsg = ref('');
const isTyping = ref(false);
const chatBody = ref(null);

const toggleChat = () => {
    isOpen.value = !isOpen.value;
    if (isOpen.value) {
        scrollToBottom();
    }
};

const scrollToBottom = async () => {
    await nextTick();
    if (chatBody.value) {
        chatBody.value.scrollTop = chatBody.value.scrollHeight;
    }
};

const sendMessage = async () => {
    if (!inputMsg.value.trim()) return;

    const userText = inputMsg.value;
    messages.value.push({ role: 'user', text: userText });
    inputMsg.value = '';
    isTyping.value = true;
    scrollToBottom();

    try {
        const res = await axios.post('/api/chat', { message: userText });
        messages.value.push({ role: 'ai', text: res.data.reply });
    } catch (err) {
        if (err.response && err.response.data && err.response.data.reply) {
            messages.value.push({ role: 'ai', text: err.response.data.reply });
        } else {
            messages.value.push({ role: 'ai', text: 'Waduh, sistem AI sedang offline. Mohon coba beberapa saat lagi ya.' });
        }
    } finally {
        isTyping.value = false;
        scrollToBottom();
    }
};
</script>

<template>
    <div class="chat-widget-container">
        <!-- Chat Bubble Button -->
        <button v-if="!isOpen" class="chat-toggle" @click="toggleChat">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
            </svg>
            <span class="ping-badge"></span>
        </button>

        <!-- Chat Window -->
        <div v-else class="chat-window">
            <div class="chat-header">
                <div class="chat-title">
                    <div class="ai-avatar">AI</div>
                    <div>
                        <h4>Asisten BerkahHub</h4>
                        <p class="status-online">Online</p>
                    </div>
                </div>
                <button class="close-btn" @click="toggleChat">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            
            <div class="chat-body" ref="chatBody">
                <div v-for="(msg, i) in messages" :key="i" class="chat-bubble-wrapper" :class="msg.role">
                    <div class="chat-bubble">{{ msg.text }}</div>
                </div>
                <div v-if="isTyping" class="chat-bubble-wrapper ai">
                    <div class="chat-bubble typing">
                        <span>.</span><span>.</span><span>.</span>
                    </div>
                </div>
            </div>

            <div class="chat-input-area">
                <input type="text" v-model="inputMsg" @keyup.enter="sendMessage" placeholder="Tanya tentang stok, harga..." />
                <button class="send-btn" @click="sendMessage" :disabled="!inputMsg.trim() || isTyping">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>
.chat-widget-container { position: fixed; bottom: 24px; right: 24px; z-index: 9999; font-family: 'Inter', sans-serif; }

.chat-toggle {
    width: 60px; height: 60px;
    background: linear-gradient(135deg, #0ea5e9, #3b82f6);
    color: white; border: none; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; box-shadow: 0 10px 25px rgba(14,165,233,0.4);
    position: relative; transition: transform 0.2s;
}
.chat-toggle:hover { transform: scale(1.05); }
.chat-toggle svg { width: 28px; height: 28px; }
.ping-badge { position: absolute; top: 0; right: 0; width: 14px; height: 14px; background: #ef4444; border-radius: 50%; border: 3px solid #0b0f19; }

.chat-window {
    width: 360px; height: 500px; max-height: calc(100vh - 40px);
    background: #0f172a; border: 1px solid #1e293b; border-radius: 20px;
    display: flex; flex-direction: column; overflow: hidden;
    box-shadow: 0 20px 50px rgba(0,0,0,0.5);
    animation: slideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}
@keyframes slideUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.chat-header {
    background: linear-gradient(135deg, #1e293b, #0f172a);
    padding: 16px 20px; border-bottom: 1px solid #1e293b;
    display: flex; justify-content: space-between; align-items: center;
}
.chat-title { display: flex; align-items: center; gap: 12px; }
.ai-avatar { width: 36px; height: 36px; background: linear-gradient(135deg, #0ea5e9, #3b82f6); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 800; color: #fff; }
.chat-title h4 { font-size: 0.95rem; font-weight: 700; color: #fff; margin: 0; }
.status-online { font-size: 0.75rem; color: #10b981; margin: 0; font-weight: 500; display: flex; align-items: center; gap: 4px; }
.status-online::before { content: ''; width: 6px; height: 6px; background: #10b981; border-radius: 50%; }
.close-btn { background: none; border: none; color: #94a3b8; cursor: pointer; padding: 4px; border-radius: 50%; }
.close-btn:hover { background: #1e293b; color: #fff; }
.close-btn svg { width: 20px; height: 20px; }

.chat-body { flex: 1; overflow-y: auto; padding: 20px; display: flex; flex-direction: column; gap: 16px; background: #0b0f19; scroll-behavior: smooth; }
.chat-bubble-wrapper { display: flex; max-width: 85%; }
.chat-bubble-wrapper.user { align-self: flex-end; }
.chat-bubble-wrapper.ai { align-self: flex-start; }

.chat-bubble { padding: 12px 16px; border-radius: 16px; font-size: 0.9rem; line-height: 1.5; }
.user .chat-bubble { background: #0ea5e9; color: #fff; border-bottom-right-radius: 4px; }
.ai .chat-bubble { background: #1e293b; color: #e2e8f0; border-bottom-left-radius: 4px; }

.typing span { animation: blink 1.4s infinite both; width: 4px; height: 4px; display: inline-block; background: #94a3b8; border-radius: 50%; margin: 0 2px; }
.typing span:nth-child(2) { animation-delay: 0.2s; }
.typing span:nth-child(3) { animation-delay: 0.4s; }
@keyframes blink { 0% { opacity: 0.2; } 20% { opacity: 1; } 100% { opacity: 0.2; } }

.chat-input-area { padding: 16px; background: #0f172a; border-top: 1px solid #1e293b; display: flex; gap: 12px; align-items: center; }
.chat-input-area input { flex: 1; background: #1e293b; border: 1px solid #334155; color: #f8fafc; padding: 12px 16px; border-radius: 99px; font-size: 0.9rem; outline: none; transition: border-color 0.2s; }
.chat-input-area input:focus { border-color: #0ea5e9; }
.send-btn { width: 40px; height: 40px; border-radius: 50%; background: #0ea5e9; color: white; border: none; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: 0.2s; }
.send-btn:hover:not(:disabled) { background: #0284c7; transform: scale(1.05); }
.send-btn:disabled { background: #334155; color: #64748b; cursor: not-allowed; }
.send-btn svg { width: 18px; height: 18px; }

@media (max-width: 480px) {
    .chat-window { width: calc(100vw - 32px); right: 16px; bottom: 16px; position: fixed; }
}
</style>
