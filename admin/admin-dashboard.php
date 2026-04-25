<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('admin');

$currentUser = getCurrentUser($conn);

// Get statistics
$stats = getSystemStats($conn);
$totalUsers = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$totalPolice = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'police'")->fetch_assoc()['count'];
$totalFeedback = $conn->query("SELECT COUNT(*) as count FROM feedback")->fetch_assoc()['count'];

// Get recent complaints
$recentComplaints = [];
$result = $conn->query("SELECT c.*, u.name as user_name FROM complaints c LEFT JOIN users u ON c.user_id = u.id ORDER BY c.created_at DESC LIMIT 10");
while ($row = $result->fetch_assoc()) {
    $recentComplaints[] = $row;
}

// Get monthly complaint trends
$monthlyData = [];
$monthlyResult = $conn->query("SELECT DATE_FORMAT(created_at, '%M') as month, COUNT(*) as count 
                               FROM complaints 
                               WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                               GROUP BY MONTH(created_at)
                               ORDER BY created_at ASC");
while ($row = $monthlyResult->fetch_assoc()) {
    $monthlyData[] = $row;
}

// Get category distribution
$categoryData = getCategoryStats($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | JusticeBridge</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        
        /* Sidebar */
        .sidebar {
            width: 280px;
            background: var(--pure-white);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            box-shadow: 2px 0 15px rgba(0,0,0,0.05);
            padding: 1.5rem;
            overflow-y: auto;
            z-index: 100;
        }
        
        .sidebar .logo {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--primary-green);
            text-decoration: none;
            display: block;
            margin-bottom: 2rem;
            text-align: center;
            font-family: var(--serif);
            padding-bottom: 1rem;
            border-bottom: 2px solid #e5e7eb;
        }
        
        .sidebar-menu {
            list-style: none;
        }
        
        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.8rem 1rem;
            color: #555;
            text-decoration: none;
            border-radius: 0.5rem;
            transition: all 0.3s;
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: linear-gradient(135deg, var(--primary-green), var(--primary-blue));
            color: white;
        }
        
        .sidebar-menu a i {
            width: 24px;
        }
        
        .admin-info {
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid #e5e7eb;
            text-align: center;
        }
        
        .admin-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-green), var(--primary-blue));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
        }
        
        .admin-avatar i {
            font-size: 1.8rem;
            color: white;
        }
        
        .btn-logout {
            display: block;
            margin-top: 1rem;
            padding: 0.6rem;
            background: #dc2626;
            color: white;
            text-align: center;
            border-radius: 0.5rem;
            text-decoration: none;
            font-weight: 600;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 1.5rem 2rem;
        }
        
        .page-header {
            margin-bottom: 2rem;
        }
        
        .page-header h1 {
            font-family: var(--serif);
            font-size: 1.8rem;
            color: var(--primary-green);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 1rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary-green);
            font-family: var(--serif);
        }
        
        .stat-label {
            color: #666;
            font-size: 0.85rem;
            margin-top: 0.5rem;
        }
        
        .charts-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .chart-card {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .chart-card h3 {
            font-family: var(--serif);
            font-size: 1.2rem;
            margin-bottom: 1rem;
            color: var(--primary-green);
        }
        
        .complaints-table {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            overflow-x: auto;
        }
        
        .complaints-table h3 {
            font-family: var(--serif);
            font-size: 1.2rem;
            margin-bottom: 1rem;
            color: var(--primary-green);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        th {
            background: #f8f9fa;
            font-weight: 600;
        }
        
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-resolved { background: #d1fae5; color: #065f46; }
        .status-in_progress { background: #c7d2fe; color: #312e81; }
        
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; margin-bottom: 1rem; }
            .main-content { margin-left: 0; padding: 1rem; }
            .charts-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">JusticeBridge<br><small style="font-size: 0.8rem;">Admin Portal</small></div>
        <ul class="sidebar-menu">
            <li><a href="admin-dashboard.php" class="active"><i class="fas fa-dashboard"></i> Dashboard</a></li>
            <li><a href="manage-users.php"><i class="fas fa-users"></i> Manage Users</a></li>
            <li><a href="manage-police.php"><i class="fas fa-shield-alt"></i> Manage Police</a></li>
            <li><a href="manage-complaints.php"><i class="fas fa-file-alt"></i> Manage Complaints</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
        </ul>
        <div class="admin-info">
            <div class="admin-avatar"><i class="fas fa-user-cog"></i></div>
            <div><strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong></div>
            <div style="font-size: 0.8rem; color: #666;">Administrator</div>
            <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
    
    <div class="main-content">
        <div class="page-header">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
            <p>Here's what's happening with your justice system today.</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-value"><?php echo $stats['total_complaints']; ?></div><div class="stat-label">Total Complaints</div></div>
            <div class="stat-card"><div class="stat-value"><?php echo $stats['resolved_complaints']; ?></div><div class="stat-label">Resolved</div></div>
            <div class="stat-card"><div class="stat-value"><?php echo $totalUsers; ?></div><div class="stat-label">Total Users</div></div>
            <div class="stat-card"><div class="stat-value"><?php echo $totalPolice; ?></div><div class="stat-label">Police Officers</div></div>
            <div class="stat-card"><div class="stat-value"><?php echo $totalFeedback; ?></div><div class="stat-label">Feedback Received</div></div>
            <div class="stat-card"><div class="stat-value"><?php echo $stats['resolution_rate']; ?>%</div><div class="stat-label">Resolution Rate</div></div>
        </div>
        
        <div class="charts-row">
            <div class="chart-card">
                <h3>Complaints by Category</h3>
                <canvas id="categoryChart" style="max-height: 250px;"></canvas>
            </div>
            <div class="chart-card">
                <h3>Monthly Trends</h3>
                <canvas id="trendChart" style="max-height: 250px;"></canvas>
            </div>
        </div>
        
        <div class="complaints-table">
            <h3>Recent Complaints</h3>
            <table>
                <thead><tr><th>ID</th><th>User</th><th>Title</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                    <?php foreach($recentComplaints as $c): ?>
                    <tr>
                        <td><?php echo $c['complaint_id']; ?></td>
                        <td><?php echo htmlspecialchars($c['user_name'] ?? 'Guest'); ?></td>
                        <td><?php echo htmlspecialchars(substr($c['title'], 0, 30)); ?></td>
                        <td><span class="status-badge status-<?php echo str_replace('_', '-', $c['status']); ?>"><?php echo $c['status']; ?></span></td>
                        <td><?php echo date('d M Y', strtotime($c['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
        // Category Chart
        const catCtx = document.getElementById('categoryChart').getContext('2d');
        const catLabels = <?php echo json_encode(array_column($categoryData, 'category')); ?>;
        const catData = <?php echo json_encode(array_column($categoryData, 'count')); ?>;
        new Chart(catCtx, {
            type: 'doughnut',
            data: { labels: catLabels, datasets: [{ data: catData, backgroundColor: ['#2c7a4d', '#1e6f9f', '#f5b042', '#10b981', '#f59e0b', '#ef4444'] }] },
            options: { responsive: true, maintainAspectRatio: true }
        });
        
        // Trend Chart
        const trendCtx = document.getElementById('trendChart').getContext('2d');
        const trendLabels = <?php echo json_encode(array_column($monthlyData, 'month')); ?>;
        const trendData = <?php echo json_encode(array_column($monthlyData, 'count')); ?>;
        new Chart(trendCtx, {
            type: 'line',
            data: { labels: trendLabels, datasets: [{ label: 'Complaints', data: trendData, borderColor: '#2c7a4d', fill: true, backgroundColor: 'rgba(44,122,77,0.1)' }] },
            options: { responsive: true, maintainAspectRatio: true }
        });
    </script>
</body>
</html>