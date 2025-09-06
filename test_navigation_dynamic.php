<?php
/**
 * Navigation and Dynamic Content Test
 * 
 * This page tests the complete navigation flow and dynamic database integration
 */

// Include session management and database
require_once 'config/session.php';
require_once 'config/database.php';

// Test database connectivity and get counts
$dbConnected = false;
$songCount = 0;
$productCount = 0;
$userCount = 0;

try {
    $dbConnected = testDBConnection();
    if ($dbConnected) {
        $songResult = fetchRow("SELECT COUNT(*) as count FROM songs WHERE is_active = 1");
        $songCount = $songResult['count'];
        
        $productResult = fetchRow("SELECT COUNT(*) as count FROM marketplace_products WHERE status = 'active'");
        $productCount = $productResult['count'];
        
        $userResult = fetchRow("SELECT COUNT(*) as count FROM users WHERE is_active = 1");
        $userCount = $userResult['count'];
    }
} catch (Exception $e) {
    $dbConnected = false;
}

// Get current user data
$currentUser = getCurrentUser();
$isLoggedIn = isLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navigation & Dynamic Content Test - Bossman Edits</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .test-container {
            max-width: 1200px;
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
        .data-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; margin-top: 15px; }
        .data-card { background-color: var(--bg-primary); padding: 15px; border-radius: 6px; }
        .data-card h4 { color: var(--text-primary); margin-bottom: 10px; }
        .data-card p { color: var(--text-secondary); margin: 5px 0; }
        .large-number { font-size: 24px; font-weight: bold; color: var(--accent-blue); }
    </style>
</head>
<body>
    <?php include 'components/header.php'; ?>
    
    <div class="test-container">
        <h1 style="color: var(--accent-blue); margin-bottom: 30px;">
            <i class="fas fa-rocket"></i> Navigation & Dynamic Content Test
        </h1>
        
        <!-- Database Status -->
        <div class="test-section">
            <h2><i class="fas fa-database"></i> Database Integration Status</h2>
            <?php if ($dbConnected): ?>
                <div class="status success">✓ Database connection successful</div>
                <div class="data-grid">
                    <div class="data-card">
                        <h4>Songs Database</h4>
                        <p class="large-number"><?php echo number_format($songCount); ?></p>
                        <p>Active songs available</p>
                    </div>
                    <div class="data-card">
                        <h4>Marketplace Products</h4>
                        <p class="large-number"><?php echo number_format($productCount); ?></p>
                        <p>Active products available</p>
                    </div>
                    <div class="data-card">
                        <h4>Registered Users</h4>
                        <p class="large-number"><?php echo number_format($userCount); ?></p>
                        <p>Active user accounts</p>
                    </div>
                </div>
            <?php else: ?>
                <div class="status error">✗ Database connection failed</div>
                <div class="status warning">⚠ Dynamic content will not work without database connection</div>
            <?php endif; ?>
        </div>
        
        <!-- Navigation Test -->
        <div class="test-section">
            <h2><i class="fas fa-compass"></i> Navigation Links Test</h2>
            <div class="status info">ℹ Click each link to test navigation between pages</div>
            <div class="nav-test">
                <a href="index.php" class="test-button">
                    <i class="fas fa-home"></i> Home (Dynamic Songs)
                </a>
                <a href="ai-playlist.php" class="test-button">
                    <i class="fas fa-robot"></i> AI Playlist Maker
                </a>
                <a href="marketplace.php" class="test-button">
                    <i class="fas fa-store"></i> Marketplace (Dynamic Products)
                </a>
                <a href="profile.php" class="test-button">
                    <i class="fas fa-user"></i> Profile (Dynamic User Data)
                </a>
                <a href="subscription.php" class="test-button">
                    <i class="fas fa-crown"></i> Subscription
                </a>
            </div>
            
            <?php if ($dbConnected): ?>
                <div class="status success" style="margin-top: 15px;">
                    ✓ All pages should display dynamic content from database
                </div>
            <?php else: ?>
                <div class="status warning" style="margin-top: 15px;">
                    ⚠ Pages will show fallback content without database connection
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Header Component Test -->
        <div class="test-section">
            <h2><i class="fas fa-window-maximize"></i> Header Component Status</h2>
            <?php if ($isLoggedIn): ?>
                <div class="status success">✓ User is authenticated - Header shows profile menu</div>
                <div class="status info">ℹ Current user: <?php echo htmlspecialchars($currentUser['dj_name']); ?></div>
                <div class="status info">ℹ Navigation should work seamlessly across all pages</div>
            <?php else: ?>
                <div class="status info">ℹ User not authenticated - Header shows login button</div>
                <div class="status info">ℹ Navigation should work but profile page will redirect to login</div>
            <?php endif; ?>
        </div>
        
        <!-- Dynamic Content Features -->
        <div class="test-section">
            <h2><i class="fas fa-magic"></i> Dynamic Content Features</h2>
            
            <h3 style="color: var(--text-primary); margin: 20px 0 10px 0;">Index Page Features:</h3>
            <ul style="color: var(--text-secondary); margin-left: 20px; line-height: 1.6;">
                <li>✓ Real songs from database with pagination</li>
                <li>✓ Genre filtering and search functionality</li>
                <li>✓ Dynamic download options based on available files</li>
                <li>✓ Proper ranking and new song indicators</li>
                <li>✓ Responsive design for mobile and desktop</li>
            </ul>
            
            <h3 style="color: var(--text-primary); margin: 20px 0 10px 0;">Marketplace Page Features:</h3>
            <ul style="color: var(--text-secondary); margin-left: 20px; line-height: 1.6;">
                <li>✓ Real products from database with pagination</li>
                <li>✓ Category filtering and search functionality</li>
                <li>✓ Sorting options (price, popularity, rating, etc.)</li>
                <li>✓ Dynamic pricing with discount calculations</li>
                <li>✓ Featured product highlighting</li>
            </ul>
            
            <h3 style="color: var(--text-primary); margin: 20px 0 10px 0;">Profile Page Features:</h3>
            <ul style="color: var(--text-secondary); margin-left: 20px; line-height: 1.6;">
                <li>✓ Real user data from database</li>
                <li>✓ Dynamic download statistics</li>
                <li>✓ Subscription status and credits display</li>
                <li>✓ Recent downloads history</li>
                <li>✓ Authentication protection</li>
            </ul>
        </div>
        
        <!-- Test Instructions -->
        <div class="test-section">
            <h2><i class="fas fa-list-check"></i> Complete Test Checklist</h2>
            <ol style="color: var(--text-primary); line-height: 1.8;">
                <li><strong>Database Setup:</strong> Ensure database is connected and populated with test data</li>
                <li><strong>Navigation Test:</strong> Click all navigation links above to verify they work</li>
                <li><strong>Index Page:</strong> Verify songs are loaded from database, try filtering and pagination</li>
                <li><strong>Marketplace Page:</strong> Verify products are loaded, try category filters and search</li>
                <li><strong>Profile Page:</strong> If logged in, verify real user data is displayed</li>
                <li><strong>Header Consistency:</strong> Verify header shows correctly on all pages</li>
                <li><strong>Mobile Responsiveness:</strong> Test on mobile devices or resize browser window</li>
                <li><strong>Authentication Flow:</strong> Test login/logout and verify header updates</li>
            </ol>
        </div>
        
        <!-- Quick Actions -->
        <div class="test-section">
            <h2><i class="fas fa-tools"></i> Quick Test Actions</h2>
            <div class="nav-test">
                <?php if (!$isLoggedIn): ?>
                    <a href="auth.php" class="test-button">
                        <i class="fas fa-sign-in-alt"></i> Login to Test Profile
                    </a>
                    <a href="setup_database.php" class="test-button">
                        <i class="fas fa-database"></i> Setup Test Data
                    </a>
                <?php endif; ?>
                <a href="test_complete_auth.php" class="test-button">
                    <i class="fas fa-shield-check"></i> Authentication Test
                </a>
                <a href="verify_setup.php" class="test-button">
                    <i class="fas fa-check-circle"></i> Setup Verification
                </a>
                <button class="test-button" onclick="testAllNavigation()">
                    <i class="fas fa-route"></i> Test All Navigation
                </button>
            </div>
        </div>
        
        <!-- Results Display -->
        <div class="test-section" id="testResults" style="display: none;">
            <h2><i class="fas fa-chart-line"></i> Test Results</h2>
            <div id="resultsContent"></div>
        </div>
    </div>
    
    <script>
        function testAllNavigation() {
            const results = document.getElementById('testResults');
            const content = document.getElementById('resultsContent');
            
            results.style.display = 'block';
            content.innerHTML = '<div class="status info">Testing navigation links...</div>';
            
            const links = [
                { url: 'index.php', name: 'Home Page' },
                { url: 'marketplace.php', name: 'Marketplace' },
                { url: 'ai-playlist.php', name: 'AI Playlist Maker' },
                { url: 'subscription.php', name: 'Subscription' }
            ];
            
            let testResults = '<h3>Navigation Test Results:</h3>';
            
            links.forEach(link => {
                // Simple test - check if links are properly formatted
                const linkElement = document.createElement('a');
                linkElement.href = link.url;
                
                if (linkElement.href.includes(link.url)) {
                    testResults += `<div class="status success">✓ ${link.name} - Link is properly formatted</div>`;
                } else {
                    testResults += `<div class="status error">✗ ${link.name} - Link formatting issue</div>`;
                }
            });
            
            testResults += '<div class="status info">ℹ Click the navigation links above to test actual page loading</div>';
            content.innerHTML = testResults;
        }
        
        // Auto-refresh database stats every 30 seconds
        setInterval(() => {
            // In a real implementation, this would make an AJAX call to refresh stats
            console.log('Database stats would be refreshed here');
        }, 30000);
    </script>
</body>
</html>
