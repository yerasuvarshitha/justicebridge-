<?php
require_once '../db.php';  // Make sure this path is correct
require_once '../auth.php';
requireRole('admin');
$message = '';
$messageType = '';

// Handle assignment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign')) {
    $complaint_id = intval($_POST['complaint_id']);
    $police_id = intval($_POST['police_id']);
    
    // Validate police officer exists and has police role
    $checkStmt = $conn->prepare("SELECT id FROM users WHERE id = ? AND role = 'police'");
    $checkStmt->bind_param("i", $police_id);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    
    if ($result->num_rows > 0) {
        $stmt = $conn->prepare("UPDATE complaints SET assigned_to = ?, updated_at = NOW() WHERE complaint_id = ? AND (assigned_to IS NULL OR assigned_to = 0)");
        $stmt->bind_param("ii", $police_id, $complaint_id);
        
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            $message = "Complaint assigned successfully!";
            $messageType = "success";
        } else {
            $message = "Complaint may already be assigned or doesn't exist!";
            $messageType = "error";
        }
    } else {
        $message = "Invalid police officer selected!";
        $messageType = "error";
    }
}

// Handle bulk assignment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bulk_assign'])) {
    $police_id = intval($_POST['bulk_police_id']);
    $complaint_ids = isset($_POST['complaint_ids']) ? $_POST['complaint_ids'] : [];
    
    if (empty($complaint_ids)) {
        $message = "No complaints selected!";
        $messageType = "error";
    } elseif ($police_id <= 0) {
        $message = "Please select a police officer!";
        $messageType = "error";
    } else {
        $placeholders = implode(',', array_fill(0, count($complaint_ids), '?'));
        $stmt = $conn->prepare("UPDATE complaints SET assigned_to = ?, updated_at = NOW() WHERE complaint_id IN ($placeholders) AND (assigned_to IS NULL OR assigned_to = 0)");
        $types = str_repeat('i', count($complaint_ids));
        $stmt->bind_param("i" . $types, $police_id, ...$complaint_ids);
        
        if ($stmt->execute()) {
            $assigned_count = $stmt->affected_rows;
            $message = "$assigned_count complaint(s) assigned successfully!";
            $messageType = "success";
        } else {
            $message = "Bulk assignment failed!";
            $messageType = "error";
        }
    }
}

// Get all unassigned complaints with details
$unassigned = $conn->query("
    SELECT c.*, u.name as citizen_name 
    FROM complaints c 
    LEFT JOIN users u ON c.user_id = u.id 
    WHERE c.assigned_to IS NULL OR c.assigned_to = 0 
    ORDER BY c.created_at ASC
");

$total_unassigned = $unassigned->num_rows;

// Get all police officers
$policeOfficers = $conn->query("
    SELECT id, name, badge_number, email, phone 
    FROM users 
    WHERE role = 'police' AND status = 'active'
    ORDER BY name ASC
");

// Get assignment statistics
$stats = $conn->query("
    SELECT 
        COUNT(CASE WHEN assigned_to IS NULL OR assigned_to = 0 THEN 1 END) as unassigned,
        COUNT(CASE WHEN assigned_to IS NOT NULL AND assigned_to != 0 THEN 1 END) as assigned,
        COUNT(*) as total
    FROM complaints
")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Complaints - Admin Panel | JusticeBridge</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        /* Header Styles */
        .header {
            background: white;
            padding: 1.5rem 2rem;
            border-radius: 1rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .header h1 {
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .breadcrumb {
            color: #666;
            font-size: 0.9rem;
        }
        
        .breadcrumb a {
            color: #667eea;
            text-decoration: none;
        }
        
        .breadcrumb a:hover {
            text-decoration: underline;
        }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card h3 {
            color: #666;
            font-size: 0.9rem;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #333;
        }
        
        .stat-card.unassigned .stat-number { color: #e74c3c; }
        .stat-card.assigned .stat-number { color: #27ae60; }
        .stat-card.total .stat-number { color: #3498db; }
        
        /* Message Styles */
        .message {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .close-btn {
            cursor: pointer;
            font-size: 1.2rem;
            font-weight: bold;
        }
        
        /* Card Styles */
        .card {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .card h2 {
            color: #333;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        /* Table Styles */
        .table-container {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background: #f8f9fa;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #555;
            border-bottom: 2px solid #dee2e6;
        }
        
        td {
            padding: 1rem;
            border-bottom: 1px solid #dee2e6;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        /* Form Elements */
        select, button {
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            border: 1px solid #ddd;
            font-size: 0.9rem;
        }
        
        select {
            background: white;
            cursor: pointer;
        }
        
        button {
            background: #667eea;
            color: white;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        button:hover {
            background: #5a67d8;
        }
        
        .btn-secondary {
            background: #6c757d;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .btn-bulk {
            background: #28a745;
            margin-top: 1rem;
        }
        
        .btn-bulk:hover {
            background: #218838;
        }
        
        .checkbox-col {
            width: 50px;
            text-align: center;
        }
        
        input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        
        /* Badge */
        .badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .badge-pending {
            background: #ffc107;
            color: #856404;
        }
        
        .badge-investigating {
            background: #17a2b8;
            color: white;
        }
        
        .badge-resolved {
            background: #28a745;
            color: white;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #999;
        }
        
        /* Bulk Assign Section */
        .bulk-section {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            display: flex;
            gap: 1rem;
            align-items: flex-end;
        }
        
        .bulk-section label {
            font-weight: 600;
            margin-bottom: 0.25rem;
            display: block;
        }
        
        .select-all {
            margin-bottom: 1rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }
            
            .bulk-section {
                flex-direction: column;
                align-items: stretch;
            }
            
            th, td {
                padding: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="breadcrumb">
                <a href="admin-dashboard.php">Dashboard</a> / 
                <span>Assign Complaints</span>
            </div>
            <h1>📋 Assign Complaints to Police Officers</h1>
            <p>Manage and distribute complaints to available police personnel</p>
        </div>
        
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card unassigned">
                <h3>Unassigned Complaints</h3>
                <div class="stat-number"><?php echo $stats['unassigned']; ?></div>
            </div>
            <div class="stat-card assigned">
                <h3>Assigned Complaints</h3>
                <div class="stat-number"><?php echo $stats['assigned']; ?></div>
            </div>
            <div class="stat-card total">
                <h3>Total Complaints</h3>
                <div class="stat-number"><?php echo $stats['total']; ?></div>
            </div>
        </div>
        
        <!-- Message Display -->
        <?php if($message): ?>
            <div class="message <?php echo $messageType; ?>" id="alertMessage">
                <span><?php echo $message; ?></span>
                <span class="close-btn" onclick="document.getElementById('alertMessage').style.display='none'">&times;</span>
            </div>
        <?php endif; ?>
        
        <!-- Main Card -->
        <div class="card">
            <h2>
                📌 Unassigned Complaints
                <span style="font-size: 0.9rem; font-weight: normal;">
                    Total: <?php echo $total_unassigned; ?>
                </span>
            </h2>
            
            <?php if($total_unassigned > 0): ?>
                <form method="POST" id="bulkAssignForm">
                    <!-- Bulk Assign Section -->
                    <div class="bulk-section">
                        <div style="flex: 2;">
                            <label>Bulk Assign to Officer:</label>
                            <select name="bulk_police_id" id="bulkPoliceSelect" style="width: 100%;">
                                <option value="">-- Select Police Officer --</option>
                                <?php 
                                $policeOfficers->data_seek(0);
                                while($officer = $policeOfficers->fetch_assoc()): 
                                ?>
                                    <option value="<?php echo $officer['id']; ?>">
                                        <?php echo htmlspecialchars($officer['name'] . ' (' . $officer['badge_number'] . ')'); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div>
                            <button type="submit" name="bulk_assign" class="btn-bulk">📦 Bulk Assign Selected</button>
                        </div>
                    </div>
                    
                    <div class="select-all">
                        <label>
                            <input type="checkbox" id="selectAllCheckbox"> 
                            <strong>Select All Complaints</strong>
                        </label>
                    </div>
                    
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th class="checkbox-col">Select</th>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Citizen</th>
                                    <th>Status</th>
                                    <th>Priority</th>
                                    <th>Date</th>
                                    <th>Assign To</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($complaint = $unassigned->fetch_assoc()): ?>
                                <tr>
                                    <td class="checkbox-col">
                                        <input type="checkbox" name="complaint_ids[]" value="<?php echo $complaint['complaint_id']; ?>" class="complaintCheckbox">
                                    </td>
                                    <td>#<?php echo $complaint['complaint_id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars(substr($complaint['title'], 0, 50)); ?></strong><br>
                                        <small style="color: #666;"><?php echo htmlspecialchars(substr($complaint['description'], 0, 60)); ?>...</small>
                                    </td>
                                    <td><?php echo htmlspecialchars($complaint['citizen_name'] ?? 'Unknown'); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo strtolower($complaint['status']); ?>">
                                            <?php echo ucfirst($complaint['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php 
                                        $priorityColors = ['high' => '#e74c3c', 'medium' => '#f39c12', 'low' => '#27ae60'];
                                        $priority = $complaint['priority'] ?? 'medium';
                                        ?>
                                        <span style="color: <?php echo $priorityColors[$priority]; ?>; font-weight: bold;">
                                            <?php echo strtoupper($priority); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small><?php echo date('M d, Y', strtotime($complaint['created_at'])); ?></small>
                                    </td>
                                    <td>
                                        <form method="POST" style="margin: 0;">
                                            <input type="hidden" name="complaint_id" value="<?php echo $complaint['complaint_id']; ?>">
                                            <select name="police_id" required style="width: 100%;">
                                                <option value="">Select Officer</option>
                                                <?php 
                                                $policeOfficers->data_seek(0);
                                                while($officer = $policeOfficers->fetch_assoc()): 
                                                ?>
                                                    <option value="<?php echo $officer['id']; ?>">
                                                        <?php echo htmlspecialchars($officer['name'] . ' (' . $officer['badge_number'] . ')'); ?>
                                                    </option>
                                                <?php endwhile; ?>
                                            </select>
                                    </td>
                                    <td>
                                            <button type="submit" name="assign" style="width: 100%;">Assign</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </form>
            <?php else: ?>
                <div class="empty-state">
                    <p>✨ No unassigned complaints found!</p>
                    <p style="margin-top: 0.5rem;">All complaints have been assigned to police officers.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Police Officers List Card -->
        <div class="card">
            <h2>👮‍♂️ Available Police Officers</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Badge Number</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $policeOfficers->data_seek(0);
                        if($policeOfficers->num_rows > 0):
                            while($officer = $policeOfficers->fetch_assoc()): 
                        ?>
                            <tr>
                                <td><strong><?php echo $officer['badge_number']; ?></strong></td>
                                <td><?php echo htmlspecialchars($officer['name']); ?></td>
                                <td><?php echo htmlspecialchars($officer['email']); ?></td>
                                <td><?php echo htmlspecialchars($officer['phone'] ?? 'N/A'); ?></td>
                                <td><span class="badge" style="background: #27ae60; color: white;">Active</span></td>
                            </tr>
                        <?php 
                            endwhile;
                        else:
                        ?>
                            <tr>
                                <td colspan="5" class="empty-state">No active police officers found. Please add police officers first.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script>
        // Select All functionality
        const selectAllCheckbox = document.getElementById('selectAllCheckbox');
        const complaintCheckboxes = document.querySelectorAll('.complaintCheckbox');
        
        if(selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                complaintCheckboxes.forEach(checkbox => {
                    checkbox.checked = selectAllCheckbox.checked;
                });
            });
        }
        
        // Auto-hide message after 5 seconds
        const alertMessage = document.getElementById('alertMessage');
        if(alertMessage) {
            setTimeout(() => {
                alertMessage.style.display = 'none';
            }, 5000);
        }
        
        // Confirm before bulk assign
        const bulkForm = document.getElementById('bulkAssignForm');
        if(bulkForm) {
            bulkForm.addEventListener('submit', function(e) {
                const selectedCount = document.querySelectorAll('.complaintCheckbox:checked').length;
                const policeSelect = document.getElementById('bulkPoliceSelect');
                
                if(selectedCount === 0 && e.submitter && e.submitter.name === 'bulk_assign') {
                    e.preventDefault();
                    alert('Please select at least one complaint to assign.');
                } else if(policeSelect && policeSelect.value === '' && e.submitter && e.submitter.name === 'bulk_assign') {
                    e.preventDefault();
                    alert('Please select a police officer to assign the complaints to.');
                } else if(selectedCount > 0 && e.submitter && e.submitter.name === 'bulk_assign') {
                    if(!confirm(`Are you sure you want to assign ${selectedCount} complaint(s) to the selected police officer?`)) {
                        e.preventDefault();
                    }
                }
            });
        }
    </script>
</body>
</html>