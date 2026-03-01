/**
 * S3 Digital - AI Chatbox JavaScript
 * Interactive AI chatbot with real-time messaging
 */

class AIChatbox {
    constructor() {
        this.isOpen = false;
        this.isTyping = false;
        this.messageHistory = [];
        this.currentSessionId = this.generateSessionId();
        this.userId = null;
        this.apiEndpoint = 'api/ai/chat-working.php';
        this.typingTimeout = null;
        this.unreadCount = 0;
        
        this.init();
    }
    
    init() {
        this.createChatboxHTML();
        this.bindEvents();
        this.loadChatHistory();
        this.checkUserAuth();
        
        // Auto-open on first visit
        if (!localStorage.getItem('ai_chatbox_visited')) {
            setTimeout(() => this.open(), 1000);
            localStorage.setItem('ai_chatbox_visited', 'true');
        }
    }
    
    generateSessionId() {
        return 'chat_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
    }
    
    createChatboxHTML() {
        const chatboxHTML = `
            <div class="ai-chatbox" id="aiChatbox">
                <div class="ai-chatbox-header">
                    <div class="ai-chatbot-info">
                        <div class="ai-chatbot-avatar">
                            🤖
                            <div class="ai-chatbot-status"></div>
                        </div>
                        <div class="ai-chatbot-details">
                            <div class="ai-chatbot-name">S3 Assistant</div>
                            <div class="ai-chatbot-status-text">Online • Ready to help</div>
                        </div>
                    </div>
                    <div class="ai-chatbox-controls">
                        <button class="ai-chatbox-btn" id="chatboxMinimize" title="Minimize">−</button>
                        <button class="ai-chatbox-btn" id="chatboxClose" title="Close">×</button>
                    </div>
                </div>
                
                <div class="ai-chatbox-messages" id="chatboxMessages">
                    <div class="ai-chatbox-welcome">
                        <div class="ai-chatbox-welcome-icon">🤖</div>
                        <div class="ai-chatbox-welcome-title">Welcome to S3 Assistant!</div>
                        <div class="ai-chatbox-welcome-text">
                            I'm here to help you with product recommendations, order tracking, and any questions about our services.
                        </div>
                        <div class="ai-chatbox-quick-actions">
                            <div class="ai-quick-action" data-message="Show me popular products">🔥 Popular Products</div>
                            <div class="ai-quick-action" data-message="Track my order">📦 Track Order</div>
                            <div class="ai-quick-action" data-message="Help with payment">💳 Payment Help</div>
                            <div class="ai-quick-action" data-message="Product recommendations">🎯 Recommendations</div>
                        </div>
                    </div>
                </div>
                
                <div class="ai-chatbox-input-container">
                    <div class="ai-chatbox-input-wrapper">
                        <textarea 
                            class="ai-chatbox-input" 
                            id="chatboxInput" 
                            placeholder="Type your message..."
                            rows="1"
                            maxlength="500"
                        ></textarea>
                        <button class="ai-chatbox-send-btn" id="chatboxSend" title="Send message">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="22" y1="2" x2="11" y2="13"></line>
                                <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            
            <button class="ai-chatbox-toggle" id="chatboxToggle" title="Open chat">
                💬
                <div class="ai-chatbox-notification" id="chatboxNotification" style="display: none;">0</div>
            </button>
        `;
        
        document.body.insertAdjacentHTML('beforeend', chatboxHTML);
    }
    
    bindEvents() {
        // Toggle chatbox
        document.getElementById('chatboxToggle').addEventListener('click', () => this.toggle());
        document.getElementById('chatboxClose').addEventListener('click', () => this.close());
        document.getElementById('chatboxMinimize').addEventListener('click', () => this.minimize());
        
        // Send message
        document.getElementById('chatboxSend').addEventListener('click', () => this.sendMessage());
        document.getElementById('chatboxInput').addEventListener('keypress', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                this.sendMessage();
            }
        });
        
        // Auto-resize textarea
        document.getElementById('chatboxInput').addEventListener('input', (e) => {
            this.autoResizeTextarea(e.target);
            this.handleTyping();
        });
        
        // Quick actions
        document.querySelectorAll('.ai-quick-action').forEach(action => {
            action.addEventListener('click', () => {
                const message = action.getAttribute('data-message');
                document.getElementById('chatboxInput').value = message;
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
        
        // Handle window resize
        window.addEventListener('resize', () => {
            if (window.innerWidth <= 480 && this.isOpen) {
                this.fullscreen();
            }
        });
    }
    
    checkUserAuth() {
        // Check if user is logged in
        fetch('api/user/profile')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.userId = data.user.id;
                    this.updateBotStatus('Online • Connected');
                } else {
                    this.updateBotStatus('Online • Guest mode');
                }
            })
            .catch(() => {
                this.updateBotStatus('Online • Guest mode');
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
        const chatbox = document.getElementById('aiChatbox');
        const toggle = document.getElementById('chatboxToggle');
        
        chatbox.classList.add('active');
        toggle.classList.add('active');
        
        // Clear unread count
        this.unreadCount = 0;
        this.updateNotificationBadge();
        
        // Focus input
        setTimeout(() => {
            document.getElementById('chatboxInput').focus();
        }, 300);
        
        // Track opening
        this.trackEvent('chat_opened');
    }
    
    close() {
        this.isOpen = false;
        const chatbox = document.getElementById('aiChatbox');
        const toggle = document.getElementById('chatboxToggle');
        
        chatbox.classList.remove('active');
        toggle.classList.remove('active');
        
        // Track closing
        this.trackEvent('chat_closed');
    }
    
    minimize() {
        this.close();
    }
    
    fullscreen() {
        const chatbox = document.getElementById('aiChatbox');
        if (window.innerWidth <= 480) {
            chatbox.style.height = '100vh';
            chatbox.style.width = '100vw';
            chatbox.style.bottom = '0';
            chatbox.style.right = '0';
            chatbox.style.borderRadius = '0';
        }
    }
    
    sendMessage() {
        const input = document.getElementById('chatboxInput');
        const message = input.value.trim();
        
        if (!message || this.isTyping) return;
        
        // Add user message
        this.addMessage(message, 'user');
        
        // Clear input
        input.value = '';
        this.autoResizeTextarea(input);
        
        // Show typing indicator
        this.showTypingIndicator();
        
        // Send to AI
        this.sendToAI(message);
        
        // Track message
        this.trackEvent('message_sent', { message_length: message.length });
    }
    
    async sendToAI(message) {
        this.isTyping = true;
        
        try {
            const response = await fetch(this.apiEndpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': this.getCsrfToken()
                },
                body: JSON.stringify({
                    message: message,
                    session_id: this.currentSessionId,
                    user_id: this.userId
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.hideTypingIndicator();
                this.addMessage(data.response, 'bot', {
                    intent: data.intent,
                    confidence: data.confidence,
                    response_time: data.response_time
                });
                
                // Save to history
                this.saveToHistory(message, data.response);
                
            } else {
                this.hideTypingIndicator();
                this.addMessage('Sorry, I encountered an error. Please try again.', 'bot');
            }
            
        } catch (error) {
            console.error('AI Chat Error:', error);
            this.hideTypingIndicator();
            this.addMessage('I\'m having trouble connecting. Please try again in a moment.', 'bot');
        }
        
        this.isTyping = false;
    }
    
    addMessage(content, sender, metadata = {}) {
        const messagesContainer = document.getElementById('chatboxMessages');
        const welcomeMessage = messagesContainer.querySelector('.ai-chatbox-welcome');
        
        // Remove welcome message on first interaction
        if (welcomeMessage) {
            welcomeMessage.remove();
        }
        
        const messageHTML = `
            <div class="ai-message ${sender}" data-message-id="${this.generateMessageId()}">
                <div class="ai-message-avatar">
                    ${sender === 'user' ? '👤' : '🤖'}
                </div>
                <div class="ai-message-content">
                    <div class="ai-message-text">${this.formatMessage(content)}</div>
                    <div class="ai-message-time">${this.formatTime()}</div>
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
        
        // Add to history
        this.messageHistory.push({
            content,
            sender,
            timestamp: new Date().toISOString(),
            ...metadata
        });
    }
    
    showTypingIndicator() {
        const messagesContainer = document.getElementById('chatboxMessages');
        const typingHTML = `
            <div class="ai-typing-indicator" id="typingIndicator">
                <div class="ai-message-avatar">🤖</div>
                <div class="ai-typing-dots">
                    <div class="ai-typing-dot"></div>
                    <div class="ai-typing-dot"></div>
                    <div class="ai-typing-dot"></div>
                </div>
            </div>
        `;
        
        messagesContainer.insertAdjacentHTML('beforeend', typingHTML);
        this.scrollToBottom();
    }
    
    hideTypingIndicator() {
        const typingIndicator = document.getElementById('typingIndicator');
        if (typingIndicator) {
            typingIndicator.remove();
        }
    }
    
    formatMessage(content) {
        // Convert URLs to links
        content = content.replace(/(https?:\/\/[^\s]+)/g, '<a href="$1" target="_blank" style="color: #6366f1;">$1</a>');
        
        // Convert line breaks to <br>
        content = content.replace(/\n/g, '<br>');
        
        // Bold text between ** **
        content = content.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        
        // Italic text between * *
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
    
    generateMessageId() {
        return 'msg_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
    }
    
    scrollToBottom() {
        const messagesContainer = document.getElementById('chatboxMessages');
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }
    
    autoResizeTextarea(textarea) {
        textarea.style.height = 'auto';
        textarea.style.height = Math.min(textarea.scrollHeight, 120) + 'px';
    }
    
    handleTyping() {
        // Clear existing timeout
        if (this.typingTimeout) {
            clearTimeout(this.typingTimeout);
        }
        
        // Set new timeout to send typing indicator
        this.typingTimeout = setTimeout(() => {
            this.trackEvent('user_typing');
        }, 1000);
    }
    
    updateNotificationBadge() {
        const badge = document.getElementById('chatboxNotification');
        if (this.unreadCount > 0) {
            badge.textContent = this.unreadCount > 9 ? '9+' : this.unreadCount;
            badge.style.display = 'flex';
        } else {
            badge.style.display = 'none';
        }
    }
    
    updateBotStatus(status) {
        const statusElement = document.querySelector('.ai-chatbot-status-text');
        if (statusElement) {
            statusElement.textContent = status;
        }
    }
    
    getCsrfToken() {
        // Get CSRF token from meta tag or generate new one
        const metaTag = document.querySelector('meta[name="csrf-token"]');
        if (metaTag) {
            return metaTag.getAttribute('content');
        }
        
        // Generate new token if needed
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
        const chatHistory = JSON.parse(localStorage.getItem('ai_chat_history') || '[]');
        chatHistory.push(history);
        
        // Keep only last 50 conversations
        if (chatHistory.length > 50) {
            chatHistory.shift();
        }
        
        localStorage.setItem('ai_chat_history', JSON.stringify(chatHistory));
    }
    
    loadChatHistory() {
        const chatHistory = JSON.parse(localStorage.getItem('ai_chat_history') || '[]');
        
        // Load last session if available
        if (chatHistory.length > 0) {
            const lastSession = chatHistory[chatHistory.length - 1];
            this.currentSessionId = lastSession.session_id;
        }
    }
    
    trackEvent(eventName, data = {}) {
        // Send analytics data
        if (typeof gtag !== 'undefined') {
            gtag('event', eventName, {
                custom_parameter_1: this.currentSessionId,
                ...data
            });
        }
        
        // Console log for debugging
        console.log('AI Chat Event:', eventName, data);
    }
    
    // Public methods for external access
    publicOpen() {
        this.open();
    }
    
    publicClose() {
        this.close();
    }
    
    publicSendMessage(message) {
        document.getElementById('chatboxInput').value = message;
        this.sendMessage();
    }
    
    // Cleanup method
    destroy() {
        const chatbox = document.getElementById('aiChatbox');
        const toggle = document.getElementById('chatboxToggle');
        
        if (chatbox) chatbox.remove();
        if (toggle) toggle.remove();
        
        // Clear timeouts
        if (this.typingTimeout) {
            clearTimeout(this.typingTimeout);
        }
    }
}

// Initialize chatbox when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.aiChatbox = new AIChatbox();
    
    // Make it globally accessible
    window.AIChatbox = AIChatbox;
});

// Export for module systems
if (typeof module !== 'undefined' && module.exports) {
    module.exports = AIChatbox;
}
