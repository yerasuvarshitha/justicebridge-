<?php
require_once 'auth.php';
// dashboard.php - Transparency Dashboard
// Initialize session and data handling
session_start();

// Sample data structure (in production, this would come from a database)
$complaints = [
    ["id" => "JB-1001", "name" => "Ravi Kumar", "category" => "Police misconduct", "desc" => "Delayed FIR registration", "status" => "in-review", "date" => "2025-03-10", "email" => "ravi@example.com"],
    ["id" => "JB-1002", "name" => "Sneha Sharma", "category" => "Judicial delay", "desc" => "Case pending over 2 years", "status" => "resolved", "date" => "2025-02-18", "email" => "sneha@example.com"],
    ["id" => "JB-1003", "name" => "Amit Singh", "category" => "Corruption", "desc" => "Bribe demand by official", "status" => "in-progress", "date" => "2025-04-01", "email" => "amit@example.com"],
    ["id" => "JB-1004", "name" => "Priya Mehta", "category" => "Harassment", "desc" => "Workplace harassment complaint", "status" => "submitted", "date" => "2025-04-12", "email" => "priya@example.com"],
    ["id" => "JB-1005", "name" => "John Doe", "category" => "Land dispute", "desc" => "Illegal possession", "status" => "resolved", "date" => "2025-01-22", "email" => "john@example.com"]
];

// Calculate statistics
function calculateStats($complaints) {
    $total = count($complaints);
    $resolved = count(array_filter($complaints, function($c) { return $c['status'] === 'resolved'; }));
    $inProgress = count(array_filter($complaints, function($c) { return $c['status'] === 'in-progress'; }));
    $inReview = count(array_filter($complaints, function($c) { return $c['status'] === 'in-review'; }));
    $submitted = count(array_filter($complaints, function($c) { return $c['status'] === 'submitted'; }));
    
    return [
        'total' => $total,
        'resolved' => $resolved,
        'inProgress' => $inProgress,
        'inReview' => $inReview,
        'submitted' => $submitted
    ];
}

// Calculate category statistics
function getCategoryStats($complaints) {
    $categories = [];
    foreach ($complaints as $complaint) {
        $cat = $complaint['category'];
        if (!isset($categories[$cat])) {
            $categories[$cat] = 0;
        }
        $categories[$cat]++;
    }
    return $categories;
}

$stats = calculateStats($complaints);
$categoryStats = getCategoryStats($complaints);

// Status badge colors
function getStatusBadgeClass($status) {
    switch($status) {
        case 'resolved':
            return 'status-resolved';
        case 'in-progress':
            return 'status-progress';
        case 'in-review':
            return 'status-review';
        default:
            return 'status-pending';
    }
}

function getStatusText($status) {
    switch($status) {
        case 'resolved':
            return 'Resolved';
        case 'in-progress':
            return 'In Progress';
        case 'in-review':
            return 'Under Review';
        default:
            return 'Submitted';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>JusticeBridge | Transparency Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        /* Complete CSS for Dashboard - Full Screen */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            width: 100%;
            min-height: 100vh;
            background: #f4f9f4;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            color: #1a2e2c;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
        }
        
        :root {
            --primary-green: #2c7a4d;
            --primary-blue: #1e6f9f;
            --accent-yellow: #f5b042;
            --pure-white: #ffffff;
            --light-bg: #f4f9f4;
            --text-dark: #1a2e2c;
            --serif: 'Cormorant Garamond', serif;
            --sans: 'Inter', sans-serif;
        }
        
        /* Navbar */
        .navbar {
            background: var(--pure-white);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            width: 100%;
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
        
        /* Main Container */
        main {
            flex: 1;
            width: 100%;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem 5%;
        }
        
        /* Page Header */
        .page-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 3px solid var(--accent-yellow);
            display: inline-block;
        }
        
        .page-header h1 {
            font-family: var(--serif);
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .page-header p {
            color: #666;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }
        
        .stat-big-card {
            background: white;
            padding: 1.8rem;
            border-radius: 1rem;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
            border-top: 5px solid var(--accent-yellow);
        }
        
        .stat-big-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-big-card.resolved {
            border-top-color: var(--primary-green);
        }
        
        .stat-big-card.progress {
            border-top-color: var(--primary-blue);
        }
        
        .stat-big-card.review {
            border-top-color: var(--accent-yellow);
        }
        
        .stat-value {
            font-size: 3rem;
            font-weight: 800;
            color: var(--primary-green);
            font-family: var(--serif);
            display: block;
        }
        
        .stat-label {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            color: #666;
            margin-top: 0.5rem;
        }
        
        /* Chart Section */
        .chart-section {
            background: white;
            padding: 1.8rem;
            border-radius: 1rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }
        
        .chart-section h3 {
            font-family: var(--serif);
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: var(--text-dark);
        }
        
        .category-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .category-stat-item {
            background: var(--light-bg);
            padding: 1rem;
            border-radius: 0.8rem;
            text-align: center;
            transition: transform 0.3s ease;
        }
        
        .category-stat-item:hover {
            transform: translateY(-3px);
        }
        
        .category-stat-item strong {
            display: block;
            font-size: 1.1rem;
            color: var(--primary-green);
            margin-bottom: 0.5rem;
        }
        
        .stat-value-small {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-blue);
        }
        
        /* Complaints List */
        .recent-complaints {
            background: white;
            padding: 1.8rem;
            border-radius: 1rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }
        
        .recent-complaints h3 {
            font-family: var(--serif);
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: var(--text-dark);
        }
        
        .complaint-list {
            overflow-x: auto;
        }
        
        .complaint-item {
            display: grid;
            grid-template-columns: 1fr 1.5fr 1fr 1fr;
            gap: 1rem;
            padding: 1rem;
            border-bottom: 1px solid #eee;
            align-items: center;
        }
        
        .complaint-item:last-child {
            border-bottom: none;
        }
        
        .status-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-align: center;
        }
        
        .status-resolved {
            background: #d4edda;
            color: #155724;
        }
        
        .status-progress {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-review {
            background: #cce5ff;
            color: #004085;
        }
        
        .status-pending {
            background: #e2e3e5;
            color: #383d41;
        }
        
        /* Footer */
        .footer-section {
            background: var(--text-dark);
            color: #ccc;
            text-align: center;
            padding: 2.5rem 5%;
            margin-top: 3rem;
            width: 100%;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            text-align: left;
            margin-bottom: 2rem;
        }
        
        .footer-col h4 {
            color: white;
            font-family: var(--serif);
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }
        
        .footer-col ul {
            list-style: none;
        }
        
        .footer-col ul li {
            margin-bottom: 0.5rem;
        }
        
        .footer-col a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer-col a:hover {
            color: var(--accent-yellow);
        }
        
        .footer-col i {
            margin-right: 0.5rem;
            color: var(--accent-yellow);
        }
        
        hr {
            border-color: #444;
            margin: 1.5rem 0;
        }
        
        .copyright {
            font-size: 0.8rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                padding: 1rem 5%;
            }
            
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 1rem;
            }
            
            .container {
                padding: 1rem 5%;
            }
            
            .complaint-item {
                grid-template-columns: 1fr;
                gap: 0.5rem;
                text-align: center;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .footer-grid {
                text-align: center;
                gap: 1.5rem;
            }
        }
        
        @media (max-width: 480px) {
            .page-header h1 {
                font-size: 1.8rem;
            }
            
            .stat-value {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo"><a href="index.php">JusticeBridge</a></div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="complaint.php">File Complaint</a></li>
            <li><a href="track.php">Track</a></li>
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="feedback.php">Feedback</a></li>
            <li><a href="about.php">About</a></li>
        </ul>
    </nav>
    
    <main>
        <div class="container">
            <div class="page-header">
                <h1>Transparency Dashboard</h1>
                <p>Real-time justice metrics and complaint analytics</p>
            </div>
            
            <!-- Stats Grid - Dynamic PHP Data -->
            <div class="stats-grid">
                <div class="stat-big-card">
                    <span class="stat-value"><?php echo $stats['total']; ?></span>
                    <div class="stat-label">Total Complaints</div>
                </div>
                <div class="stat-big-card resolved">
                    <span class="stat-value"><?php echo $stats['resolved']; ?></span>
                    <div class="stat-label">Resolved</div>
                </div>
                <div class="stat-big-card progress">
                    <span class="stat-value"><?php echo $stats['inProgress']; ?></span>
                    <div class="stat-label">In Progress</div>
                </div>
                <div class="stat-big-card review">
                    <span class="stat-value"><?php echo $stats['inReview']; ?></span>
                    <div class="stat-label">Under Review</div>
                </div>
            </div>
            
            <!-- Category Statistics -->
            <div class="chart-section">
                <h3>Complaint Statistics by Category</h3>
                <div class="category-stats">
                    <?php foreach ($categoryStats as $category => $count): ?>
                    <div class="category-stat-item">
                        <strong><?php echo htmlspecialchars($category); ?></strong>
                        <div class="stat-value-small"><?php echo $count; ?> complaints</div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- All Complaints List -->
            <div class="recent-complaints">
                <h3>All Complaints</h3>
                <div class="complaint-list">
                    <?php foreach ($complaints as $complaint): ?>
                    <div class="complaint-item">
                        <div><strong><?php echo htmlspecialchars($complaint['id']); ?></strong></div>
                        <div><?php echo htmlspecialchars($complaint['category']); ?></div>
                        <div><?php echo htmlspecialchars($complaint['name']); ?></div>
                        <div>
                            <span class="status-badge <?php echo getStatusBadgeClass($complaint['status']); ?>">
                                <?php echo getStatusText($complaint['status']); ?>
                            </span>
                        </div>
                        <div><?php echo htmlspecialchars($complaint['date']); ?></div>
                    </div>
                    <?php endforeach; ?>
                    
                    <?php if (empty($complaints)): ?>
                    <div style="text-align: center; padding: 2rem; color: #666;">
                        No complaints filed yet.
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Footer -->
    <footer class="footer-section">
        <div class="footer-inner">
            <div class="footer-grid">
                <div class="footer-col">
                    <h4>JusticeBridge</h4>
                    <p>Empowering citizens through transparency and accountability</p>
                </div>
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="complaint.php">File Complaint</a></li>
                        <li><a href="track.php">Track Status</a></li>
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li><a href="about.php">About Us</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Contact</h4>
                    <p><i class="fas fa-envelope"></i> support@justicebridge.org</p>
                    <p><i class="fas fa-phone"></i> +91 1800 123 4567</p>
                </div>
            </div>
            <hr>
            <p class="copyright">&copy; <?php echo date('Y'); ?> JusticeBridge — transparency, accountability, action</p>
        </div>
    </footer>
    
    <!-- No external JS files needed for PHP version - all data is server-side -->
    <script>
        // Simple client-side enhancement for mobile menu if needed
        document.addEventListener('DOMContentLoaded', function() {
            // Any client-side interactions can go here
            console.log('Dashboard loaded with PHP backend');
        });
    </script>
</body>
</html>