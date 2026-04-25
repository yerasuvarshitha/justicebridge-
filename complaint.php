<?php
require_once 'db.php';
require_once 'auth.php';

$message = '';
$error = '';
$complaint_id = '';
$selectedCategory = isset($_GET['category']) ? $_GET['category'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    if (empty($title) || empty($category) || empty($description) || empty($name) || empty($email)) {
        $error = 'Please fill in all required fields.';
    } else {
        $complaint_id = generateComplaintId();
        
        $sql = "INSERT INTO complaints (complaint_id, title, category, description, location, status, priority) 
                VALUES (?, ?, ?, ?, ?, 'pending', 'medium')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $complaint_id, $title, $category, $description, $location);
        
        if ($stmt->execute()) {
            $message = "Complaint filed successfully! Your Complaint ID is: <strong>$complaint_id</strong>. Please save this for tracking.";
        } else {
            $error = "Failed to file complaint. Please try again.";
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
    <title>File Complaint | JusticeBridge</title>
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
        .container { max-width: 900px; margin: 2rem auto; padding: 0 1.5rem; }
        .form-card { background: white; border-radius: 1rem; padding: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .form-title { font-family: 'Cormorant Garamond', serif; font-size: 2rem; margin-bottom: 0.5rem; color: var(--primary-green); }
        .form-title:after { content: ''; display: block; width: 60px; height: 3px; background: var(--accent-yellow); margin-top: 0.5rem; }
        .form-group { margin-bottom: 1.2rem; }
        label { display: block; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-dark); }
        input, select, textarea { width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 0.5rem; font-family: inherit; transition: border-color 0.3s; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: var(--primary-blue); }
        textarea { resize: vertical; min-height: 120px; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.8rem 2rem; border-radius: 2rem; font-weight: 600; cursor: pointer; border: none; background: var(--primary-green); color: white; width: 100%; font-size: 1rem; transition: all 0.3s ease; }
        .btn:hover { background: #236b41; transform: translateY(-2px); }
        .alert { padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .complaint-id { background: #fef3c7; padding: 0.5rem; border-radius: 0.5rem; font-size: 0.9rem; text-align: center; margin-top: 1rem; }
        .row-2col { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .footer-section { background: var(--text-dark); color: #ccc; text-align: center; padding: 2rem; margin-top: 3rem; }
        @media (max-width: 768px) { .navbar { flex-direction: column; } .nav-links { flex-wrap: wrap; justify-content: center; gap: 1rem; } .row-2col { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo"><a href="index.php">JusticeBridge</a></div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="complaint.php" class="active" style="color: var(--primary-blue);">File Complaint</a></li>
            <li><a href="track.php">Track</a></li>
            <li><a href="feedback.php">Feedback</a></li>
            <li><a href="about.php">About</a></li>
        </ul>
    </nav>
    
    <div class="container">
        <div class="form-card">
            <h1 class="form-title">File a Complaint</h1>
            <p style="margin-bottom: 1.5rem; color: #666;">Your voice matters. Fill in the details below to register your complaint.</p>
            
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
                <div class="complaint-id">📋 Please note down your Complaint ID. You'll need it to track your complaint status.</div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="row-2col">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Email Address *</label>
                        <input type="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="row-2col">
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Location</label>
                        <input type="text" name="location" placeholder="City, District" value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Complaint Title *</label>
                    <input type="text" name="title" required placeholder="Brief title of your complaint" value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label>Category *</label>
                    <select name="category" required>
                        <option value="">Select Category</option>
                        <option value="Police misconduct" <?php echo $selectedCategory == 'Police misconduct' ? 'selected' : ''; ?>>Police Misconduct</option>
                        <option value="Judicial delay" <?php echo $selectedCategory == 'Judicial delay' ? 'selected' : ''; ?>>Judicial Delay</option>
                        <option value="Corruption" <?php echo $selectedCategory == 'Corruption' ? 'selected' : ''; ?>>Corruption</option>
                        <option value="Harassment" <?php echo $selectedCategory == 'Harassment' ? 'selected' : ''; ?>>Harassment</option>
                        <option value="Land dispute" <?php echo $selectedCategory == 'Land dispute' ? 'selected' : ''; ?>>Land Dispute</option>
                        <option value="Other" <?php echo $selectedCategory == 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Detailed Description *</label>
                    <textarea name="description" required placeholder="Please provide detailed information about your complaint..."><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                </div>
                
                <button type="submit" class="btn">Submit Complaint <i class="fas fa-paper-plane"></i></button>
            </form>
        </div>
    </div>
    
    <footer class="footer-section">
        <p>&copy; <?php echo date('Y'); ?> JusticeBridge. All rights reserved.</p>
    </footer>
</body>
</html>