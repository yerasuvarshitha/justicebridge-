<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('admin');

$message = '';
$error = '';

// Add new police officer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_officer'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $phone = trim($_POST['phone']);
    $department = trim($_POST['department']);
    $badge_number = trim($_POST['badge_number']);
    
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $existingUser = getUserByEmail($conn, $email);
        if ($existingUser) {
            $error = 'Email already exists.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, role, department, badge_number, is_verified) VALUES (?, ?, ?, ?, 'police', ?, ?, TRUE)");
            $stmt->bind_param("ssssss", $name, $email, $hashedPassword, $phone, $department, $badge_number);
            if ($stmt->execute()) {
                $message = "Police officer added successfully!";
                // Clear POST data
                $_POST = array();
            } else {
                $error = "Failed to add police officer.";
            }
            $stmt->close();
        }
    }
}

// Edit police officer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_officer'])) {
    $officer_id = $_POST['officer_id'];
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $department = trim($_POST['department']);
    $badge_number = trim($_POST['badge_number']);
    
    if (empty($name)) {
        $error = 'Name is required.';
    } else {
        $stmt = $conn->prepare("UPDATE users SET name = ?, phone = ?, department = ?, badge_number = ? WHERE id = ? AND role = 'police'");
        $stmt->bind_param("ssssi", $name, $phone, $department, $badge_number, $officer_id);
        if ($stmt->execute()) {
            $message = "Police officer updated successfully!";
        } else {
            $error = "Failed to update police officer.";
        }
        $stmt->close();
    }
}

// Delete police officer
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $userId = $_GET['delete'];
    
    // Check if officer has assigned complaints
    $checkStmt = $conn->prepare("SELECT COUNT(*) as count FROM assigned_complaints WHERE police_id = ?");
    $checkStmt->bind_param("i", $userId);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    $assignedCount = $result->fetch_assoc()['count'];
    
    if ($assignedCount > 0) {
        $error = "Cannot delete officer with $assignedCount assigned complaint(s). Reassign complaints first.";
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'police'");
        $stmt->bind_param("i", $userId);
        if ($stmt->execute()) {
            $message = "Police officer removed successfully!";
        } else {
            $error = "Failed to remove police officer.";
        }
        $stmt->close();
    }
    $checkStmt->close();
}

$policeOfficers = getPoliceOfficers($conn);
$departments = getPoliceDepartments($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Police | Admin Panel</title>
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
            transition: all 0.3s;
        }
        
        .btn-logout:hover {
            background: #b91c1c;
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
        
        .page-header p {
            color: #666;
            margin-top: 0.3rem;
        }
        
        /* Form Card */
        .form-card {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .form-card h3 {
            font-family: var(--serif);
            font-size: 1.3rem;
            color: var(--primary-green);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.4rem;
            font-size: 0.85rem;
            color: #333;
        }
        
        .required {
            color: #dc2626;
        }
        
        input, select {
            width: 100%;
            padding: 0.7rem;
            border: 1.5px solid #e5e7eb;
            border-radius: 0.5rem;
            font-family: inherit;
            transition: all 0.3s;
        }
        
        input:focus, select:focus {
            outline: none;
            border-color: var(--primary-green);
            box-shadow: 0 0 0 3px rgba(44,122,77,0.1);
        }
        
        .btn-primary {
            background: var(--primary-green);
            color: white;
            padding: 0.7rem 1.5rem;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            background: #236b41;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: #6b7280;
            color: white;
            padding: 0.3rem 0.8rem;
            border: none;
            border-radius: 0.3rem;
            cursor: pointer;
            font-size: 0.8rem;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-edit {
            background: #f59e0b;
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 0.3rem;
            text-decoration: none;
            font-size: 0.8rem;
            display: inline-block;
            margin-right: 0.3rem;
        }
        
        .btn-danger {
            background: #dc2626;
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 0.3rem;
            text-decoration: none;
            font-size: 0.8rem;
            display: inline-block;
        }
        
        .btn-danger:hover {
            background: #b91c1c;
        }
        
        /* Table Container */
        .table-container {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            overflow-x: auto;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .table-container h3 {
            font-family: var(--serif);
            font-size: 1.3rem;
            color: var(--primary-green);
            margin-bottom: 1rem;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        
        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }
        
        tr:hover {
            background: #f9fafb;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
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
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .modal-header h3 {
            font-family: var(--serif);
            color: var(--primary-green);
        }
        
        .close-modal {
            cursor: pointer;
            font-size: 1.5rem;
            color: #999;
        }
        
        .close-modal:hover {
            color: #333;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                margin-bottom: 1rem;
            }
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
            table {
                font-size: 0.85rem;
            }
            th, td {
                padding: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">JusticeBridge<br><small style="font-size: 0.7rem;">Admin Portal</small></div>
        <ul class="sidebar-menu">
            <li><a href="admin-dashboard.php"><i class="fas fa-dashboard"></i> Dashboard</a></li>
            <li><a href="manage-users.php"><i class="fas fa-users"></i> Manage Users</a></li>
            <li><a href="manage-police.php" class="active"><i class="fas fa-shield-alt"></i> Manage Police</a></li>
            <li><a href="manage-complaints.php"><i class="fas fa-file-alt"></i> Manage Complaints</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
        </ul>
        <div class="admin-info">
            <div class="admin-avatar"><i class="fas fa-user-cog"></i></div>
            <div><strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong></div>
            <div style="font-size: 0.8rem; color: #666;">Super Administrator</div>
            <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
    
    <div class="main-content">
        <div class="page-header">
            <h1><i class="fas fa-shield-alt"></i> Manage Police Officers</h1>
            <p>Add, edit, or remove police officers and manage their assignments</p>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <!-- Add Police Officer Form -->
        <div class="form-card">
            <h3><i class="fas fa-user-plus"></i> Add New Police Officer</h3>
            <form method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name <span class="required">*</span></label>
                        <input type="text" name="name" required placeholder="Enter full name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Email Address <span class="required">*</span></label>
                        <input type="email" name="email" required placeholder="Enter email address" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Password <span class="required">*</span></label>
                        <input type="password" name="password" required placeholder="Min. 6 characters">
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" placeholder="Enter phone number" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Department <span class="required">*</span></label>
                        <select name="department" required>
                            <option value="">Select Department</option>
                            <?php foreach($departments as $dept): ?>
                                <option value="<?php echo htmlspecialchars($dept['department_name']); ?>" <?php echo (isset($_POST['department']) && $_POST['department'] == $dept['department_name']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($dept['department_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Badge Number <span class="required">*</span></label>
                        <input type="text" name="badge_number" required placeholder="e.g., INSP/001" value="<?php echo htmlspecialchars($_POST['badge_number'] ?? ''); ?>">
                    </div>
                </div>
                <button type="submit" name="add_officer" class="btn-primary"><i class="fas fa-save"></i> Add Officer</button>
            </form>
        </div>
        
        <!-- Police Officers List -->
        <div class="table-container">
            <h3><i class="fas fa-users"></i> Current Police Officers</h3>
            <?php if (!empty($policeOfficers)): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Badge Number</th>
                        <th>Department</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($policeOfficers as $officer): ?>
                    <tr>
                        <td><?php echo $officer['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($officer['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($officer['badge_number']); ?></td>
                        <td><?php echo htmlspecialchars($officer['department']); ?></td>
                        <td><?php echo htmlspecialchars($officer['email']); ?></td>
                        <td><?php echo htmlspecialchars($officer['phone'] ?? 'N/A'); ?></td>
                        <td>
                            <button class="btn-edit" onclick="openEditModal(<?php echo $officer['id']; ?>, '<?php echo htmlspecialchars($officer['name']); ?>', '<?php echo htmlspecialchars($officer['phone'] ?? ''); ?>', '<?php echo htmlspecialchars($officer['department']); ?>', '<?php echo htmlspecialchars($officer['badge_number']); ?>')">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <a href="?delete=<?php echo $officer['id']; ?>" class="btn-danger" onclick="return confirm('Are you sure you want to remove this police officer? This action cannot be undone.')">
                                <i class="fas fa-trash"></i> Remove
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-user-shield"></i>
                <p>No police officers found. Add your first officer using the form above.</p>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Statistics Section -->
        <div class="form-card" style="margin-top: 1rem;">
            <h3><i class="fas fa-chart-bar"></i> Department Statistics</h3>
            <div class="form-row">
                <?php 
                $deptStats = [];
                foreach($policeOfficers as $officer) {
                    $dept = $officer['department'];
                    if (!isset($deptStats[$dept])) {
                        $deptStats[$dept] = 0;
                    }
                    $deptStats[$dept]++;
                }
                ?>
                <?php foreach($deptStats as $dept => $count): ?>
                <div class="form-group" style="text-align: center; padding: 1rem; background: #f8f9fa; border-radius: 0.5rem;">
                    <div style="font-size: 2rem; font-weight: 800; color: var(--primary-green);"><?php echo $count; ?></div>
                    <div style="font-size: 0.85rem; color: #666;"><?php echo htmlspecialchars($dept); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    
    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-edit"></i> Edit Police Officer</h3>
                <span class="close-modal" onclick="closeModal()">&times;</span>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="officer_id" id="edit_officer_id">
                <div class="form-group">
                    <label>Full Name <span class="required">*</span></label>
                    <input type="text" name="name" id="edit_name" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" id="edit_phone">
                </div>
                <div class="form-group">
                    <label>Department <span class="required">*</span></label>
                    <select name="department" id="edit_department" required>
                        <option value="">Select Department</option>
                        <?php foreach($departments as $dept): ?>
                            <option value="<?php echo htmlspecialchars($dept['department_name']); ?>"><?php echo htmlspecialchars($dept['department_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Badge Number <span class="required">*</span></label>
                    <input type="text" name="badge_number" id="edit_badge_number" required>
                </div>
                <button type="submit" name="edit_officer" class="btn-primary" style="width: 100%;"><i class="fas fa-save"></i> Update Officer</button>
            </form>
        </div>
    </div>
    
    <script>
        function openEditModal(id, name, phone, department, badgeNumber) {
            document.getElementById('edit_officer_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_phone').value = phone || '';
            document.getElementById('edit_department').value = department;
            document.getElementById('edit_badge_number').value = badgeNumber;
            document.getElementById('editModal').style.display = 'flex';
        }
        
        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>