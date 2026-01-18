<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
    body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
    .navbar { box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 1rem 0; }
    .navbar-brand { font-weight: 700; color: #0d6efd !important; letter-spacing: -0.5px; }
    .nav-link { font-weight: 500; color: #495057 !important; }
    .nav-link:hover { color: #0d6efd !important; }
    .btn-signup { background-color: #0d6efd; color: white; border-radius: 50px; padding: 0.5rem 1.5rem; font-weight: 600; }
    .btn-signup:hover { background-color: #0b5ed7; color: white; }
</style>

<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <span style="color: #0d6efd;">⚡</span> SkillStream
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link me-3" href="index.php">Browse Courses</a></li>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_name']); ?>&background=0D8ABC&color=fff&size=32" class="rounded-circle me-1">
                            <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm">
                            <li><a class="dropdown-item" href="dashboard.php">My Dashboard</a></li>
                            <?php if($_SESSION['role'] === 'admin'): ?>
                                <li><a class="dropdown-item text-danger" href="admin/add_course.php">Admin Panel</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="login.php">Log In</a></li>
                    <li class="nav-item"><a class="btn btn-signup ms-2" href="register.php">Join for Free</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
