<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '/var/www/html/restaurant-system/api/config.php';

$id = $_GET['id'];
$orderStmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$orderStmt->execute([$id]);
$order = $orderStmt->fetch();

$itemsStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$itemsStmt->execute([$id]);
$items = $itemsStmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Order #<?= htmlspecialchars($order['order_number']) ?></h2>
    <div class="card mb-3">
        <div class="card-body">
            <h5>Customer Information</h5>
            <p><strong>Name:</strong> <?= htmlspecialchars($order['customer_name']) ?><br>
            <strong>Phone:</strong> <?= $order['customer_phone'] ?><br>
            <strong>Address:</strong> <?= htmlspecialchars($order['delivery_address']) ?><br>
            <strong>Order Date:</strong> <?= $order['order_date'] ?><br>
            <strong>Status:</strong> <?= $order['order_status'] ?></p>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h5>Items</h5>
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr><th>Item</th><th>Quantity</th><th>Price</th><th>Subtotal</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['item_name']) ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td>₹<?= number_format($item['price'], 2) ?></td>
                        <td>₹<?= number_format($item['quantity'] * $item['price'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <h4 class="text-end">Total: ₹<?= number_format($order['total_amount'], 2) ?></h4>
        </div>
    </div>
    <a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
</div>
</body>
</html>
