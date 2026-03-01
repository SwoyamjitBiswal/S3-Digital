<?php
require_once 'config.php';
$page_title = 'AI Chat - ' . SITE_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style-merged.css">
    <link rel="stylesheet" href="assets/css/premium-animations.css">
    
    <style>
        .chat-page {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px 0;
        }
        
        .chat-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        .chat-header {
            text-align: center;
            color: white;
            margin-bottom: 40px;
        }
        
        .chat-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        
        .chat-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 30px;
        }
        
        .chat-main-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            height: 600px;
            position: relative;
        }
        
        .chat-features {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            color: white;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .feature-item:last-child {
            margin-bottom: 0;
        }
        
        .feature-icon {
            font-size: 2rem;
            margin-right: 15px;
            width: 50px;
            text-align: center;
        }
        
        .feature-text h4 {
            margin: 0 0 5px 0;
            font-size: 1.1rem;
            font-weight: 600;
        }
        
        .feature-text p {
            margin: 0;
            opacity: 0.8;
            font-size: 0.9rem;
        }
        
        .full-chatbox {
            position: relative !important;
            top: auto !important;
            right: auto !important;
            bottom: auto !important;
            left: auto !important;
            width: 100% !important;
            height: 100% !important;
            transform: none !important;
            opacity: 1 !important;
            border-radius: 0 !important;
            margin: 0 !important;
        }
        
        .full-chatbox .ai-chatbox-header {
            border-radius: 0 !important;
        }
        
        .full-chatbox .ai-chatbox-messages {
            height: calc(100% - 140px);
        }
        
        @media (max-width: 768px) {
            .chat-main-card {
                height: 500px;
            }
            
            .chat-title {
                font-size: 2rem;
            }
            
            .chat-features {
                padding: 20px;
            }
        }
    </style>
</head>
<body class="<?php echo is_logged_in() ? 'user-logged-in' : ''; ?>">
    <div class="d-md-none mobile-app-bar">
        <div class="d-flex justify-content-between align-items-center p-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <div class="d-flex align-items-center">
                <i class="fas fa-robot me-2"></i>
                <strong>AI Chat</strong>
            </div>
            <button class="btn btn-link text-white p-0" onclick="toggleMobileMenu()">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm d-none d-md-block">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="index.php">
                <i class="fas fa-store me-2"></i>S3 Digital
            </a>

            <button class="navbar-toggler" type="button" data-mdb-toggle="collapse" data-mdb-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="categories.php">Categories</a></li>
                    <li class="nav-item"><a class="nav-link" href="faq.php">FAQ</a></li>
                    <li class="nav-item"><a class="nav-link active" href="chat.php">AI Chat</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                </ul>

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <button class="btn btn-link nav-link" id="darkModeToggle" title="Toggle dark mode">
                            <i class="fas fa-moon" id="darkModeIcon"></i>
                        </button>
                    </li>
                    <?php if (is_logged_in()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-mdb-toggle="dropdown">
                                <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Account'); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                                <li><a class="dropdown-item" href="orders.php">My Orders</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                        <li class="nav-item"><a class="btn btn-primary btn-sm ms-2" href="register.php">Sign Up</a></li>
                    <?php endif; ?>

                    <li class="nav-item ms-2">
                        <a class="nav-link position-relative" href="cart.php">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-count badge bg-danger" style="position:absolute; top:-5px; right:-8px; font-size:0.7rem;">
                                <?php echo get_cart_count(); ?>
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div id="mobileMenu" class="mobile-menu d-md-none">
        <div class="bg-white p-3 shadow">
            <a href="products.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-box me-2"></i>Products</a>
            <a href="categories.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-tags me-2"></i>Categories</a>
            <a href="faq.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-question-circle me-2"></i>FAQ</a>
            <a href="chat.php" class="d-block py-2 text-decoration-none text-primary"><i class="fas fa-robot me-2"></i>AI Chat</a>
            <a href="contact.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-envelope me-2"></i>Contact</a>
            <hr>
            <?php if (is_logged_in()): ?>
                <a href="profile.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-user me-2"></i>Profile</a>
                <a href="orders.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-shopping-bag me-2"></i>My Orders</a>
                <a href="logout.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
            <?php else: ?>
                <a href="login.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-sign-in-alt me-2"></i>Login</a>
                <a href="register.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-user-plus me-2"></i>Sign Up</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="chat-page">
        <div class="chat-container">
            <div class="chat-header animate-fade-in-up">
                <h1 class="chat-title">
                    <i class="fas fa-robot me-3"></i>AI Assistant Chat
                </h1>
                <p class="chat-subtitle">Get instant help with products, orders, and support from our intelligent AI assistant</p>
            </div>

            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="chat-main-card animate-fade-in-left">
                        <div id="fullChatbox" class="ai-chatbox full-chatbox">
                            <div class="ai-chatbox-header">
                                <div class="ai-chatbot-info">
                                    <div class="ai-chatbot-avatar">
                                        🤖
                                        <div class="ai-chatbot-status"></div>
                                    </div>
                                    <div class="ai-chatbot-details">
                                        <div class="ai-chatbot-name">S3 Assistant</div>
                                        <div class="ai-chatbot-status-text">Online • Gemini AI</div>
                                    </div>
                                </div>
                                <div class="ai-chatbox-controls">
                                    <button class="ai-chatbox-btn" onclick="clearChatHistory()" title="Clear Chat">🗑️</button>
                                </div>
                            </div>
                            
                            <div class="ai-chatbox-messages" id="fullChatMessages">
                                <div class="ai-chatbox-welcome">
                                    <div class="ai-chatbox-welcome-icon">🤖</div>
                                    <div class="ai-chatbox-welcome-title">Hello! I'm your AI Assistant</div>
                                    <div class="ai-chatbox-welcome-text">
                                        I'm powered by Google Gemini AI and can help you with:
                                    </div>
                                    <div class="ai-chatbox-quick-actions">
                                        <div class="ai-quick-action" onclick="sendQuickMessage('Tell me about your products')">🛍️ Products</div>
                                        <div class="ai-quick-action" onclick="sendQuickMessage('How do I track my order?')">📦 Order Tracking</div>
                                        <div class="ai-quick-action" onclick="sendQuickMessage('What payment methods do you accept?')">💳 Payment</div>
                                        <div class="ai-quick-action" onclick="sendQuickMessage('I need help with my account')">👤 Account Help</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="ai-chatbox-input-container">
                                <div class="ai-chatbox-input-wrapper">
                                    <textarea 
                                        class="ai-chatbox-input" 
                                        id="fullChatInput" 
                                        placeholder="Ask me anything..."
                                        rows="1"
                                        maxlength="500"
                                    ></textarea>
                                    <button class="ai-chatbox-send-btn" id="fullChatSend" title="Send message">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <line x1="22" y1="2" x2="11" y2="13"></line>
                                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="chat-features animate-fade-in-right">
                        <h3 class="mb-4">
                            <i class="fas fa-star me-2"></i>Chat Features
                        </h3>
                        
                        <div class="feature-item">
                            <div class="feature-icon">⚡</div>
                            <div class="feature-text">
                                <h4>Instant Responses</h4>
                                <p>Get immediate answers 24/7</p>
                            </div>
                        </div>
                        
                        <div class="feature-item">
                            <div class="feature-icon">🎯</div>
                            <div class="feature-text">
                                <h4>Smart Recommendations</h4>
                                <p>Personalized product suggestions</p>
                            </div>
                        </div>
                        
                        <div class="feature-item">
                            <div class="feature-icon">📦</div>
                            <div class="feature-text">
                                <h4>Order Tracking</h4>
                                <p>Real-time order status updates</p>
                            </div>
                        </div>
                        
                        <div class="feature-item">
                            <div class="feature-icon">🔒</div>
                            <div class="feature-text">
                                <h4>Secure & Private</h4>
                                <p>Your conversations are confidential</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <nav class="bottom-nav d-md-none">
        <div class="d-flex justify-content-around align-items-center bg-white border-top">
            <a href="index.php" class="nav-item"><i class="fas fa-home"></i><span>Home</span></a>
            <a href="products.php" class="nav-item"><i class="fas fa-box"></i><span>Products</span></a>
            <a href="cart.php" class="nav-item"><i class="fas fa-shopping-cart"></i><span>Cart</span></a>
            <a href="profile.php" class="nav-item"><i class="fas fa-user"></i><span>Profile</span></a>
        </div>
    </nav>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>
    <script src="assets/js/script.js"></script>
    <script src="assets/js/dark-mode.js"></script>
    
    <!-- Embedded Chatbox CSS & JS -->
    <link rel="stylesheet" href="assets/css/chat-page.css">
    <script src="assets/js/ai-chatbox.js"></script>
    
    <script>
        // Full Chatbox Controller
        class FullChatbox {
            constructor() {
                this.apiEndpoint = 'api/ai/chat-working.php';
                this.sessionId = this.generateSessionId();
                this.init();
            }
            
            generateSessionId() {
                return 'full_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
            }
            
            init() {
                this.bindEvents();
            }
            
            bindEvents() {
                const sendBtn = document.getElementById('fullChatSend');
                const input = document.getElementById('fullChatInput');
                
                if (sendBtn) {
                    sendBtn.addEventListener('click', () => this.sendMessage());
                }
                
                if (input) {
                    input.addEventListener('keypress', (e) => {
                        if (e.key === 'Enter' && !e.shiftKey) {
                            e.preventDefault();
                            this.sendMessage();
                        }
                    });
                    
                    input.addEventListener('input', (e) => {
                        this.autoResizeTextarea(e.target);
                    });
                }
            }
            
            async sendMessage() {
                const input = document.getElementById('fullChatInput');
                const message = input.value.trim();
                
                if (!message) return;
                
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
                            session_id: this.sessionId
                        })
                    });
                    
                    const data = await response.json();
                    
                    this.hideTypingIndicator();
                    
                    if (data.success) {
                        this.addMessage(data.response, 'bot', {
                            model: data.model,
                            tokens_used: data.tokens_used
                        });
                    } else {
                        this.addMessage('Sorry, I encountered an error. Please try again.', 'bot');
                    }
                    
                } catch (error) {
                    console.error('Chat Error:', error);
                    this.hideTypingIndicator();
                    this.addMessage('I\'m having trouble connecting. Please try again in a moment.', 'bot');
                }
            }
            
            addMessage(content, sender, metadata = {}) {
                const messagesContainer = document.getElementById('fullChatMessages');
                const welcomeMessage = messagesContainer.querySelector('.ai-chatbox-welcome');
                
                if (welcomeMessage) {
                    welcomeMessage.remove();
                }
                
                const messageHTML = `
                    <div class="ai-message ${sender}">
                        <div class="ai-message-avatar">
                            ${sender === 'user' ? '👤' : '🤖'}
                        </div>
                        <div class="ai-message-content">
                            <div class="ai-message-text">${this.formatMessage(content)}</div>
                            <div class="ai-message-time">${this.formatTime()}</div>
                            ${metadata.model ? `<div class="ai-message-model">${metadata.model}</div>` : ''}
                        </div>
                    </div>
                `;
                
                messagesContainer.insertAdjacentHTML('beforeend', messageHTML);
                this.scrollToBottom();
            }
            
            showTypingIndicator() {
                const messagesContainer = document.getElementById('fullChatMessages');
                const typingHTML = `
                    <div class="ai-typing-indicator" id="fullTypingIndicator">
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
                const typingIndicator = document.getElementById('fullTypingIndicator');
                if (typingIndicator) {
                    typingIndicator.remove();
                }
            }
            
            formatMessage(content) {
                content = content.replace(/(https?:\/\/[^\s]+)/g, '<a href="$1" target="_blank" style="color: #6366f1;">$1</a>');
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
                const messagesContainer = document.getElementById('fullChatMessages');
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }
            
            autoResizeTextarea(textarea) {
                textarea.style.height = 'auto';
                textarea.style.height = Math.min(textarea.scrollHeight, 120) + 'px';
            }
            
            getCsrfToken() {
                const metaTag = document.querySelector('meta[name="csrf-token"]');
                return metaTag ? metaTag.getAttribute('content') : this.generateCsrfToken();
            }
            
            generateCsrfToken() {
                return Array.from(crypto.getRandomValues(new Uint8Array(32)))
                    .map(b => b.toString(16).padStart(2, '0'))
                    .join('');
            }
        }
        
        // Quick message functions
        function sendQuickMessage(message) {
            if (window.fullChatbox) {
                document.getElementById('fullChatInput').value = message;
                window.fullChatbox.sendMessage();
            }
        }
        
        function clearChatHistory() {
            const messagesContainer = document.getElementById('fullChatMessages');
            messagesContainer.innerHTML = `
                <div class="ai-chatbox-welcome">
                    <div class="ai-chatbox-welcome-icon">🤖</div>
                    <div class="ai-chatbox-welcome-title">Chat Cleared!</div>
                    <div class="ai-chatbox-welcome-text">
                        I'm ready to help you with a fresh conversation!
                    </div>
                    <div class="ai-chatbox-quick-actions">
                        <div class="ai-quick-action" onclick="sendQuickMessage('Tell me about your products')">🛍️ Products</div>
                        <div class="ai-quick-action" onclick="sendQuickMessage('How do I track my order?')">📦 Order Tracking</div>
                        <div class="ai-quick-action" onclick="sendQuickMessage('What payment methods do you accept?')">💳 Payment</div>
                        <div class="ai-quick-action" onclick="sendQuickMessage('I need help with my account')">👤 Account Help</div>
                    </div>
                </div>
            `;
        }
        
        // Initialize full chatbox when DOM is ready
        document.addEventListener('DOMContentLoaded', () => {
            window.fullChatbox = new FullChatbox();
        });
    </script>
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?php echo bin2hex(random_bytes(32)); ?>">
</body>
</html>
