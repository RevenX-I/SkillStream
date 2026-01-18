<?php
session_start();
require_once 'config/db.php';
$stmt = $pdo->query("SELECT * FROM courses ORDER BY created_at DESC");
$courses = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillStream - Future of Learning</title>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    
    <style>
        /* Modern Gradient Background */
        body { 
            background: #f0f2f5; 
            overflow-x: hidden;
        }
        
        /* Glassmorphism Hero */
        .hero-section {
            background: linear-gradient(135deg, #0d6efd 0%, #0099ff 100%);
            position: relative;
            padding: 100px 0;
            clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .glass-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        /* Floating Icons Animation */
        .floating-icon { animation: float 3s ease-in-out infinite; }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="hero-section text-white mb-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill">🚀 New: Cybersecurity Path</span>
                <h1 class="display-3 fw-bold mb-4">Master Skills for the <span style="color: #acf;">Digital Age</span></h1>
                <p class="lead mb-4 opacity-90">Join 50,000+ learners mastering coding, design, and security. Real-world projects, industry-level curriculum.</p>
                <?php if(!isset($_SESSION['user_id'])): ?>
                    <a href="register.php" class="btn btn-light btn-lg px-5 rounded-pill fw-bold text-primary shadow-lg">Start Free Trial</a>
                <?php else: ?>
                    <a href="#courses" class="btn btn-outline-light btn-lg px-5 rounded-pill fw-bold">Browse Catalog</a>
                <?php endif; ?>
                
                <div class="mt-4 pt-4 border-top border-white border-opacity-25 d-flex gap-5">
                    <div><h3 class="fw-bold mb-0">50+</h3><small>Instructors</small></div>
                    <div><h3 class="fw-bold mb-0">12k</h3><small>Graduates</small></div>
                    <div><h3 class="fw-bold mb-0">4.9</h3><small>Rating</small></div>
                </div>
            </div>
            
            <div class="col-lg-6 d-none d-lg-block text-center" data-aos="fade-left">
                <div class="position-relative">
                    <i class="bi bi-shield-lock-fill display-1 position-absolute top-0 start-0 floating-icon" style="color: #89CFF0; opacity: 0.5;"></i>
                    <i class="bi bi-code-slash display-1 position-absolute bottom-0 end-0 floating-icon" style="color: #fff; opacity: 0.3; animation-delay: 1s;"></i>
                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/online-learning-4112613-3409199.png" alt="Learning" class="img-fluid" style="filter: drop-shadow(0 10px 20px rgba(0,0,0,0.2));">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5 py-4">
    <div class="row text-center g-4">
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
            <div class="p-4 bg-white rounded-3 shadow-sm h-100">
                <i class="bi bi-award text-primary display-4 mb-3"></i>
                <h5>Certified Content</h5>
                <p class="text-muted small">Curriculum designed by industry experts from Google and Microsoft.</p>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
            <div class="p-4 bg-white rounded-3 shadow-sm h-100">
                <i class="bi bi-infinity text-success display-4 mb-3"></i>
                <h5>Lifetime Access</h5>
                <p class="text-muted small">Buy once, learn forever. Get all future updates for free.</p>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
            <div class="p-4 bg-white rounded-3 shadow-sm h-100">
                <i class="bi bi-people text-warning display-4 mb-3"></i>
                <h5>Community Support</h5>
                <p class="text-muted small">Join our Discord server and code alongside peers.</p>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5" id="courses">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <div class="row align-items-end mb-4">
        <div class="col-md-6">
            <h6 class="text-primary fw-bold text-uppercase">Explore</h6>
            <h2 class="fw-bold">Featured Courses</h2>
        </div>
        <div class="col-md-6">
            <div class="input-group shadow-sm rounded-pill overflow-hidden bg-white border">
                <span class="input-group-text bg-white border-0 ps-3"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="search_input" class="form-control border-0 py-2" placeholder="Search for Python, React, Security...">
            </div>
        </div>
    </div>
        </div>
        <a href="#" class="text-decoration-none fw-bold">View All <i class="bi bi-arrow-right"></i></a>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach($courses as $index => $course): ?>
            <div class="col" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                <div class="card h-100 glass-card border-0 overflow-hidden">
                    <div class="position-relative">
                    	<?php 
                            $img = $course['thumbnail']; 
                            $local_file = "assets/images/".$img;
                            
                            // Check if local file exists. If not, use a reliable tech placeholder.
                            if(file_exists($local_file) && !empty($img)) {
                                $display_img = $local_file;
                            } else {
                                // Use LoremFlickr to get real tech images based on the Course ID
                                // The 'lock' parameter ensures the image stays the same for that course
                                $display_img = "https://loremflickr.com/400/250/programming,technology?lock=" . $course['id'];
                            }
                        ?>
                        <img src="<?php echo $display_img; ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                        <span class="position-absolute top-0 end-0 m-3 badge bg-white text-dark shadow-sm">
                            <?php echo ($course['price'] == 0) ? 'Free' : '$'.$course['price']; ?>
                        </span>
                    </div>
                    
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-star-fill text-warning small me-1"></i>
                            <span class="small fw-bold text-muted">4.8 (120 reviews)</span>
                        </div>
                        <h5 class="card-title fw-bold text-dark mb-3"><?php echo htmlspecialchars($course['title']); ?></h5>
                        <p class="card-text text-muted small mb-4"><?php echo substr(htmlspecialchars($course['description']), 0, 80); ?>...</p>
                        
                        <a href="watch.php?id=<?php echo $course['id']; ?>" class="btn btn-primary w-100 rounded-pill fw-bold">
                            Enroll Now <i class="bi bi-play-circle ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<footer class="bg-dark text-white pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <h4 class="fw-bold text-primary mb-3">⚡ SkillStream</h4>
                <p class="text-muted small">Empowering the next generation of tech leaders with accessible, high-quality education.</p>
            </div>
            <div class="col-md-2">
                <h6 class="fw-bold mb-3">Learn</h6>
                <ul class="list-unstyled small text-muted">
                    <li><a href="#" class="text-decoration-none text-muted">Algorithms</a></li>
                    <li><a href="#" class="text-decoration-none text-muted">Web Dev</a></li>
                    <li><a href="#" class="text-decoration-none text-muted">Design</a></li>
                </ul>
            </div>
            <div class="col-md-2">
                <h6 class="fw-bold mb-3">Company</h6>
                <ul class="list-unstyled small text-muted">
                    <li><a href="#" class="text-decoration-none text-muted">About Us</a></li>
                    <li><a href="#" class="text-decoration-none text-muted">Careers</a></li>
                    <li><a href="#" class="text-decoration-none text-muted">Blog</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold mb-3">Subscribe</h6>
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Email address">
                    <button class="btn btn-primary">Join</button>
                </div>
            </div>
        </div>
        <hr class="border-secondary">
        <div class="text-center text-muted small">
            &copy; <?php echo date('Y'); ?> SkillStream Inc. Designed for Interview Success.
        </div>
    </div>
</footer>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 800,
    once: true
  });
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function(){
        $("#search_input").on("keyup", function(){
            var input = $(this).val();
            
            // Only search if user typed something
            if (input != "") {
                $.ajax({
                    url: "search_core.php",
                    method: "POST",
                    data: {query: input},
                    success: function(data){
                        // Replace the grid content with search results
                        $(".row-cols-1").html(data);
                    }
                });
            } else {
                // If input is empty, reload the page to show all courses
                // (Or typically we would just fetch all, but reload is safer for now)
                location.reload(); 
            }
        });
    });
</script>
</body>
</html>
