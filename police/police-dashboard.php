<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('police');

$policeId = $_SESSION['user_id'];
$currentUser = getCurrentUser($conn);
$assignedComplaints = getAssignedComplaints($conn, $policeId);
$stats = getPoliceStats($conn, $policeId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Police Dashboard | JusticeBridge</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f4f9f4; }
        :root { --primary-green: #2c7a4d; --primary-blue: #1e6f9f; --accent-yellow: #f5b042; }
        
        .sidebar {
            width: 280px;
            background: white;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            padding: 1.5rem;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
        }
        
        .sidebar .logo {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--primary-green);
            font-family: 'Cormorant Garamond', serif;
            text-align: center;
            margin-bottom: 2rem;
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
        
        .main-content {
            margin-left: 280px;
            padding: 1.5rem 2rem;
        }
        
        .police-header {
            background: linear-gradient(135deg, var(--primary-green), var(--primary-blue));
            color: white;
            padding: 1.5rem;
            border-radius: 1rem;
            margin-bottom: 2rem;
        }
        
        .police-header h1 {
            font-family: 'Cormorant Garamond', serif;
            margin-bottom: 0.5rem;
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
            text-align: center;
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
            font-family: 'Cormorant Garamond', serif;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.85rem;
            margin-top: 0.5rem;
        }
        
        .complaints-table {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            overflow-x: auto;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .complaints-table h3 {
            font-family: 'Cormorant Garamond', serif;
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
        .status-verified { background: #dbeafe; color: #1e40af; }
        .status-in_review { background: #e0e7ff; color: #3730a3; }
        .status-in_progress { background: #c7d2fe; color: #312e81; }
        .status-resolved { background: #d1fae5; color: #065f46; }
        .status-rejected { background: #fee2e2; color: #991b1b; }
        
        .btn {
            padding: 0.3rem 0.8rem;
            border-radius: 0.3rem;
            text-decoration: none;
            font-size: 0.8rem;
            display: inline-block;
        }
        .btn-primary { background: var(--primary-green); color: white; }
        .btn-primary:hover { background: #236b41; }
        
        .btn-logout {
            margin-top: 2rem;
            padding: 0.6rem;
            background: #dc2626;
            color: white;
            text-align: center;
            border-radius: 0.5rem;
            text-decoration: none;
            display: block;
            transition: background 0.3s;
        }
        
        .btn-logout:hover {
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
        
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; margin-bottom: 1rem; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">JusticeBridge<br><small>Police Portal</small></div>
        <ul class="sidebar-menu">
            <li><a href="police-dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="police-view.php"><i class="fas fa-eye"></i> View Complaints</a></li>
            <li><a href="update-status.php"><i class="fas fa-edit"></i> Update Status</a></li>
            <li><a href="history.php"><i class="fas fa-history"></i> History</a></li>
        </ul>
        <div style="margin-top: 2rem; text-align: center;">
            <div><strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong></div>
            <div style="font-size: 0.8rem; color: #666;">
                <?php echo isset($currentUser['badge_number']) ? htmlspecialchars($currentUser['badge_number']) : 'N/A'; ?>
            </div>
            <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
    
    <div class="main-content">
        <div class="police-header">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
            <p>
                <i class="fas fa-id-badge"></i> Badge: <?php echo isset($currentUser['badge_number']) ? htmlspecialchars($currentUser['badge_number']) : 'N/A'; ?> | 
                <i class="fas fa-building"></i> Department: <?php echo isset($currentUser['department']) ? htmlspecialchars($currentUser['department']) : 'N/A'; ?>
            </p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?php echo isset($stats['total_assigned']) ? $stats['total_assigned'] : 0; ?></div>
                <div class="stat-label">Total Assigned</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo isset($stats['resolved']) ? $stats['resolved'] : 0; ?></div>
                <div class="stat-label">Resolved</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo isset($stats['in_progress']) ? $stats['in_progress'] : 0; ?></div>
                <div class="stat-label">In Progress</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo isset($stats['pending']) ? $stats['pending'] : 0; ?></div>
                <div class="stat-label">Pending</div>
            </div>
        </div>
        
        <div class="complaints-table">
            <h3><i class="fas fa-folder-open"></i> Assigned Complaints</h3>
            <?php if (!empty($assignedComplaints)): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Citizen</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Assigned On</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($assignedComplaints as $complaint): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($complaint['complaint_id']); ?></strong></td>
                        <td><?php echo htmlspecialchars($complaint['user_name'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars(substr($complaint['title'], 0, 30)); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo str_replace('_', '-', $complaint['status']); ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $complaint['status'])); ?>
                            </span>
                        </td>
                        <td><?php echo date('d M Y', strtotime($complaint['assigned_at'])); ?></td>
                        <td>
                            <a href="police-view.php?id=<?php echo urlencode($complaint['complaint_id']); ?>" class="btn btn-primary">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>No complaints assigned to you yet.</p>
                <p style="font-size: 0.85rem; margin-top: 0.5rem;">Assigned complaints will appear here.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>