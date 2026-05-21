<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
require_once 'config.php';
requireLogin();

$data = json_decode(file_get_contents('php://input'), true);
$user_id = $_SESSION['user_id'];

// Log incoming data
error_log("place-order called with: " . print_r($data, true));

// CSRF validation
if (!isset($data['csrf_token']) || !validateCSRFToken($data['csrf_token'])) {
    error_log("CSRF validation failed");
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid security token']);
    exit;
}

$customer_name = trim($data['customer_name'] ?? '');
$customer_phone = trim($data['customer_phone'] ?? '');
$delivery_address = trim($data['delivery_address'] ?? '');

if (empty($customer_name) || empty($customer_phone) || empty($delivery_address)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT c.*, f.name, f.price FROM cart c JOIN food_items f ON c.food_item_id = f.id WHERE c.user_id = ?");
    $stmt->execute([$user_id]);
    $cart_items = $stmt->fetchAll();

    if (empty($cart_items)) {
        echo json_encode(['success' => false, 'message' => 'Cart is empty']);
        exit;
    }

    $total = 0;
    foreach ($cart_items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    $total += 40;
    $order_number = 'ORD-' . date('Ymd') . '-' . rand(1000, 9999);

    $stmt = $pdo->prepare("INSERT INTO orders (order_number, user_id, customer_name, customer_phone, delivery_address, total_amount) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$order_number, $user_id, $customer_name, $customer_phone, $delivery_address, $total]);
    $order_id = $pdo->lastInsertId();

    $item_stmt = $pdo->prepare("INSERT INTO order_items (order_id, food_item_id, item_name, quantity, price) VALUES (?, ?, ?, ?, ?)");
    foreach ($cart_items as $item) {
        $item_stmt->execute([$order_id, $item['food_item_id'], $item['name'], $item['quantity'], $item['price']]);
    }
    $pdo->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$user_id]);
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    echo json_encode(['success' => true, 'message' => 'Order placed', 'order_id' => $order_id, 'order_number' => $order_number]);

} catch (Exception $e) {
    error_log("place-order error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
