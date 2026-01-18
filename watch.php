<?php
session_start();
require_once 'config/db.php';

// Security Check
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
if (!isset($_GET['id'])) { header("Location: index.php"); exit(); }

$course_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch();

$stmt = $pdo->prepare("SELECT * FROM lessons WHERE course_id = ? ORDER BY position_order ASC");
$stmt->execute([$course_id]);
$lessons = $stmt->fetchAll();

$current_lesson = null;
if (isset($_GET['lesson_id'])) {
    foreach ($lessons as $lesson) {
        if ($lesson['id'] == $_GET['lesson_id']) { $current_lesson = $lesson; break; }
    }
} elseif (count($lessons) > 0) {
    $current_lesson = $lessons[0];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($course['title']); ?> - Classroom</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
</head>
<body class="bg-dark text-white overflow-hidden">

<?php include 'includes/navbar.php'; ?>

<div class="d-flex" style="height: calc(100vh - 76px);">
    <div class="flex-grow-1 bg-black d-flex flex-column justify-content-center align-items-center position-relative">
        <?php if ($current_lesson): ?>
            <div class="ratio ratio-16x9" style="width: 90%; max-height: 80vh;">
                <iframe src="<?php echo htmlspecialchars($current_lesson['video_url']); ?>" allowfullscreen class="rounded shadow-lg"></iframe>
            </div>
            <div class="mt-3 text-center">
                <h3 class="fw-bold"><?php echo htmlspecialchars($current_lesson['title']); ?></h3>
            </div>
        <?php else: ?>
            <div class="text-center text-muted">
                <p>No lessons uploaded yet.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="bg-dark border-start border-secondary d-flex flex-column" style="width: 350px; min-width: 300px;">
        <div class="p-3 border-bottom border-secondary">
            <h5 class="fw-bold mb-0 text-truncate"><?php echo htmlspecialchars($course['title']); ?></h5>
            <small class="text-muted"><?php echo count($lessons); ?> Lessons</small>
        </div>
        
        <div class="overflow-auto flex-grow-1">
            <?php foreach ($lessons as $index => $lesson): ?>
                <?php $isActive = ($current_lesson && $current_lesson['id'] == $lesson['id']); ?>
                <a href="watch.php?id=<?php echo $course_id; ?>&lesson_id=<?php echo $lesson['id']; ?>" 
                   class="d-flex align-items-center p-3 text-decoration-none border-bottom border-secondary 
                   <?php echo $isActive ? 'bg-primary text-white' : 'text-secondary'; ?>">
                    <span class="me-3 fw-bold opacity-50"><?php echo $index + 1; ?></span>
                    <div>
                        <div class="small fw-bold"><?php echo htmlspecialchars($lesson['title']); ?></div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
</body>
</html>
