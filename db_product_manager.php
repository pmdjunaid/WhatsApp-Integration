<?php
require_once 'config.php';

function get_db_connection() {
    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
    if ($conn->connect_error) {
        log_error("Database connection failed: " . $conn->connect_error);
        return null;
    }
    return $conn;
}

function search_product($searchTerm) {
    $conn = get_db_connection();
    if (!$conn) {
        return null;
    }
    $sanitizedTerm = "%" . $conn->real_escape_string($searchTerm) . "%";
    $sql = "SELECT id, product_name, price_usd, stock_quantity, is_available FROM products WHERE product_name LIKE ? OR product_key = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $sanitizedTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $stmt->close();
        $conn->close();
        return $product;
    } else {
        $stmt->close();
        $conn->close();
        return null;
    }
}

function create_order_record($productId, $quantity, $whatsappId) {
    $conn = get_db_connection();
    if (!$conn) return false;
    log_error("Order successfully simulated: Product ID: $productId, Qty: $quantity, Customer: $whatsappId");
    $conn->close();
    return true;
}
?>