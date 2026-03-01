<?php
/**
 * AI Chatbox Integration Helper
 * Easy integration for AI chatbox across all pages
 */

class ChatboxIntegration {
    
    /**
     * Include chatbox assets and initialize
     */
    public static function includeChatbox() {
        // Include CSS
        echo '<link rel="stylesheet" href="assets/css/ai-chatbox.css">' . PHP_EOL;
        
        // Include JavaScript at the end of body
        echo '<script src="assets/js/ai-chatbox.js"></script>' . PHP_EOL;
        
        // Add CSRF token
        echo '<meta name="csrf-token" content="' . bin2hex(random_bytes(32)) . '">' . PHP_EOL;
    }
    
    /**
     * Add chatbox to page with custom settings
     */
    public static function addChatbox($settings = []) {
        $defaultSettings = [
            'position' => 'bottom-right',
            'theme' => 'dark',
            'auto_open' => false,
            'welcome_message' => 'Hello! How can I help you today?',
            'quick_actions' => true,
            'mobile_fullscreen' => true
        ];
        
        $settings = array_merge($defaultSettings, $settings);
        
        echo '<script>' . PHP_EOL;
        echo '// AI Chatbox Settings' . PHP_EOL;
        echo 'window.chatboxSettings = ' . json_encode($settings) . ';' . PHP_EOL;
        echo '</script>' . PHP_EOL;
        
        self::includeChatbox();
    }
    
    /**
     * Trigger chatbox to open with specific message
     */
    public static function triggerChat($message = '') {
        echo '<script>' . PHP_EOL;
        echo 'document.addEventListener("DOMContentLoaded", function() {' . PHP_EOL;
        echo '    setTimeout(function() {' . PHP_EOL;
        if (!empty($message)) {
            echo '        if (window.aiChatbox) {' . PHP_EOL;
            echo '            window.aiChatbox.publicOpen();' . PHP_EOL;
            echo '            window.aiChatbox.publicSendMessage("' . addslashes($message) . '");' . PHP_EOL;
            echo '        }' . PHP_EOL;
        } else {
            echo '        if (window.aiChatbox) {' . PHP_EOL;
            echo '            window.aiChatbox.publicOpen();' . PHP_EOL;
            echo '        }' . PHP_EOL;
        }
        echo '    }, 1000);' . PHP_EOL;
        echo '});' . PHP_EOL;
        echo '</script>' . PHP_EOL;
    }
    
    /**
     * Add chat trigger button
     */
    public static function addTriggerButton($text = 'Need Help? Chat with AI', $class = 'btn btn-primary') {
        echo '<button type="button" class="' . $class . '" onclick="window.aiChatbox.publicOpen()">' . PHP_EOL;
        echo '    <i class="fas fa-robot me-2"></i>' . $text . PHP_EOL;
        echo '</button>' . PHP_EOL;
    }
    
    /**
     * Track chat events for analytics
     */
    public static function trackEvent($event, $data = []) {
        echo '<script>' . PHP_EOL;
        echo 'if (typeof gtag !== "undefined") {' . PHP_EOL;
        echo '    gtag("event", "' . $event . '", ' . json_encode($data) . ');' . PHP_EOL;
        echo '}' . PHP_EOL;
        echo '</script>' . PHP_EOL;
    }
    
    /**
     * Get chatbox statistics
     */
    public static function getStats() {
        global $conn;
        
        $stats = [];
        
        // Total conversations
        $result = mysqli_query($conn, "
            SELECT COUNT(DISTINCT session_id) as total_conversations 
            FROM ai_chat_conversations
        ");
        $stats['total_conversations'] = mysqli_fetch_assoc($result)['total_conversations'];
        
        // Total messages
        $result = mysqli_query($conn, "
            SELECT COUNT(*) as total_messages 
            FROM ai_chat_conversations
        ");
        $stats['total_messages'] = mysqli_fetch_assoc($result)['total_messages'];
        
        // Average response time
        $result = mysqli_query($conn, "
            SELECT AVG(response_time) as avg_response_time 
            FROM ai_chat_conversations 
            WHERE message_type = 'bot' AND response_time > 0
        ");
        $stats['avg_response_time'] = round(mysqli_fetch_assoc($result)['avg_response_time'], 2);
        
        // Top intents
        $result = mysqli_query($conn, "
            SELECT intent, COUNT(*) as count 
            FROM ai_chat_conversations 
            WHERE intent IS NOT NULL 
            GROUP BY intent 
            ORDER BY count DESC 
            LIMIT 5
        ");
        $stats['top_intents'] = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $stats['top_intents'][] = $row;
        }
        
        return $stats;
    }
    
    /**
     * Export chat history
     */
    public static function exportHistory($sessionId = null, $dateFrom = null, $dateTo = null) {
        global $conn;
        
        $sql = "
            SELECT session_id, message_type, message, intent, confidence, response_time, created_at
            FROM ai_chat_conversations 
            WHERE 1=1
        ";
        
        $params = [];
        $types = '';
        
        if ($sessionId) {
            $sql .= " AND session_id = ?";
            $params[] = $sessionId;
            $types .= 's';
        }
        
        if ($dateFrom) {
            $sql .= " AND created_at >= ?";
            $params[] = $dateFrom;
            $types .= 's';
        }
        
        if ($dateTo) {
            $sql .= " AND created_at <= ?";
            $params[] = $dateTo;
            $types .= 's';
        }
        
        $sql .= " ORDER BY session_id, created_at";
        
        $stmt = mysqli_prepare($conn, $sql);
        if (!empty($params)) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        $history = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $history[] = $row;
        }
        
        return $history;
    }
    
    /**
     * Clear chat history
     */
    public static function clearHistory($sessionId = null, $olderThan = null) {
        global $conn;
        
        $sql = "DELETE FROM ai_chat_conversations WHERE 1=1";
        $params = [];
        $types = '';
        
        if ($sessionId) {
            $sql .= " AND session_id = ?";
            $params[] = $sessionId;
            $types .= 's';
        }
        
        if ($olderThan) {
            $sql .= " AND created_at < ?";
            $params[] = $olderThan;
            $types .= 's';
        }
        
        $stmt = mysqli_prepare($conn, $sql);
        if (!empty($params)) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }
        
        return mysqli_stmt_execute($stmt);
    }
    
    /**
     * Update chatbot configuration
     */
    public static function updateConfig($config) {
        $configFile = __DIR__ . '/../config/chatbot.json';
        
        // Create config directory if it doesn't exist
        $configDir = dirname($configFile);
        if (!is_dir($configDir)) {
            mkdir($configDir, 0755, true);
        }
        
        // Save configuration
        file_put_contents($configFile, json_encode($config, JSON_PRETTY_PRINT));
        
        return true;
    }
    
    /**
     * Get chatbot configuration
     */
    public static function getConfig() {
        $configFile = __DIR__ . '/../config/chatbot.json';
        
        if (file_exists($configFile)) {
            return json_decode(file_get_contents($configFile), true);
        }
        
        // Default configuration
        return [
            'bot_name' => 'S3 Assistant',
            'welcome_message' => 'Hello! How can I help you today?',
            'typing_delay' => 1000,
            'max_response_time' => 10000,
            'rate_limit' => [
                'requests' => 20,
                'window' => 60
            ],
            'features' => [
                'quick_actions' => true,
                'typing_indicators' => true,
                'message_history' => true,
                'mobile_optimized' => true
            ]
        ];
    }
}

// Helper functions for easy use
function include_chatbox() {
    return ChatboxIntegration::includeChatbox();
}

function add_chatbox($settings = []) {
    return ChatboxIntegration::addChatbox($settings);
}

function trigger_chat($message = '') {
    return ChatboxIntegration::triggerChat($message);
}

function add_chat_trigger($text = 'Need Help? Chat with AI', $class = 'btn btn-primary') {
    return ChatboxIntegration::addTriggerButton($text, $class);
}
?>
