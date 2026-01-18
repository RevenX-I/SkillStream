<?php
session_start();
require_once 'config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($name) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $error = "Email is already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            try {
                $sql = "INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$name, $email, $hashed_password]);
                $success = "Account created! Redirecting to login...";
            } catch(PDOException $e) {
                $error = "Database error: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Join SkillStream</title>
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
    <h5 class="text-center text-muted mb-4">Create your account</h5>

    <form method="POST" action="">
        <div class="mb-3">
            <input type="text" name="full_name" class="form-control" placeholder="Full Name" required>
        </div>
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <button type="submit" class="btn btn-primary shadow-sm">Sign Up</button>
    </form>
    
    <p class="text-center mt-4 mb-0 small">
        Already a member? <a href="login.php" class="text-decoration-none fw-bold">Log In</a>
    </p>
</div>

<?php if($error): ?>
<script>
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: '<?php echo $error; ?>',
        confirmButtonColor: '#0d6efd'
    });
</script>
<?php endif; ?>

<?php if($success): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Welcome aboard!',
        text: '<?php echo $success; ?>',
        showConfirmButton: false,
        timer: 2000
    }).then(() => {
        window.location.href = 'login.php';
    });
</script>
<?php endif; ?>

</body>
</html>
