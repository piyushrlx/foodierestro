<?php
session_start();
require_once 'api/config.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
if (!$order_id) {
    header('Location: menu.html');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: menu.html');
    exit;
}

$items_stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$items_stmt->execute([$order_id]);
$items = $items_stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Success - FoodieRestro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-success text-white text-center py-4">
                    <i class="fas fa-check-circle fa-4x mb-2"></i>
                    <h2>Order Confirmed!</h2>
                    <p>Thank you for ordering from FoodieRestro</p>
                </div>
                <div class="card-body p-4">
                    <h5>Order #<?= htmlspecialchars($order['order_number']) ?></h5>
                    <p><strong>Placed on:</strong> <?= date('F j, Y, g:i a', strtotime($order['order_date'])) ?></p>
                    <p><strong>Status:</strong> <?= ucfirst($order['order_status']) ?></p>
                    <h5>Customer Details</h5>
                    <p><?= htmlspecialchars($order['customer_name']) ?><br><?= $order['customer_phone'] ?><br><?= nl2br(htmlspecialchars($order['delivery_address'])) ?></p>
                    <h5>Items</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light"><tr><th>Item</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                <tr><td><?= htmlspecialchars($item['item_name']) ?></td><td><?= $item['quantity'] ?></td><td>₹<?= number_format($item['price'],2) ?></td><td>₹<?= number_format($item['quantity'] * $item['price'],2) ?></td></tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-end">
                        <h5>Subtotal: ₹<?= number_format($order['total_amount'] - 40,2) ?></h5>
                        <h5>Delivery: ₹40</h5>
                        <h3>Total: ₹<?= number_format($order['total_amount'],2) ?></h3>
                        <p class="text-muted"><i class="fas fa-money-bill-wave"></i> Cash on Delivery</p>
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <a href="menu.html" class="btn btn-danger">Order Again</a>
                        <a href="my-orders.php" class="btn btn-outline-secondary">My Orders</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
