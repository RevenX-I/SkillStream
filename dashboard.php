<?php
session_start();

// SECURITY CHECK: If user is NOT logged in, redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - SkillStream</title>
    <style>
        body { font-family: sans-serif; margin: 0; background: #f9f9f9; }
        .content { max-width: 800px; margin: 50px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .welcome { font-size: 1.5rem; color: #333; }
        .role-badge { background: #28a745; color: white; padding: 3px 8px; border-radius: 4px; font-size: 0.8rem; }
    </style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="content">
    <div class="welcome">
        Welcome back, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>!
        <span class="role-badge"><?php echo ucfirst($_SESSION['role']); ?></span>
    </div>

    <hr>

    <h3>My Enrolled Courses</h3>
    <p>You haven't enrolled in any courses yet.</p>

    <a href="index.php" style="display: inline-block; margin-top: 20px; text-decoration: none; color: #007bff;">Browse Courses &rarr;</a>
</div>

</body>
</html>
