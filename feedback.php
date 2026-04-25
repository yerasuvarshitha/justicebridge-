<?php
require_once 'db.php';
require_once 'auth.php';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $rating = intval($_POST['rating'] ?? 0);
    $feedback_msg = trim($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || $rating < 1 || $rating > 5 || empty($feedback_msg)) {
        $error = 'Please fill in all fields with valid information.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $sql = "INSERT INTO feedback (name, email, rating, message, status) VALUES (?, ?, ?, ?, 'pending')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssis", $name, $email, $rating, $feedback_msg);
        
        if ($stmt->execute()) {
            $message = "Thank you for your valuable feedback! We appreciate your input.";
        } else {
            $error = "Failed to submit feedback. Please try again.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback | JusticeBridge</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f4f9f4; color: #1a2e2c; }
        :root {
            --primary-green: #2c7a4d;
            --primary-blue: #1e6f9f;
            --accent-yellow: #f5b042;
            --pure-white: #ffffff;
            --text-dark: #1a2e2c;
        }
        .navbar { background: var(--pure-white); box-shadow: 0 2px 15px rgba(0,0,0,0.08); padding: 1rem 5%; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; position: sticky; top: 0; z-index: 1000; }
        .logo a { font-size: 1.8rem; font-weight: 700; color: var(--primary-green); text-decoration: none; font-family: 'Cormorant Garamond', serif; }
        .nav-links { display: flex; gap: 2rem; list-style: none; }
        .nav-links a { text-decoration: none; color: var(--text-dark); font-weight: 500; transition: all 0.3s ease; }
        .nav-links a:hover { color: var(--primary-blue); }
        .container { max-width: 800px; margin: 2rem auto; padding: 0 1.5rem; }
        .feedback-card { background: white; border-radius: 1rem; padding: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .feedback-title { font-family: 'Cormorant Garamond', serif; font-size: 2rem; margin-bottom: 0.5rem; color: var(--primary-green); }
        .feedback-title:after { content: ''; display: block; width: 60px; height: 3px; background: var(--accent-yellow); margin-top: 0.5rem; }
        .form-group { margin-bottom: 1.2rem; }
        label { display: block; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-dark); }
        input, textarea, select { width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 0.5rem; font-family: inherit; }
        textarea { resize: vertical; min-height: 120px; }
        .rating-stars { display: flex; gap: 0.5rem; font-size: 1.8rem; cursor: pointer; }
        .rating-stars i { color: #ddd; transition: color 0.2s; }
        .rating-stars i.active { color: var(--accent-yellow); }
        .btn { width: 100%; padding: 0.8rem; background: var(--primary-green); color: white; border: none; border-radius: 2rem; font-weight: 600; cursor: pointer; transition: all 0.3s; font-size: 1rem; }
        .btn:hover { background: #236b41; transform: translateY(-2px); }
        .alert { padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; }
        .alert-success { background: #d1fae5; color: #065f46; }
        .alert-error { background: #fee2e2; color: #991b1b; }
        .footer-section { background: var(--text-dark); color: #ccc; text-align: center; padding: 2rem; margin-top: 3rem; }
        @media (max-width: 768px) { .navbar { flex-direction: column; } .nav-links { flex-wrap: wrap; justify-content: center; gap: 1rem; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo"><a href="index.php">JusticeBridge</a></div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="complaint.php">File Complaint</a></li>
            <li><a href="track.php">Track</a></li>
            <li><a href="feedback.php" class="active" style="color: var(--primary-blue);">Feedback</a></li>
            <li><a href="about.php">About</a></li>
        </ul>
    </nav>
    
    <div class="container">
        <div class="feedback-card">
            <h1 class="feedback-title">Share Your Feedback</h1>
            <p style="margin-bottom: 1.5rem; color: #666;">Your feedback helps us improve and serve you better.</p>
            
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Your Name *</label>
                    <input type="text" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label>Rating *</label>
                    <div class="rating-stars" id="ratingStars">
                        <i class="far fa-star" data-rating="1"></i>
                        <i class="far fa-star" data-rating="2"></i>
                        <i class="far fa-star" data-rating="3"></i>
                        <i class="far fa-star" data-rating="4"></i>
                        <i class="far fa-star" data-rating="5"></i>
                    </div>
                    <input type="hidden" name="rating" id="ratingValue" value="">
                </div>
                
                <div class="form-group">
                    <label>Your Message *</label>
                    <textarea name="message" required placeholder="Please share your experience with JusticeBridge..."><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                </div>
                
                <button type="submit" class="btn">Submit Feedback <i class="fas fa-paper-plane"></i></button>
            </form>
        </div>
    </div>
    
    <footer class="footer-section">
        <p>&copy; <?php echo date('Y'); ?> JusticeBridge. All rights reserved.</p>
    </footer>
    
    <script>
        const stars = document.querySelectorAll('#ratingStars i');
        const ratingInput = document.getElementById('ratingValue');
        
        stars.forEach(star => {
            star.addEventListener('click', function() {
                const rating = parseInt(this.getAttribute('data-rating'));
                ratingInput.value = rating;
                
                stars.forEach((s, index) => {
                    if (index < rating) {
                        s.className = 'fas fa-star active';
                    } else {
                        s.className = 'far fa-star';
                    }
                });
            });
        });
    </script>
</body>
</html>