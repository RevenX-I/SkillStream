<?php
require_once 'config/db.php';

if(isset($_POST['query'])) {
    $search = "%" . $_POST['query'] . "%";
    // Search by Title OR Description
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE title LIKE ? OR description LIKE ?");
    $stmt->execute([$search, $search]);
    $results = $stmt->fetchAll();

    if($results) {
        foreach($results as $course) {
            // Image Logic (Same as index.php)
            $img = $course['thumbnail']; 
            $local_file = "assets/images/".$img;
            $display_img = (file_exists("../".$local_file) && !empty($img)) ? $local_file : "https://loremflickr.com/400/250/programming,technology?lock=" . $course['id'];

            echo '
            <div class="col" data-aos="fade-up">
                <div class="card h-100 glass-card border-0 overflow-hidden">
                    <div class="position-relative">
                        <img src="'.$display_img.'" class="card-img-top" style="height: 200px; object-fit: cover;">
                        <span class="position-absolute top-0 end-0 m-3 badge bg-white text-dark shadow-sm">
                            '. ($course['price'] == 0 ? 'Free' : '$'.$course['price']) .'
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold text-dark mb-3">'. htmlspecialchars($course['title']) .'</h5>
                        <p class="card-text text-muted small mb-4">'. substr(htmlspecialchars($course['description']), 0, 80) .'...</p>
                        <a href="watch.php?id='. $course['id'] .'" class="btn btn-primary w-100 rounded-pill fw-bold">
                            Enroll Now <i class="bi bi-play-circle ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>';
        }
    } else {
        echo '<div class="col-12 text-center py-5 text-muted">
                <i class="bi bi-search display-1 opacity-25"></i>
                <h3 class="mt-3">No courses found</h3>
                <p>Try searching for "Python" or "Design"</p>
              </div>';
    }
}
?>
