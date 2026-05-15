<div class="whatsapp-sticky" id="whatsappSticky">
    <!-- Chat Window -->
    <div class="whatsapp-chat-window" id="whatsappChatWindow">
        <div class="chat-header">
            <div class="d-flex align-items-center">
                <div class="avatar-sm bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center me-3"
                    style="width: 38px; height: 38px;">
                    <i class="bi bi-person h5 mb-0"></i>
                </div>

                <div class="ms-3">
                    <h6 class="mb-0 text-white fw-bold" style="font-size: 0.9rem;">Dopejewells Support</h6>
                    <small class="text-white-50" style="font-size: 0.75rem;">Online</small>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white" onclick="toggleWhatsAppChat()"></button>
        </div>

        <div class="chat-body-wrapper">
            <div class="chat-info-banner">
                <p class="mb-0">Our customer support team is here to answer your questions. Ask us anything!</p>
            </div>
            <div class="chat-body">
                <div class="message-bubble received">
                    <p class="mb-0">👋 Hi, how can I help?</p>
                </div>
            </div>
        </div>

        <div class="chat-footer">
            <div class="input-container">
                <input type="text" id="whatsappUserInput" placeholder="Reply to Dopejewells"
                    onkeypress="handleWhatsAppKey(event)">
                <button type="button" onclick="sendWhatsAppMessage()" class="send-btn">
                    <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                        <path d="M1.101 21.757L23.8 12.028 1.101 2.3l.011 7.912 13.623 1.816-13.623 1.817-.011 7.912z">
                        </path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Sticky Toggle Button -->
    <button type="button" class="whatsapp-toggle-btn" onclick="toggleWhatsAppChat()" id="whatsappToggleBtn">
        <i class="bi bi-whatsapp"></i>
        <span class="ms-2 d-none d-md-inline">Hi, how can I help?</span>
    </button>
</div>

<style>
    .whatsapp-sticky {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1050;
        font-family: 'Montserrat', sans-serif;
    }

    .whatsapp-toggle-btn {
        background-color: #25D366;
        color: white;
        border: none;
        border-radius: 20px;
        padding: 8px 20px;
        display: flex;
        align-items: center;
        box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);
        transition: all 0.3s ease;
        font-size: 10pt;
        cursor: pointer;
    }

    .whatsapp-toggle-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 20px rgba(37, 211, 102, 0.4);
        background-color: #128C7E;
    }

    .whatsapp-chat-window {
        position: absolute;
        bottom: 70px;
        right: 0;
        width: 350px;
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2);
        display: none;
        animation: slideUp 0.3s ease;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .chat-header {
        background-color: #128C7E;
        padding: 15px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .support-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }

    .chat-info-banner {
        background-color: #25D366;
        color: white;
        padding: 20px;
        text-align: center;
        font-size: 0.85rem;
        line-height: 1.5;
        font-weight: 500;
    }

    .chat-body {
        padding: 20px;
        background-color: #f0f2f5;
        min-height: 100px;
    }

    .message-bubble {
        background: white;
        padding: 15px 20px;
        border-radius: 15px;
        border-top-left-radius: 0;
        font-size: 0.9rem;
        color: #4a4a4a;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        display: inline-block;
    }

    .chat-footer {
        padding: 15px 20px;
        background: white;
        border-top: 1px solid #eee;
    }

    .input-container {
        display: flex;
        align-items: center;
        background: #f8f9fa;
        border-radius: 30px;
        padding: 5px 15px;
        border: 1px solid #eee;
    }

    .input-container input {
        flex: 1;
        border: none;
        background: transparent;
        padding: 10px;
        font-size: 0.9rem;
        outline: none;
    }

    .send-btn {
        background: transparent;
        border: none;
        color: #25D366;
        cursor: pointer;
        padding: 5px;
        display: flex;
        align-items: center;
        transition: transform 0.2s;
    }

    .send-btn:hover {
        transform: scale(1.1);
    }

    .online-indicator {
        position: absolute;
        bottom: 2px;
        right: 0;
        width: 10px;
        height: 10px;
        background: #4CAF50;
        border: 2px solid #128C7E;
        border-radius: 50%;
    }

    @media (max-width: 576px) {
        .whatsapp-chat-window {
            width: 300px;
        }
    }
</style>

<script>
    function toggleWhatsAppChat() {
        const chatWindow = document.getElementById('whatsappChatWindow');
        if (chatWindow.style.display === 'block') {
            chatWindow.style.display = 'none';
        } else {
            chatWindow.style.display = 'block';
            document.getElementById('whatsappUserInput').focus();
        }
    }

    function sendWhatsAppMessage() {
        const input = document.getElementById('whatsappUserInput');
        const message = input.value.trim() ||
            '{{ $setting->whatsapp_message ?? 'Hi, I have a question about your collections.' }}';
        const phone = '{{ preg_replace('/[^0-9]/', '', $setting->whatsapp_number ?? '919999999999') }}';

        const url = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;
        window.open(url, '_blank');
        input.value = '';
    }

    function handleWhatsAppKey(event) {
        if (event.key === 'Enter') {
            sendWhatsAppMessage();
        }
    }
</script>
