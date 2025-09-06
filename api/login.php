<?php
/**
 * Login API Endpoint
 * 
 * Handles user login requests with database authentication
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
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate input
    if (!$input || !isset($input['email']) || !isset($input['password'])) {
        throw new Exception('Email and password are required');
    }
    
    $email = sanitizeInput($input['email']);
    $password = $input['password'];
    $rememberMe = isset($input['rememberMe']) ? (bool)$input['rememberMe'] : false;
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email format');
    }
    
    // Check if user exists and get user data
    $sql = "SELECT id, username, email, password_hash, dj_name, full_name, avatar, 
                   subscription_type, credits, login_attempts, locked_until, is_active,
                   last_login
            FROM users 
            WHERE email = ? AND is_active = 1";
    
    $user = fetchRow($sql, [$email]);
    
    if (!$user) {
        throw new Exception('Invalid email or password');
    }
    
    // Check if account is locked
    if ($user['locked_until'] && strtotime($user['locked_until']) > time()) {
        $lockTime = date('Y-m-d H:i:s', strtotime($user['locked_until']));
        throw new Exception("Account is locked until $lockTime due to multiple failed login attempts");
    }
    
    // Verify password
    if (!verifyPassword($password, $user['password_hash'])) {
        // Increment login attempts
        $attempts = $user['login_attempts'] + 1;
        $lockUntil = null;
        
        // Lock account after 5 failed attempts for 30 minutes
        if ($attempts >= 5) {
            $lockUntil = date('Y-m-d H:i:s', time() + (30 * 60));
        }
        
        $updateSql = "UPDATE users SET login_attempts = ?, locked_until = ? WHERE id = ?";
        executeQuery($updateSql, [$attempts, $lockUntil, $user['id']]);
        
        throw new Exception('Invalid email or password');
    }
    
    // Reset login attempts on successful login
    $updateSql = "UPDATE users SET login_attempts = 0, locked_until = NULL, last_login = NOW() WHERE id = ?";
    executeQuery($updateSql, [$user['id']]);
    
    // Log the login activity
    $logSql = "INSERT INTO activity_logs (user_id, activity_type, description, ip_address, user_agent) 
               VALUES (?, 'login', ?, ?, ?)";
    executeQuery($logSql, [
        $user['id'],
        "User {$user['username']} logged in",
        $_SERVER['REMOTE_ADDR'] ?? '',
        $_SERVER['HTTP_USER_AGENT'] ?? ''
    ]);
    
    // Create session
    loginUser($user, $rememberMe);
    
    // Return success response
    echo json_encode([
        'success' => true,
        'message' => 'Login successful',
        'user' => [
            'id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'dj_name' => $user['dj_name'],
            'full_name' => $user['full_name'],
            'avatar' => $user['avatar'],
            'subscription_type' => $user['subscription_type'],
            'credits' => $user['credits']
        ],
        'redirect' => 'index.php'
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
