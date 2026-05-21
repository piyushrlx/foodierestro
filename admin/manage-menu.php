<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once '../api/config.php';

/* ADD ITEM */

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_item'])) {

    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    $image_url = '';

    if (
        isset($_FILES['image']) &&
        $_FILES['image']['error'] == 0
    ) {

        $allowed = ['webp', 'jpg', 'jpeg', 'png'];

        $ext = strtolower(
            pathinfo(
                $_FILES['image']['name'],
                PATHINFO_EXTENSION
            )
        );

        if (in_array($ext, $allowed)) {

            $filename =
            preg_replace(
                '/[^a-zA-Z0-9._-]/',
                '_',
                pathinfo(
                    $_FILES['image']['name'],
                    PATHINFO_FILENAME
                )
            ) . '.' . $ext;

            $target = '../uploads/' . $filename;

            if (
                move_uploaded_file(
                    $_FILES['image']['tmp_name'],
                    $target
                )
            ) {

                $image_url = $filename;
            }
        }
    }

    $stmt = $pdo->prepare(
        "INSERT INTO food_items
        (
            name,
            description,
            price,
            category,
            image_url
        )

        VALUES
        (
            ?, ?, ?, ?, ?
        )"
    );

    $stmt->execute([
        $name,
        $desc,
        $price,
        $category,
        $image_url
    ]);

    header('Location: manage-menu.php');
    exit;
}

/* DELETE ITEM */

if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    $stmt = $pdo->prepare(
        "SELECT image_url
        FROM food_items
        WHERE id = ?"
    );

    $stmt->execute([$id]);

    $item = $stmt->fetch();

    if (
        $item &&
        $item['image_url'] &&
        file_exists('../uploads/' . $item['image_url'])
    ) {

        unlink('../uploads/' . $item['image_url']);
    }

    $stmt = $pdo->prepare(
     "UPDATE food_items
      SET deleted = 1
       WHERE id = ?"
       );

    $stmt->execute([$id]);

    header('Location: manage-menu.php');
    exit;
}

$items = $pdo->query(
"SELECT * FROM food_items
WHERE deleted = 0
ORDER BY id DESC"
)->fetchAll();

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

FoodieRestro Admin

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
--muted:#a1a1a1;
}

body{

background:var(--dark);

color:var(--text);

font-family:'Inter',sans-serif;
}

.navbar{

background:rgba(0,0,0,0.92);

padding:20px 0;

border-bottom:
1px solid rgba(212,175,55,0.1);

position:sticky;

top:0;

z-index:999;

backdrop-filter:blur(12px);
}

.brand{

font-family:
'Playfair Display',serif;

font-size:2rem;

color:var(--gold);

text-decoration:none;
}

.section-space{

padding:80px 0;
}

.page-title{

font-family:
'Playfair Display',serif;

font-size:3rem;

line-height:1.2;

margin-top:20px;

font-weight:700;

color:var(--gold);
}

.subtitle{

color:var(--muted);

font-size:1.1rem;

max-width:700px;
}

.glass-card{

background:
rgba(255,255,255,0.03);

border:
1px solid rgba(255,255,255,0.08);

backdrop-filter:
blur(12px);

border-radius:24px;
}

.form-control{

background:#121212;

border:
1px solid #2d2d2d;

color:white;

padding:14px;
}

.form-control:focus{

background:#121212;

color:white;

border-color:var(--gold);

box-shadow:none;
}

.btn-gold{

background:var(--gold);

color:black;

font-weight:600;

padding:14px;

border:none;

border-radius:14px;
}

.btn-gold:hover{

background:#e6c65c;
}

.menu-card{

background:var(--card);

border:
1px solid rgba(255,255,255,0.05);

border-radius:22px;

overflow:hidden;

transition:
transform 0.45s ease,
box-shadow 0.45s ease,
border-color 0.45s ease;

height:100%;

position:relative;
}
.menu-card:hover{

transform:
translateY(-6px);

border-color:
rgba(212,175,55,0.25);

box-shadow:
0 10px 20px rgba(212,175,55,0.12);
}
.menu-img{

height:220px;

width:100%;

object-fit:cover;

transition:
transform 0.5s ease,
filter 0.5s ease;
}
.menu-card:hover .menu-img{

filter:brightness(1.05);
}
.menu-card:hover .status-badge{

box-shadow:
0 0 10px rgba(212,175,55,0.2);
}
.status-badge{

transition:
0.35s ease;
}

.delete-btn:hover{

transform:translateY(-2px);

box-shadow:
0 10px 20px rgba(255,59,48,0.25);
}

.btn-outline-warning:hover{

box-shadow:
0 0 20px rgba(212,175,55,0.3);
}
.price{

color:var(--gold);

font-size:1.4rem;

font-weight:700;
}

.category{

color:#bbbbbb;

font-size:0.9rem;

text-transform:uppercase;

letter-spacing:1px;
}

.status-badge{

display:inline-flex;

align-items:center;

gap:8px;

padding:8px 14px;

background:rgba(212,175,55,0.12);

border:
1px solid rgba(212,175,55,0.25);

border-radius:50px;

color:var(--gold);

font-size:0.8rem;

font-weight:600;

letter-spacing:1px;

text-transform:uppercase;
}

.status-dot{

width:10px;

height:10px;

background:var(--gold);

border-radius:50%;

box-shadow:
0 0 12px var(--gold);
}

.delete-btn{

background:#ff3b30;

border:none;

padding:10px 18px;

border-radius:10px;

color:white;

text-decoration:none;

font-weight:600;
}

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

<a
href="dashboard.php"

class="btn btn-outline-light">

Back Dashboard

</a>
<a
href="recycle-bin.php"

class="btn btn-danger ms-3">

Recycle Bin

</a>
</div>

</nav>

<section class="section-space">

<div class="container">

<div class="mb-5">

<h1 class="page-title">

Menu Management

</h1>

<p class="subtitle mt-3">

Manage premium dishes,
pricing,
categories,
and luxury presentation
for FoodieRestro.

</p>

</div>
<div class="row g-4 mb-5">

<div class="col-md-4">

<div class="glass-card p-4">

<p class="text-secondary mb-2">

Total Dishes

</p>

<h2 class="page-title m-0">

<?= count($items) ?>

</h2>

</div>

</div>

<div class="col-md-4">

<div class="glass-card p-4">

<p class="text-secondary mb-2">

Available Items

</p>

<h2 class="page-title m-0">

<?=
count(
array_filter(
$items,
fn($i)=>$i['is_available']==1
)
)
?>

</h2>

</div>

</div>

<div class="col-md-4">

<div class="glass-card p-4">

<p class="text-secondary mb-2">

Categories

</p>

<h2 class="page-title m-0">

<?= count(array_unique(array_column($items,'category'))) ?>

</h2>

</div>

</div>

</div>
<div class="glass-card p-4 mb-5">

<div class="row g-3 align-items-center">

<div class="col-lg-6">

<input
type="text"

class="form-control"

placeholder="Search dishes, ingredients, or categories...">

</div>

<div class="col-lg-3">

<select class="form-control">

<option>

All Categories

</option>

<option>

Pizza

</option>

<option>

Main Course

</option>

<option>

Dessert

</option>

</select>

</div>

<div class="col-lg-3 text-lg-end">

<button class="btn-gold px-4">

+ Add New Dish

</button>

</div>

</div>

</div>

<div class="row g-5">

<div class="col-lg-4">

<div class="glass-card p-4">

<h3 class="mb-4">

Add New Dish

</h3>

<form
method="POST"

enctype="multipart/form-data">

<div class="mb-3">

<input
type="text"

name="name"

class="form-control"

placeholder="Dish Name"

required>

</div>

<div class="mb-3">

<textarea
name="description"

class="form-control"

rows="4"

placeholder="Description"></textarea>

</div>

<div class="mb-3">

<input
type="number"

step="0.01"

name="price"

class="form-control"

placeholder="Price"

required>

</div>

<div class="mb-3">

<input
type="text"

name="category"

class="form-control"

placeholder="Category">

</div>

<div class="mb-4">

<input
type="file"

name="image"

class="form-control"

accept="image/webp,image/jpeg,image/png">

</div>

<button
type="submit"

name="add_item"

class="btn-gold w-100">

Add Premium Dish

</button>

</form>

</div>

</div>

<div class="col-lg-8">

<div class="row g-4">

<?php foreach ($items as $item): ?>

<div class="col-md-6">

<div class="menu-card">

<img
src="../uploads/<?= htmlspecialchars($item['image_url']) ?>"

class="menu-img"

onerror="this.src='../uploads/default.jpg'">

<div class="p-4">

<div class="d-flex justify-content-between align-items-start mb-3">

<div>

<h4>

<?= htmlspecialchars($item['name']) ?>

</h4>

<div class="category">

<?= htmlspecialchars($item['category']) ?>

</div>

</div>

<div class="price">

₹<?= number_format($item['price'], 0) ?>

</div>

</div>

<?php if($item['is_available'] == 1): ?>

<div class="status-badge mb-3">

<span class="status-dot"></span>

Available

</div>

<?php else: ?>

<div
class="status-badge mb-3"

style="
background:rgba(255,59,48,0.12);
border:1px solid rgba(255,59,48,0.25);
color:#ff3b30;
">

<span
class="status-dot"

style="
background:#ff3b30;
box-shadow:0 0 12px #ff3b30;
">

</span>

Out Of Stock

</div>

<?php endif; ?>

<p class="text-secondary mb-4">

<?= htmlspecialchars($item['description']) ?>

</p>

<div class="d-flex justify-content-between align-items-center">

<span class="text-secondary">

ID:
<?= $item['id'] ?>

</span>

<div class="d-flex gap-2">

<a
href="edit-menu.php?id=<?= $item['id'] ?>"

class="btn btn-outline-warning">

Edit

</a>
<a
href="?delete=<?= $item['id'] ?>"

class="delete-btn"

onclick="return confirm('Delete item?')">

Delete

</a>

</div>

</div>

</div>

</div>

</div>

<?php endforeach; ?>

</div>

</div>

</div>

</div>

</section>

</body>
</html>
