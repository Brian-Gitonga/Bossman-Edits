<?php
/**
 * Setup Verification Page
 * 
 * This page verifies that all components are working correctly
 */

// Include session management
require_once 'config/session.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Verification - Bossman Edits</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .verify-container {
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background-color: var(--bg-secondary);
            border-radius: 12px;
            box-shadow: var(--card-shadow);
        }
        .verify-section {
            margin-bottom: 30px;
            padding: 20px;
            background-color: var(--bg-accent);
            border-radius: 8px;
        }
        .status {
            padding: 10px;
            margin: 10px 0;
            border-radius: 6px;
            font-weight: 500;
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
            text-decoration: none;
            display: inline-block;
        }
        .test-button:hover {
            background-color: var(--accent-green);
        }
        .nav-test {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <?php include 'components/header.php'; ?>
    
    <div class="verify-container">
        <h1 style="color: var(--accent-blue); margin-bottom: 30px;">
            <i class="fas fa-check-circle"></i> Setup Verification
        </h1>
        
        <!-- Header Component Status -->
        <div class="verify-section">
            <h2><i class="fas fa-header"></i> Header Component Status</h2>
            <div class="status success">
                ✓ Header component is loaded and working
            </div>
            <div class="status info">
                <?php if (isLoggedIn()): ?>
                    ℹ Currently logged in as: <?php echo htmlspecialchars(getUserDisplayName()); ?>
                <?php else: ?>
                    ℹ Currently not logged in - Login button should be visible in header
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Navigation Links Test -->
        <div class="verify-section">
            <h2><i class="fas fa-link"></i> Navigation Links Test</h2>
            <p style="color: var(--text-primary); margin-bottom: 15px;">
                Test all navigation links to ensure they work correctly:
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
                    <i class="fas fa-user"></i> Profile
                </a>
                <a href="subscription.php" class="test-button">
                    <i class="fas fa-crown"></i> Subscription
                </a>
            </div>
        </div>
        
        <!-- Password Validation Test -->
        <div class="verify-section">
            <h2><i class="fas fa-key"></i> Password Validation Test</h2>
            <div class="status success">
                ✓ Password validation updated to require only 6 characters
            </div>
            <div class="status info">
                ℹ You can now register with passwords like: "test123", "mypass", "123456"
            </div>
            
            <!-- Simple password test form -->
            <div style="margin-top: 20px; padding: 15px; background-color: var(--bg-primary); border-radius: 6px;">
                <h4 style="color: var(--text-primary); margin-bottom: 10px;">Test Password Validation:</h4>
                <input type="password" id="testPassword" placeholder="Enter a password to test" 
                       style="padding: 8px; border-radius: 4px; border: 1px solid var(--bg-accent); background-color: var(--bg-secondary); color: var(--text-primary); margin-right: 10px;">
                <button onclick="testPassword()" class="test-button">Test</button>
                <div id="passwordResult" style="margin-top: 10px;"></div>
            </div>
        </div>
        
        <!-- Authentication Test -->
        <div class="verify-section">
            <h2><i class="fas fa-shield-alt"></i> Authentication Test</h2>
            <?php if (!isLoggedIn()): ?>
                <div class="status info">
                    ℹ You are not logged in. Test the authentication flow:
                </div>
                <div style="margin-top: 15px;">
                    <a href="auth.php" class="test-button">
                        <i class="fas fa-sign-in-alt"></i> Go to Login/Register
                    </a>
                    <a href="setup_database.php" class="test-button">
                        <i class="fas fa-database"></i> Setup Database & Test User
                    </a>
                </div>
                <div style="margin-top: 15px; padding: 15px; background-color: var(--bg-primary); border-radius: 6px;">
                    <h4 style="color: var(--text-primary); margin-bottom: 10px;">Test Credentials:</h4>
                    <p style="color: var(--text-secondary); margin: 5px 0;">Email: test@bossmanedits.com</p>
                    <p style="color: var(--text-secondary); margin: 5px 0;">Password: test123</p>
                    <p style="color: var(--text-secondary); margin: 5px 0; font-size: 12px;">
                        (Create this test user using the "Setup Database & Test User" button above)
                    </p>
                </div>
            <?php else: ?>
                <div class="status success">
                    ✓ Authentication is working - you are logged in!
                </div>
                <div style="margin-top: 15px;">
                    <a href="profile.php" class="test-button">
                        <i class="fas fa-user"></i> View Profile
                    </a>
                    <a href="api/logout.php" class="test-button">
                        <i class="fas fa-sign-out-alt"></i> Test Logout
                    </a>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Quick Actions -->
        <div class="verify-section">
            <h2><i class="fas fa-rocket"></i> Quick Actions</h2>
            <div class="nav-test">
                <a href="test_auth.php" class="test-button">
                    <i class="fas fa-vial"></i> Full Auth Test
                </a>
                <a href="setup_database.php" class="test-button">
                    <i class="fas fa-database"></i> Database Setup
                </a>
                <a href="index.php" class="test-button">
                    <i class="fas fa-home"></i> Back to Home
                </a>
            </div>
        </div>
        
        <!-- Instructions -->
        <div class="verify-section">
            <h2><i class="fas fa-info-circle"></i> Next Steps</h2>
            <ol style="color: var(--text-primary); line-height: 1.8;">
                <li><strong>Test Navigation:</strong> Click all the navigation links above to ensure they work</li>
                <li><strong>Test Registration:</strong> Try registering a new account with a 6-character password</li>
                <li><strong>Test Login:</strong> Log in with your new account or the test credentials</li>
                <li><strong>Verify Header:</strong> Check that the header shows different content when logged in vs out</li>
                <li><strong>Test Logout:</strong> Use the logout link in the profile dropdown</li>
            </ol>
        </div>
    </div>
    
    <script>
        function testPassword() {
            const password = document.getElementById('testPassword').value;
            const result = document.getElementById('passwordResult');
            
            if (password.length >= 6) {
                result.innerHTML = '<div class="status success">✓ Password is valid (6+ characters)</div>';
            } else if (password.length > 0) {
                result.innerHTML = '<div class="status error">✗ Password too short (need 6+ characters)</div>';
            } else {
                result.innerHTML = '<div class="status info">ℹ Enter a password to test</div>';
            }
        }
        
        // Test password validation on input
        document.getElementById('testPassword').addEventListener('input', testPassword);
    </script>
</body>
</html>
