<?php
/**
 * Authentication Test Script
 * 
 * This script tests the authentication system and database connectivity
 */

// Include required files
require_once 'config/database.php';
require_once 'config/session.php';

// Set content type
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentication Test - Bossman Edits</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .test-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: var(--bg-secondary);
            border-radius: 12px;
            box-shadow: var(--card-shadow);
        }
        .test-section {
            margin-bottom: 30px;
            padding: 20px;
            background-color: var(--bg-accent);
            border-radius: 8px;
        }
        .test-result {
            padding: 10px;
            margin: 10px 0;
            border-radius: 6px;
            font-family: monospace;
        }
        .success {
            background-color: rgba(74, 222, 128, 0.2);
            color: var(--accent-blue);
            border: 1px solid var(--accent-blue);
        }
        .error {
            background-color: rgba(236, 72, 153, 0.2);
            color: var(--accent-red);
            border: 1px solid var(--accent-red);
        }
        .info {
            background-color: rgba(59, 130, 246, 0.2);
            color: var(--accent-green);
            border: 1px solid var(--accent-green);
        }
        .test-button {
            background-color: var(--accent-blue);
            color: var(--bg-primary);
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            margin: 5px;
        }
        .test-button:hover {
            background-color: var(--accent-green);
        }
    </style>
</head>
<body>
    <?php include 'components/header.php'; ?>
    
    <div class="test-container">
        <h1 style="color: var(--accent-blue); margin-bottom: 30px;">Authentication System Test</h1>
        
        <!-- Database Connection Test -->
        <div class="test-section">
            <h2>Database Connection Test</h2>
            <?php
            try {
                $dbTest = testDBConnection();
                if ($dbTest) {
                    echo '<div class="test-result success">✓ Database connection successful</div>';
                    
                    // Test user count
                    $userCount = fetchRow("SELECT COUNT(*) as count FROM users");
                    echo '<div class="test-result info">Total users in database: ' . $userCount['count'] . '</div>';
                    
                    // Test admin user count
                    $adminCount = fetchRow("SELECT COUNT(*) as count FROM admin_users");
                    echo '<div class="test-result info">Total admin users in database: ' . $adminCount['count'] . '</div>';
                } else {
                    echo '<div class="test-result error">✗ Database connection failed</div>';
                }
            } catch (Exception $e) {
                echo '<div class="test-result error">✗ Database error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
            ?>
        </div>
        
        <!-- Session Test -->
        <div class="test-section">
            <h2>Session Management Test</h2>
            <?php
            if (session_status() === PHP_SESSION_ACTIVE) {
                echo '<div class="test-result success">✓ PHP session is active</div>';
                echo '<div class="test-result info">Session ID: ' . session_id() . '</div>';
            } else {
                echo '<div class="test-result error">✗ PHP session is not active</div>';
            }
            
            // Check if user is logged in
            if (isLoggedIn()) {
                $currentUser = getCurrentUser();
                echo '<div class="test-result success">✓ User is logged in</div>';
                echo '<div class="test-result info">Logged in as: ' . htmlspecialchars($currentUser['dj_name']) . ' (' . htmlspecialchars($currentUser['email']) . ')</div>';
                echo '<div class="test-result info">Subscription: ' . htmlspecialchars($currentUser['subscription_type']) . '</div>';
                echo '<div class="test-result info">Credits: ' . $currentUser['credits'] . '</div>';
            } else {
                echo '<div class="test-result info">ℹ User is not logged in</div>';
            }
            ?>
        </div>
        
        <!-- Header Component Test -->
        <div class="test-section">
            <h2>Header Component Test</h2>
            <?php
            if (file_exists('components/header.php')) {
                echo '<div class="test-result success">✓ Header component file exists</div>';
                echo '<div class="test-result info">Header component is loaded above (check navigation bar)</div>';
                
                if (isLoggedIn()) {
                    echo '<div class="test-result success">✓ Header should show profile menu for logged-in user</div>';
                } else {
                    echo '<div class="test-result info">ℹ Header should show login button for guest user</div>';
                }
            } else {
                echo '<div class="test-result error">✗ Header component file not found</div>';
            }
            ?>
        </div>
        
        <!-- API Endpoints Test -->
        <div class="test-section">
            <h2>API Endpoints Test</h2>
            <?php
            $apiFiles = ['api/login.php', 'api/register.php', 'api/logout.php'];
            foreach ($apiFiles as $file) {
                if (file_exists($file)) {
                    echo '<div class="test-result success">✓ ' . $file . ' exists</div>';
                } else {
                    echo '<div class="test-result error">✗ ' . $file . ' not found</div>';
                }
            }
            ?>
        </div>
        
        <!-- Configuration Files Test -->
        <div class="test-section">
            <h2>Configuration Files Test</h2>
            <?php
            $configFiles = ['config/database.php', 'config/session.php'];
            foreach ($configFiles as $file) {
                if (file_exists($file)) {
                    echo '<div class="test-result success">✓ ' . $file . ' exists</div>';
                } else {
                    echo '<div class="test-result error">✗ ' . $file . ' not found</div>';
                }
            }
            ?>
        </div>
        
        <!-- Test Actions -->
        <div class="test-section">
            <h2>Test Actions</h2>
            <p>Use these buttons to test the authentication flow:</p>
            
            <?php if (!isLoggedIn()): ?>
                <button class="test-button" onclick="window.location.href='auth.php'">
                    Go to Login Page
                </button>
            <?php else: ?>
                <button class="test-button" onclick="window.location.href='profile.php'">
                    Go to Profile Page
                </button>
                <button class="test-button" onclick="window.location.href='api/logout.php'">
                    Test Logout
                </button>
            <?php endif; ?>
            
            <button class="test-button" onclick="window.location.href='index.php'">
                Go to Home Page
            </button>
        </div>
        
        <!-- Instructions -->
        <div class="test-section">
            <h2>Testing Instructions</h2>
            <ol style="color: var(--text-primary); line-height: 1.8;">
                <li>Ensure your database server is running and the database 'bossman_edits' exists</li>
                <li>Import the database.sql file to create the required tables</li>
                <li>Check that all tests above show green checkmarks</li>
                <li>Test the registration flow by creating a new account</li>
                <li>Test the login flow with the created account</li>
                <li>Verify that the header shows different content when logged in vs logged out</li>
                <li>Test the logout functionality</li>
                <li>Check that protected pages (like profile.php) redirect to login when not authenticated</li>
            </ol>
        </div>
    </div>
    
    <script>
        // Auto-refresh every 30 seconds to see session changes
        setTimeout(() => {
            window.location.reload();
        }, 30000);
    </script>
</body>
</html>
