<?php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'your_db_user');
define('DB_PASSWORD', 'your_db_password');
define('DB_NAME', 'your_whatsapp_bot_db');

define('WHATSAPP_PHONE_ID', 'YOUR_WHATSAPP_PHONE_NUMBER_ID');
define('META_ACCESS_TOKEN', 'YOUR_PERMANENT_ACCESS_TOKEN');
define('VERIFY_TOKEN', 'YOUR_VERIFY_TOKEN');

define('META_API_URL', 'https://graph.facebook.com/v19.0/' . WHATSAPP_PHONE_ID . '/messages');

define('MSG_WELCOME', "Hello! I can check product availability, stock, and pricing for you. What product are you interested in?");
define('MSG_NO_PRODUCT', "Sorry, I couldn't find a product matching '%s'. Please try a different name or key.");
define('MSG_ORDER_PROMPT', "Great choice! How many units of %s would you like to order? Just reply with the number (e.g., '5').");
define('MSG_ORDER_CONFIRMED', "Thank you! Your order for %d units of %s has been submitted.");
define('MSG_OUT_OF_STOCK', "I apologize, %s is currently out of stock.");
define('MSG_INVALID_ORDER', "I'm sorry, I couldn't process that order quantity. Please try again or type 'START' to begin a new search.");

define('LOG_FILE', 'whatsapp_bot_log.txt');

function log_error($message) {
    error_log(date('[Y-m-d H:i:s] ') . $message . "\n", 3, LOG_FILE);
}
?>