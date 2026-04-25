<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('police');

$assignedComplaints = getAssignedComplaints($conn, $_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint History | Police</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f4f9f4; }
        :root { --primary-green: #2c7a4d; --primary-blue: #1e6f9f; }
        
        .sidebar {
            width: 280px;
            background: white;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            padding: 1.5rem;
        }
        
        .sidebar .logo {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--primary-green);
            font-family: 'Cormorant Garamond', serif;
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.8rem 1rem;
            color: #555;
            text-decoration: none;
            border-radius: 0.5rem;
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: linear-gradient(135deg, var(--primary-green), var(--primary-blue));
            color: white;
        }
        
        .main-content {
            margin-left: 280px;
            padding: 1.5rem 2rem;
        }
        
        .table-container {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            overflow-x: auto;
        }
        
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.75rem; text-align: left; border-bottom: 1px solid #eee; }
        
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .status-resolved { background: #d1fae5; color: #065f46; }
        .status-rejected { background: #fee2e2; color: #991b1b; }
        
        .btn {
            padding: 0.3rem 0.8rem;
            border-radius: 0.3rem;
            text-decoration: none;
            font-size: 0.8rem;
            background: var(--primary-green);
            color: white;
        }
        
        .btn-logout {
            margin-top: 2rem;
            padding: 0.6rem;
            background: #dc2626;
            color: white;
            text-align: center;
            border-radius: 0.5rem;
            text-decoration: none;
            display: block;
        }
        
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">JusticeBridge Police</div>
        <ul class="sidebar-menu">
            <li><a href="police-dashboard.php">Dashboard</a></li>
            <li><a href="police-view.php">View Complaints</a></li>
            <li><a href="update-status.php">Update Status</a></li>
            <li><a href="history.php" class="active">History</a></li>
        </ul>
        <a href="../logout.php" class="btn-logout">Logout</a>
    </div>
    
    <div class="main-content">
        <h1 style="margin-bottom: 1rem;"><i class="fas fa-history"></i> Complaint History</h1>
        
        <div class="table-container">
            <h3 style="margin-bottom: 1rem;">Completed & Resolved Complaints</h3>
            <table>
                <thead>
                    <tr><th>ID</th><th>Citizen</th><th>Title</th><th>Status</th><th>Resolved On</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php 
                    $hasResolved = false;
                    foreach($assignedComplaints as $complaint):
                        if($complaint['status'] == 'resolved' || $complaint['status'] == 'rejected'):
                            $hasResolved = true;
                    ?>
                    <tr>
                        <td><?php echo $complaint['complaint_id']; ?></td>
                        <td><?php echo htmlspecialchars($complaint['user_name'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars(substr($complaint['title'], 0, 35)); ?></td>
                        <td><span class="status-badge status-<?php echo $complaint['status']; ?>"><?php echo ucfirst($complaint['status']); ?></span></td>
                        <td><?php echo date('d M Y', strtotime($complaint['updated_at'])); ?></td>
                        <td><a href="police-view.php?id=<?php echo $complaint['complaint_id']; ?>" class="btn">View</a></td>
                    </tr>
                    <?php 
                        endif;
                    endforeach;
                    if(!$hasResolved):
                    ?>
                    <tr><td colspan="6" style="text-align: center; padding: 2rem;">No completed complaints yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>