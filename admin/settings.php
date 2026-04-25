<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('admin');

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_settings'])) {
        $site_name = trim($_POST['site_name']);
        $contact_email = trim($_POST['contact_email']);
        $contact_phone = trim($_POST['contact_phone']);
        
        $stmt = $conn->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        
        $stmt->bind_param("sss", $key, $value, $value);
        
        $key = 'site_name'; $value = $site_name;
        $stmt->execute();
        $key = 'contact_email'; $value = $contact_email;
        $stmt->execute();
        $key = 'contact_phone'; $value = $contact_phone;
        $stmt->execute();
        
        $message = "Settings updated successfully!";
    }
}

$site_name = getSystemSetting($conn, 'site_name') ?: 'JusticeBridge';
$contact_email = getSystemSetting($conn, 'contact_email') ?: 'support@justicebridge.org';
$contact_phone = getSystemSetting($conn, 'contact_phone') ?: '+91 1800 123 4567';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f4f9f4; }
        :root { --primary-green: #2c7a4d; }
        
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
            background: linear-gradient(135deg, var(--primary-green), #1e6f9f);
            color: white;
        }
        
        .main-content {
            margin-left: 280px;
            padding: 1.5rem 2rem;
        }
        
        .settings-card {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            max-width: 600px;
        }
        
        .form-group { margin-bottom: 1.2rem; }
        label { display: block; font-weight: 600; margin-bottom: 0.5rem; }
        input {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 0.5rem;
        }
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
        <div class="logo">JusticeBridge Admin</div>
        <ul class="sidebar-menu">
            <li><a href="admin-dashboard.php">Dashboard</a></li>
            <li><a href="manage-users.php">Manage Users</a></li>
            <li><a href="manage-police.php">Manage Police</a></li>
            <li><a href="manage-complaints.php">Manage Complaints</a></li>
            <li><a href="settings.php" class="active">Settings</a></li>
        </ul>
        <a href="../logout.php" class="btn-logout">Logout</a>
    </div>
    
    <div class="main-content">
        <h1 style="margin-bottom: 1rem;"><i class="fas fa-cog"></i> System Settings</h1>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <div class="settings-card">
            <form method="POST">
                <div class="form-group">
                    <label>Site Name</label>
                    <input type="text" name="site_name" value="<?php echo htmlspecialchars($site_name); ?>">
                </div>
                <div class="form-group">
                    <label>Contact Email</label>
                    <input type="email" name="contact_email" value="<?php echo htmlspecialchars($contact_email); ?>">
                </div>
                <div class="form-group">
                    <label>Contact Phone</label>
                    <input type="text" name="contact_phone" value="<?php echo htmlspecialchars($contact_phone); ?>">
                </div>
                <button type="submit" name="update_settings" class="btn-primary">Save Settings</button>
            </form>
        </div>
    </div>
</body>
</html>