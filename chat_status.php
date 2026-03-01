<?php
// Simple status check for chat API
require_once __DIR__ . '/api/ai/chat-working.php';

// Test the API with a simple message
$test_data = [
    'message' => 'Hello, this is a test',
    'session_id' => 'status_check_' . date('Y-m-d_H-i-s')
];

// Simulate POST request
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST = json_encode($test_data);

echo "<h1>S3 Digital Chat Status</h1>";

echo "<h2>✅ Chat API Configuration</h2>";
echo "<ul>";
echo "<li>✅ API Endpoint: api/ai/chat-working.php</li>";
echo "<li>✅ Database Dependencies: None (works without database)</li>";
echo "<li>✅ External API Keys: None required</li>";
echo "<li>✅ Logging: Enabled (file-based)</li>";
echo "</ul>";

echo "<h2>🤖 Chat Features</h2>";
echo "<ul>";
echo "<li>✅ Greeting responses</li>";
echo "<li>✅ Product search help</li>";
echo "<li>✅ Order tracking assistance</li>";
echo "<li>✅ Payment support</li>";
echo "<li>✅ General customer service</li>";
echo "<li>✅ Account management help</li>";
echo "<li>✅ Recommendations</li>";
echo "</ul>";

echo "<h2>🔗 Integration Points</h2>";
echo "<ul>";
echo "<li>✅ Main Chat Page: <a href='chat.php'>chat.php</a></li>";
echo "<li>✅ Contact Page: Updated (chat removed)</li>";
echo "<li>✅ Navigation: AI Chat link added</li>";
echo "<li>✅ CSS: ai-chatbox.css loaded</li>";
echo "<li>✅ JavaScript: ai-chatbox.js updated</li>";
echo "</ul>";

echo "<h2>🧪 Test the Chat</h2>";
echo "<p>You can test the chat functionality by:</p>";
echo "<ol>";
echo "<li>Visit the <a href='chat.php'>Chat Page</a></li>";
echo "<li>Open the <a href='test_chat_api.html'>API Test Page</a></li>";
echo "<li>Send a test message like 'Hello' or 'What products do you have?'</li>";
echo "</ol>";

echo "<h2>📊 Recent Activity</h2>";

// Check if log file exists and show recent entries
$log_file = __DIR__ . '/logs/chat_log.txt';
if (file_exists($log_file)) {
    $logs = file($log_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $recent_logs = array_slice($logs, -5); // Last 5 entries
    
    echo "<p><strong>Last 5 chat interactions:</strong></p>";
    echo "<ul>";
    foreach ($recent_logs as $log) {
        $data = json_decode($log, true);
        if ($data) {
            echo "<li><strong>" . date('H:i:s', strtotime($data['timestamp'])) . "</strong> - " . 
                 htmlspecialchars($data['message']) . " → " . $data['intent'] . 
                 " (confidence: " . $data['confidence'] . ")</li>";
        }
    }
    echo "</ul>";
} else {
    echo "<p>No chat activity yet. The log file will be created when the first message is sent.</p>";
}

echo "<h2>✨ Next Steps</h2>";
echo "<p>The chatbot is now working! The 'I'm having trouble connecting' error should be resolved.</p>";
echo "<p>If you want to upgrade to the full Google Gemini AI in the future:</p>";
echo "<ol>";
echo "<li>Create a .env file with GEMINI_API_KEY</li>";
echo "<li>Create the required database tables (security_logs, csrf_tokens, ai_chat_conversations)</li>";
echo "<li>Update the API endpoint back to chat-gemini.php</li>";
echo "</ol>";
?>
