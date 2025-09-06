<?php
// Include session management and require login
require_once 'config/session.php';
require_once 'config/database.php';

// Require user to be logged in to access profile
requireLogin('auth.php');

// Get current user data
$currentUser = getCurrentUser();
if (!$currentUser) {
    header('Location: auth.php');
    exit();
}

// Get detailed user data from database
try {
    $userDetails = fetchRow(
        "SELECT u.*,
                COUNT(d.id) as total_downloads,
                COUNT(CASE WHEN d.created_at >= DATE_SUB(NOW(), INTERVAL 1 MONTH) THEN 1 END) as monthly_downloads,
                COUNT(CASE WHEN d.created_at >= CURDATE() THEN 1 END) as daily_downloads,
                DATEDIFF(NOW(), u.created_at) as days_active
         FROM users u
         LEFT JOIN downloads d ON u.id = d.user_id
         WHERE u.id = ?
         GROUP BY u.id",
        [$currentUser['id']]
    );

    if (!$userDetails) {
        // Fallback to session data if database query fails
        $userDetails = $currentUser;
        $userDetails['total_downloads'] = 0;
        $userDetails['monthly_downloads'] = 0;
        $userDetails['daily_downloads'] = 0;
        $userDetails['days_active'] = 0;
    }

    // Calculate years active
    $yearsActive = max(1, round($userDetails['days_active'] / 365, 1));

    // Get recent downloads
    $recentDownloads = fetchAll(
        "SELECT d.*, s.title, s.artist, s.cover_image, sf.file_type
         FROM downloads d
         JOIN songs s ON d.song_id = s.id
         JOIN song_files sf ON d.file_id = sf.id
         WHERE d.user_id = ?
         ORDER BY d.created_at DESC
         LIMIT 10",
        [$currentUser['id']]
    );

} catch (Exception $e) {
    error_log("Profile page error: " . $e->getMessage());
    // Use session data as fallback
    $userDetails = $currentUser;
    $userDetails['total_downloads'] = 0;
    $userDetails['monthly_downloads'] = 0;
    $userDetails['daily_downloads'] = 0;
    $yearsActive = 1;
    $recentDownloads = [];
}

// Helper function to format time ago
function timeAgo($datetime) {
    $time = time() - strtotime($datetime);

    if ($time < 60) return 'just now';
    if ($time < 3600) return floor($time/60) . ' minutes ago';
    if ($time < 86400) return floor($time/3600) . ' hours ago';
    if ($time < 2592000) return floor($time/86400) . ' days ago';
    if ($time < 31536000) return floor($time/2592000) . ' months ago';
    return floor($time/31536000) . ' years ago';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Bossman Edits</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="profile.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'components/header.php'; ?>

    <!-- Profile Content -->
    <main class="profile-main">
        <div class="profile-container">
            <!-- Profile Header -->
            <div class="profile-header">
                <div class="profile-avatar">
                    <img src="<?php echo htmlspecialchars($userDetails['avatar'] ?? getUserAvatar()); ?>" alt="Profile Avatar" class="avatar-img">
                    <button class="avatar-edit-btn" onclick="editAvatar()">
                        <i class="fas fa-camera"></i>
                    </button>
                </div>
                <div class="profile-info">
                    <h1 class="profile-name" id="profileName"><?php echo htmlspecialchars($userDetails['dj_name'] ?? $userDetails['username']); ?></h1>
                    <p class="profile-username" id="profileUsername">@<?php echo htmlspecialchars($userDetails['username']); ?></p>
                    <p class="profile-email"><?php echo htmlspecialchars($userDetails['email']); ?></p>
                    <p class="profile-bio"><?php echo htmlspecialchars($userDetails['bio'] ?? 'Music enthusiast and DJ. Downloading the best tracks from Bossman Edits.'); ?></p>
                    <div class="profile-actions">
                        <button class="edit-profile-btn" onclick="editProfile()">
                            <i class="fas fa-edit"></i>
                            Edit Profile
                        </button>
                        <a href="api/logout.php" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </a>
                    </div>
                    <div class="profile-stats">
                        <div class="stat-item">
                            <span class="stat-number"><?php echo number_format($userDetails['total_downloads']); ?></span>
                            <span class="stat-label">Total Downloads</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number"><?php echo number_format($userDetails['monthly_downloads']); ?></span>
                            <span class="stat-label">This Month</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number"><?php echo $yearsActive; ?></span>
                            <span class="stat-label">Years Active</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Subscription Section -->
            <div class="subscription-section">
                <div class="subscription-card">
                    <div class="subscription-header">
                        <h2 class="subscription-title">Download Credits</h2>
                        <div class="subscription-badge <?php echo strtolower($userDetails['subscription_type']); ?>">
                            <?php echo strtoupper($userDetails['subscription_type']); ?>
                        </div>
                    </div>
                    <div class="credits-info">
                        <div class="credits-main">
                            <span class="credits-number"><?php echo number_format($userDetails['credits']); ?></span>
                            <span class="credits-label">Credits Remaining</span>
                        </div>
                        <div class="credits-details">
                            <div class="credit-item">
                                <span class="credit-type">Downloads this month</span>
                                <span class="credit-count"><?php echo number_format($userDetails['monthly_downloads']); ?></span>
                            </div>
                            <div class="credit-item">
                                <span class="credit-type">Downloads today</span>
                                <span class="credit-count"><?php echo number_format($userDetails['daily_downloads']); ?></span>
                            </div>
                            <div class="credit-item">
                                <span class="credit-type">Plan type</span>
                                <span class="credit-count"><?php echo ucfirst($userDetails['subscription_type']); ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="subscription-actions">
                        <button class="btn-primary" onclick="window.location.href='subscription.php'">Buy More Credits</button>
                        <?php if ($userDetails['subscription_type'] === 'free'): ?>
                            <button class="btn-secondary" onclick="window.location.href='subscription.php'">Upgrade Plan</button>
                        <?php endif; ?>
                    </div>
                    <div class="subscription-renewal">
                        <?php if ($userDetails['subscription_expires']): ?>
                            <p>Next renewal: <strong><?php echo date('F j, Y', strtotime($userDetails['subscription_expires'])); ?></strong></p>
                        <?php endif; ?>
                        <p class="plan-info">
                            <?php
                            switch($userDetails['subscription_type']) {
                                case 'free':
                                    echo 'Free plan includes 10 credits/month';
                                    break;
                                case 'premium':
                                    echo 'Premium plan includes 500 credits/month + unlimited streaming';
                                    break;
                                case 'pro':
                                    echo 'Pro plan includes unlimited credits + priority support';
                                    break;
                            }
                            ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Profile Tabs -->
            <div class="profile-tabs">
                <div class="tab-nav">
                    <button class="tab-btn active" data-tab="downloads">Download History</button>
                    <button class="tab-btn" data-tab="favorites">Favorites</button>
                    <button class="tab-btn" data-tab="settings">Account Settings</button>
                </div>

                <!-- Downloads Tab -->
                <div class="tab-content active" id="downloads">
                    <div class="download-history">
                        <?php if (empty($recentDownloads)): ?>
                            <div class="no-downloads">
                                <i class="fas fa-download" style="font-size: 48px; color: var(--text-secondary); margin-bottom: 20px;"></i>
                                <h3>No Downloads Yet</h3>
                                <p>Start exploring our music collection and download your favorite tracks!</p>
                                <a href="index.php" class="btn-primary">Browse Music</a>
                            </div>
                        <?php else: ?>
                            <?php foreach ($recentDownloads as $download): ?>
                                <div class="download-item">
                                    <img src="<?php echo htmlspecialchars($download['cover_image'] ?? 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=50&h=50&fit=crop'); ?>"
                                         alt="<?php echo htmlspecialchars($download['title']); ?>" class="download-cover">
                                    <div class="download-info">
                                        <h4 class="download-title"><?php echo htmlspecialchars($download['title']); ?></h4>
                                        <p class="download-artist">by <?php echo htmlspecialchars($download['artist']); ?></p>
                                        <p class="download-date">Downloaded <?php echo timeAgo($download['created_at']); ?></p>
                                        <p class="download-credits">Cost: <?php echo $download['credits_used'] ?? 1; ?> credits</p>
                                    </div>
                                    <div class="download-type">
                                        <span class="type-badge <?php echo strtolower($download['file_type']); ?>">
                                            <?php echo ucfirst($download['file_type']); ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                            <div class="download-info">
                                <h4 class="download-title">Electronic Dreams</h4>
                                <p class="download-artist">by DJ Snake x Diplo</p>
                                <p class="download-date">Downloaded 3 days ago</p>
                                <p class="download-credits">Cost: 4 credits</p>
                            </div>
                            <div class="download-type">
                                <span class="type-badge acapella">Acapella</span>
                            </div>
                        </div>

                        <div class="download-item">
                            <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=50&h=50&fit=crop" alt="Track" class="download-cover">
                            <div class="download-info">
                                <h4 class="download-title">Bass Drop Anthem</h4>
                                <p class="download-artist">by Skrillex x Marshmello</p>
                                <p class="download-date">Downloaded 1 week ago</p>
                                <p class="download-credits">Cost: 5 credits</p>
                            </div>
                            <div class="download-type">
                                <span class="type-badge extended">Extended</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Favorites Tab -->
                <div class="tab-content" id="favorites">
                    <div class="favorites-grid">
                        <p class="empty-state">No favorites yet. Start exploring and add tracks to your favorites!</p>
                    </div>
                </div>

                <!-- Settings Tab -->
                <div class="tab-content" id="settings">
                    <div class="settings-form">
                        <div class="setting-group">
                            <label class="setting-label">Display Name</label>
                            <input type="text" class="setting-input" value="DJ Maestro">
                        </div>
                        <div class="setting-group">
                            <label class="setting-label">Email</label>
                            <input type="email" class="setting-input" value="djmaestro@example.com">
                        </div>
                        <div class="setting-group">
                            <label class="setting-label">Bio</label>
                            <textarea class="setting-textarea" rows="3">Professional DJ & Music Producer from Tanzania. Specializing in Afrobeat, Electronic, and House music.</textarea>
                        </div>
                        <div class="setting-group">
                            <label class="setting-label">Notification Preferences</label>
                            <div class="checkbox-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" checked> Email notifications
                                </label>
                                <label class="checkbox-label">
                                    <input type="checkbox" checked> New releases
                                </label>
                                <label class="checkbox-label">
                                    <input type="checkbox"> Marketing emails
                                </label>
                            </div>
                        </div>
                        <button class="btn-primary">Save Changes</button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3 class="footer-title">Company</h3>
                    <ul class="footer-links">
                        <li><a href="#" class="footer-link">About</a></li>
                        <li><a href="#" class="footer-link">Jobs</a></li>
                        <li><a href="#" class="footer-link">For the Record</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3 class="footer-title">Communities</h3>
                    <ul class="footer-links">
                        <li><a href="#" class="footer-link">For Artists</a></li>
                        <li><a href="#" class="footer-link">Developers</a></li>
                        <li><a href="#" class="footer-link">Advertising</a></li>
                        <li><a href="#" class="footer-link">Investors</a></li>
                        <li><a href="#" class="footer-link">Vendors</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3 class="footer-title">Useful Links</h3>
                    <ul class="footer-links">
                        <li><a href="#" class="footer-link">Support</a></li>
                        <li><a href="#" class="footer-link">Free Mobile App</a></li>
                        <li><a href="#" class="footer-link">Consumer Rights</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3 class="footer-title">Bossman Edits Plans</h3>
                    <ul class="footer-links">
                        <li><a href="#" class="footer-link">Premium Individual</a></li>
                        <li><a href="#" class="footer-link">Premium Duo</a></li>
                        <li><a href="#" class="footer-link">Premium Family</a></li>
                        <li><a href="#" class="footer-link">Premium Student</a></li>
                        <li><a href="#" class="footer-link">Bossman Free</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-social">
                <div class="social-links">
                    <a href="#" class="social-link" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="Facebook">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="YouTube">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="TikTok">
                        <i class="fab fa-tiktok"></i>
                    </a>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="footer-legal">
                    <a href="#" class="legal-link">Legal</a>
                    <a href="#" class="legal-link">Privacy Center</a>
                    <a href="#" class="legal-link">Privacy Policy</a>
                    <a href="#" class="legal-link">Cookies</a>
                    <a href="#" class="legal-link">About Ads</a>
                    <a href="#" class="legal-link">Accessibility</a>
                </div>
                <div class="footer-copyright">
                    <p>&copy; 2025 Bossman Edits</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="profile.js"></script>
    <style>
        .no-downloads {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-secondary);
        }
        .no-downloads h3 {
            color: var(--text-primary);
            margin: 20px 0 10px 0;
        }
        .no-downloads p {
            margin-bottom: 30px;
            font-size: 16px;
        }
        .profile-email {
            color: var(--text-secondary);
            font-size: 14px;
            margin: 5px 0;
        }
        .edit-profile-btn {
            background-color: var(--accent-green);
            color: var(--bg-primary);
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            margin-right: 10px;
            text-decoration: none;
            display: inline-block;
        }
        .edit-profile-btn:hover {
            background-color: var(--accent-blue);
        }
        .subscription-badge.free {
            background-color: var(--bg-accent);
            color: var(--text-secondary);
        }
        .subscription-badge.premium {
            background-color: var(--accent-blue);
            color: var(--bg-primary);
        }
        .subscription-badge.pro {
            background-color: var(--accent-purple);
            color: var(--text-primary);
        }
        .type-badge.extended {
            background-color: var(--accent-green);
            color: var(--bg-primary);
        }
        .type-badge.instrumental {
            background-color: var(--accent-orange);
            color: var(--bg-primary);
        }
        .type-badge.original {
            background-color: var(--accent-blue);
            color: var(--bg-primary);
        }
    </style>
    <script>
        // Profile functionality
        function editProfile() {
            alert('Profile editing functionality coming soon!');
        }

        function editAvatar() {
            alert('Avatar upload functionality coming soon!');
        }

        // Tab switching functionality
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.tab-btn');
            const tabContents = document.querySelectorAll('.tab-content');

            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const targetTab = this.getAttribute('data-tab');

                    // Remove active class from all buttons and contents
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    tabContents.forEach(content => content.classList.remove('active'));

                    // Add active class to clicked button and corresponding content
                    this.classList.add('active');
                    document.getElementById(targetTab).classList.add('active');
                });
            });
        });
            document.getElementById('profileUsername').textContent = `@${session.username}`;

            // Update subscription badge based on user data
            const users = JSON.parse(localStorage.getItem('bossmanUsers') || '[]');
            const user = users.find(u => u.id === session.userId);

            if (user && user.subscription) {
                const subscriptionBadge = document.querySelector('.badge.premium');
                if (subscriptionBadge) {
                    subscriptionBadge.textContent = `${user.subscription.plan.charAt(0).toUpperCase() + user.subscription.plan.slice(1)} Member`;
                }
            }
        }

        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                localStorage.removeItem('bossmanSession');
                sessionStorage.removeItem('bossmanSession');
                window.location.href = 'auth.html';
            }
        }

        // Load profile on page load
        document.addEventListener('DOMContentLoaded', loadUserProfile);
    </script>
</body>
</html>
