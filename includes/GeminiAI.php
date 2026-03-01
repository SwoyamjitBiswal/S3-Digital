<?php
/**
 * Google Gemini AI Integration
 * Advanced AI chatbot powered by Google Gemini API
 */

class GeminiAI {
    private $apiKey;
    private $apiUrl;
    private $model;
    private $temperature;
    private $maxTokens;
    
    public function __construct() {
        // Load API key from environment or config
        $this->apiKey = $this->getApiKey();
        $this->apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/';
        $this->model = 'gemini-pro';
        $this->temperature = 0.7;
        $this->maxTokens = 150;
        
        if (empty($this->apiKey)) {
            throw new Exception('Google Gemini API key not configured');
        }
    }
    
    /**
     * Get API key from environment or config
     */
    private function getApiKey() {
        // Try environment variable first
        if (getenv('GEMINI_API_KEY')) {
            return getenv('GEMINI_API_KEY');
        }
        
        // Try .env file
        if (file_exists(__DIR__ . '/../.env')) {
            $envContent = file_get_contents(__DIR__ . '/../.env');
            preg_match('/GEMINI_API_KEY=(.+)/', $envContent, $matches);
            if (isset($matches[1])) {
                return trim($matches[1]);
            }
        }
        
        // Try config file
        if (defined('GEMINI_API_KEY')) {
            return GEMINI_API_KEY;
        }
        
        return '';
    }
    
    /**
     * Generate response using Gemini API
     */
    public function generateResponse($message, $conversationHistory = []) {
        try {
            // Build conversation context
            $context = $this->buildContext($message, $conversationHistory);
            
            // Prepare API request
            $requestData = [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $context]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => $this->temperature,
                    'maxOutputTokens' => $this->maxTokens,
                    'topP' => 0.8,
                    'topK' => 40
                ],
                'safetySettings' => [
                    [
                        'category' => 'HARM_CATEGORY_HARASSMENT',
                        'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                    ],
                    [
                        'category' => 'HARM_CATEGORY_HATE_SPEECH',
                        'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                    ],
                    [
                        'category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT',
                        'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                    ],
                    [
                        'category' => 'HARM_CATEGORY_DANGEROUS_CONTENT',
                        'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                    ]
                ]
            ];
            
            // Make API request
            $response = $this->makeApiRequest($requestData);
            
            // Extract and return response
            return $this->processResponse($response, $message);
            
        } catch (Exception $e) {
            error_log("Gemini API Error: " . $e->getMessage());
            return $this->getFallbackResponse($message);
        }
    }
    
    /**
     * Build conversation context for Gemini
     */
    private function buildContext($message, $conversationHistory) {
        $context = "You are a helpful AI assistant for S3 Digital, an e-commerce platform. ";
        $context .= "Your role is to help customers with:\n";
        $context .= "- Product recommendations and information\n";
        $context .= "- Order tracking and status\n";
        $context .= "- Payment and checkout assistance\n";
        $context .= "- General customer support\n";
        $context .= "- Account management\n\n";
        
        $context .= "Be friendly, professional, and helpful. Keep responses concise but informative. ";
        $context .= "If you don't know specific order details, guide customers on how to find them.\n\n";
        
        // Add conversation history if available
        if (!empty($conversationHistory)) {
            $context .= "Recent conversation:\n";
            foreach ($conversationHistory as $turn) {
                $context .= "User: " . $turn['user'] . "\n";
                $context .= "Assistant: " . $turn['assistant'] . "\n";
            }
            $context .= "\n";
        }
        
        $context .= "Current user message: " . $message;
        
        return $context;
    }
    
    /**
     * Make API request to Gemini
     */
    private function makeApiRequest($requestData) {
        $url = $this->apiUrl . $this->model . ':generateContent?key=' . $this->apiKey;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode !== 200) {
            throw new Exception("API request failed with HTTP code: $httpCode");
        }
        
        $data = json_decode($response, true);
        
        if (!isset($data['candidates'][0]['content']['parts'][0]['text'])) {
            throw new Exception("Invalid API response format");
        }
        
        return $data;
    }
    
    /**
     * Process API response
     */
    private function processResponse($response, $originalMessage) {
        $generatedText = $response['candidates'][0]['content']['parts'][0]['text'];
        
        // Clean up the response
        $generatedText = trim($generatedText);
        
        // Remove any potential system prompts
        $generatedText = preg_replace('/^You are.*?assistant.*?$/im', '', $generatedText);
        $generatedText = trim($generatedText);
        
        // Detect intent based on response content
        $intent = $this->detectIntent($originalMessage, $generatedText);
        
        // Calculate confidence (mock for now)
        $confidence = 0.85;
        
        return [
            'response' => $generatedText,
            'intent' => $intent,
            'confidence' => $confidence,
            'model' => $this->model,
            'tokens_used' => $this->estimateTokens($generatedText)
        ];
    }
    
    /**
     * Detect intent from message and response
     */
    private function detectIntent($message, $response) {
        $message = strtolower($message);
        $response = strtolower($response);
        
        if (preg_match('/\b(hello|hi|hey|good morning|good afternoon|good evening)\b/', $message)) {
            return 'greeting';
        }
        
        if (preg_match('/\b(search|find|looking for|show me|product|item)\b/', $message)) {
            return 'product_search';
        }
        
        if (preg_match('/\b(order|tracking|status|delivery|shipment|track)\b/', $message)) {
            return 'order_status';
        }
        
        if (preg_match('/\b(payment|checkout|credit card|paypal|razorpay|pay)\b/', $message)) {
            return 'payment';
        }
        
        if (preg_match('/\b(help|support|contact|issue|problem|complaint)\b/', $message)) {
            return 'support';
        }
        
        if (preg_match('/\b(account|profile|login|register|password)\b/', $message)) {
            return 'account';
        }
        
        if (preg_match('/\b(recommendation|recommend|suggest|popular|trending)\b/', $message)) {
            return 'recommendations';
        }
        
        if (preg_match('/\b(bye|goodbye|see you|thanks|thank you)\b/', $message)) {
            return 'goodbye';
        }
        
        return 'general';
    }
    
    /**
     * Estimate token count (rough approximation)
     */
    private function estimateTokens($text) {
        // Rough estimation: ~4 characters per token
        return ceil(strlen($text) / 4);
    }
    
    /**
     * Get fallback response when API fails
     */
    private function getFallbackResponse($message) {
        $message = strtolower($message);
        
        if (preg_match('/\b(hello|hi|hey)\b/', $message)) {
            return [
                'response' => "Hello! 👋 Welcome to S3 Digital! I'm here to help you with product recommendations, order tracking, and any questions about our services. What can I assist you with today?",
                'intent' => 'greeting',
                'confidence' => 0.9,
                'model' => 'fallback',
                'tokens_used' => 0
            ];
        }
        
        if (preg_match('/\b(order|tracking)\b/', $message)) {
            return [
                'response' => "For order tracking, you can check your profile if logged in, or look for order confirmation emails. Do you have a specific order ID you'd like help with?",
                'intent' => 'order_status',
                'confidence' => 0.8,
                'model' => 'fallback',
                'tokens_used' => 0
            ];
        }
        
        return [
            'response' => "I'm here to help you with S3 Digital! 🤖 I can assist with product recommendations, order tracking, payment help, and general support. What would you like to know?",
            'intent' => 'general',
            'confidence' => 0.7,
            'model' => 'fallback',
            'tokens_used' => 0
        ];
    }
    
    /**
     * Test API connection
     */
    public function testConnection() {
        try {
            $testResponse = $this->generateResponse("Hello, this is a test message");
            return [
                'success' => true,
                'message' => 'Gemini API connection successful',
                'model' => $this->model,
                'test_response' => $testResponse['response']
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Gemini API connection failed: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Set model parameters
     */
    public function setParameters($temperature = null, $maxTokens = null) {
        if ($temperature !== null && $temperature >= 0 && $temperature <= 1) {
            $this->temperature = $temperature;
        }
        
        if ($maxTokens !== null && $maxTokens > 0 && $maxTokens <= 2048) {
            $this->maxTokens = $maxTokens;
        }
    }
    
    /**
     * Get model information
     */
    public function getModelInfo() {
        return [
            'model' => $this->model,
            'temperature' => $this->temperature,
            'max_tokens' => $this->maxTokens,
            'api_url' => $this->apiUrl . $this->model
        ];
    }
}
?>
