<?php
header('Content-Type: application/json');
require_once 'config.php';
requireLogin();

$data = json_decode(file_get_contents('php://input'), true);
$user_id = $_SESSION['user_id'];
$food_item_id = $data['food_item_id'] ?? 0;
$quantity = $data['quantity'] ?? 1;

try {
    $check = $pdo->prepare("SELECT * FROM cart WHERE user_id = ? AND food_item_id = ?");
    $check->execute([$user_id, $food_item_id]);
    if($check->rowCount() > 0) {
        $update = $pdo->prepare("UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND food_item_id = ?");
        $update->execute([$quantity, $user_id, $food_item_id]);
    } else {
        $insert = $pdo->prepare("INSERT INTO cart (user_id, food_item_id, quantity) VALUES (?, ?, ?)");
        $insert->execute([$user_id, $food_item_id, $quantity]);
    }
    echo json_encode(['success' => true, 'message' => 'Added to cart']);
} catch(Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
