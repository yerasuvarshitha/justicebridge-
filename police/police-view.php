<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('police');

$error = '';
$complaint = null;
$complaint_id = $_GET['id'] ?? '';
$filter = $_GET['filter'] ?? 'all';

// ✅ GET ALL COMPLAINTS (NO ASSIGNMENT LOGIC)
$query = "SELECT * FROM complaints ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
$allComplaints = mysqli_fetch_all($result, MYSQLI_ASSOC);

// ✅ FILTER LOGIC
$filteredComplaints = $allComplaints;
if ($filter !== 'all') {
    $filteredComplaints = array_filter($allComplaints, function($c) use ($filter) {
        return $c['status'] === $filter;
    });
}

// ✅ SINGLE COMPLAINT VIEW
if (!empty($complaint_id)) {
    $stmt = $conn->prepare("SELECT * FROM complaints WHERE complaint_id = ?");
    $stmt->bind_param("s", $complaint_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $complaint = $result->fetch_assoc();

    if (!$complaint) {
        $error = 'Complaint not found.';
    }
}

// ✅ SIMPLE STATS (NO POLICE FILTER)
$stats = [
    'total' => count($allComplaints),
    'pending' => 0,
    'in_progress' => 0,
    'resolved' => 0
];

foreach ($allComplaints as $c) {
    if ($c['status'] === 'pending') $stats['pending']++;
    if ($c['status'] === 'in_progress') $stats['in_progress']++;
    if ($c['status'] === 'resolved') $stats['resolved']++;
}

$statusColors = [
    'pending' => '#fef3c7',
    'verified' => '#dbeafe',
    'in_review' => '#e0e7ff',
    'in_progress' => '#c7d2fe',
    'resolved' => '#d1fae5',
    'rejected' => '#fee2e2'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Police | View Complaints</title>
<style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f4f9f4; }
        :root { --primary-green: #2c7a4d; --primary-blue: #1e6f9f; }
        
        .sidebar {
            width: 260px;
            background: white;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            padding: 1.5rem;
        }
        
        .sidebar .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-green);
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.8rem;
            color: #555;
            text-decoration: none;
            border-radius: 0.5rem;
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: var(--primary-green);
            color: white;
        }
        
        .main-content {
            margin-left: 260px;
            padding: 1.5rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .stat-card {
            background: white;
            padding: 1rem;
            border-radius: 0.5rem;
            text-align: center;
            cursor: pointer;
        }
        
        .stat-value { font-size: 1.8rem; font-weight: bold; color: var(--primary-green); }
        
        .filter-bar {
            background: white;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 2rem;
            cursor: pointer;
        }
        
        .filter-btn.active {
            background: var(--primary-green);
            color: white;
        }
        
        table {
            width: 100%;
            background: white;
            border-radius: 0.5rem;
            border-collapse: collapse;
            overflow: hidden;
        }
        
        th, td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        th { background: #f8f9fa; }
        
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.75rem;
        }
        
        .btn-view {
            background: var(--primary-green);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 0.3rem;
            text-decoration: none;
            font-size: 0.8rem;
        }
        
        .btn-back {
            display: inline-block;
            margin-bottom: 1rem;
            padding: 0.5rem 1rem;
            background: #6b7280;
            color: white;
            text-decoration: none;
            border-radius: 0.5rem;
        }
        
        .complaint-card {
            background: white;
            padding: 1.5rem;
            border-radius: 0.5rem;
        }
        
        .detail-row {
            display: flex;
            padding: 0.5rem 0;
            border-bottom: 1px solid #eee;
        }
        
        .detail-label { width: 150px; font-weight: 600; }
        .detail-value { flex: 1; }
        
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
        
        .empty-state { text-align: center; padding: 3rem; color: #999; }
        
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main-content { margin-left: 0; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .detail-row { flex-direction: column; }
            .detail-label { width: 100%; }
        }
    </style>
</head>

<body>

<div class="main">

<?php if (!empty($complaint_id) && $complaint): ?>

    <a href="police-view.php">⬅ Back</a>
    <h2>Complaint #<?php echo $complaint['complaint_id']; ?></h2>

    <p><b>Status:</b> <?php echo $complaint['status']; ?></p>
    <p><b>Title:</b> <?php echo $complaint['title']; ?></p>
    <p><b>Description:</b> <?php echo $complaint['description']; ?></p>
    <p><b>Location:</b> <?php echo $complaint['location']; ?></p>

<?php else: ?>

    <h2>All Complaints</h2>

    <!-- STATS -->
    <div>
        <span class="stat">Total: <?php echo $stats['total']; ?></span>
        <span class="stat">Pending: <?php echo $stats['pending']; ?></span>
        <span class="stat">In Progress: <?php echo $stats['in_progress']; ?></span>
        <span class="stat">Resolved: <?php echo $stats['resolved']; ?></span>
    </div>

    <br>

    <!-- FILTER -->
    <a href="?filter=all">All</a> |
    <a href="?filter=pending">Pending</a> |
    <a href="?filter=in_progress">In Progress</a> |
    <a href="?filter=resolved">Resolved</a>

    <br><br>

    <!-- TABLE -->
    <?php if (!empty($filteredComplaints)): ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php foreach ($filteredComplaints as $c): ?>
        <tr>
            <td><?php echo $c['complaint_id']; ?></td>
            <td><?php echo $c['title']; ?></td>
            <td><?php echo $c['status']; ?></td>
            <td><a href="?id=<?php echo $c['complaint_id']; ?>">View</a></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <?php else: ?>
        <p>No complaints found.</p>
    <?php endif; ?>

<?php endif; ?>

</div>
</body>
</html>