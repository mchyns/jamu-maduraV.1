<!-- AI Assistant Pop-up Chatbot -->
<div id="chatbot-container" class="fixed bottom-6 right-6 z-[100] w-[320px] md:w-[360px] flex flex-col items-end pointer-events-none">
    <!-- Chat Window -->
    <div id="chat-window" class="hidden w-full bg-white dark:bg-surface-dark shadow-2xl rounded-2xl overflow-hidden border border-[#e6d5d1] dark:border-[#3a2a26] mb-4 pointer-events-auto transform transition-all duration-300 origin-bottom-right">
        <!-- Chat Header -->
        <div class="bg-olive-accent px-5 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center">
                    <span class="material-symbols-outlined text-white text-[20px]">smart_toy</span>
                </div>
                <div>
                    <h3 class="font-bold text-white text-sm">Asisten Jamu Madura</h3>
                    <p class="text-white/80 text-[10px] flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span> Online
                    </p>
                </div>
            </div>
            <button id="close-chat" class="text-white/80 hover:text-white transition-colors">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>
        
        <!-- Chat Messages -->
        <div id="chat-messages" class="h-[320px] p-5 bg-[#f8f6f6] dark:bg-[#211411] overflow-y-auto flex flex-col gap-4">
            <div class="text-center text-[10px] text-gray-400 font-medium my-1">Today</div>
            
            <!-- Bot Message -->
            <div class="flex gap-3 items-start">
                <div class="w-8 h-8 rounded-full bg-olive-accent flex-shrink-0 flex items-center justify-center text-white">
                    <span class="material-symbols-outlined text-[16px]">spa</span>
                </div>
                <div class="flex flex-col gap-1 max-w-[85%]">
                    <div class="bg-white dark:bg-surface-dark p-3 rounded-2xl rounded-tl-none shadow-sm text-sm text-text-main dark:text-gray-200 border border-[#e6d5d1] dark:border-[#3a2a26]">
                        <p>Selamat datang! Saya asisten virtual Jamu Madura. Ada yang bisa saya bantu?</p>
                    </div>
                </div>
            </div>
            
            <!-- Quick Replies -->
            <div class="flex flex-wrap gap-2 pl-11 mt-1">
                <button class="quick-reply px-3 py-1.5 bg-white dark:bg-surface-dark border border-primary/20 hover:border-primary text-primary text-xs font-semibold rounded-full transition-colors shadow-sm">
                    Rekomendasi Keluhan
                </button>
                <button class="quick-reply px-3 py-1.5 bg-white dark:bg-surface-dark border border-primary/20 hover:border-primary text-primary text-xs font-semibold rounded-full transition-colors shadow-sm">
                    Lacak Pesanan
                </button>
                <button class="quick-reply px-3 py-1.5 bg-white dark:bg-surface-dark border border-primary/20 hover:border-primary text-primary text-xs font-semibold rounded-full transition-colors shadow-sm">
                    Konsultasi Dosis
                </button>
            </div>
        </div>
        
        <!-- Chat Input -->
        <div class="p-3 bg-white dark:bg-surface-dark border-t border-[#e6d5d1] dark:border-[#3a2a26] flex gap-2">
            <input id="chat-input" type="text" class="flex-1 bg-[#f8f6f6] dark:bg-[#211411] border-none text-sm rounded-full px-4 py-2 focus:ring-1 focus:ring-olive-accent dark:text-white placeholder:text-gray-400" placeholder="Tulis pesan...">
            <button id="send-message" class="w-9 h-9 flex items-center justify-center rounded-full bg-olive-accent hover:bg-olive-accent/90 text-white transition-colors">
                <span class="material-symbols-outlined text-[18px]">send</span>
            </button>
        </div>
    </div>
    
    <!-- Toggle Button -->
    <button id="toggle-chat" class="pointer-events-auto h-14 w-14 rounded-full bg-olive-accent hover:bg-olive-accent/90 text-white shadow-lg shadow-olive-accent/30 flex items-center justify-center transition-transform hover:scale-105 active:scale-95 group">
        <span class="material-symbols-outlined text-[28px] group-hover:rotate-12 transition-transform">chat_bubble</span>
    </button>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleChat = document.getElementById('toggle-chat');
        const closeChat = document.getElementById('close-chat');
        const chatWindow = document.getElementById('chat-window');
        const chatInput = document.getElementById('chat-input');
        const sendMessage = document.getElementById('send-message');
        const chatMessages = document.getElementById('chat-messages');
        
        toggleChat?.addEventListener('click', function() {
            chatWindow.classList.toggle('hidden');
            if (!chatWindow.classList.contains('hidden')) {
                chatInput.focus();
            }
        });
        
        closeChat?.addEventListener('click', function() {
            chatWindow.classList.add('hidden');
        });
        
        function addMessage(message, isUser = false) {
            const messageHtml = isUser ? `
                <div class="flex gap-3 items-start justify-end">
                    <div class="flex flex-col gap-1 max-w-[85%]">
                        <div class="bg-primary p-3 rounded-2xl rounded-tr-none shadow-sm text-sm text-white">
                            <p>${message}</p>
                        </div>
                    </div>
                </div>
            ` : `
                <div class="flex gap-3 items-start">
                    <div class="w-8 h-8 rounded-full bg-olive-accent flex-shrink-0 flex items-center justify-center text-white">
                        <span class="material-symbols-outlined text-[16px]">spa</span>
                    </div>
                    <div class="flex flex-col gap-1 max-w-[85%]">
                        <div class="bg-white dark:bg-surface-dark p-3 rounded-2xl rounded-tl-none shadow-sm text-sm text-text-main dark:text-gray-200 border border-[#e6d5d1] dark:border-[#3a2a26]">
                            <p>${message}</p>
                        </div>
                    </div>
                </div>
            `;
            chatMessages.insertAdjacentHTML('beforeend', messageHtml);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
        
        function handleSend() {
            const message = chatInput.value.trim();
            if (message) {
                addMessage(message, true);
                chatInput.value = '';
                
                // Simulate bot response
                setTimeout(() => {
                    addMessage('Terima kasih atas pertanyaan Anda. Tim kami akan segera membantu Anda.');
                }, 1000);
            }
        }
        
        sendMessage?.addEventListener('click', handleSend);
        chatInput?.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                handleSend();
            }
        });
        
        // Quick replies
        document.querySelectorAll('.quick-reply').forEach(btn => {
            btn.addEventListener('click', function() {
                addMessage(this.textContent.trim(), true);
                setTimeout(() => {
                    addMessage('Tentu! Saya akan membantu Anda dengan ' + this.textContent.trim().toLowerCase() + '. Silakan tunggu sebentar.');
                }, 1000);
            });
        });
    });
</script>
@endpush
