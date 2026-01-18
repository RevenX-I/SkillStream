<?php
session_start();
require_once 'config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        $stmt = $pdo->prepare("SELECT id, full_name, password, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - SkillStream</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body {
            background: linear-gradient(135deg, #0d6efd 0%, #0099ff 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            padding: 40px;
            width: 100%;
            max-width: 400px;
        }
        .form-control {
            border-radius: 50px;
            padding: 12px 20px;
            background: #f8f9fa;
            border: 1px solid #e9ecef;
        }
        .btn-primary {
            border-radius: 50px;
            padding: 12px;
            font-weight: bold;
            width: 100%;
        }
    </style>
</head>
<body>

<div class="glass-card">
    <h2 class="text-center fw-bold mb-4" style="color: #0d6efd;">SkillStream</h2>
    <h5 class="text-center text-muted mb-4">Welcome Back</h5>

    <form method="POST" action="">
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <button type="submit" class="btn btn-primary shadow-sm">Log In</button>
    </form>
    
    <p class="text-center mt-4 mb-0 small">
        Don't have an account? <a href="register.php" class="text-decoration-none fw-bold">Sign Up</a>
    </p>
</div>

<?php if($error): ?>
<script>
    Swal.fire({
        icon: 'error',
        title: 'Access Denied',
        text: '<?php echo $error; ?>',
        confirmButtonColor: '#0d6efd'
    });
</script>
<?php endif; ?>

</body>
</html>
