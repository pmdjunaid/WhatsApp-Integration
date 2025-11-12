<?php
require_once 'config.php';
require_once 'db_product_manager.php';

$session_data = [];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $mode = $_GET['hub_mode'] ?? '';
    $token = $_GET['hub_verify_token'] ?? '';
    $challenge = $_GET['hub_challenge'] ?? '';
    if ($mode === 'subscribe' && $token === VERIFY_TOKEN) {
        http_response_code(200);
        echo $challenge;
        exit;
    } else {
        http_response_code(403);
        log_error("Webhook verification failed. Token mismatch or invalid mode.");
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    log_error("Incoming Webhook Data: " . $input);
    if (isset($data['entry'][0]['changes'][0]['value']['messages'])) {
        $messages = $data['entry'][0]['changes'][0]['value']['messages'];
        foreach ($messages as $message) {
            $whatsapp_id = $message['from'];
            $message_text = trim($message['text']['body'] ?? '');
            if (empty($message_text)) continue;
            $response_message = process_message($whatsapp_id, $message_text);
            send_whatsapp_message($whatsapp_id, $response_message);
        }
    }
    http_response_code(200);
    exit;
}

function process_message($whatsapp_id, $message_text) {
    global $session_data;
    if (strtoupper($message_text) === 'START') {
        unset($session_data[$whatsapp_id]);
        return MSG_WELCOME;
    }
    if (isset($session_data[$whatsapp_id]['awaiting_quantity'])) {
        $product = $session_data[$whatsapp_id]['awaiting_quantity'];
        $quantity = intval($message_text);
        if ($quantity > 0 && $quantity <= $product['stock_quantity']) {
            create_order_record($product['id'], $quantity, $whatsapp_id);
            unset($session_data[$whatsapp_id]);
            return sprintf(MSG_ORDER_CONFIRMED, $quantity, $product['product_name']);
        } else {
            return MSG_INVALID_ORDER;
        }
    }
    if (stripos($message_text, 'I want') === 0) {
        $search_term = trim(substr($message_text, strlen('I want')));
    } else {
        $search_term = $message_text;
    }
    $product = search_product($search_term);
    if ($product) {
        if ($product['is_available'] && $product['stock_quantity'] > 0) {
            $details = [
                "Product: " . $product['product_name'],
                "Price: $" . number_format($product['price_usd'], 2),
                "Stock: " . $product['stock_quantity'] . " units"
            ];
            $session_data[$whatsapp_id]['awaiting_quantity'] = $product;
            $response = implode("\n", $details) . "\n\n" . sprintf(MSG_ORDER_PROMPT, $product['product_name']);
            return $response;
        } else {
            return sprintf(MSG_OUT_OF_STOCK, $product['product_name']);
        }
    } else {
        return sprintf(MSG_NO_PRODUCT, $search_term);
    }
}

function send_whatsapp_message($to_number, $text_message) {
    $payload = [
        'messaging_product' => 'whatsapp',
        'to' => $to_number,
        'type' => 'text',
        'text' => ['body' => $text_message]
    ];
    $json_payload = json_encode($payload);
    $ch = curl_init(META_API_URL);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . META_ACCESS_TOKEN
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $json_payload);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($http_code != 200) {
        log_error("Meta API Error! HTTP Code: $http_code | Response: $response | Payload: $json_payload");
    } else {
        log_error("Message sent successfully to $to_number. Response: $response");
    }
    curl_close($ch);
}
?>