<?php
session_start();
require_once 'api/config.php';
if (empty($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$order_id) {
    header('Location: my-orders.php');
    exit;
}
// Verify order belongs to user
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();
if (!$order) {
    header('Location: my-orders.php');
    exit;
}
// Get items
$items_stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$items_stmt->execute([$order_id]);
$items = $items_stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - FoodieRestro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.html"><i class="fas fa-utensils"></i> FoodieRestro</a>
            <a href="my-orders.php" class="btn btn-outline-light btn-sm">← Back to Orders</a>
        </div>
    </nav>
    <div class="container my-4">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h4>Order #<?= htmlspecialchars($order['order_number']) ?></h4>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Customer Details</h5>
                        <p><strong>Name:</strong> <?= htmlspecialchars($order['customer_name']) ?><br>
                        <strong>Phone:</strong> <?= $order['customer_phone'] ?><br>
                        <strong>Address:</strong> <?= nl2br(htmlspecialchars($order['delivery_address'])) ?></p>
                    </div>
                    <div class="col-md-6">
                        <h5>Order Info</h5>
                        <p><strong>Date:</strong> <?= date('F j, Y, g:i a', strtotime($order['order_date'])) ?><br>
                        <strong>Status:</strong> <?= ucfirst($order['order_status']) ?><br>
                        <strong>Payment:</strong> Cash on Delivery</p>
                    </div>
                </div>
                <h5>Items</h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr><th>Item</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($items as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['item_name']) ?></td>
                                <td><?= $item['quantity'] ?></td>
                                <td>₹<?= number_format($item['price'], 2) ?></td>
                                <td>₹<?= number_format($item['quantity'] * $item['price'], 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-end">
                    <h5>Subtotal: ₹<?= number_format($order['total_amount'] - 40, 2) ?></h5>
                    <h5>Delivery: ₹40</h5>
                    <h3>Total: ₹<?= number_format($order['total_amount'], 2) ?></h3>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <button id="reorderBtn" class="btn btn-warning"><i class="fas fa-sync-alt"></i> Reorder All</button>
                    <a href="menu.html" class="btn btn-danger"><i class="fas fa-utensils"></i> Browse Menu</a>
                </div>
                <div id="reorderMessage" class="mt-2"></div>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('reorderBtn').addEventListener('click', async function() {
            const btn = this;
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
            try {
                const response = await fetch('api/reorder.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ order_id: <?= $order_id ?> })
                });
                const result = await response.json();
                if (result.success) {
                    document.getElementById('reorderMessage').innerHTML = '<div class="alert alert-success">✅ ' + result.message + '! <a href="cart.html">View Cart →</a></div>';
                } else {
                    document.getElementById('reorderMessage').innerHTML = '<div class="alert alert-danger">❌ ' + result.message + '</div>';
                }
            } catch(e) {
                document.getElementById('reorderMessage').innerHTML = '<div class="alert alert-danger">❌ Network error. Please try again.</div>';
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        });
    </script>
</body>
</html>
