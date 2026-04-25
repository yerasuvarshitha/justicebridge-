<?php
require_once '../db.php';
require_once '../auth.php';

requireLogin();

$userId = $_SESSION['user_id'] ?? null;

// Initialize all variables
$currentUser = null;
$totalComplaints = 0;
$resolvedComplaints = 0;
$inProgressComplaints = 0;
$pendingComplaints = 0;
$userComplaints = [];

if ($userId) {
    // Get current user details
    $stmt = $conn->prepare("SELECT name, email, created_at FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $currentUser = $result->fetch_assoc();
    
    // Get total complaints count
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM complaints WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $totalComplaints = $stmt->get_result()->fetch_assoc()['total'];
    
    // Get resolved complaints count
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM complaints WHERE user_id = ? AND status = 'resolved'");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $resolvedComplaints = $stmt->get_result()->fetch_assoc()['total'];
    
    // Get in-progress complaints count
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM complaints WHERE user_id = ? AND status = 'in_progress'");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $inProgressComplaints = $stmt->get_result()->fetch_assoc()['total'];
    
    // Get pending complaints count
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM complaints WHERE user_id = ? AND status = 'pending'");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $pendingComplaints = $stmt->get_result()->fetch_assoc()['total'];
    
    // Get user's complaints list
    $stmt = $conn->prepare("SELECT complaint_id, title, category, status, created_at FROM complaints WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $userComplaints = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

$user = getCurrentUser($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | JusticeBridge</title>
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
            --serif: 'Cormorant Garamond', serif;
        }
        
        .navbar {
            background: var(--pure-white);
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .logo a {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-green);
            text-decoration: none;
            font-family: var(--serif);
        }
        
        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .nav-links a {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .nav-links a:hover,
        .nav-links a.active {
            color: var(--primary-blue);
        }
        
        .user-name {
            font-weight: 600;
            color: var(--primary-green);
            background: #e8f3ec;
            padding: 0.5rem 1rem;
            border-radius: 2rem;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem 5%;
        }
        
        .welcome-section {
            background: linear-gradient(135deg, var(--primary-green), var(--primary-blue));
            color: white;
            padding: 2rem;
            border-radius: 1rem;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .welcome-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            transform: rotate(45deg);
        }
        
        .welcome-section h1 {
            font-family: var(--serif);
            font-size: 2rem;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 1;
        }
        
        .welcome-section p {
            position: relative;
            z-index: 1;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 1rem;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-green);
            font-family: var(--serif);
        }
        
        .stat-label {
            color: #666;
            margin-top: 0.5rem;
            font-size: 0.85rem;
        }
        
        .complaints-section {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .complaints-section h3 {
            font-family: var(--serif);
            font-size: 1.4rem;
            margin-bottom: 1rem;
            color: var(--primary-green);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .complaint-table {
            width: 100%;
            border-collapse: collapse;
            overflow-x: auto;
            display: block;
        }
        
        .complaint-table thead,
        .complaint-table tbody {
            display: table;
            width: 100%;
        }
        
        .complaint-table th,
        .complaint-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .complaint-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-verified { background: #dbeafe; color: #1e40af; }
        .status-in_review { background: #e0e7ff; color: #3730a3; }
        .status-in_progress { background: #c7d2fe; color: #312e81; }
        .status-resolved { background: #d1fae5; color: #065f46; }
        .status-rejected { background: #fee2e2; color: #991b1b; }
        
        .action-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.7rem 1.5rem;
            border-radius: 2rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            cursor: pointer;
            border: none;
            font-size: 0.9rem;
        }
        
        .btn-primary {
            background: var(--primary-green);
            color: white;
        }
        
        .btn-primary:hover {
            background: #236b41;
            transform: translateY(-2px);
        }
        
        .btn-outline {
            border: 2px solid var(--primary-green);
            color: var(--primary-green);
            background: transparent;
        }
        
        .btn-outline:hover {
            background: var(--primary-green);
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background: #dc2626;
            color: white;
        }
        
        .btn-danger:hover {
            background: #b91c1c;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #999;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        .footer-section {
            background: var(--text-dark);
            color: #ccc;
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
        }
        
        @media (max-width: 768px) {
            .navbar { flex-direction: column; text-align: center; }
            .nav-links { justify-content: center; }
            .complaint-table { font-size: 0.85rem; }
            .complaint-table th,
            .complaint-table td { padding: 0.5rem; }
            .action-buttons { justify-content: center; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo"><a href="../index.php">JusticeBridge</a></div>
        <ul class="nav-links">
            <li><a href="user-dashboard.php" class="active">Dashboard</a></li>
            <li><a href="profile.php">Profile</a></li>
            <li><a href="guide.php">Guide</a></li>
            <li><a href="../complaint.php">File Complaint</a></li>
            <li><a href="../track.php">Track</a></li>
            <li><a href="../feedback.php">Feedback</a></li>
            <li><a href="../logout.php">Logout</a></li>
            <li><span class="user-name"><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?></span></li>
        </ul>
    </nav>
    
    <div class="container">
        <div class="welcome-section">
            <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?>!</h1>
            <p><i class="fas fa-calendar-alt"></i> Member since 
            <?php 
            if ($currentUser && isset($currentUser['created_at'])) {
                echo date('F Y', strtotime($currentUser['created_at']));
            } else {
                echo 'Recently';
            }
            ?> 
            | <i class="fas fa-balance-scale"></i> Your voice matters</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalComplaints; ?></div>
                <div class="stat-label">Total Complaints Filed</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $resolvedComplaints; ?></div>
                <div class="stat-label">Resolved Complaints</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $inProgressComplaints; ?></div>
                <div class="stat-label">In Progress</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $pendingComplaints; ?></div>
                <div class="stat-label">Pending Review</div>
            </div>
        </div>
        
        <div class="complaints-section">
            <h3><i class="fas fa-list-alt"></i> Your Complaints</h3>
            <?php if (!empty($userComplaints)): ?>
            <div style="overflow-x: auto;">
                <table class="complaint-table">
                    <thead>
                        <tr>
                            <th>Complaint ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Filed On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($userComplaints as $complaint): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($complaint['complaint_id']); ?></strong></td>
                            <td><?php echo htmlspecialchars(substr($complaint['title'], 0, 40)) . (strlen($complaint['title']) > 40 ? '...' : ''); ?></td>
                            <td><?php echo htmlspecialchars($complaint['category']); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo str_replace('_', '-', $complaint['status']); ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $complaint['status'])); ?>
                                </span>
                            </td>
                            <td><?php echo date('d M Y', strtotime($complaint['created_at'])); ?></td>
                            <td>
                                <a href="../track.php?id=<?php echo urlencode($complaint['complaint_id']); ?>" class="btn-outline" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">
                                    <i class="fas fa-eye"></i> Track
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>You haven't filed any complaints yet.</p>
                <a href="../complaint.php" class="btn-primary btn" style="margin-top: 1rem;">File Your First Complaint</a>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="action-buttons">
            <a href="../complaint.php" class="btn-primary btn"><i class="fas fa-plus"></i> File New Complaint</a>
            <a href="../track.php" class="btn-outline btn"><i class="fas fa-search"></i> Track Complaint</a>
            <a href="../feedback.php" class="btn-outline btn"><i class="fas fa-comment"></i> Give Feedback</a>
            <a href="guide.php" class="btn-outline btn"><i class="fas fa-book"></i> User Guide</a>
        </div>
    </div>
    
    <footer class="footer-section">
        <p>&copy; <?php echo date('Y'); ?> JusticeBridge. All rights reserved. | Empowering Justice Through Transparency</p>
    </footer>
</body>
</html>