<?php
/**
 * Database Setup Script
 * 
 * This script helps set up the database for testing the authentication system
 */

// Include database configuration
require_once 'config/database.php';

// Set content type
header('Content-Type: text/html; charset=UTF-8');

// Check if setup is requested
$setupRequested = isset($_POST['setup']) && $_POST['setup'] === 'true';
$testDataRequested = isset($_POST['test_data']) && $_POST['test_data'] === 'true';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - Bossman Edits</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .setup-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: var(--bg-secondary);
            border-radius: 12px;
            box-shadow: var(--card-shadow);
        }
        .setup-section {
            margin-bottom: 30px;
            padding: 20px;
            background-color: var(--bg-accent);
            border-radius: 8px;
        }
        .result {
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
        .warning {
            background-color: rgba(245, 158, 11, 0.2);
            color: var(--accent-orange);
            border: 1px solid var(--accent-orange);
        }
        .setup-button {
            background-color: var(--accent-blue);
            color: var(--bg-primary);
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            margin: 10px 5px;
        }
        .setup-button:hover {
            background-color: var(--accent-green);
        }
        .danger-button {
            background-color: var(--accent-red);
        }
        .danger-button:hover {
            background-color: #dc2626;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <h1 style="color: var(--accent-blue); margin-bottom: 30px;">Database Setup</h1>
        
        <?php if ($setupRequested): ?>
            <div class="setup-section">
                <h2>Database Setup Results</h2>
                <?php
                try {
                    // Read and execute the database.sql file
                    $sqlFile = 'database.sql';
                    if (!file_exists($sqlFile)) {
                        throw new Exception("Database SQL file not found: $sqlFile");
                    }
                    
                    $sql = file_get_contents($sqlFile);
                    if ($sql === false) {
                        throw new Exception("Could not read database SQL file");
                    }
                    
                    // Split SQL into individual statements
                    $statements = array_filter(array_map('trim', explode(';', $sql)));
                    
                    $pdo = getDBConnection();
                    $successCount = 0;
                    $errorCount = 0;
                    
                    foreach ($statements as $statement) {
                        if (empty($statement) || strpos($statement, '--') === 0) {
                            continue;
                        }
                        
                        try {
                            $pdo->exec($statement);
                            $successCount++;
                        } catch (PDOException $e) {
                            // Ignore "table already exists" errors
                            if (strpos($e->getMessage(), 'already exists') === false) {
                                echo '<div class="result error">Error executing statement: ' . htmlspecialchars($e->getMessage()) . '</div>';
                                $errorCount++;
                            }
                        }
                    }
                    
                    echo '<div class="result success">✓ Database setup completed</div>';
                    echo '<div class="result success">✓ Executed ' . $successCount . ' SQL statements successfully</div>';
                    
                    if ($errorCount > 0) {
                        echo '<div class="result warning">⚠ ' . $errorCount . ' statements had errors (may be normal if tables already exist)</div>';
                    }
                    
                } catch (Exception $e) {
                    echo '<div class="result error">✗ Setup failed: ' . htmlspecialchars($e->getMessage()) . '</div>';
                }
                ?>
            </div>
        <?php endif; ?>
        
        <?php if ($testDataRequested): ?>
            <div class="setup-section">
                <h2>Test Data Creation Results</h2>
                <?php
                try {
                    // Create a test user for authentication testing
                    $testEmail = 'test@bossmanedits.com';
                    $testUsername = 'testuser';
                    $testDjName = 'DJ Test';
                    $testPassword = 'test123';
                    
                    // Check if test user already exists
                    $existingUser = fetchRow("SELECT id FROM users WHERE email = ?", [$testEmail]);
                    
                    if ($existingUser) {
                        echo '<div class="result warning">⚠ Test user already exists</div>';
                    } else {
                        // Create test user
                        $hashedPassword = hashPassword($testPassword);
                        $referralCode = 'TEST' . rand(1000, 9999);
                        
                        $userId = insertRecord(
                            "INSERT INTO users (username, email, password_hash, dj_name, subscription_type, credits, referral_code, email_verified, is_active) 
                             VALUES (?, ?, ?, ?, 'premium', 100, ?, 1, 1)",
                            [$testUsername, $testEmail, $hashedPassword, $testDjName, $referralCode]
                        );
                        
                        if ($userId) {
                            echo '<div class="result success">✓ Test user created successfully</div>';
                            echo '<div class="result success">Email: ' . $testEmail . '</div>';
                            echo '<div class="result success">Password: ' . $testPassword . '</div>';
                            echo '<div class="result success">DJ Name: ' . $testDjName . '</div>';
                            echo '<div class="result success">Subscription: Premium</div>';
                            echo '<div class="result success">Credits: 100</div>';
                        } else {
                            echo '<div class="result error">✗ Failed to create test user</div>';
                        }
                    }
                    
                } catch (Exception $e) {
                    echo '<div class="result error">✗ Test data creation failed: ' . htmlspecialchars($e->getMessage()) . '</div>';
                }
                ?>
            </div>
        <?php endif; ?>
        
        <!-- Database Status -->
        <div class="setup-section">
            <h2>Database Status</h2>
            <?php
            try {
                $dbTest = testDBConnection();
                if ($dbTest) {
                    echo '<div class="result success">✓ Database connection successful</div>';
                    
                    // Check if tables exist
                    $tables = ['users', 'admin_users', 'songs', 'marketplace_products'];
                    foreach ($tables as $table) {
                        try {
                            $result = fetchRow("SELECT COUNT(*) as count FROM $table");
                            echo '<div class="result success">✓ Table "' . $table . '" exists (' . $result['count'] . ' records)</div>';
                        } catch (Exception $e) {
                            echo '<div class="result error">✗ Table "' . $table . '" does not exist or is not accessible</div>';
                        }
                    }
                } else {
                    echo '<div class="result error">✗ Database connection failed</div>';
                    echo '<div class="result warning">Please check your database configuration in config/database.php</div>';
                }
            } catch (Exception $e) {
                echo '<div class="result error">✗ Database error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
            ?>
        </div>
        
        <!-- Setup Actions -->
        <div class="setup-section">
            <h2>Setup Actions</h2>
            <p style="color: var(--text-primary); margin-bottom: 20px;">
                Use these buttons to set up your database for testing the authentication system.
            </p>
            
            <form method="post" style="display: inline;">
                <input type="hidden" name="setup" value="true">
                <button type="submit" class="setup-button">
                    Run Database Setup
                </button>
            </form>
            
            <form method="post" style="display: inline;">
                <input type="hidden" name="test_data" value="true">
                <button type="submit" class="setup-button">
                    Create Test User
                </button>
            </form>
            
            <button class="setup-button" onclick="window.location.href='test_auth.php'">
                Go to Auth Test
            </button>
            
            <button class="setup-button" onclick="window.location.href='index.php'">
                Go to Home Page
            </button>
        </div>
        
        <!-- Instructions -->
        <div class="setup-section">
            <h2>Setup Instructions</h2>
            <ol style="color: var(--text-primary); line-height: 1.8;">
                <li><strong>Database Configuration:</strong> Make sure your database settings in <code>config/database.php</code> are correct</li>
                <li><strong>Database Server:</strong> Ensure your MySQL/MariaDB server is running</li>
                <li><strong>Database Creation:</strong> Create a database named 'bossman_edits' if it doesn't exist</li>
                <li><strong>Run Setup:</strong> Click "Run Database Setup" to create all required tables</li>
                <li><strong>Create Test User:</strong> Click "Create Test User" to add a test account for authentication testing</li>
                <li><strong>Test Authentication:</strong> Go to "Auth Test" to verify everything is working</li>
            </ol>
            
            <div class="result warning" style="margin-top: 20px;">
                <strong>Note:</strong> This setup script should only be used in development environments. 
                Remove or secure this file before deploying to production.
            </div>
        </div>
    </div>
</body>
</html>
