<?php
/**
 * Session Refresh API Endpoint
 * 
 * Refreshes user session data from the database
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Include required files
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

try {
    // Check if user is logged in
    if (!isLoggedIn()) {
        throw new Exception('User not logged in');
    }
    
    // Refresh session data
    $refreshed = refreshUserSession();
    
    if (!$refreshed) {
        throw new Exception('Failed to refresh session data');
    }
    
    // Get updated user data
    $currentUser = getCurrentUser();
    
    // Return success response
    echo json_encode([
        'success' => true,
        'message' => 'Session refreshed successfully',
        'user' => [
            'id' => $currentUser['id'],
            'username' => $currentUser['username'],
            'email' => $currentUser['email'],
            'dj_name' => $currentUser['dj_name'],
            'full_name' => $currentUser['full_name'],
            'avatar' => $currentUser['avatar'],
            'subscription_type' => $currentUser['subscription_type'],
            'credits' => $currentUser['credits']
        ]
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
