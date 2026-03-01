<?php
/**
 * AI Chat API with Google Gemini Integration
 * Advanced AI chatbot powered by Google Gemini API
 */

// Include required files
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/SecurityManager.php';
require_once __DIR__ . '/../includes/GeminiAI.php';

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
    // Initialize Gemini AI
    $gemini = new GeminiAI();
    
    // Get conversation history (optional - for context)
    $conversationHistory = [];
    if (isset($_SESSION['chat_history']) && is_array($_SESSION['chat_history'])) {
        // Get last 3 turns for context
        $history = array_slice($_SESSION['chat_history'], -6);
        for ($i = 0; $i < count($history); $i += 2) {
            if (isset($history[$i + 1])) {
                $conversationHistory[] = [
                    'user' => $history[$i],
                    'assistant' => $history[$i + 1]
                ];
            }
        }
    }
    
    // Generate response using Gemini
    $start_time = microtime(true);
    $response = $gemini->generateResponse($message, $conversationHistory);
    $response_time = round((microtime(true) - $start_time) * 1000);
    
    // Add response time to response
    $response['response_time'] = $response_time;
    $response['timestamp'] = date('Y-m-d H:i:s');
    
    // Save to session history
    if (!isset($_SESSION['chat_history'])) {
        $_SESSION['chat_history'] = [];
    }
    $_SESSION['chat_history'][] = $message;
    $_SESSION['chat_history'][] = $response['response'];
    
    // Keep only last 10 messages in session
    if (count($_SESSION['chat_history']) > 10) {
        $_SESSION['chat_history'] = array_slice($_SESSION['chat_history'], -10);
    }
    
    // Log security event
    $security->logSecurityEvent('ai_chat_request', 'success', [
        'message_length' => strlen($message),
        'response_time' => $response_time,
        'intent' => $response['intent'],
        'confidence' => $response['confidence'],
        'model' => $response['model'],
        'tokens_used' => $response['tokens_used'] ?? 0
    ]);
    
    // Save to database if available
    if (isset($conn) && $conn) {
        try {
            $stmt = mysqli_prepare($conn, "
                INSERT INTO ai_chat_conversations (user_id, session_id, message_type, message, intent, confidence, response_time)
                VALUES (?, ?, 'user', ?, ?, ?, ?)
            ");
            mysqli_stmt_bind_param($stmt, "isssdi", $userId, $sessionId, $message, $response['intent'], $response['confidence'], $response_time);
            mysqli_stmt_execute($stmt);
            
            $stmt = mysqli_prepare($conn, "
                INSERT INTO ai_chat_conversations (user_id, session_id, message_type, message, intent, confidence, response_time)
                VALUES (?, ?, 'bot', ?, ?, ?, ?)
            ");
            mysqli_stmt_bind_param($stmt, "isssdi", $userId, $sessionId, $response['response'], $response['intent'], $response['confidence'], $response_time);
            mysqli_stmt_execute($stmt);
        } catch (Exception $e) {
            // Log database error but don't fail the response
            error_log("Database logging failed: " . $e->getMessage());
        }
    }
    
    // Return successful response
    echo json_encode([
        'success' => true,
        'response' => $response['response'],
        'intent' => $response['intent'],
        'confidence' => $response['confidence'],
        'response_time' => $response_time,
        'model' => $response['model'],
        'tokens_used' => $response['tokens_used'] ?? 0,
        'timestamp' => $response['timestamp']
    ]);
    
} catch (Exception $e) {
    // Log error
    error_log("Gemini Chat Error: " . $e->getMessage());
    
    // Log security event
    $security->logSecurityEvent('ai_chat_request', 'failure', [
        'error' => $e->getMessage()
    ]);
    
    // Return error response
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'I\'m having trouble connecting to my AI brain right now. Please try again in a moment.',
        'fallback_available' => true
    ]);
}
?>
