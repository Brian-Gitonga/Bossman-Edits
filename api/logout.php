<?php
/**
 * Logout API Endpoint
 * 
 * Handles user logout and session destruction
 */

// Include required files
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

try {
    // Check if user is logged in
    if (!isLoggedIn()) {
        // Redirect to home page if not logged in
        header('Location: ../index.php');
        exit();
    }
    
    // Get current user for logging
    $currentUser = getCurrentUser();
    
    // Log the logout activity
    if ($currentUser) {
        $logSql = "INSERT INTO activity_logs (user_id, activity_type, description, ip_address, user_agent) 
                   VALUES (?, 'logout', ?, ?, ?)";
        executeQuery($logSql, [
            $currentUser['id'],
            "User {$currentUser['username']} logged out",
            $_SERVER['REMOTE_ADDR'] ?? '',
            $_SERVER['HTTP_USER_AGENT'] ?? ''
        ]);
    }
    
    // Logout user (destroy session)
    logoutUser();
    
    // Set success flash message
    session_start();
    setFlashMessage('You have been logged out successfully.', 'success');
    
    // Redirect to home page
    header('Location: ../index.php');
    exit();
    
} catch (Exception $e) {
    // Log error
    error_log("Logout error: " . $e->getMessage());
    
    // Set error flash message
    session_start();
    setFlashMessage('An error occurred during logout.', 'error');
    
    // Redirect to home page anyway
    header('Location: ../index.php');
    exit();
}
?>
