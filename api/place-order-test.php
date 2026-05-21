<?php
header('Content-Type: application/json');
require_once 'config.php';
requireLogin();

$data = json_decode(file_get_contents('php://input'), true);
$user_id = $_SESSION['user_id'];

$customer_name = trim($data['customer_name'] ?? '');
$customer_phone = trim($data['customer_phone'] ?? '');
$delivery_address = trim($data['delivery_address'] ?? '');

if (empty($customer_name) || empty($customer_phone) || empty($delivery_address)) {
    echo json_encode(['success' => false, 'message' => 'All fields required']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT c.*, f.name, f.price FROM cart c JOIN food_items f ON c.food_item_id = f.id WHERE c.user_id = ?");
    $stmt->execute([$user_id]);
    $cart_items = $stmt->fetchAll();
    if (empty($cart_items)) {
        echo json_encode(['success' => false, 'message' => 'Cart empty']);
        exit;
    }
    $total = 0;
    foreach ($cart_items as $item) $total += $item['price'] * $item['quantity'];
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
    echo json_encode(['success' => true, 'order_id' => $order_id, 'order_number' => $order_number]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
