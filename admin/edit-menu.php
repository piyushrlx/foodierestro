<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once '/var/www/html/restaurant-system/api/config.php';

if (!isset($_GET['id'])) {
    header('Location: /restaurant-system/admin/manage-menu.php');
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM food_items WHERE id = ?");
$stmt->execute([$id]);

$item = $stmt->fetch();

if (!$item) {
    die("Dish not found");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    $update = $pdo->prepare("
        UPDATE food_items
        SET
        name = ?,
        description = ?,
        price = ?,
        category = ?
        WHERE id = ?
    ");

    $update->execute([
        $name,
        $description,
        $price,
        $category,
        $id
    ]);

    header("Location: /restaurant-system/admin/manage-menu.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Dish</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

    body{
        background:#050505;
        color:white;
        font-family:Arial;
    }

    .edit-card{
        max-width:700px;
        margin:60px auto;
        background:#111;
        padding:40px;
        border-radius:24px;
        border:1px solid rgba(255,255,255,0.08);
    }

    .gold{
        color:#d4af37;
    }

    .form-control{
        background:#0b0b0b;
        border:1px solid rgba(255,255,255,0.1);
        color:white;
        padding:14px;
        margin-bottom:20px;
    }

    .form-control:focus{
        background:#0b0b0b;
        color:white;
        border-color:#d4af37;
        box-shadow:none;
    }

    .btn-gold{
        background:#d4af37;
        border:none;
        padding:14px 28px;
        border-radius:12px;
        font-weight:bold;
    }

    </style>
</head>

<body>

<div class="edit-card">

<h1 class="gold mb-4">
Edit Premium Dish
</h1>

<form method="POST">

<input
type="text"
name="name"
class="form-control"
value="<?= htmlspecialchars($item['name']) ?>"
required>

<textarea
name="description"
class="form-control"
rows="5"
required><?= htmlspecialchars($item['description']) ?></textarea>

<input
type="number"
step="0.01"
name="price"
class="form-control"
value="<?= $item['price'] ?>"
required>

<input
type="text"
name="category"
class="form-control"
value="<?= htmlspecialchars($item['category']) ?>"
required>

<button type="submit" class="btn-gold">
Update Dish
</button>

<a href="manage-food_items.php" class="btn btn-outline-light ms-3">
Cancel
</a>

</form>

</div>

</body>
</html>
