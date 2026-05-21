<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo "<pre>";
    print_r($_FILES);
    echo "</pre>";
    $target_dir = __DIR__ . "/uploads/";
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        echo "File uploaded successfully: " . htmlspecialchars(basename($_FILES["image"]["name"]));
    } else {
        echo "Upload failed. Error code: " . $_FILES["image"]["error"];
    }
    exit;
}
?>
<form method="post" enctype="multipart/form-data">
    <input type="file" name="image">
    <button type="submit">Upload</button>
</form>
