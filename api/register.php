<?php
/**
 * Registration API Endpoint
 * 
 * Handles user registration requests with database integration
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
    
    // Validate required fields
    $requiredFields = ['djName', 'email', 'username', 'password', 'confirmPassword'];
    foreach ($requiredFields as $field) {
        if (!isset($input[$field]) || empty(trim($input[$field]))) {
            throw new Exception(ucfirst($field) . ' is required');
        }
    }
    
    $djName = sanitizeInput($input['djName']);
    $email = sanitizeInput($input['email']);
    $username = sanitizeInput($input['username']);
    $password = $input['password'];
    $confirmPassword = $input['confirmPassword'];
    
    // Validate DJ name
    if (strlen($djName) < 2 || strlen($djName) > 50) {
        throw new Exception('DJ name must be between 2 and 50 characters');
    }
    
    if (!preg_match('/^[a-zA-Z0-9\s\-_]+$/', $djName)) {
        throw new Exception('DJ name can only contain letters, numbers, spaces, hyphens, and underscores');
    }
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email format');
    }
    
    // Validate username
    if (strlen($username) < 3 || strlen($username) > 20) {
        throw new Exception('Username must be between 3 and 20 characters');
    }
    
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        throw new Exception('Username can only contain letters, numbers, and underscores');
    }
    
    // Validate password
    if (strlen($password) < 6) {
        throw new Exception('Password must be at least 6 characters long');
    }
    
    // Check password confirmation
    if ($password !== $confirmPassword) {
        throw new Exception('Passwords do not match');
    }
    
    // Check if email already exists
    $emailCheckSql = "SELECT id FROM users WHERE email = ?";
    $existingEmail = fetchRow($emailCheckSql, [$email]);
    
    if ($existingEmail) {
        throw new Exception('Email address is already registered');
    }
    
    // Check if username already exists
    $usernameCheckSql = "SELECT id FROM users WHERE username = ?";
    $existingUsername = fetchRow($usernameCheckSql, [$username]);
    
    if ($existingUsername) {
        throw new Exception('Username is already taken');
    }
    
    // Hash password
    $passwordHash = hashPassword($password);
    
    // Generate referral code
    $referralCode = strtoupper(substr($username, 0, 3) . rand(1000, 9999));
    
    // Ensure referral code is unique
    while (fetchRow("SELECT id FROM users WHERE referral_code = ?", [$referralCode])) {
        $referralCode = strtoupper(substr($username, 0, 3) . rand(1000, 9999));
    }
    
    // Insert new user
    $insertSql = "INSERT INTO users (
        username, email, password_hash, dj_name, subscription_type, 
        credits, referral_code, email_verified, is_active, created_at
    ) VALUES (?, ?, ?, ?, 'free', 10, ?, 0, 1, NOW())";
    
    $userId = insertRecord($insertSql, [
        $username,
        $email,
        $passwordHash,
        $djName,
        $referralCode
    ]);
    
    if (!$userId) {
        throw new Exception('Failed to create account. Please try again.');
    }
    
    // Get the newly created user
    $newUser = fetchRow("SELECT * FROM users WHERE id = ?", [$userId]);
    
    // Log the registration activity
    $logSql = "INSERT INTO activity_logs (user_id, activity_type, description, ip_address, user_agent) 
               VALUES (?, 'registration', ?, ?, ?)";
    executeQuery($logSql, [
        $userId,
        "New user {$username} registered",
        $_SERVER['REMOTE_ADDR'] ?? '',
        $_SERVER['HTTP_USER_AGENT'] ?? ''
    ]);
    
    // Auto-login the user
    loginUser($newUser, false);
    
    // Return success response
    echo json_encode([
        'success' => true,
        'message' => 'Account created successfully! Welcome to Bossman Edits.',
        'user' => [
            'id' => $newUser['id'],
            'username' => $newUser['username'],
            'email' => $newUser['email'],
            'dj_name' => $newUser['dj_name'],
            'full_name' => $newUser['full_name'],
            'avatar' => $newUser['avatar'],
            'subscription_type' => $newUser['subscription_type'],
            'credits' => $newUser['credits'],
            'referral_code' => $newUser['referral_code']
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
