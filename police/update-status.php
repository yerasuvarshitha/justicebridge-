<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('police');

$message = '';
$error = '';
$complaint_id = $_GET['id'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $complaint_id = $_POST['complaint_id'];
    $status = $_POST['status'];
    $notes = $_POST['notes'] ?? null;
    
    if (updateComplaintStatus($conn, $complaint_id, $status, $_SESSION['user_id'], $notes)) {
        $message = "Complaint status updated successfully!";
    } else {
        $error = "Failed to update status.";
    }
}

$complaint = null;
if (!empty($complaint_id)) {
    $complaint = getComplaintById($conn, $complaint_id);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Status | Police</title>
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
        
        .form-card {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            max-width: 600px;
        }
        
        .form-group { margin-bottom: 1.2rem; }
        label { display: block; font-weight: 600; margin-bottom: 0.5rem; }
        select, textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 0.5rem;
        }
        textarea { resize: vertical; min-height: 100px; }
        
        .btn-primary {
            background: var(--primary-green);
            color: white;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
        }
        .alert-success { background: #d1fae5; color: #065f46; }
        .alert-error { background: #fee2e2; color: #991b1b; }
        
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
            <li><a href="update-status.php" class="active">Update Status</a></li>
            <li><a href="history.php">History</a></li>
        </ul>
        <a href="../logout.php" class="btn-logout">Logout</a>
    </div>
    
    <div class="main-content">
        <div class="form-card">
            <h1 style="color: var(--primary-green); margin-bottom: 1rem;">Update Complaint Status</h1>
            
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Complaint ID</label>
                    <input type="text" name="complaint_id" value="<?php echo htmlspecialchars($complaint_id); ?>" readonly style="background:#f9fafb;">
                </div>
                
                <div class="form-group">
                    <label>Update Status</label>
                    <select name="status" required>
                        <option value="in_progress" <?php echo ($complaint && $complaint['status'] == 'in_progress') ? 'selected' : ''; ?>>In Progress</option>
                        <option value="resolved" <?php echo ($complaint && $complaint['status'] == 'resolved') ? 'selected' : ''; ?>>Resolved</option>
                        <option value="rejected" <?php echo ($complaint && $complaint['status'] == 'rejected') ? 'selected' : ''; ?>>Rejected</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Notes / Remarks</label>
                    <textarea name="notes" placeholder="Add any notes or resolution details..."></textarea>
                </div>
                
                <button type="submit" class="btn-primary">Update Status</button>
            </form>
        </div>
    </div>
</body>
</html>