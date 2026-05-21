<?php
header('Content-Type: application/json');
require_once 'config.php';
requireLogin();

$data = json_decode(file_get_contents('php://input'), true);
$order_id = $data['order_id'] ?? 0;
$user_id = $_SESSION['user_id'];

if (!$order_id) {
    echo json_encode(['success' => false, 'message' => 'Order ID required']);
    exit;
}

// Verify order belongs to this user
$check = $pdo->prepare("SELECT id FROM orders WHERE id = ? AND user_id = ?");
$check->execute([$order_id, $user_id]);
if (!$check->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Invalid order']);
    exit;
}

// Get order items
$stmt = $pdo->prepare("SELECT food_item_id, quantity FROM order_items WHERE order_id = ?");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();

if (empty($items)) {
    echo json_encode(['success' => false, 'message' => 'No items in this order']);
    exit;
}

// Add each item to cart (if already exists, increase quantity)
try {
    foreach ($items as $item) {
        $food_id = $item['food_item_id'];
        $qty = $item['quantity'];
        // Check if already in cart
        $checkCart = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND food_item_id = ?");
        $checkCart->execute([$user_id, $food_id]);
        $existing = $checkCart->fetch();
        if ($existing) {
            $newQty = $existing['quantity'] + $qty;
            $update = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            $update->execute([$newQty, $existing['id']]);
        } else {
            $insert = $pdo->prepare("INSERT INTO cart (user_id, food_item_id, quantity) VALUES (?, ?, ?)");
            $insert->execute([$user_id, $food_id, $qty]);
        }
    }
    echo json_encode(['success' => true, 'message' => 'All items added to your cart']);
} catch(Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
