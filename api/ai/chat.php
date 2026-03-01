<?php
/**
 * AI Chat API Endpoint
 * Handles AI chatbot requests and responses
 */

// Include required files
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/SecurityManager.php';
require_once __DIR__ . '/../includes/AiChatbot.php';

// Initialize security manager
$security = new SecurityManager();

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

// Validate CSRF token
if (!$security->validateCsrfRequest()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
    exit;
}

// Rate limiting
if (!$security->checkRateLimit('ai_chat', 20, 60)) {
    http_response_code(429);
    echo json_encode(['success' => false, 'error' => 'Too many requests. Please try again later.']);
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
$message = $security->sanitizeInput($input['message'], 'string');
$sessionId = $security->sanitizeInput($input['session_id'] ?? session_id(), 'string');
$userId = isset($input['user_id']) ? (int)$input['user_id'] : null;

// Validate message
if (empty($message) || strlen($message) > 500) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Message must be between 1 and 500 characters']);
    exit;
}

try {
    // Check database connection
    if (!isset($conn) || !$conn) {
        throw new Exception('Database connection not available');
    }
    
    // Initialize AI chatbot
    $chatbot = new AiChatbot($userId, $sessionId);
    
    // Process message and get response
    $response = $chatbot->processMessage($message);
    
    // Log security event
    $security->logSecurityEvent('ai_chat_request', 'success', [
        'message_length' => strlen($message),
        'response_time' => $response['response_time'],
        'intent' => $response['intent'],
        'confidence' => $response['confidence']
    ]);
    
    // Return successful response
    echo json_encode([
        'success' => true,
        'response' => $response['response'],
        'intent' => $response['intent'],
        'confidence' => $response['confidence'],
        'response_time' => $response['response_time'],
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    
} catch (Exception $e) {
    // Log error
    error_log("AI Chat Error: " . $e->getMessage());
    
    // Log security event
    $security->logSecurityEvent('ai_chat_request', 'failure', [
        'error' => $e->getMessage()
    ]);
    
    // Return error response
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'I\'m having trouble processing your request right now. Please try again in a moment.'
    ]);
}
?>
