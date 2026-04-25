<?php
require_once 'db.php';
require_once 'auth.php';
$complaint = null;
$error = '';
$complaint_id = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['id'])) {
    $complaint_id = $_POST['complaint_id'] ?? $_GET['id'] ?? '';
    $complaint_id = trim($complaint_id);
    
    if (!empty($complaint_id)) {
        $sql = "SELECT * FROM complaints WHERE complaint_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $complaint_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $complaint = $result->fetch_assoc();
        } else {
            $error = "No complaint found with ID: " . htmlspecialchars($complaint_id);
        }
        $stmt->close();
    } else {
        $error = "Please enter a valid Complaint ID";
    }
}

// Status labels and colors
$statusLabels = [
    'pending' => 'Pending Review',
    'verified' => 'Verified',
    'in_review' => 'Under Review',
    'in_progress' => 'In Progress',
    'resolved' => 'Resolved',
    'rejected' => 'Rejected'
];

$statusColors = [
    'pending' => '#fef3c7',
    'verified' => '#dbeafe',
    'in_review' => '#e0e7ff',
    'in_progress' => '#c7d2fe',
    'resolved' => '#d1fae5',
    'rejected' => '#fee2e2'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Complaint | JusticeBridge</title>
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
        .container { max-width: 1000px; margin: 2rem auto; padding: 0 1.5rem; }
        .track-card { background: white; border-radius: 1rem; padding: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .track-title { font-family: 'Cormorant Garamond', serif; font-size: 2rem; margin-bottom: 1.5rem; color: var(--primary-green); }
        .search-form { display: flex; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap; }
        .search-form input { flex: 1; padding: 0.8rem; border: 1px solid #ddd; border-radius: 0.5rem; font-family: inherit; font-size: 1rem; }
        .search-form button { padding: 0.8rem 1.5rem; background: var(--primary-green); color: white; border: none; border-radius: 0.5rem; font-weight: 600; cursor: pointer; transition: all 0.3s; }
        .search-form button:hover { background: #236b41; }
        .complaint-details { margin-top: 1.5rem; }
        .status-badge { display: inline-block; padding: 0.35rem 1rem; border-radius: 2rem; font-weight: 600; font-size: 0.85rem; }
        .detail-row { display: flex; padding: 0.8rem 0; border-bottom: 1px solid #eee; }
        .detail-label { width: 150px; font-weight: 600; color: #555; }
        .detail-value { flex: 1; color: var(--text-dark); }
        .progress-steps { display: flex; justify-content: space-between; margin: 2rem 0; flex-wrap: wrap; }
        .step { flex: 1; text-align: center; padding: 1rem; position: relative; }
        .step .step-icon { width: 40px; height: 40px; background: #e5e7eb; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 0.5rem; color: #6b7280; }
        .step.completed .step-icon { background: var(--primary-green); color: white; }
        .step.active .step-icon { background: var(--accent-yellow); color: var(--text-dark); }
        .step-label { font-size: 0.8rem; font-weight: 500; }
        .step.completed .step-label { color: var(--primary-green); }
        .step.active .step-label { color: var(--accent-yellow); font-weight: 700; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; }
        .footer-section { background: var(--text-dark); color: #ccc; text-align: center; padding: 2rem; margin-top: 3rem; }
        @media (max-width: 768px) { .navbar { flex-direction: column; } .nav-links { flex-wrap: wrap; justify-content: center; gap: 1rem; } .detail-row { flex-direction: column; } .detail-label { width: 100%; margin-bottom: 0.3rem; } .progress-steps { flex-direction: column; gap: 1rem; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo"><a href="index.php">JusticeBridge</a></div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="complaint.php">File Complaint</a></li>
            <li><a href="track.php" class="active" style="color: var(--primary-blue);">Track</a></li>
            <li><a href="feedback.php">Feedback</a></li>
            <li><a href="about.php">About</a></li>
        </ul>
    </nav>
    
    <div class="container">
        <div class="track-card">
            <h1 class="track-title">Track Your Complaint</h1>
            
            <form method="POST" action="" class="search-form">
                <input type="text" name="complaint_id" placeholder="Enter your Complaint ID (e.g., JB202400001)" value="<?php echo htmlspecialchars($complaint_id); ?>">
                <button type="submit"><i class="fas fa-search"></i> Track</button>
            </form>
            
            <?php if ($error): ?>
                <div class="alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($complaint): ?>
                <div class="complaint-details">
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-bottom: 1rem;">
                        <h2 style="font-family: 'Cormorant Garamond', serif;">Complaint Details</h2>
                        <span class="status-badge" style="background: <?php echo $statusColors[$complaint['status']] ?? '#e5e7eb'; ?>;">
                            <?php echo $statusLabels[$complaint['status']] ?? ucfirst($complaint['status']); ?>
                        </span>
                    </div>
                    
                    <div class="progress-steps">
                        <?php
                        $steps = ['pending', 'verified', 'in_review', 'in_progress', 'resolved'];
                        $currentIndex = array_search($complaint['status'], $steps);
                        if ($currentIndex === false) $currentIndex = 0;
                        $stepLabels = ['Pending', 'Verified', 'Review', 'Progress', 'Resolved'];
                        foreach ($steps as $i => $step):
                            $status = '';
                            if ($i < $currentIndex) $status = 'completed';
                            elseif ($i == $currentIndex) $status = 'active';
                        ?>
                            <div class="step <?php echo $status; ?>">
                                <div class="step-icon">
                                    <?php if ($status == 'completed'): ?>
                                        <i class="fas fa-check"></i>
                                    <?php elseif ($status == 'active'): ?>
                                        <i class="fas fa-spinner fa-pulse"></i>
                                    <?php else: ?>
                                        <i class="far fa-circle"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="step-label"><?php echo $stepLabels[$i]; ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="detail-row">
                        <div class="detail-label">Complaint ID</div>
                        <div class="detail-value"><strong><?php echo htmlspecialchars($complaint['complaint_id']); ?></strong></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Title</div>
                        <div class="detail-value"><?php echo htmlspecialchars($complaint['title']); ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Category</div>
                        <div class="detail-value"><?php echo htmlspecialchars($complaint['category']); ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Description</div>
                        <div class="detail-value"><?php echo nl2br(htmlspecialchars($complaint['description'])); ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Location</div>
                        <div class="detail-value"><?php echo htmlspecialchars($complaint['location'] ?: 'Not specified'); ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Filed On</div>
                        <div class="detail-value"><?php echo date('d M Y, h:i A', strtotime($complaint['created_at'])); ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Last Updated</div>
                        <div class="detail-value"><?php echo date('d M Y, h:i A', strtotime($complaint['updated_at'])); ?></div>
                    </div>
                    <?php if ($complaint['resolution_notes']): ?>
                    <div class="detail-row">
                        <div class="detail-label">Resolution Notes</div>
                        <div class="detail-value"><?php echo nl2br(htmlspecialchars($complaint['resolution_notes'])); ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <footer class="footer-section">
        <p>&copy; <?php echo date('Y'); ?> JusticeBridge. All rights reserved.</p>
    </footer>
</body>
</html>