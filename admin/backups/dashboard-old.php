<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once '/var/www/html/restaurant-system/api/config.php';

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
"SELECT * FROM orders ORDER BY id DESC"
)->fetchAll();

$reservations = $pdo->query(
"SELECT * FROM reservations ORDER BY id DESC LIMIT 5"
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

FoodieRestro Dashboard

</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap"
rel="stylesheet">

<style>

:root{

--gold:#d4af37;
--dark:#0b0b0b;
--card:#151515;
--text:#f5f5f5;
--muted:#aaaaaa;
}

body{

background:var(--dark);

color:var(--text);

font-family:'Inter',sans-serif;
}

/* NAVBAR */

.navbar{

background:rgba(0,0,0,0.92);

padding:20px 0;

border-bottom:
1px solid rgba(212,175,55,0.12);

backdrop-filter:blur(12px);

position:sticky;

top:0;

z-index:999;
}

.brand{

font-family:
'Playfair Display',serif;

font-size:2rem;

color:var(--gold);

text-decoration:none;
}

/* MAIN */

.section-space{

padding:70px 0;
}

.page-title{

font-family:
'Playfair Display',serif;

font-size:3rem;

font-weight:700;

color:var(--gold);
}

.subtitle{

color:var(--muted);

font-size:1.05rem;

max-width:700px;
}

/* GLASS CARD */

.glass-card{

background:
rgba(255,255,255,0.03);

border:
1px solid rgba(255,255,255,0.07);

border-radius:24px;

backdrop-filter:blur(10px);

padding:24px;

transition:0.35s ease;
}

.glass-card:hover{

transform:translateY(-4px);

border-color:
rgba(212,175,55,0.2);

box-shadow:
0 10px 25px rgba(212,175,55,0.08);
}

/* STAT CARDS */

.stat-title{

color:var(--muted);

font-size:0.95rem;

margin-bottom:8px;
}

.stat-value{

font-size:2.4rem;

font-weight:700;

color:var(--gold);
}

/* TABLE */
/* PREMIUM TABLE */

.table-responsive{

border-radius:20px;

overflow:hidden;

background:#111111;
}

.premium-table{
width:100%;

border-collapse:collapse;

background:#111111 !important;

color:white !important;
}

.premium-table thead{
background:#181818 !important;
}

.premium-table thead th{
color:var(--gold) !important;

padding:18px;

font-weight:600;

border-bottom:
1px solid #2a2a2a;
}

.premium-table tbody tr{
background:#111111 !important;

transition:0.3s ease;
}

.premium-table tbody tr:hover{background:#1b1b1b !important;
}

.premium-table td{
padding:18px;

color:#f5f5f5 !important;

border-bottom:
1px solid #242424;
}
/* STATUS BADGE */

.status-badge{

display:inline-block;

padding:7px 14px;

border-radius:50px;

font-size:0.78rem;

font-weight:600;

letter-spacing:1px;

text-transform:uppercase;
}

.pending{

background:rgba(255,193,7,0.12);

color:#ffc107;
}

.confirmed{

background:rgba(13,202,240,0.12);

color:#0dcaf0;
}

.out_for_delivery{

background:rgba(111,66,193,0.12);

color:#8f6bff;
}

.delivered{

background:rgba(25,135,84,0.12);

color:#198754;
}

.cancelled{

background:rgba(220,53,69,0.12);

color:#dc3545;
}

/* FORM */

.form-select{

background:#121212;

border:
1px solid #2c2c2c;

color:white;
}

.form-select:focus{

border-color:var(--gold);

box-shadow:none;
}

.btn-gold{

background:var(--gold);

border:none;

color:black;

font-weight:600;

border-radius:12px;

padding:10px 18px;
}

.btn-gold:hover{

background:#e6c65c;
}

/* RESERVATION */

.reserve-item{

padding:16px 0;

border-bottom:
1px solid rgba(255,255,255,0.06);
}

.reserve-item:last-child{

border:none;
}

/* SCROLLBAR */

::-webkit-scrollbar{

width:10px;
}

::-webkit-scrollbar-track{

background:#0b0b0b;
}

::-webkit-scrollbar-thumb{

background:var(--gold);

border-radius:20px;
}

</style>

</head>

<body>

<nav class="navbar">

<div class="container d-flex justify-content-between align-items-center">

<a
href="#"

class="brand">

FoodieRestro

</a>

<div class="d-flex align-items-center gap-3">

<span class="text-secondary">

Welcome,
<?= htmlspecialchars($_SESSION['admin_name']) ?>

</span>

<a
href="manage-menu.php"

class="btn btn-outline-warning">

Manage Menu

</a>

<a
href="logout.php"

class="btn btn-danger">

Logout

</a>

</div>

</div>

</nav>

<section class="section-space">

<div class="container">

<div class="mb-5">

<h1 class="page-title">

Luxury Admin Dashboard

</h1>

<p class="subtitle mt-3">

Monitor premium orders,
reservations,
revenue,
and luxury restaurant operations
in real time.

</p>

</div>

<!-- STATS -->

<div class="row g-4 mb-5">

<div class="col-lg-3">

<div class="glass-card">

<div class="stat-title">

Total Orders

</div>

<div class="stat-value">

<?= $total_orders ?>

</div>

</div>

</div>

<div class="col-lg-3">

<div class="glass-card">

<div class="stat-title">

Revenue

</div>

<div class="stat-value">

₹<?= number_format($total_revenue ?? 0,0) ?>

</div>

</div>

</div>

<div class="col-lg-3">

<div class="glass-card">

<div class="stat-title">

Pending Orders

</div>

<div class="stat-value">

<?= $pending_orders ?>

</div>

</div>

</div>

<div class="col-lg-3">

<div class="glass-card">

<div class="stat-title">

Reservations

</div>

<div class="stat-value">

<?= $total_reservations ?>

</div>

</div>

</div>

</div>

<div class="row g-4">

<!-- ORDERS -->

<div class="col-lg-8">

<div class="glass-card">

<div class="d-flex justify-content-between align-items-center mb-4">

<h3>

Recent Orders

</h3>

<a
href="manage-menu.php"

class="btn btn-outline-warning">

Manage Menu

</a>

</div>

<div class="table-responsive">

<table class="align-middle premium-table">
<thead>

<tr>

<th>Order</th>

<th>Customer</th>

<th>Total</th>

<th>Status</th>

<th>Update</th>

</tr>

</thead>

<tbody>

<?php foreach($orders as $order): ?>

<tr>

<td>

#<?= $order['order_number'] ?>

</td>

<td>

<?= htmlspecialchars($order['customer_name']) ?>

</td>

<td>

₹<?= number_format($order['total_amount'],0) ?>

</td>

<td>

<span class="status-badge <?= $order['order_status'] ?>">

<?= str_replace('_',' ',$order['order_status']) ?>

</span>

</td>

<td>

<form method="POST" class="d-flex gap-2">

<input
type="hidden"

name="order_id"

value="<?= $order['id'] ?>">

<select
name="status"

class="form-select form-select-sm">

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

class="btn-gold">

Update

</button>

</form>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

</div>

<!-- RESERVATIONS -->

<div class="col-lg-4">

<div class="glass-card">

<h3 class="mb-4">

Latest Reservations

</h3>

<?php if(count($reservations) > 0): ?>

<?php foreach($reservations as $reserve): ?>

<div class="reserve-item">

<div class="d-flex justify-content-between">

<h6 class="mb-1">

<?= htmlspecialchars($reserve['customer_name']) ?>

</h6>

<span class="status-badge <?= strtolower($reserve['status']) ?>">

<?= $reserve['status'] ?>

</span>

</div>

<div class="text-secondary small">

<?= $reserve['guests'] ?> Guests

</div>

<div class="text-secondary small">

<?= date('d M Y',strtotime($reserve['reservation_date'])) ?>

—
<?= date('h:i A',strtotime($reserve['reservation_time'])) ?>

</div>

</div>

<?php endforeach; ?>

<?php else: ?>

<div class="text-center py-5">

<h5 class="text-secondary mb-3">

No Reservations Yet

</h5>

<p class="text-secondary">

New table bookings will appear here.

</p>

</div>

<?php endif; ?>
</div>

</div>

</div>

</div>

</section>

</body>

</html>
