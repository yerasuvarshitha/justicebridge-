<?php
/**
 * logout.php - User logout handler
 * Destroys session and redirects to login page
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Clear all session variables
$_SESSION = array();

// Delete session cookie if it exists
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Destroy the session
session_destroy();

// Optional: Set a message for the login page
session_start();
$_SESSION['logout_message'] = 'You have been successfully logged out.';
session_write_close();

// Redirect to login page
header('Location: login.php');
exit();
?>