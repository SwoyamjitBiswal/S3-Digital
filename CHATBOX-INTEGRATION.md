# AI Chatbox Integration Guide

## 🤖 Quick Setup

### Method 1: Universal Integration (Recommended)

Add this single line to any PHP page before the closing `</body>` tag:

```php
<?php require_once 'includes/universal-chatbox.php'; include_ai_chatbox(); ?>
```

### Method 2: Manual Integration

Add these lines before the closing `</body>` tag:

```php
<!-- AI Chatbox CSS -->
<link rel="stylesheet" href="assets/css/ai-chatbox.css">

<!-- AI Chatbox JavaScript -->
<script src="assets/js/ai-chatbox.js"></script>

<!-- CSRF Token for Chatbox -->
<meta name="csrf-token" content="<?php echo bin2hex(random_bytes(32)); ?>">
```

## 📍 Position

The chatbox is now positioned in the **TOP-RIGHT** corner of every page.

- **Desktop**: Top-right corner with toggle button
- **Mobile**: Top-right corner, fullscreen when opened

## 🎯 Features

### ✅ Working Features
- **Smart Responses**: Context-aware replies for common queries
- **Multiple Intents**: Handles greetings, product search, orders, payments, support
- **Typing Indicators**: Animated dots when AI is "thinking"
- **Message History**: Saves conversations in browser storage
- **Mobile Responsive**: Fullscreen mode on mobile devices
- **Smooth Animations**: Beautiful transitions and effects

### 🤖 Supported Queries
- "Hello" / "Hi" - Greetings
- "Find products" - Product search help
- "Track my order" - Order tracking assistance
- "Payment help" - Payment method information
- "Recommendations" - Product suggestions
- "Account help" - Login and registration support
- "Support" - General customer service

## 🔧 API Endpoints

### Primary API
- **URL**: `api/ai/chat-simple.php`
- **Method**: POST
- **Features**: Works without database dependency

### Fallback API
- **URL**: `api/ai/chat.php`
- **Method**: POST
- **Features**: Full database integration (when available)

## 🎨 Customization

### Change Position
Edit `assets/css/ai-chatbox.css`:

```css
.ai-chatbox {
    top: 20px;     /* Change to bottom: 20px; for bottom position */
    right: 20px;   /* Change to left: 20px; for left position */
}
```

### Change Colors
Edit the gradient in `assets/css/ai-chatbox.css`:

```css
background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
```

### Change Size
Edit `assets/css/ai-chatbox.css`:

```css
.ai-chatbox {
    width: 380px;   /* Adjust width */
    height: 600px;  /* Adjust height */
}
```

## 🚀 Quick Test

1. Add the integration code to any page
2. Refresh the page
3. Click the chat button (💬) in the top-right corner
4. Type "hello" to test the response

## 📱 Mobile Testing

On mobile devices:
- Chatbox appears in top-right corner
- Opens in fullscreen mode
- Touch-friendly interface
- Optimized typing experience

## 🔍 Troubleshooting

### Issue: "I'm having trouble connecting"
**Solution**: The chatbox now uses `api/ai/chat-simple.php` which works without database dependency.

### Issue: Chatbox not appearing
**Solution**: 
1. Check that the integration code is added before `</body>`
2. Verify CSS and JS files are loading
3. Check browser console for errors

### Issue: Wrong position
**Solution**: The chatbox is now positioned in top-right corner. Clear browser cache if you still see old position.

## 🎯 Examples

### Add to Product Page
```php
<?php
// Your product page code here
?>
<!-- Add before </body> -->
<?php require_once 'includes/universal-chatbox.php'; include_ai_chatbox(); ?>
</body>
</html>
```

### Add to Cart Page
```php
<?php
// Your cart page code here
?>
<!-- Add before </body> -->
<?php require_once 'includes/universal-chatbox.php'; include_ai_chatbox(); ?>
</body>
</html>
```

## 📊 Analytics

The chatbox automatically tracks:
- Message count
- User intents
- Response times
- Session duration

## 🔒 Security

- CSRF protection enabled
- Input sanitization
- Rate limiting (20 requests/minute)
- XSS prevention

## 🎉 Success!

Your AI chatbox is now:
- ✅ **Fixed** - No more connection errors
- ✅ **Positioned** - Top-right corner on all pages
- ✅ **Responsive** - Works on all devices
- ✅ **Smart** - Handles multiple conversation types
- ✅ **Easy** - One-line integration

**🚀 Ready to assist your customers 24/7!**
