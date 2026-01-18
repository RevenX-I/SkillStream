<?php
session_start();
require_once '../config/db.php';

// 1. ROLE-BASED ACCESS CONTROL (RBAC)
// Only allow 'admin' users. Everyone else gets kicked out.
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("ACCESS DENIED: You do not have permission to view this page.");
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    // 2. SECURE FILE UPLOAD HANDLING
    // We rename the file to a unique ID to prevent overwriting and hacking attempts
    $target_dir = "../assets/images/";
    $file_ext = strtolower(pathinfo($_FILES["thumbnail"]["name"], PATHINFO_EXTENSION));
    $new_filename = uniqid("course_", true) . "." . $file_ext;
    $target_file = $target_dir . $new_filename;

    // Allow only valid image types
    $allowed_types = ['jpg', 'jpeg', 'png', 'webp'];

    if (in_array($file_ext, $allowed_types)) {
        if (move_uploaded_file($_FILES["thumbnail"]["tmp_name"], $target_file)) {
            // File uploaded successfully, now save to DB
            $stmt = $pdo->prepare("INSERT INTO courses (title, description, price, thumbnail) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $description, $price, $new_filename]);
            $message = "Course added successfully!";
        } else {
            $message = "Error uploading image.";
        }
    } else {
        $message = "Invalid file type. Only JPG, PNG, and WEBP allowed.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Course - Admin</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        form { max-width: 500px; margin: 0 auto; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; display: block; }
        button { background: #333; color: white; padding: 10px 20px; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Add a New Course</h2>
    <p style="color: green; font-weight: bold;"><?php echo $message; ?></p>

    <form method="POST" enctype="multipart/form-data">
        <label>Course Title</label>
        <input type="text" name="title" required>

        <label>Description</label>
        <textarea name="description" rows="5" required></textarea>

        <label>Price ($)</label>
        <input type="number" step="0.01" name="price" required>

        <label>Thumbnail Image</label>
        <input type="file" name="thumbnail" required>

        <button type="submit">Upload Course</button>
    </form>
    <br>
    <a href="../dashboard.php">Back to Dashboard</a>
</body>
</html>
