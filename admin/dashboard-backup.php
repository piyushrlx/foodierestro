<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '/var/www/html/restaurant-system/api/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
    $stmt->execute([$status, $order_id]);
    header('Location: dashboard.php');
    exit;
}

$orders = $pdo->query("SELECT * FROM orders ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand">🍕 Admin Panel</span>
    <div class="d-flex">
        <span class="text-white me-3">Welcome, <?= htmlspecialchars($_SESSION['admin_name']) ?></span>
        <a href="logout.php" class="btn btn-sm btn-danger">Logout</a>
    </div>
</nav>
<div class="container mt-4">
    <h2>All Orders</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr><th>ID</th><th>Order #</th><th>Customer</th><th>Phone</th><th>Address</th><th>Total</th><th>Status</th><th>Date</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= $order['id'] ?></td>
                    <td><?= $order['order_number'] ?></td>
                    <td><?= htmlspecialchars($order['customer_name']) ?></td>
                    <td><?= $order['customer_phone'] ?></td>
                    <td><?= htmlspecialchars(substr($order['delivery_address'], 0, 30)) ?>...</td>
                    <td>₹<?= number_format($order['total_amount'], 2) ?></td>
                    <td>
                        <form method="POST" class="d-flex">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                            <select name="status" class="form-select form-select-sm me-2" style="width:140px">
                                <option value="pending" <?= $order['order_status']=='pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="confirmed" <?= $order['order_status']=='confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                <option value="preparing" <?= $order['order_status']=='preparing' ? 'selected' : '' ?>>Preparing</option>
                                <option value="out_for_delivery" <?= $order['order_status']=='out_for_delivery' ? 'selected' : '' ?>>Out for Delivery</option>
                                <option value="delivered" <?= $order['order_status']=='delivered' ? 'selected' : '' ?>>Delivered</option>
                                <option value="cancelled" <?= $order['order_status']=='cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                            <button type="submit" name="update_status" class="btn btn-sm btn-primary">Update</button>
                        </form>
                    </td>
                    <td><?= date('d M H:i', strtotime($order['order_date'])) ?></td>
                    <td><a href="order-detail.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-info">View</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <a href="manage-menu.php" class="btn btn-secondary">Manage Menu</a>
</div>
</body>
</html>
