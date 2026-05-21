<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '../api/config.php';

// Handle file upload and add item
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_item'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    
    // Handle image upload
    $image_url = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['webp', 'jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($_FILES['image']['name'], PATHINFO_FILENAME)) . '.' . $ext;
            $target = '../uploads/' . $filename;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $image_url = $filename;
            }
        }
    }
    
    $stmt = $pdo->prepare("INSERT INTO food_items (name, description, price, category, image_url) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $desc, $price, $category, $image_url]);
    header('Location: manage-menu.php');
    exit;
}

// Delete item
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // Optional: delete image file as well
    $stmt = $pdo->prepare("SELECT image_url FROM food_items WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    if ($item && $item['image_url'] && file_exists('../uploads/' . $item['image_url'])) {
        unlink('../uploads/' . $item['image_url']);
    }
    $stmt = $pdo->prepare("DELETE FROM food_items WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: manage-menu.php');
    exit;
}

$items = $pdo->query("SELECT * FROM food_items ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Manage Menu Items</h2>
    <div class="row">
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header bg-success text-white">Add New Item</div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-2"><input type="text" name="name" class="form-control" placeholder="Item Name" required></div>
                        <div class="mb-2"><textarea name="description" class="form-control" placeholder="Description"></textarea></div>
                        <div class="mb-2"><input type="number" step="0.01" name="price" class="form-control" placeholder="Price" required></div>
                        <div class="mb-2"><input type="text" name="category" class="form-control" placeholder="Category"></div>
                        <div class="mb-2">
                            <label>Image (WebP, JPG, PNG)</label>
                            <input type="file" name="image" class="form-control" accept="image/webp,image/jpeg,image/png">
                        </div>
                        <button type="submit" name="add_item" class="btn btn-success w-100">Add Item</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-dark text-white">Existing Items</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr><th>ID</th><th>Name</th><th>Price</th><th>Category</th><th>Image</th><th>Action</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                <tr>
                                    <td><?= $item['id'] ?></td>
                                    <td><?= htmlspecialchars($item['name']) ?></td>
                                    <td>₹<?= number_format($item['price'], 2) ?></td>
                                    <td><?= htmlspecialchars($item['category']) ?></td>
                                    <td><?= htmlspecialchars($item['image_url']) ?></td>
                                    <td><a href="?delete=<?= $item['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete item?')">Delete</a></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </td>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
</div>
</body>
</html>
