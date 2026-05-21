<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once '/var/www/html/restaurant-system/api/config.php';
if(isset($_POST['reservation_id'])){

    $reservationId = $_POST['reservation_id'];

    $reservationStatus = $_POST['reservation_status'];

    $stmt = $pdo->prepare("
        UPDATE reservations
        SET status = ?
        WHERE id = ?
    ");

    $stmt->execute([
        $reservationStatus,
        $reservationId
    ]);

    header("Location: dashboard.php");

    exit;
}
/* UPDATE ORDER STATUS */

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {

    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare(
        "UPDATE orders
        SET order_status = ?
        WHERE id = ?"
    );

    $stmt->execute([$status, $order_id]);

    header('Location: dashboard.php');
    exit;
}

/* FETCH DATA */

$orders = $pdo->query(
"SELECT * FROM orders ORDER BY id DESC LIMIT 12"
)->fetchAll();

$reservations = $pdo->query(
"SELECT * FROM reservations ORDER BY id DESC LIMIT 6"
)->fetchAll();

$total_orders = $pdo->query(
"SELECT COUNT(*) FROM orders"
)->fetchColumn();

$total_revenue = $pdo->query(
"SELECT SUM(total_amount) FROM orders WHERE order_status='delivered'"
)->fetchColumn();

$pending_orders = $pdo->query(
"SELECT COUNT(*) FROM orders WHERE order_status='pending'"
)->fetchColumn();

$delivered_orders = $pdo->query(
"SELECT COUNT(*) FROM orders WHERE order_status='delivered'"
)->fetchColumn();

$total_reservations = $pdo->query(
"SELECT COUNT(*) FROM reservations"
)->fetchColumn();

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

FoodieRestro Luxury Dashboard

</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
rel="stylesheet">

<link
rel="stylesheet"
href="dashboard.css">

</head>

<body>

<!-- NAVBAR -->

<nav class="dashboard-navbar">

<div class="logo">

FoodieRestro

</div>

<div class="nav-right">

<div class="text-secondary">

Welcome,
<?= htmlspecialchars($_SESSION['admin_name']) ?>

</div>

<a
href="manage-menu.php"

class="glass-btn">

Manage Menu

</a>

<a
href="logout.php"

class="logout-btn">

Logout

</a>

</div>

</nav>

<!-- MAIN -->

<div class="dashboard-container">

<div class="hero-title">

Luxury Restaurant Command Center

</div>
<div class="hero-sub">

Monitor orders,
reservations,
revenue,
kitchen flow,
and premium restaurant operations
in real time.

</div>

<!-- STATS -->

<div class="stats-grid">

<div class="stat-card">

<h5>Total Orders</h5>

<div class="stat-number">

<?= $total_orders ?>

</div>

</div>

<div class="stat-card">

<h5>Revenue</h5>

<div class="stat-number">

₹<?= number_format($total_revenue ?? 0,0) ?>

</div>

</div>

<div class="stat-card">

<h5>Pending Orders</h5>

<div class="stat-number">

<?= $pending_orders ?>

</div>

</div>

<div class="stat-card">

<h5>Delivered</h5>

<div class="stat-number">

<?= $delivered_orders ?>

</div>

</div>

<div class="stat-card">

<h5>Reservations</h5>

<div class="stat-number">

<?= $total_reservations ?>

</div>

</div>

</div>

<!-- FILTER BAR -->

<div class="filters-bar">

<div class="search-box">

<input
type="text"

id="searchOrders"

placeholder="Search customer or order...">

</div>

<div class="filter-buttons">

<button
class="filter-btn active"

onclick="filterOrders('all')">

All

</button>

<button
class="filter-btn"

onclick="filterOrders('pending')">

Pending

</button>

<button
class="filter-btn"

onclick="filterOrders('confirmed')">

Confirmed

</button>

<button
class="filter-btn"

onclick="filterOrders('delivered')">

Delivered

</button>

<button
class="filter-btn"

onclick="filterOrders('cancelled')">

Cancelled

</button>

</div>

</div>

<!-- GRID -->

<div class="dashboard-grid">

<!-- ORDERS -->

<div class="section-card">

<div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

<div>

<div class="section-title mb-2">

Live Orders

</div>

<div class="live-indicator">

<span class="live-dot"></span>

Kitchen System Active


</div>

</div>
</div>

<div class="orders-grid" id="ordersGrid">

<?php foreach($orders as $order): ?>

<div
class="order-card"

data-status="<?= $order['order_status'] ?>">

<div class="order-top">

<div>

<div class="order-id">

#<?= $order['order_number'] ?>

</div>

<div class="customer-name">

<?= htmlspecialchars($order['customer_name']) ?>

</div>

</div>

<div class="order-price">

₹<?= number_format($order['total_amount'],0) ?>

</div>

</div>

<span class="status-badge <?= $order['order_status'] ?>">

<?= str_replace('_',' ',$order['order_status']) ?>

</span>

<div class="text-secondary mt-3">

<?= date('d M Y • h:i A',strtotime($order['order_date'])) ?>

</div>

<div class="order-actions">

<form method="POST" class="d-flex gap-3 flex-wrap">

<input
type="hidden"

name="order_id"

value="<?= $order['id'] ?>">

<select
name="status"

class="status-select">

<option value="pending">

Pending

</option>

<option value="confirmed">

Confirmed

</option>

<option value="out_for_delivery">

Out For Delivery

</option>

<option value="delivered">

Delivered

</option>

<option value="cancelled">

Cancelled

</option>

</select>

<button
type="submit"

name="update_status"

class="update-btn">

Update

</button>

<a
href="order-detail.php?id=<?= $order['id'] ?>"

class="view-btn">

View Order

</a>

</form>

</div>

</div>

<?php endforeach; ?>

</div>

</div>

<div class="col-lg-4">

<!-- RESERVATIONS -->

<div class="section-card">

<div class="section-title">

Reservations

</div>
<?php if(count($reservations) > 0): ?>

<?php foreach($reservations as $reserve): ?>

<div class="reserve-item">

<div class="d-flex justify-content-between align-items-center mb-3">

<h5>

<?= htmlspecialchars($reserve['customer_name']) ?>

</h5>

<span class="status-badge <?= strtolower($reserve['status']) ?>">

<?= $reserve['status'] ?>

</span>

</div>

<div class="text-secondary mb-2">

<?= $reserve['guests'] ?> Guests

</div>

<div class="text-secondary mb-2">

<?= date('d M Y',strtotime($reserve['reservation_date'])) ?>

</div>

<div class="text-secondary">

<?= date('h:i A',strtotime($reserve['reservation_time'])) ?>

</div>
<form method="POST" class="mt-3 d-flex gap-2">

<input
type="hidden"
name="reservation_id"
value="<?= $reserve['id'] ?>">

<button
type="submit"
name="reservation_status"
value="Confirmed"
class="btn btn-success btn-sm">

Confirm

</button>

<button
type="submit"
name="reservation_status"
value="Cancelled"
class="btn btn-danger btn-sm">

Cancel

</button>

</form>
</div>

<?php endforeach; ?>

<?php else: ?>

<div class="empty-reserve">

<div class="empty-reserve-icon">

🍽️

</div>

<h4 class="mb-3">

No Reservations Yet

</h4>

<div class="text-secondary">

New luxury table bookings will appear here.

</div>

</div>
<?php endif; ?>

</div>
</div>
</div>

</div>

<script>

/* FILTERS */

function filterOrders(status){

const cards =
document.querySelectorAll('.order-card');

cards.forEach(card=>{

if(
status === 'all' ||
card.dataset.status === status
){

card.style.display = 'block';

}else{

card.style.display = 'none';
}

});

document
.querySelectorAll('.filter-btn')
.forEach(btn=>{

btn.classList.remove('active');

});

event.target.classList.add('active');
}

/* SEARCH */

document
.getElementById('searchOrders')
.addEventListener('keyup', function(){

const value =
this.value.toLowerCase();

document
.querySelectorAll('.order-card')
.forEach(card=>{

card.style.display =
card.innerText.toLowerCase()
.includes(value)

? 'block'

: 'none';

});

});

/* AUTO REFRESH */

setInterval(()=>{

location.reload();

}, 30000);

</script>

</body>

</html>
