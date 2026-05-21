<?php
header('Content-Type: application/json');
require_once 'config.php';
requireLogin();

$user_id = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("SELECT c.*, f.name, f.price, f.image_url FROM cart c JOIN food_items f ON c.food_item_id = f.id WHERE c.user_id = ?");
    $stmt->execute([$user_id]);
    $items = $stmt->fetchAll();
    $total = 0;
    foreach($items as $item) $total += $item['price'] * $item['quantity'];
    echo json_encode(['success' => true, 'items' => $items, 'total' => $total]);
} catch(Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
