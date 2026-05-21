<?php

session_start();

require_once '../api/config.php';

/* RESTORE ITEM */

if(isset($_GET['restore'])){

    $id = $_GET['restore'];

$stmt = $pdo->prepare("
    UPDATE food_items
    SET
    deleted = 0,

    image_url =
    CASE
        WHEN image_url IS NULL
        OR image_url = ''
        THEN 'default.jpg'

        ELSE image_url
    END

    WHERE id = ?
");
    $stmt->execute([$id]);

    header("Location: recycle-bin.php");
    exit;
}

/* PERMANENT DELETE */

if(isset($_GET['permanent_delete'])){

    $id = $_GET['permanent_delete'];

    $stmt = $pdo->prepare("
        DELETE FROM food_items
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    header("Location: recycle-bin.php");
    exit;
}

/* FETCH DELETED ITEMS */

$stmt = $pdo->query("
    SELECT *
    FROM food_items
    WHERE deleted = 1
    ORDER BY id DESC
");

$items = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Recycle Bin - FoodieRestro</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#050505;
    color:white;
    font-family:Arial;
}

.container-box{
    width:90%;
    margin:auto;
    padding:40px 0;
}

.recycle-card{
    background:#111;
    border:1px solid #222;
    border-radius:24px;
    padding:20px;
    margin-bottom:20px;
}

img{
    width:100%;
    height:220px;
    object-fit:cover;
    border-radius:18px;
}

.restore-btn{
    background:#d4af37;
    color:black;
    border:none;
    padding:10px 18px;
    border-radius:12px;
    text-decoration:none;
    font-weight:bold;
}

.delete-btn{
    background:#ff4d4d;
    color:white;
    border:none;
    padding:10px 18px;
    border-radius:12px;
    text-decoration:none;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="container-box">

<div class="d-flex justify-content-between align-items-center mb-5">

<h1>🗑️ Recycle Bin</h1>

<a
href="manage-menu.php"
class="restore-btn">

← Back Menu

</a>

</div>

<div class="row">

<?php foreach($items as $item): ?>

<div class="col-lg-4">

<div class="recycle-card">

<img
src="../uploads/<?= $item['image_url'] ?>">

<h3 class="mt-3">

<?= htmlspecialchars($item['name']) ?>

</h3>

<p class="text-secondary">

<?= htmlspecialchars($item['description']) ?>

</p>

<div class="d-flex gap-3 mt-4">

<a
href="?restore=<?= $item['id'] ?>"
class="restore-btn">

Restore

</a>

<a
href="?permanent_delete=<?= $item['id'] ?>"
class="delete-btn"
onclick="return confirm('Delete permanently?')">

Delete Forever

</a>

</div>

</div>

</div>

<?php endforeach; ?>

</div>

</div>

</body>
</html>
