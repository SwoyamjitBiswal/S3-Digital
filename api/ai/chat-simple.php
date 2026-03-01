<?php
/**
 * Simple AI Chat API Endpoint
 * Fallback endpoint that works without database dependency
 */

// Set response headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

// Get and validate input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['message'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
    exit;
}

// Sanitize input
$message = trim($input['message']);
$sessionId = $input['session_id'] ?? session_id();

// Validate message
if (empty($message) || strlen($message) > 500) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Message must be between 1 and 500 characters']);
    exit;
}

// Simple response generation
function generateResponse($message) {
    $message = strtolower($message);
    
    // Greeting responses
    if (preg_match('/\b(hello|hi|hey|good morning|good afternoon|good evening)\b/', $message)) {
        return [
            'response' => "Hello! 👋 Welcome to S3 Digital! I'm here to help you with product recommendations, order tracking, and any questions about our services. What can I assist you with today?",
            'intent' => 'greeting',
            'confidence' => 0.9
        ];
    }
    
    // Product search
    if (preg_match('/\b(search|find|looking for|show me|product|item)\b/', $message)) {
        return [
            'response' => "I'd be happy to help you find products! 🛍️\n\nYou can:\n• Browse our featured products on the homepage\n• Use the search bar to find specific items\n• Check out different categories\n\nWhat type of product are you looking for? I can help you find electronics, software, digital products, and more!",
            'intent' => 'product_search',
            'confidence' => 0.8
        ];
    }
    
    // Order tracking
    if (preg_match('/\b(order|tracking|status|delivery|shipment|track)\b/', $message)) {
        return [
            'response' => "For order tracking, I can help you in a few ways: 📦\n\n• If you're logged in, check your profile for order history\n• Look for order confirmation emails with tracking numbers\n• Contact our support team with your order ID\n\nDo you have a specific order ID you'd like me to help you track?",
            'intent' => 'order_status',
            'confidence' => 0.85
        ];
    }
    
    // Payment help
    if (preg_match('/\b(payment|checkout|credit card|paypal|razorpay|pay)\b/', $message)) {
        return [
            'response' => "I can help you with payment questions! 💳\n\nWe accept:\n• Credit/Debit Cards (Visa, Mastercard, Amex)\n• PayPal\n• Razorpay\n• Digital Wallets\n\nAll payments are secure with 256-bit SSL encryption. Need help with a specific payment issue?",
            'intent' => 'payment',
            'confidence' => 0.8
        ];
    }
    
    // Support
    if (preg_match('/\b(help|support|contact|issue|problem|complaint)\b/', $message)) {
        return [
            'response' => "I'm here to help! 🤝\n\nI can assist with:\n• Product information and recommendations\n• Order status and tracking\n• Payment and checkout issues\n• General questions about our services\n• Account management\n\nFor more complex issues, you can reach our support team at support@s3digital.com",
            'intent' => 'support',
            'confidence' => 0.9
        ];
    }
    
    // Recommendations
    if (preg_match('/\b(recommendation|recommend|suggest|popular|trending)\b/', $message)) {
        return [
            'response' => "Let me help you with some recommendations! 🎯\n\nOur popular categories include:\n• 🖥️ Software & Digital Products\n• 📱 Electronics & Accessories\n• 💻 Computer Hardware\n• 🎮 Gaming & Entertainment\n\nWould you like specific product recommendations, or would you prefer to browse our featured items on the homepage?",
            'intent' => 'recommendations',
            'confidence' => 0.85
        ];
    }
    
    // Account
    if (preg_match('/\b(account|profile|login|register|password)\b/', $message)) {
        return [
            'response' => "I can help with account-related questions! 👤\n\n• Need help logging in? Check the 'Login' link in the navigation\n• Want to create an account? Click 'Register' for a quick signup\n• Forgot your password? Use the 'Forgot Password' link\n• Account settings are available in your profile\n\nWhat specific account issue can I help you with?",
            'intent' => 'account',
            'confidence' => 0.8
        ];
    }
    
    // Goodbye
    if (preg_match('/\b(bye|goodbye|see you|thanks|thank you)\b/', $message)) {
        return [
            'response' => "Thank you for chatting with S3 Digital! 😊\n\nFeel free to come back anytime you need assistance. Have a wonderful day! 🎉",
            'intent' => 'goodbye',
            'confidence' => 0.95
        ];
    }
    
    // Default response
    return [
        'response' => "I'm here to help you with S3 Digital! 🤖\n\nI can assist you with:\n• 🛍️ Finding and recommending products\n• 📦 Tracking your orders\n• 💳 Payment and checkout help\n• 👤 Account management\n• 🤝 General customer support\n\nWhat would you like to know more about? Feel free to ask me anything about our products and services!",
        'intent' => 'general',
        'confidence' => 0.7
    ];
}

// Generate response
$start_time = microtime(true);
$response_data = generateResponse($message);
$response_time = round((microtime(true) - $start_time) * 1000);

// Add response time
$response_data['response_time'] = $response_time;

// Return successful response
echo json_encode([
    'success' => true,
    'response' => $response_data['response'],
    'intent' => $response_data['intent'],
    'confidence' => $response_data['confidence'],
    'response_time' => $response_data['response_time'],
    'timestamp' => date('Y-m-d H:i:s')
]);
?>
