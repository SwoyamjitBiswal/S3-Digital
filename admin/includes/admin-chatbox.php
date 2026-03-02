<?php
/**
 * Admin Panel AI Chatbox Integration
 * Beautiful AI chatbox for admin sections
 */

// Prevent direct access
if (!defined('ADMIN_CHATBOX')) {
    define('ADMIN_CHATBOX', true);
}

function include_admin_chatbox() {
    ?>
    <!-- Admin AI Chatbox CSS -->
    <link rel="stylesheet" href="../assets/css/ai-chatbox.css">
    
    <style>
        /* Admin-specific chatbox styling */
        .admin-chatbox {
            position: fixed;
            top: 20px;
            right: 20px;
            width: 380px;
            height: 600px;
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.98) 0%, rgba(15, 23, 42, 0.98) 100%);
            border-radius: 20px;
            border: 1px solid rgba(99, 102, 241, 0.3);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4), 0 0 40px rgba(99, 102, 241, 0.2);
            backdrop-filter: blur(20px);
            z-index: 10000;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transform: scale(0) translateY(-100px);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .admin-chatbox.active {
            transform: scale(1) translateY(0);
            opacity: 1;
        }

        .admin-chatbox-header {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            padding: 20px;
            border-radius: 20px 20px 0 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .admin-chatbox-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            animation: shimmer 3s ease-in-out infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .admin-chatbot-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-chatbot-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: white;
            font-weight: bold;
            position: relative;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .admin-chatbot-status {
            width: 8px;
            height: 8px;
            background: #10b981;
            border-radius: 50%;
            position: absolute;
            bottom: 2px;
            right: 2px;
            animation: blink 2s ease-in-out infinite;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        .admin-chatbot-details {
            flex: 1;
        }

        .admin-chatbot-name {
            color: white;
            font-size: 16px;
            font-weight: 600;
            margin: 0;
            line-height: 1.2;
        }

        .admin-chatbot-status-text {
            color: rgba(255, 255, 255, 0.8);
            font-size: 12px;
            margin: 0;
            line-height: 1.2;
        }

        .admin-chatbox-controls {
            display: flex;
            gap: 8px;
        }

        .admin-chatbox-btn {
            width: 32px;
            height: 32px;
            border: none;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .admin-chatbox-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.1);
        }

        .admin-chatbox-btn:active {
            transform: scale(0.95);
        }

        .admin-chatbox-messages {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            scroll-behavior: smooth;
        }

        .admin-chatbox-messages::-webkit-scrollbar {
            width: 6px;
        }

        .admin-chatbox-messages::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 3px;
        }

        .admin-chatbox-messages::-webkit-scrollbar-thumb {
            background: rgba(59, 130, 246, 0.5);
            border-radius: 3px;
        }

        .admin-chatbox-messages::-webkit-scrollbar-thumb:hover {
            background: rgba(59, 130, 246, 0.7);
        }

        .admin-message {
            display: flex;
            gap: 12px;
            max-width: 85%;
            animation: messageSlideIn 0.3s ease-out;
        }

        @keyframes messageSlideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .admin-message.user {
            align-self: flex-end;
            flex-direction: row-reverse;
        }

        .admin-message.bot {
            align-self: flex-start;
        }

        .admin-message-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: white;
            font-weight: bold;
            flex-shrink: 0;
        }

        .admin-message.user .admin-message-avatar {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        }

        .admin-message.bot .admin-message-avatar {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        }

        .admin-message-content {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 12px 16px;
            color: #f1f5f9;
            font-size: 14px;
            line-height: 1.5;
            position: relative;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .admin-message.user .admin-message-content {
            background: linear-gradient(135deg, rgba(30, 64, 175, 0.2) 0%, rgba(59, 130, 246, 0.2) 100%);
            border: 1px solid rgba(30, 64, 175, 0.3);
        }

        .admin-message.bot .admin-message-content {
            background: linear-gradient(135deg, rgba(5, 150, 105, 0.2) 0%, rgba(16, 185, 129, 0.2) 100%);
            border: 1px solid rgba(5, 150, 105, 0.3);
        }

        .admin-message-time {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.6);
            margin-top: 4px;
            text-align: right;
        }

        .admin-typing-indicator {
            display: flex;
            gap: 12px;
            align-items: flex-end;
            max-width: 85%;
            animation: messageSlideIn 0.3s ease-out;
        }

        .admin-typing-dots {
            background: linear-gradient(135deg, rgba(5, 150, 105, 0.2) 0%, rgba(16, 185, 129, 0.2) 100%);
            border: 1px solid rgba(5, 150, 105, 0.3);
            border-radius: 16px;
            padding: 12px 16px;
            display: flex;
            gap: 4px;
            align-items: center;
        }

        .admin-typing-dot {
            width: 8px;
            height: 8px;
            background: rgba(16, 185, 129, 0.8);
            border-radius: 50%;
            animation: typingDot 1.4s ease-in-out infinite;
        }

        .admin-typing-dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .admin-typing-dot:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typingDot {
            0%, 60%, 100% {
                transform: translateY(0);
                opacity: 0.4;
            }
            30% {
                transform: translateY(-10px);
                opacity: 1;
            }
        }

        .admin-chatbox-input-container {
            padding: 20px;
            border-top: 1px solid rgba(59, 130, 246, 0.2);
            background: rgba(30, 41, 59, 0.5);
        }

        .admin-chatbox-input-wrapper {
            display: flex;
            gap: 12px;
            align-items: flex-end;
        }

        .admin-chatbox-input {
            flex: 1;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.3);
            border-radius: 25px;
            padding: 12px 16px;
            color: #f1f5f9;
            font-size: 14px;
            resize: none;
            outline: none;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            min-height: 44px;
            max-height: 120px;
            font-family: inherit;
        }

        .admin-chatbox-input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .admin-chatbox-input:focus {
            border-color: #3b82f6;
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .admin-chatbox-send-btn {
            width: 44px;
            height: 44px;
            border: none;
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            border-radius: 50%;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            font-size: 16px;
            flex-shrink: 0;
        }

        .admin-chatbox-send-btn:hover:not(:disabled) {
            transform: scale(1.1);
            box-shadow: 0 5px 20px rgba(59, 130, 246, 0.4);
        }

        .admin-chatbox-send-btn:active:not(:disabled) {
            transform: scale(0.95);
        }

        .admin-chatbox-send-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .admin-chatbox-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            border: none;
            border-radius: 50%;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.4);
            transition: all 0.3s ease;
            z-index: 9999;
            position: relative;
            overflow: hidden;
        }

        .admin-chatbox-toggle::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .admin-chatbox-toggle:hover::before {
            left: 100%;
        }

        .admin-chatbox-toggle:hover {
            transform: scale(1.1);
            box-shadow: 0 15px 40px rgba(59, 130, 246, 0.5);
        }

        .admin-chatbox-toggle:active {
            transform: scale(0.95);
        }

        .admin-chatbox-toggle.active {
            transform: scale(0) rotate(180deg);
            opacity: 0;
        }

        .admin-chatbox-notification {
            position: absolute;
            top: -5px;
            right: -5px;
            width: 20px;
            height: 20px;
            background: linear-gradient(135deg, #ef4444 0%, #f59e0b 100%);
            border-radius: 50%;
            color: white;
            font-size: 11px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: bounceIn 0.5s ease-out;
        }

        @keyframes bounceIn {
            0% {
                transform: scale(0);
            }
            50% {
                transform: scale(1.2);
            }
            100% {
                transform: scale(1);
            }
        }

        .admin-chatbox-quick-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }

        .admin-quick-action {
            background: rgba(59, 130, 246, 0.2);
            border: 1px solid rgba(59, 130, 246, 0.3);
            border-radius: 20px;
            padding: 6px 12px;
            color: #f1f5f9;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .admin-quick-action:hover {
            background: rgba(59, 130, 246, 0.3);
            transform: translateY(-2px);
        }

        .admin-chatbox-welcome {
            text-align: center;
            padding: 20px;
            color: rgba(255, 255, 255, 0.8);
        }

        .admin-chatbox-welcome-icon {
            font-size: 48px;
            margin-bottom: 12px;
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .admin-chatbox-welcome-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #f1f5f9;
        }

        .admin-chatbox-welcome-text {
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 16px;
        }

        /* Mobile responsive for admin */
        @media (max-width: 768px) {
            .admin-chatbox {
                width: 100%;
                height: 100vh;
                top: 0;
                right: 0;
                border-radius: 0;
            }
            
            .admin-chatbox-header {
                border-radius: 0;
            }
            
            .admin-chatbox-toggle {
                top: 16px;
                right: 16px;
                width: 50px;
                height: 50px;
                font-size: 20px;
            }
            
            .admin-message {
                max-width: 90%;
            }
            
            .admin-chatbox-messages {
                padding: 16px;
            }
            
            .admin-chatbox-input-container {
                padding: 16px;
            }
        }
    </style>
    
    <!-- Admin Chatbox JavaScript -->
    <script src="../assets/js/ai-chatbox.js"></script>
    
    <script>
        // Admin Chatbox Controller
        class AdminChatbox {
            constructor() {
                this.isOpen = false;
                this.isTyping = false;
                this.messageHistory = [];
                this.currentSessionId = this.generateSessionId();
                this.apiEndpoint = '../api/ai/chat-gemini.php';
                this.typingTimeout = null;
                this.unreadCount = 0;
                
                this.init();
            }
            
            generateSessionId() {
                return 'admin_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
            }
            
            init() {
                this.createChatboxHTML();
                this.bindEvents();
                this.loadChatHistory();
            }
            
            createChatboxHTML() {
                const chatboxHTML = `
                    <div class="admin-chatbox" id="adminChatbox">
                        <div class="admin-chatbox-header">
                            <div class="admin-chatbot-info">
                                <div class="admin-chatbot-avatar">
                                    🤖
                                    <div class="admin-chatbot-status"></div>
                                </div>
                                <div class="admin-chatbot-details">
                                    <div class="admin-chatbot-name">Admin Assistant</div>
                                    <div class="admin-chatbot-status-text">Online • Ready to help</div>
                                </div>
                            </div>
                            <div class="admin-chatbox-controls">
                                <button class="admin-chatbox-btn" id="adminChatboxMinimize" title="Minimize">−</button>
                                <button class="admin-chatbox-btn" id="adminChatboxClose" title="Close">×</button>
                            </div>
                        </div>
                        
                        <div class="admin-chatbox-messages" id="adminChatboxMessages">
                            <div class="admin-chatbox-welcome">
                                <div class="admin-chatbox-welcome-icon">🤖</div>
                                <div class="admin-chatbox-welcome-title">Admin AI Assistant</div>
                                <div class="admin-chatbox-welcome-text">
                                    I'm here to help you manage your S3 Digital platform efficiently!
                                </div>
                                <div class="admin-chatbox-quick-actions">
                                    <div class="admin-quick-action" data-message="Show me today's statistics">📊 Statistics</div>
                                    <div class="admin-quick-action" data-message="Help me with order management">📦 Orders</div>
                                    <div class="admin-quick-action" data-message="Show me user analytics">👥 Users</div>
                                    <div class="admin-quick-action" data-message="Help with product management">🛍️ Products</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="admin-chatbox-input-container">
                            <div class="admin-chatbox-input-wrapper">
                                <textarea 
                                    class="admin-chatbox-input" 
                                    id="adminChatboxInput" 
                                    placeholder="Ask me about admin tasks..."
                                    rows="1"
                                    maxlength="500"
                                ></textarea>
                                <button class="admin-chatbox-send-btn" id="adminChatboxSend" title="Send message">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <line x1="22" y1="2" x2="11" y2="13"></line>
                                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <button class="admin-chatbox-toggle" id="adminChatboxToggle" title="Open admin chat">
                        🤖
                        <div class="admin-chatbox-notification" id="adminChatboxNotification" style="display: none;">0</div>
                    </button>
                `;
                
                document.body.insertAdjacentHTML('beforeend', chatboxHTML);
            }
            
            bindEvents() {
                // Toggle chatbox
                document.getElementById('adminChatboxToggle').addEventListener('click', () => this.toggle());
                document.getElementById('adminChatboxClose').addEventListener('click', () => this.close());
                document.getElementById('adminChatboxMinimize').addEventListener('click', () => this.minimize());
                
                // Send message
                document.getElementById('adminChatboxSend').addEventListener('click', () => this.sendMessage());
                document.getElementById('adminChatboxInput').addEventListener('keypress', (e) => {
                    if (e.key === 'Enter' && !e.shiftKey) {
                        e.preventDefault();
                        this.sendMessage();
                    }
                });
                
                // Auto-resize textarea
                document.getElementById('adminChatboxInput').addEventListener('input', (e) => {
                    this.autoResizeTextarea(e.target);
                    this.handleTyping();
                });
                
                // Quick actions
                document.querySelectorAll('.admin-quick-action').forEach(action => {
                    action.addEventListener('click', () => {
                        const message = action.getAttribute('data-message');
                        document.getElementById('adminChatboxInput').value = message;
                        this.sendMessage();
                    });
                });
                
                // Keyboard shortcuts
                document.addEventListener('keydown', (e) => {
                    if (e.ctrlKey && e.key === 'm') {
                        e.preventDefault();
                        this.toggle();
                    }
                    if (e.key === 'Escape' && this.isOpen) {
                        this.close();
                    }
                });
            }
            
            toggle() {
                if (this.isOpen) {
                    this.close();
                } else {
                    this.open();
                }
            }
            
            open() {
                this.isOpen = true;
                const chatbox = document.getElementById('adminChatbox');
                const toggle = document.getElementById('adminChatboxToggle');
                
                chatbox.classList.add('active');
                toggle.classList.add('active');
                
                // Clear unread count
                this.unreadCount = 0;
                this.updateNotificationBadge();
                
                // Focus input
                setTimeout(() => {
                    document.getElementById('adminChatboxInput').focus();
                }, 300);
            }
            
            close() {
                this.isOpen = false;
                const chatbox = document.getElementById('adminChatbox');
                const toggle = document.getElementById('adminChatboxToggle');
                
                chatbox.classList.remove('active');
                toggle.classList.remove('active');
            }
            
            minimize() {
                this.close();
            }
            
            async sendMessage() {
                const input = document.getElementById('adminChatboxInput');
                const message = input.value.trim();
                
                if (!message || this.isTyping) return;
                
                // Add user message
                this.addMessage(message, 'user');
                
                // Clear input
                input.value = '';
                this.autoResizeTextarea(input);
                
                // Show typing indicator
                this.showTypingIndicator();
                
                try {
                    const response = await fetch(this.apiEndpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-Token': this.getCsrfToken()
                        },
                        body: JSON.stringify({
                            message: message,
                            session_id: this.currentSessionId
                        })
                    });
                    
                    const data = await response.json();
                    
                    this.hideTypingIndicator();
                    
                    if (data.success) {
                        this.addMessage(data.response, 'bot');
                        this.saveToHistory(message, data.response);
                    } else {
                        this.addMessage('Sorry, I encountered an error. Please try again.', 'bot');
                    }
                    
                } catch (error) {
                    console.error('Admin Chat Error:', error);
                    this.hideTypingIndicator();
                    this.addMessage('I\'m having trouble connecting. Please try again in a moment.', 'bot');
                }
                
                this.isTyping = false;
            }
            
            addMessage(content, sender) {
                const messagesContainer = document.getElementById('adminChatboxMessages');
                const welcomeMessage = messagesContainer.querySelector('.admin-chatbox-welcome');
                
                if (welcomeMessage) {
                    welcomeMessage.remove();
                }
                
                const messageHTML = `
                    <div class="admin-message ${sender}">
                        <div class="admin-message-avatar">
                            ${sender === 'user' ? '👤' : '🤖'}
                        </div>
                        <div class="admin-message-content">
                            <div class="admin-message-text">${this.formatMessage(content)}</div>
                            <div class="admin-message-time">${this.formatTime()}</div>
                        </div>
                    </div>
                `;
                
                messagesContainer.insertAdjacentHTML('beforeend', messageHTML);
                this.scrollToBottom();
                
                // Update unread count if chat is closed
                if (!this.isOpen && sender === 'bot') {
                    this.unreadCount++;
                    this.updateNotificationBadge();
                }
            }
            
            showTypingIndicator() {
                const messagesContainer = document.getElementById('adminChatboxMessages');
                const typingHTML = `
                    <div class="admin-typing-indicator" id="adminTypingIndicator">
                        <div class="admin-message-avatar">🤖</div>
                        <div class="admin-typing-dots">
                            <div class="admin-typing-dot"></div>
                            <div class="admin-typing-dot"></div>
                            <div class="admin-typing-dot"></div>
                        </div>
                    </div>
                `;
                
                messagesContainer.insertAdjacentHTML('beforeend', typingHTML);
                this.scrollToBottom();
            }
            
            hideTypingIndicator() {
                const typingIndicator = document.getElementById('adminTypingIndicator');
                if (typingIndicator) {
                    typingIndicator.remove();
                }
            }
            
            formatMessage(content) {
                content = content.replace(/(https?:\/\/[^\s]+)/g, '<a href="$1" target="_blank" style="color: #3b82f6;">$1</a>');
                content = content.replace(/\n/g, '<br>');
                content = content.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
                content = content.replace(/\*(.*?)\*/g, '<em>$1</em>');
                return content;
            }
            
            formatTime() {
                const now = new Date();
                return now.toLocaleTimeString('en-US', { 
                    hour: 'numeric', 
                    minute: '2-digit',
                    hour12: true 
                });
            }
            
            scrollToBottom() {
                const messagesContainer = document.getElementById('adminChatboxMessages');
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }
            
            autoResizeTextarea(textarea) {
                textarea.style.height = 'auto';
                textarea.style.height = Math.min(textarea.scrollHeight, 120) + 'px';
            }
            
            handleTyping() {
                if (this.typingTimeout) {
                    clearTimeout(this.typingTimeout);
                }
                
                this.typingTimeout = setTimeout(() => {
                    // Track typing event
                }, 1000);
            }
            
            updateNotificationBadge() {
                const badge = document.getElementById('adminChatboxNotification');
                if (this.unreadCount > 0) {
                    badge.textContent = this.unreadCount > 9 ? '9+' : this.unreadCount;
                    badge.style.display = 'flex';
                } else {
                    badge.style.display = 'none';
                }
            }
            
            getCsrfToken() {
                const metaTag = document.querySelector('meta[name="csrf-token"]');
                if (metaTag) {
                    return metaTag.getAttribute('content');
                }
                
                return this.generateCsrfToken();
            }
            
            generateCsrfToken() {
                return Array.from(crypto.getRandomValues(new Uint8Array(32)))
                    .map(b => b.toString(16).padStart(2, '0'))
                    .join('');
            }
            
            saveToHistory(userMessage, botResponse) {
                const history = {
                    session_id: this.currentSessionId,
                    user_message: userMessage,
                    bot_response: botResponse,
                    timestamp: new Date().toISOString()
                };
                
                // Save to localStorage
                const chatHistory = JSON.parse(localStorage.getItem('admin_chat_history') || '[]');
                chatHistory.push(history);
                
                // Keep only last 50 conversations
                if (chatHistory.length > 50) {
                    chatHistory.shift();
                }
                
                localStorage.setItem('admin_chat_history', JSON.stringify(chatHistory));
            }
            
            loadChatHistory() {
                const chatHistory = JSON.parse(localStorage.getItem('admin_chat_history') || '[]');
                
                if (chatHistory.length > 0) {
                    const lastSession = chatHistory[chatHistory.length - 1];
                    this.currentSessionId = lastSession.session_id;
                }
            }
        }
        
        // Initialize admin chatbox when DOM is ready
        document.addEventListener('DOMContentLoaded', () => {
            window.adminChatbox = new AdminChatbox();
        });
    </script>
    
    <!-- CSRF Token for Admin Chatbox -->
    <meta name="csrf-token" content="<?php echo bin2hex(random_bytes(32)); ?>">
    <?php
}

// Auto-include if this file is directly accessed
if (basename($_SERVER['PHP_SELF']) === 'admin-chatbox.php') {
    include_admin_chatbox();
}
?>
