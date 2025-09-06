<?php
/**
 * Complete Authentication Flow Test
 * 
 * This page tests the entire authentication system integration
 */

// Include session management
require_once 'config/session.php';
require_once 'config/database.php';

// Get current user data
$currentUser = getCurrentUser();
$isLoggedIn = isLoggedIn();

// Test database connectivity
$dbConnected = false;
$userCount = 0;
try {
    $dbConnected = testDBConnection();
    if ($dbConnected) {
        $result = fetchRow("SELECT COUNT(*) as count FROM users");
        $userCount = $result['count'];
    }
} catch (Exception $e) {
    $dbConnected = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Authentication Test - Bossman Edits</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .test-container {
            max-width: 1000px;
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
        .status {
            padding: 12px;
            margin: 10px 0;
            border-radius: 6px;
            font-weight: 500;
        }
        .success { background-color: rgba(74, 222, 128, 0.2); color: var(--accent-blue); border: 1px solid var(--accent-blue); }
        .error { background-color: rgba(236, 72, 153, 0.2); color: var(--accent-red); border: 1px solid var(--accent-red); }
        .warning { background-color: rgba(245, 158, 11, 0.2); color: var(--accent-orange); border: 1px solid var(--accent-orange); }
        .info { background-color: rgba(59, 130, 246, 0.2); color: var(--accent-green); border: 1px solid var(--accent-green); }
        .test-button {
            background-color: var(--accent-blue);
            color: var(--bg-primary);
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            margin: 5px;
            text-decoration: none;
            display: inline-block;
        }
        .test-button:hover { background-color: var(--accent-green); }
        .nav-test { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 15px; }
        .user-info { background-color: var(--bg-primary); padding: 15px; border-radius: 6px; margin: 15px 0; }
        .user-info h4 { color: var(--text-primary); margin-bottom: 10px; }
        .user-info p { color: var(--text-secondary); margin: 5px 0; }
    </style>
</head>
<body>
    <?php include 'components/header.php'; ?>
    
    <div class="test-container">
        <h1 style="color: var(--accent-blue); margin-bottom: 30px;">
            <i class="fas fa-shield-check"></i> Complete Authentication Flow Test
        </h1>
        
        <!-- System Status -->
        <div class="test-section">
            <h2><i class="fas fa-server"></i> System Status</h2>
            <?php if ($dbConnected): ?>
                <div class="status success">✓ Database connection successful</div>
                <div class="status info">ℹ Total users in database: <?php echo $userCount; ?></div>
            <?php else: ?>
                <div class="status error">✗ Database connection failed</div>
            <?php endif; ?>
            
            <?php if (session_status() === PHP_SESSION_ACTIVE): ?>
                <div class="status success">✓ PHP sessions are working</div>
            <?php else: ?>
                <div class="status error">✗ PHP sessions not working</div>
            <?php endif; ?>
            
            <?php if (file_exists('components/header.php')): ?>
                <div class="status success">✓ Header component loaded</div>
            <?php else: ?>
                <div class="status error">✗ Header component missing</div>
            <?php endif; ?>
        </div>
        
        <!-- Authentication Status -->
        <div class="test-section">
            <h2><i class="fas fa-user-shield"></i> Authentication Status</h2>
            <?php if ($isLoggedIn): ?>
                <div class="status success">✓ User is authenticated</div>
                <div class="user-info">
                    <h4>Current User Information:</h4>
                    <p><strong>DJ Name:</strong> <?php echo htmlspecialchars($currentUser['dj_name']); ?></p>
                    <p><strong>Username:</strong> <?php echo htmlspecialchars($currentUser['username']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($currentUser['email']); ?></p>
                    <p><strong>Subscription:</strong> <?php echo htmlspecialchars($currentUser['subscription_type']); ?></p>
                    <p><strong>Credits:</strong> <?php echo $currentUser['credits']; ?></p>
                    <p><strong>Login Time:</strong> <?php echo date('Y-m-d H:i:s', $currentUser['login_time']); ?></p>
                </div>
            <?php else: ?>
                <div class="status info">ℹ User is not authenticated</div>
                <p style="color: var(--text-secondary); margin-top: 10px;">
                    You need to log in to test the complete authentication flow.
                </p>
            <?php endif; ?>
        </div>
        
        <!-- Navigation Test -->
        <div class="test-section">
            <h2><i class="fas fa-compass"></i> Navigation Test</h2>
            <p style="color: var(--text-primary); margin-bottom: 15px;">
                Test all navigation links to ensure they work correctly with authentication:
            </p>
            <div class="nav-test">
                <a href="index.php" class="test-button">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="ai-playlist.php" class="test-button">
                    <i class="fas fa-robot"></i> AI Playlist Maker
                </a>
                <a href="marketplace.php" class="test-button">
                    <i class="fas fa-store"></i> Marketplace
                </a>
                <a href="profile.php" class="test-button">
                    <i class="fas fa-user"></i> Profile <?php echo $isLoggedIn ? '' : '(Login Required)'; ?>
                </a>
                <a href="subscription.php" class="test-button">
                    <i class="fas fa-crown"></i> Subscription
                </a>
            </div>
            
            <?php if ($isLoggedIn): ?>
                <div class="status success" style="margin-top: 15px;">
                    ✓ All pages should be accessible with proper header navigation
                </div>
            <?php else: ?>
                <div class="status warning" style="margin-top: 15px;">
                    ⚠ Profile page will redirect to login. Other pages should show login button in header.
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Header Component Test -->
        <div class="test-section">
            <h2><i class="fas fa-window-maximize"></i> Header Component Test</h2>
            <?php if ($isLoggedIn): ?>
                <div class="status success">✓ Header should show profile menu with user avatar and name</div>
                <div class="status info">ℹ Check the header above - you should see your profile menu</div>
                <div class="status info">ℹ Profile dropdown should contain: Profile, Subscription, Credits, Logout</div>
            <?php else: ?>
                <div class="status info">ℹ Header should show "Login" button</div>
                <div class="status info">ℹ Check the header above - you should see a blue "Login" button</div>
            <?php endif; ?>
        </div>
        
        <!-- Profile Page Test -->
        <div class="test-section">
            <h2><i class="fas fa-id-card"></i> Dynamic Profile Page Test</h2>
            <?php if ($isLoggedIn): ?>
                <div class="status success">✓ Profile page should display your real data</div>
                <a href="profile.php" class="test-button">
                    <i class="fas fa-user"></i> Test Profile Page
                </a>
                <div style="margin-top: 15px;">
                    <h4 style="color: var(--text-primary);">Expected Profile Data:</h4>
                    <ul style="color: var(--text-secondary); margin-left: 20px;">
                        <li>DJ Name: <?php echo htmlspecialchars($currentUser['dj_name']); ?></li>
                        <li>Username: @<?php echo htmlspecialchars($currentUser['username']); ?></li>
                        <li>Email: <?php echo htmlspecialchars($currentUser['email']); ?></li>
                        <li>Subscription: <?php echo htmlspecialchars($currentUser['subscription_type']); ?></li>
                        <li>Credits: <?php echo $currentUser['credits']; ?></li>
                    </ul>
                </div>
            <?php else: ?>
                <div class="status warning">⚠ Profile page requires authentication</div>
                <div class="status info">ℹ Visiting profile.php should redirect to login page</div>
                <a href="profile.php" class="test-button">
                    <i class="fas fa-user"></i> Test Profile Redirect
                </a>
            <?php endif; ?>
        </div>
        
        <!-- Authentication Actions -->
        <div class="test-section">
            <h2><i class="fas fa-key"></i> Authentication Actions</h2>
            <?php if ($isLoggedIn): ?>
                <div class="nav-test">
                    <a href="api/logout.php" class="test-button" style="background-color: var(--accent-red);">
                        <i class="fas fa-sign-out-alt"></i> Test Logout
                    </a>
                    <button class="test-button" onclick="refreshSession()">
                        <i class="fas fa-sync"></i> Refresh Session
                    </button>
                </div>
            <?php else: ?>
                <div class="nav-test">
                    <a href="auth.php" class="test-button">
                        <i class="fas fa-sign-in-alt"></i> Go to Login/Register
                    </a>
                    <a href="setup_database.php" class="test-button">
                        <i class="fas fa-database"></i> Setup Test User
                    </a>
                </div>
                <div style="margin-top: 15px; padding: 15px; background-color: var(--bg-primary); border-radius: 6px;">
                    <h4 style="color: var(--text-primary); margin-bottom: 10px;">Test Credentials:</h4>
                    <p style="color: var(--text-secondary); margin: 5px 0;">Email: test@bossmanedits.com</p>
                    <p style="color: var(--text-secondary); margin: 5px 0;">Password: test123</p>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Test Instructions -->
        <div class="test-section">
            <h2><i class="fas fa-list-check"></i> Complete Test Checklist</h2>
            <ol style="color: var(--text-primary); line-height: 1.8;">
                <li><strong>Database Setup:</strong> Ensure database is connected and has test data</li>
                <li><strong>Registration:</strong> Create a new account or use test credentials</li>
                <li><strong>Login:</strong> Sign in and verify header shows profile menu</li>
                <li><strong>Navigation:</strong> Visit all pages and verify header consistency</li>
                <li><strong>Profile Page:</strong> Check that profile shows real user data</li>
                <li><strong>Session Persistence:</strong> Navigate between pages and verify you stay logged in</li>
                <li><strong>Logout:</strong> Test logout and verify header shows login button</li>
            </ol>
        </div>
    </div>
    
    <script>
        function refreshSession() {
            fetch('api/refresh_session.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Session refreshed successfully!');
                    window.location.reload();
                } else {
                    alert('Session refresh failed: ' + data.message);
                }
            })
            .catch(error => {
                alert('Error refreshing session: ' + error.message);
            });
        }
    </script>
</body>
</html>
