<?php
session_start();
require_once 'api/config.php';

$message = '';
$target_dir = "uploads/";

// Ensure upload directory exists and is writable
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0755, true);
}
if (!is_writable($target_dir)) {
    chmod($target_dir, 0755);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image'];
    $original_name = basename($file['name']);
    // Sanitize filename: replace spaces with underscores, remove special characters
    $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $original_name);
    $target_file = $target_dir . $filename;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Allowed formats
    $allowed = ['webp', 'jpg', 'jpeg', 'png', 'gif'];
    
    if (!in_array($imageFileType, $allowed)) {
        $message = "❌ Only " . implode(', ', $allowed) . " are allowed.";
    } elseif ($file['error'] !== UPLOAD_ERR_OK) {
        $message = "❌ Upload error code: " . $file['error'];
    } elseif (move_uploaded_file($file["tmp_name"], $target_file)) {
        $message = "✅ Uploaded: " . htmlspecialchars($filename);
        // If a food item was selected, update its image_url
        if (!empty($_POST['food_id'])) {
            $stmt = $pdo->prepare("UPDATE food_items SET image_url = ? WHERE id = ?");
            $stmt->execute([$filename, $_POST['food_id']]);
            $message .= " → Assigned to menu item.";
        }
    } else {
        $message = "❌ Upload failed – could not move file to " . $target_dir;
    }
}

// Get all food items for dropdown
$items = $pdo->query("SELECT id, name, image_url FROM food_items ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Upload Food Images (WebP supported)</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-dark text-white"><h4>Upload & Assign Food Images</h4></div>
        <div class="card-body">
            <?php if($message): ?><div class="alert alert-info"><?= htmlspecialchars($message) ?></div><?php endif; ?>
            <form method="post" enctype="multipart/form-data">
                <div class="mb-3"><label>Select image (WebP, JPG, PNG, GIF):</label><input type="file" name="image" class="form-control" accept="image/webp,image/jpeg,image/png,image/gif" required></div>
                <div class="mb-3">
                    <label>Assign to menu item (optional):</label>
                    <select name="food_id" class="form-select">
                        <option value="">-- Just upload, assign later --</option>
                        <?php foreach($items as $item): ?>
                        <option value="<?= $item['id'] ?>"><?= htmlspecialchars($item['name']) ?> (current: <?= htmlspecialchars($item['image_url']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Upload & Assign</button>
            </form>
            <hr>
            <h5>Existing images in uploads folder:</h5>
            <ul>
                <?php
                $files = scandir($target_dir);
                foreach($files as $file) {
                    if($file != '.' && $file != '..' && !is_dir($target_dir.$file)) {
                        echo "<li><a href='$target_dir$file' target='_blank'>$file</a></li>";
                    }
                }
                ?>
            </ul>
            <div class="mt-3"><a href="menu.html" class="btn btn-secondary">Back to Menu</a></div>
        </div>
    </div>
</div>
</body>
</html>
