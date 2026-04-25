<?php
/**
 * auth.php - Complete authentication system for JusticeBridge
 * ALL authentication logic lives here - NO EXCEPTIONS
 */

require_once 'db.php';
require_once 'auth.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============ RATE LIMITING FUNCTIONS ============

function checkLoginAttempts($ip) {
    $attemptsFile = sys_get_temp_dir() . '/login_attempts_' . md5($ip);
    if (!file_exists($attemptsFile)) {
        return true;
    }
    $attempts = json_decode(file_get_contents($attemptsFile), true);
    $recentAttempts = array_filter($attempts, function($timestamp) {
        return $timestamp > time() - 900;
    });
    return count($recentAttempts) < 5;
}

function recordFailedAttempt($ip) {
    $attemptsFile = sys_get_temp_dir() . '/login_attempts_' . md5($ip);
    $attempts = [];
    if (file_exists($attemptsFile)) {
        $attempts = json_decode(file_get_contents($attemptsFile), true);
    }
    $attempts[] = time();
    $attempts = array_filter($attempts, function($timestamp) {
        return $timestamp > time() - 900;
    });
    file_put_contents($attemptsFile, json_encode(array_values($attempts)));
}

function clearLoginAttempts($ip) {
    $attemptsFile = sys_get_temp_dir() . '/login_attempts_' . md5($ip);
    if (file_exists($attemptsFile)) {
        unlink($attemptsFile);
    }
}

// ============ USER FUNCTIONS ============

/**
 * Get user by email - FIXED with error handling
 */
function getUserByEmail($conn, $email) {
    // Check connection first
    if (!$conn) {
        error_log("Database connection is null in getUserByEmail");
        return null;
    }
    
    if ($conn->connect_error) {
        error_log("Connection error in getUserByEmail: " . $conn->connect_error);
        return null;
    }
    
    // IMPORTANT: Check your actual table name!
    // If your table is 'user' not 'users', change this line
    $sql = "SELECT id, name, email, password, phone, role, is_verified, created_at, updated_at FROM users WHERE email = ?";
    
    $stmt = $conn->prepare($sql);
    
    // CRITICAL: Check if prepare failed
    if (!$stmt) {
        error_log("SQL Prepare failed in getUserByEmail: " . $conn->error);
        error_log("SQL Query was: " . $sql);
        return null;
    }
    
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user;
    }
    
    $stmt->close();
    return null;
}

/**
 * Get user by ID
 */
function getUserById($conn, $userId) {
    if (!$conn || $conn->connect_error) {
        return null;
    }
    
    $sql = "SELECT id, name, email, phone, role, is_verified, created_at, updated_at FROM users WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        error_log("SQL Prepare failed in getUserById: " . $conn->error);
        return null;
    }
    
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user;
    }
    
    $stmt->close();
    return null;
}

/**
 * Get current logged in user
 */
function getCurrentUser($conn) {
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    return getUserById($conn, $_SESSION['user_id']);
}

// ============ LOGIN FUNCTION ============

/**
 * Login user - MAIN LOGIC
 */
function loginUser($conn, $email, $password, $ip) {
    // Rate limiting check
    if (!checkLoginAttempts($ip)) {
        return ['success' => false, 'message' => 'Too many login attempts. Please try again after 15 minutes.'];
    }
    
    if (empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'Email and password are required.'];
    }
    
    $user = getUserByEmail($conn, $email);
    
    if (!$user) {
        recordFailedAttempt($ip);
        return ['success' => false, 'message' => 'Invalid email or password.'];
    }
    
    // Verify password
    if (password_verify($password, $user['password'])) {
        clearLoginAttempts($ip);
        
        // Set session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_phone'] = $user['phone'] ?? '';
        $_SESSION['logged_in'] = true;
        $_SESSION['login_time'] = time();
        
        return [
            'success' => true,
            'message' => 'Login successful!',
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role']
            ]
        ];
    } else {
        recordFailedAttempt($ip);
        return ['success' => false, 'message' => 'Invalid email or password.'];
    }
}

// ============ SESSION MANAGEMENT ============

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

/**
 * Require login - redirect if not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

/**
 * Require specific role
 */
function requireRole($role) {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
    
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== $role) {
        // Redirect to appropriate dashboard
        switch($_SESSION['user_role'] ?? 'user') {
            case 'admin':
                header('Location: admin/admin-dashboard.php');
                break;
            case 'police':
                header('Location: police/police-dashboard.php');
                break;
            default:
                header('Location: user/user-dashboard.php');
        }
        exit();
    }
}

/**
 * Get redirect URL based on user role
 */
function getRoleRedirect() {
    if (!isLoggedIn()) {
        return 'login.php';
    }
    
    switch($_SESSION['user_role']) {
        case 'admin':
            return 'admin/admin-dashboard.php';
        case 'police':
            return 'police/police-dashboard.php';
        default:
            return 'user/user-dashboard.php';
    }
}

/**
 * Validate return URL to prevent open redirect attacks
 */
function validateReturnUrl($url) {
    if (empty($url)) {
        return false;
    }
    // Block external URLs
    if (strpos($url, 'http') !== false || strpos($url, '//') !== false) {
        return false;
    }
    // Block directory traversal
    if (strpos($url, '..') !== false) {
        return false;
    }
    return true;
}

/**
 * Logout user
 */
function logoutUser() {
    $_SESSION = array();
    
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    session_destroy();
    return true;
}

// ============ POLICE FUNCTIONS ============

/**
 * Get complaints assigned to a police officer
 */
function getAssignedComplaints($conn, $policeId) {
    if (!$conn || $conn->connect_error) {
        return [];
    }
    
    $complaints = [];
    $sql = "SELECT c.*, u.name as user_name, u.email as user_email, u.phone as user_phone
            FROM complaints c
            LEFT JOIN users u ON c.user_id = u.id
            WHERE c.assigned_to = ?
            ORDER BY c.created_at DESC";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        error_log("SQL Prepare failed in getAssignedComplaints: " . $conn->error);
        return [];
    }
    
    $stmt->bind_param("i", $policeId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $complaints[] = $row;
    }
    $stmt->close();
    return $complaints;
}

/**
 * Get police officer statistics
 */
function getPoliceStats($conn, $policeId) {
    $assigned = getAssignedComplaints($conn, $policeId);
    $resolved = 0;
    $inProgress = 0;
    $pending = 0;
    
    foreach ($assigned as $complaint) {
        switch($complaint['status']) {
            case 'resolved':
                $resolved++;
                break;
            case 'in_progress':
                $inProgress++;
                break;
            default:
                $pending++;
        }
    }
    
    return [
        'total_assigned' => count($assigned),
        'resolved' => $resolved,
        'in_progress' => $inProgress,
        'pending' => $pending
    ];
}
?>