<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('admin');

$message = '';
$error = '';

// Assign complaint to police
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign_complaint'])) {
    $complaint_id = $_POST['complaint_id'];
    $police_id = $_POST['police_id'];
    
    if (assignComplaintToPolice($conn, $complaint_id, $police_id, $_SESSION['user_id'])) {
        $message = "Complaint assigned successfully!";
    } else {
        $error = "Failed to assign complaint.";
    }
}

// Update complaint status
if (isset($_POST['update_status'])) {
    $complaint_id = $_POST['complaint_id'];
    $status = $_POST['status'];
    $notes = $_POST['notes'] ?? null;
    
    if (updateComplaintStatus($conn, $complaint_id, $status, $_SESSION['user_id'], $notes)) {
        $message = "Complaint status updated!";
    } else {
        $error = "Failed to update status.";
    }
}

$allComplaints = getAllComplaints($conn, 100);
$unassignedComplaints = getUnassignedComplaints($conn);
$policeOfficers = getPoliceOfficers($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Complaints | Admin</title>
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
            margin-bottom: 2rem;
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
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-verified { background: #dbeafe; color: #1e40af; }
        .status-in_progress { background: #c7d2fe; color: #312e81; }
        .status-resolved { background: #d1fae5; color: #065f46; }
        
        select, textarea {
            padding: 0.3rem;
            border-radius: 0.3rem;
            border: 1px solid #ddd;
        }
        .btn { padding: 0.3rem 0.8rem; border-radius: 0.3rem; border: none; cursor: pointer; }
        .btn-primary { background: var(--primary-green); color: white; }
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
        .alert { padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; }
        .alert-success { background: #d1fae5; color: #065f46; }
        .alert-error { background: #fee2e2; color: #991b1b; }
        
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">JusticeBridge Admin</div>
        <ul class="sidebar-menu">
            <li><a href="admin-dashboard.php">Dashboard</a></li>
            <li><a href="manage-users.php">Manage Users</a></li>
            <li><a href="manage-police.php">Manage Police</a></li>
            <li><a href="manage-complaints.php" class="active">Manage Complaints</a></li>
            <li><a href="settings.php">Settings</a></li>
        </ul>
        <a href="../logout.php" class="btn-logout">Logout</a>
    </div>
    
    <div class="main-content">
        <h1 style="margin-bottom: 1rem;"><i class="fas fa-file-alt"></i> Manage Complaints</h1>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($unassignedComplaints)): ?>
        <div class="table-container">
            <h3>Unassigned Complaints</h3>
            <form method="POST">
                <table>
                    <thead><tr><th>ID</th><th>Title</th><th>Category</th><th>Assign To</th><th>Action</th></tr></thead>
                    <tbody>
                        <?php foreach($unassignedComplaints as $complaint): ?>
                        <tr>
                            <td><?php echo $complaint['complaint_id']; ?>
                                <input type="hidden" name="complaint_id" value="<?php echo $complaint['complaint_id']; ?>">
                            </td>
                            <td><?php echo htmlspecialchars(substr($complaint['title'], 0, 40)); ?></td>
                            <td><?php echo $complaint['category']; ?></td>
                            <td>
                                <select name="police_id" required>
                                    <option value="">Select Officer</option>
                                    <?php foreach($policeOfficers as $officer): ?>
                                        <option value="<?php echo $officer['id']; ?>"><?php echo $officer['name']; ?> (<?php echo $officer['badge_number']; ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td><button type="submit" name="assign_complaint" class="btn btn-primary">Assign</button></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </form>
        </div>
        <?php endif; ?>
        
        <div class="table-container">
            <h3>All Complaints</h3>
            </table>
                <thead><tr><th>ID</th><th>User</th><th>Title</th><th>Status</th><th>Assigned To</th><th>Date</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach($allComplaints as $complaint): ?>
                    <tr>
                        <td><?php echo $complaint['complaint_id']; ?></td>
                        <td><?php echo htmlspecialchars($complaint['user_name'] ?? 'Guest'); ?></td>
                        <td><?php echo htmlspecialchars(substr($complaint['title'], 0, 30)); ?></td>
                        <td><span class="status-badge status-<?php echo str_replace('_', '-', $complaint['status']); ?>"><?php echo $complaint['status']; ?></span></td>
                        <td><?php echo htmlspecialchars($complaint['assigned_officer_name'] ?? 'Unassigned'); ?></td>
                        <td><?php echo date('d M Y', strtotime($complaint['created_at'])); ?></td>
                        <td>
                            <form method="POST" style="display: inline-block;">
                                <input type="hidden" name="complaint_id" value="<?php echo $complaint['complaint_id']; ?>">
                                <select name="status">
                                    <option value="pending" <?php echo $complaint['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="verified" <?php echo $complaint['status'] == 'verified' ? 'selected' : ''; ?>>Verified</option>
                                    <option value="in_review" <?php echo $complaint['status'] == 'in_review' ? 'selected' : ''; ?>>In Review</option>
                                    <option value="in_progress" <?php echo $complaint['status'] == 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                    <option value="resolved" <?php echo $complaint['status'] == 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                                    <option value="rejected" <?php echo $complaint['status'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-primary">Update</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>