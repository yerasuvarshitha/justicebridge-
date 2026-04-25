<?php
// db.php - Database configuration file
require_once 'auth.php';
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'justicebridge_db');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8mb4");

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Function to generate unique complaint ID
function generateComplaintId() {
    return 'JB' . date('Y') . rand(100000, 999999);
}

// Function to get system statistics
function getSystemStats($conn) {
    $stats = [
        'total_complaints' => 0,
        'resolved_complaints' => 0,
        'in_progress' => 0,
        'resolution_rate' => 0
    ];
    
    // Get from system_stats table
    $result = $conn->query("SELECT * FROM system_stats ORDER BY id DESC LIMIT 1");
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $stats['total_complaints'] = $row['total_complaints'];
        $stats['resolved_complaints'] = $row['resolved_complaints'];
        $stats['in_progress'] = $row['pending_complaints'];
        $stats['resolution_rate'] = $stats['total_complaints'] > 0 ? 
            round(($stats['resolved_complaints'] / $stats['total_complaints']) * 100) : 0;
    } else {
        // Fallback: calculate from complaints table
        $totalResult = $conn->query("SELECT COUNT(*) as total FROM complaints");
        $resolvedResult = $conn->query("SELECT COUNT(*) as resolved FROM complaints WHERE status = 'resolved'");
        $progressResult = $conn->query("SELECT COUNT(*) as progress FROM complaints WHERE status NOT IN ('resolved', 'rejected')");
        
        if ($totalResult && $resolvedResult && $progressResult) {
            $stats['total_complaints'] = $totalResult->fetch_assoc()['total'];
            $stats['resolved_complaints'] = $resolvedResult->fetch_assoc()['resolved'];
            $stats['in_progress'] = $progressResult->fetch_assoc()['progress'];
            $stats['resolution_rate'] = $stats['total_complaints'] > 0 ? 
                round(($stats['resolved_complaints'] / $stats['total_complaints']) * 100) : 0;
        }
    }
    
    return $stats;
}
function getPoliceOfficers($conn) {
    $sql = "SELECT id, name, email, phone 
            FROM users 
            WHERE role = 'police' 
            ORDER BY id DESC";

    $result = $conn->query($sql);

    if (!$result) {
        die("DB Error: " . $conn->error);
    }

    return $result->fetch_all(MYSQLI_ASSOC);
}
function getSystemSetting($conn, $key) {
    $stmt = $conn->prepare("SELECT setting_value FROM system_settings WHERE setting_key=?");
    $stmt->bind_param("s", $key);
    $stmt->execute();

    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        return $row['setting_value'];
    }

    return null;
}
function getUnassignedComplaints($conn) {
    $sql = "SELECT * FROM complaints 
            WHERE assigned_to IS NULL 
            ORDER BY created_at DESC";

    $result = $conn->query($sql);

    $data = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    return $data;
}
// GET ALL COMPLAINTS (FOR ADMIN)
function getAllComplaints($conn) {
    $sql = "SELECT * FROM complaints ORDER BY created_at DESC";
    $result = $conn->query($sql);

    $complaints = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $complaints[] = $row;
        }
    }
    return $complaints;
}
function getPoliceDepartments($conn) {
    return [
        ['department_name' => 'Traffic'],
        ['department_name' => 'Crime'],
        ['department_name' => 'Cyber'],
        ['department_name' => 'Women Safety'],
        ['department_name' => 'Narcotics']
    ];
}
// Function to get recent complaints
function getRecentComplaints($conn, $limit = 5) {
    $complaints = [];
    $sql = "SELECT complaint_id, title, category, status, created_at 
            FROM complaints 
            ORDER BY created_at DESC 
            LIMIT $limit";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $complaints[] = $row;
        }
    }
    return $complaints;
}

// Function to get testimonials/feedback
function getTestimonials($conn, $limit = 3) {
    $testimonials = [];
    $sql = "SELECT name, rating, message, created_at 
            FROM feedback 
            WHERE status != 'pending' 
            ORDER BY created_at DESC 
            LIMIT $limit";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $testimonials[] = $row;
        }
    }
    return $testimonials;
}

// Function to get counter stats
function getCounterStats($conn) {
    $stats = [
        'complaints_filed' => 0,
        'resolved_successfully' => 0
    ];
    
    $totalResult = $conn->query("SELECT COUNT(*) as total FROM complaints");
    $resolvedResult = $conn->query("SELECT COUNT(*) as resolved FROM complaints WHERE status = 'resolved'");
    
    if ($totalResult && $resolvedResult) {
        $stats['complaints_filed'] = $totalResult->fetch_assoc()['total'];
        $stats['resolved_successfully'] = $resolvedResult->fetch_assoc()['resolved'];
    }
    
    return $stats;
}

// Function to subscribe email
function subscribeEmail($conn, $email) {
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'Invalid email address'];
    }
    
    // Check if already subscribed
    $checkSql = "SELECT id FROM subscribers WHERE email = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    
    if ($checkResult->num_rows > 0) {
        return ['success' => false, 'message' => 'Email already subscribed'];
    }
    
    // Insert new subscriber
    $sql = "INSERT INTO subscribers (email) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Successfully subscribed!'];
    } else {
        return ['success' => false, 'message' => 'Subscription failed. Please try again.'];
    }
}
function getCategoryStats($conn) {
    $sql = "SELECT category, COUNT(*) as count FROM complaints GROUP BY category";
    $result = $conn->query($sql);

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    return $data;
}
?>