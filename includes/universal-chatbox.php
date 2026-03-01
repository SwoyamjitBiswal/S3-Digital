<?php
/**
 * Universal AI Chatbox Integration
 * Add this to any page to include the AI chatbox
 */

// Prevent direct access
if (!defined('S3_DIGITAL_CHATBOX')) {
    define('S3_DIGITAL_CHATBOX', true);
}

function include_ai_chatbox() {
    ?>
    <!-- AI Chatbox CSS -->
    <link rel="stylesheet" href="assets/css/ai-chatbox.css">
    
    <!-- AI Chatbox JavaScript -->
    <script src="assets/js/ai-chatbox.js"></script>
    
    <!-- CSRF Token for Chatbox -->
    <meta name="csrf-token" content="<?php echo bin2hex(random_bytes(32)); ?>">
    <?php
}

// Auto-include if this file is directly accessed
if (basename($_SERVER['PHP_SELF']) === 'universal-chatbox.php') {
    include_ai_chatbox();
}
?>
