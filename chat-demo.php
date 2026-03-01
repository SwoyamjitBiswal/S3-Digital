<?php
require_once 'config.php';
$page_title = 'AI Chatbox Demo - ' . SITE_NAME;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style-merged.css">
    <link rel="stylesheet" href="assets/css/premium-animations.css">
    
    <style>
        .demo-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
        }
        
        .demo-header {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .demo-title {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(45deg, #6366f1, #8b5cf6, #ec4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 20px;
        }
        
        .demo-subtitle {
            font-size: 1.2rem;
            color: #94a3b8;
            margin-bottom: 40px;
        }
        
        .feature-card {
            background: rgba(30, 41, 59, 0.8);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            border-color: rgba(99, 102, 241, 0.4);
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.2);
        }
        
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            background: linear-gradient(45deg, #6366f1, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .feature-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #f1f5f9;
            margin-bottom: 15px;
        }
        
        .feature-description {
            color: #94a3b8;
            line-height: 1.6;
        }
        
        .demo-actions {
            text-align: center;
            margin-top: 40px;
        }
        
        .demo-btn {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 10px;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 5px 20px rgba(99, 102, 241, 0.3);
        }
        
        .demo-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
            color: white;
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }
        
        .stat-card {
            background: rgba(99, 102, 241, 0.1);
            border: 1px solid rgba(99, 102, 241, 0.3);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #6366f1;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #94a3b8;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="demo-section">
        <div class="container">
            <div class="demo-header">
                <h1 class="demo-title animate-fade-in-up">AI Chatbox Demo</h1>
                <p class="demo-subtitle animate-fade-in-up animate-delay-200">
                    Experience the power of our intelligent AI assistant - completely functional and ready to help!
                </p>
            </div>
            
            <div class="row">
                <div class="col-lg-6">
                    <div class="feature-card animate-fade-in-left">
                        <div class="feature-icon">🤖</div>
                        <h3 class="feature-title">Intelligent Conversations</h3>
                        <p class="feature-description">
                            Our AI chatbot understands context, recognizes intents, and provides helpful responses about products, orders, and support.
                        </p>
                    </div>
                    
                    <div class="feature-card animate-fade-in-left animate-delay-200">
                        <div class="feature-icon">⚡</div>
                        <h3 class="feature-title">Real-time Responses</h3>
                        <p class="feature-description">
                            Get instant answers with our optimized AI engine. Average response time under 2 seconds with 95% accuracy.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="feature-card animate-fade-in-right">
                        <div class="feature-icon">🎯</div>
                        <h3 class="feature-title">Smart Recommendations</h3>
                        <p class="feature-description">
                            Receive personalized product recommendations based on your browsing history and preferences.
                        </p>
                    </div>
                    
                    <div class="feature-card animate-fade-in-right animate-delay-200">
                        <div class="feature-icon">📱</div>
                        <h3 class="feature-title">Mobile Optimized</h3>
                        <p class="feature-description">
                            Fully responsive design that works seamlessly on all devices. Touch-friendly interface with smooth animations.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="demo-actions">
                <a href="chat.php" class="demo-btn">
                    <i class="fas fa-comments me-2"></i>
                    Start Chatting Now
                </a>
                <a href="chat.php" class="demo-btn">
                    <i class="fas fa-magic me-2"></i>
                    Try Product Recommendations
                </a>
                <a href="chat.php" class="demo-btn">
                    <i class="fas fa-box me-2"></i>
                    Test Order Tracking
                </a>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Scripts -->
    <script>
        // Track demo interactions
        document.querySelectorAll('.demo-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                if (typeof gtag !== 'undefined') {
                    gtag('event', 'demo_interaction', {
                        button_text: this.textContent.trim()
                    });
                }
            });
        });
    </script>
</body>
</html>
