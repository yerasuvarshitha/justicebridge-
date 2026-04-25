<?php
require_once '../db.php';
require_once '../auth.php';
requireLogin();

$currentUser = getCurrentUser($conn);
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    if (empty($name)) {
        $error = 'Name is required.';
    } else {
        $sql = "UPDATE users SET name = ?, phone = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $name, $phone, $_SESSION['user_id']);
        
        if ($stmt->execute()) {
            $_SESSION['user_name'] = $name;
            $success = 'Profile updated successfully!';
            $currentUser = getCurrentUser($conn);
        } else {
            $error = 'Failed to update profile.';
        }
        $stmt->close();
    }
    
    // Handle password change
    if (!empty($_POST['current_password']) && !empty($_POST['new_password']) && !empty($_POST['confirm_password'])) {
        $currentPassword = $_POST['current_password'];
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];
        
        // Verify current password
        $userCheck = getUserByEmail($conn, $_SESSION['user_email']);
        if (password_verify($currentPassword, $userCheck['password'])) {
            if ($newPassword === $confirmPassword) {
                if (strlen($newPassword) >= 6) {
                    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt->bind_param("si", $hashedPassword, $_SESSION['user_id']);
                    if ($stmt->execute()) {
                        $success = 'Password changed successfully!';
                    } else {
                        $error = 'Failed to change password.';
                    }
                } else {
                    $error = 'New password must be at least 6 characters.';
                }
            } else {
                $error = 'New passwords do not match.';
            }
        } else {
            $error = 'Current password is incorrect.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | JusticeBridge</title>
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
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem 5%;
        }
        
        .profile-card {
            background: white;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .profile-header {
            background: linear-gradient(135deg, var(--primary-green), var(--primary-blue));
            padding: 2rem;
            text-align: center;
            color: white;
        }
        
        .profile-avatar {
            width: 120px;
            height: 120px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            border: 3px solid white;
        }
        
        .profile-avatar i {
            font-size: 3.5rem;
            color: white;
        }
        
        .profile-header h2 {
            font-family: var(--serif);
            font-size: 1.8rem;
            margin-bottom: 0.3rem;
        }
        
        .profile-body {
            padding: 2rem;
        }
        
        .tabs {
            display: flex;
            gap: 1rem;
            border-bottom: 2px solid #e5e7eb;
            margin-bottom: 2rem;
        }
        
        .tab-btn {
            padding: 0.8rem 1.5rem;
            background: none;
            border: none;
            font-weight: 600;
            cursor: pointer;
            color: #666;
            transition: all 0.3s;
        }
        
        .tab-btn.active {
            color: var(--primary-green);
            border-bottom: 2px solid var(--primary-green);
            margin-bottom: -2px;
        }
        
        .tab-pane {
            display: none;
        }
        
        .tab-pane.active {
            display: block;
            animation: fadeIn 0.3s;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .form-group {
            margin-bottom: 1.2rem;
        }
        
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }
        
        input {
            width: 100%;
            padding: 0.8rem;
            border: 1.5px solid #e5e7eb;
            border-radius: 0.5rem;
            font-family: inherit;
            transition: all 0.3s;
        }
        
        input:focus {
            outline: none;
            border-color: var(--primary-green);
        }
        
        input:disabled {
            background: #f9fafb;
            cursor: not-allowed;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.8rem 1.8rem;
            border-radius: 2rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: var(--primary-green);
            color: white;
        }
        
        .btn-primary:hover {
            background: #236b41;
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background: #dc2626;
            color: white;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
        }
        
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        
        .info-text {
            background: #f0fdf4;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-top: 1.5rem;
            font-size: 0.85rem;
            color: #166534;
            display: flex;
            align-items: center;
            gap: 0.5rem;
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
            .tabs { justify-content: center; }
            .tab-btn { padding: 0.5rem 1rem; font-size: 0.85rem; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo"><a href="../index.php">JusticeBridge</a></div>
        <ul class="nav-links">
            <li><a href="user-dashboard.php">Dashboard</a></li>
            <li><a href="profile.php" class="active">Profile</a></li>
            <li><a href="guide.php">Guide</a></li>
            <li><a href="../complaint.php">File Complaint</a></li>
            <li><a href="../track.php">Track</a></li>
            <li><a href="../feedback.php">Feedback</a></li>
            <li><a href="../logout.php">Logout</a></li>
            <li><span class="user-name"><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?></span></li>
        </ul>
    </nav>
    
    <div class="container">
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h2><?php echo htmlspecialchars($currentUser['name']); ?></h2>
                <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($currentUser['email']); ?></p>
                <p><i class="fas fa-tag"></i> <?php echo ucfirst($currentUser['role']); ?> Account</p>
            </div>
            
            <div class="profile-body">
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <div class="tabs">
                    <button class="tab-btn active" onclick="showTab('profile')"><i class="fas fa-user"></i> Profile Info</button>
                    <button class="tab-btn" onclick="showTab('password')"><i class="fas fa-key"></i> Change Password</button>
                    <button class="tab-btn" onclick="showTab('activity')"><i class="fas fa-history"></i> Activity</button>
                </div>
                
                <!-- Profile Info Tab -->
                <div id="profileTab" class="tab-pane active">
                    <form method="POST" action="">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name" value="<?php echo htmlspecialchars($currentUser['name']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" value="<?php echo htmlspecialchars($currentUser['email']); ?>" disabled>
                            <small style="color: #666;">Email cannot be changed</small>
                        </div>
                        
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" name="phone" value="<?php echo htmlspecialchars($currentUser['phone'] ?? ''); ?>" placeholder="Optional">
                        </div>
                        
                        <div class="form-group">
                            <label>Account Type</label>
                            <input type="text" value="<?php echo ucfirst($currentUser['role']); ?>" disabled>
                        </div>
                        
                        <div class="form-group">
                            <label>Member Since</label>
                            <input type="text" value="<?php echo date('F d, Y', strtotime($currentUser['created_at'])); ?>" disabled>
                        </div>
                        
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Profile</button>
                    </form>
                </div>
                
                <!-- Change Password Tab -->
                <div id="passwordTab" class="tab-pane">
                    <form method="POST" action="">
                        <div class="form-group">
                            <label>Current Password</label>
                            <input type="password" name="current_password" placeholder="Enter your current password">
                        </div>
                        
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" name="new_password" placeholder="Enter new password (min 6 characters)">
                        </div>
                        
                        <div class="form-group">
                            <label>Confirm New Password</label>
                            <input type="password" name="confirm_password" placeholder="Confirm your new password">
                        </div>
                        
                        <button type="submit" class="btn btn-primary"><i class="fas fa-key"></i> Change Password</button>
                    </form>
                </div>
                
                <!-- Activity Tab -->
                <div id="activityTab" class="tab-pane">
                    <div class="info-text">
                        <i class="fas fa-info-circle"></i>
                        Your account activity and complaint history
                    </div>
                    <div style="margin-top: 1rem;">
                        <p><i class="fas fa-check-circle" style="color: var(--primary-green);"></i> Total complaints filed: <strong><?php echo count(getUserComplaints($conn, $_SESSION['user_id'])); ?></strong></p>
                        <p><i class="fas fa-calendar"></i> Account created: <strong><?php echo date('F d, Y', strtotime($currentUser['created_at'])); ?></strong></p>
                        <p><i class="fas fa-shield-alt"></i> Account status: <strong style="color: var(--primary-green);">Active</strong></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <footer class="footer-section">
        <p>&copy; <?php echo date('Y'); ?> JusticeBridge. All rights reserved.</p>
    </footer>
    
    <script>
        function showTab(tabName) {
            // Hide all tabs
            document.getElementById('profileTab').classList.remove('active');
            document.getElementById('passwordTab').classList.remove('active');
            document.getElementById('activityTab').classList.remove('active');
            
            // Show selected tab
            document.getElementById(tabName + 'Tab').classList.add('active');
            
            // Update button styles
            const buttons = document.querySelectorAll('.tab-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
        }
    </script>
</body>
</html>