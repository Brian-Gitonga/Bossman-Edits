<?php
/**
 * Session Management for Bossman Edits
 * 
 * This file contains session management functions for handling user authentication,
 * login status, and session security throughout the application.
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    // Configure session settings for security
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
    ini_set('session.use_strict_mode', 1);
    ini_set('session.cookie_samesite', 'Strict');
    
    session_start();
}

/**
 * Check if user is logged in
 * 
 * @return bool True if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_email']) && isset($_SESSION['login_time']);
}

/**
 * Get current logged-in user data
 * 
 * @return array|null User data or null if not logged in
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'] ?? '',
        'email' => $_SESSION['user_email'],
        'dj_name' => $_SESSION['dj_name'] ?? '',
        'full_name' => $_SESSION['full_name'] ?? '',
        'avatar' => $_SESSION['avatar'] ?? null,
        'subscription_type' => $_SESSION['subscription_type'] ?? 'free',
        'credits' => $_SESSION['credits'] ?? 0,
        'login_time' => $_SESSION['login_time']
    ];
}

/**
 * Login user and create session
 * 
 * @param array $user User data from database
 * @param bool $rememberMe Whether to set remember me cookie
 * @return bool True on success
 */
function loginUser($user, $rememberMe = false) {
    // Regenerate session ID for security
    session_regenerate_id(true);
    
    // Set session variables
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['dj_name'] = $user['dj_name'];
    $_SESSION['full_name'] = $user['full_name'] ?? '';
    $_SESSION['avatar'] = $user['avatar'] ?? null;
    $_SESSION['subscription_type'] = $user['subscription_type'] ?? 'free';
    $_SESSION['credits'] = $user['credits'] ?? 0;
    $_SESSION['login_time'] = time();
    $_SESSION['last_activity'] = time();
    $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'] ?? '';
    
    // Set remember me cookie if requested
    if ($rememberMe) {
        $token = bin2hex(random_bytes(32));
        $expires = time() + (30 * 24 * 60 * 60); // 30 days
        
        setcookie('remember_token', $token, $expires, '/', '', isset($_SERVER['HTTPS']), true);
        
        // Store token in database (you would implement this)
        $_SESSION['remember_token'] = $token;
    }
    
    return true;
}

/**
 * Logout user and destroy session
 * 
 * @return bool True on success
 */
function logoutUser() {
    // Clear remember me cookie if it exists
    if (isset($_COOKIE['remember_token'])) {
        setcookie('remember_token', '', time() - 3600, '/', '', isset($_SERVER['HTTPS']), true);
    }
    
    // Clear all session variables
    $_SESSION = [];
    
    // Destroy session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Destroy session
    session_destroy();
    
    return true;
}

/**
 * Check if session is valid and not expired
 *
 * @param int $maxLifetime Maximum session lifetime in seconds (default: 8 hours)
 * @return bool True if session is valid
 */
function isSessionValid($maxLifetime = 28800) {
    if (!isLoggedIn()) {
        return false;
    }

    // Check session timeout
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $maxLifetime)) {
        logoutUser();
        return false;
    }

    // Check if user agent changed (security measure) - but be more lenient
    if (isset($_SESSION['user_agent']) && $_SESSION['user_agent'] !== ($_SERVER['HTTP_USER_AGENT'] ?? '')) {
        // Log the change but don't automatically logout (could be browser update)
        error_log("User agent changed for user " . ($_SESSION['user_id'] ?? 'unknown'));
        $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';
    }

    // Update last activity time
    $_SESSION['last_activity'] = time();

    return true;
}

/**
 * Refresh user data from database
 *
 * @return bool True if refresh successful
 */
function refreshUserSession() {
    if (!isLoggedIn()) {
        return false;
    }

    try {
        require_once __DIR__ . '/database.php';

        $user = fetchRow(
            "SELECT id, username, email, dj_name, full_name, avatar,
                    subscription_type, credits, is_active
             FROM users
             WHERE id = ? AND is_active = 1",
            [$_SESSION['user_id']]
        );

        if (!$user) {
            logoutUser();
            return false;
        }

        // Update session with fresh data
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['dj_name'] = $user['dj_name'];
        $_SESSION['full_name'] = $user['full_name'] ?? '';
        $_SESSION['avatar'] = $user['avatar'] ?? null;
        $_SESSION['subscription_type'] = $user['subscription_type'] ?? 'free';
        $_SESSION['credits'] = $user['credits'] ?? 0;

        return true;
    } catch (Exception $e) {
        error_log("Session refresh error: " . $e->getMessage());
        return false;
    }
}

/**
 * Require user to be logged in (redirect if not)
 * 
 * @param string $redirectUrl URL to redirect to if not logged in
 */
function requireLogin($redirectUrl = 'auth.php') {
    if (!isSessionValid()) {
        header("Location: $redirectUrl");
        exit();
    }
}

/**
 * Require user to be logged out (redirect if logged in)
 * 
 * @param string $redirectUrl URL to redirect to if logged in
 */
function requireLogout($redirectUrl = 'index.php') {
    if (isSessionValid()) {
        header("Location: $redirectUrl");
        exit();
    }
}

/**
 * Get user's display name (DJ name or username)
 * 
 * @return string Display name
 */
function getUserDisplayName() {
    $user = getCurrentUser();
    if (!$user) {
        return '';
    }
    
    return !empty($user['dj_name']) ? $user['dj_name'] : $user['username'];
}

/**
 * Get user's avatar URL or default
 * 
 * @return string Avatar URL
 */
function getUserAvatar() {
    $user = getCurrentUser();
    if (!$user || empty($user['avatar'])) {
        return 'https://ui-avatars.com/api/?name=' . urlencode(getUserDisplayName()) . '&background=4ade80&color=121212&size=40';
    }
    
    return $user['avatar'];
}

/**
 * Check if user has specific subscription type
 * 
 * @param string $type Subscription type to check
 * @return bool True if user has the subscription type
 */
function hasSubscription($type) {
    $user = getCurrentUser();
    if (!$user) {
        return false;
    }
    
    return $user['subscription_type'] === $type;
}

/**
 * Check if user is premium (premium or pro)
 * 
 * @return bool True if user has premium subscription
 */
function isPremiumUser() {
    return hasSubscription('premium') || hasSubscription('pro');
}

/**
 * Get flash message from session
 * 
 * @param string $key Message key
 * @return string|null Flash message or null
 */
function getFlashMessage($key = 'message') {
    if (isset($_SESSION['flash'][$key])) {
        $message = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $message;
    }
    return null;
}

/**
 * Set flash message in session
 * 
 * @param string $message Message to set
 * @param string $type Message type (success, error, info, warning)
 * @param string $key Message key
 */
function setFlashMessage($message, $type = 'info', $key = 'message') {
    $_SESSION['flash'][$key] = [
        'message' => $message,
        'type' => $type
    ];
}

/**
 * Generate CSRF token
 * 
 * @return string CSRF token
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 * 
 * @param string $token Token to verify
 * @return bool True if token is valid
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>
