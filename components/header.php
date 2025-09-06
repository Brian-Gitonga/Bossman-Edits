<?php
/**
 * Reusable Header Component for Bossman Edits
 * 
 * This component provides a consistent header across all pages with
 * conditional navigation based on user login status.
 */

// Include session management
require_once __DIR__ . '/../config/session.php';

// Get current user data
$currentUser = getCurrentUser();
$isLoggedIn = isLoggedIn();
$userDisplayName = getUserDisplayName();
$userAvatar = getUserAvatar();

// Get current page for active navigation
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>

<!-- Header -->
<header class="header">
    <div class="header-container">
        <div class="logo">
            <a href="index.php" style="text-decoration: none; color: inherit;">
                <span>Bossman Edits</span>
            </a>
        </div>
        
        <nav class="nav">
            <a href="index.php" class="nav-link <?php echo $currentPage === 'index' ? 'active' : ''; ?>">Home</a>
            <a href="ai-playlist.php" class="nav-link <?php echo $currentPage === 'ai-playlist' ? 'active' : ''; ?>">AI Playlist Maker</a>
            <a href="marketplace.php" class="nav-link <?php echo $currentPage === 'marketplace' ? 'active' : ''; ?>">Marketplace</a>
        </nav>
        
        <div class="header-actions">
            <!-- Genre Dropdown -->
            <div class="dropdown genre-dropdown">
                <button class="dropdown-btn location">
                    <i class="fas fa-music"></i>
                    <span>All Genres</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown-content">
                    <a href="index.php" data-genre="all">All Genres</a>
                    <?php
                    // Get genres from database if available
                    if (isset($genres) && !empty($genres)) {
                        foreach ($genres as $genre) {
                            echo '<a href="index.php?genre=' . urlencode($genre['genre']) . '" data-genre="' . htmlspecialchars($genre['genre']) . '">' . htmlspecialchars(ucfirst($genre['genre'])) . '</a>';
                        }
                    } else {
                        // Fallback static genres
                        $fallbackGenres = ['afrobeat', 'bongo', 'kenyan', 'electronic', 'tropical', 'dubstep'];
                        foreach ($fallbackGenres as $genre) {
                            echo '<a href="index.php?genre=' . urlencode($genre) . '" data-genre="' . htmlspecialchars($genre) . '">' . htmlspecialchars(ucfirst($genre)) . '</a>';
                        }
                    }
                    ?>
                </div>
            </div>
            
            <!-- Search -->
            <div class="search">
                <form method="GET" action="index.php" class="search-form">
                    <input type="text" name="search" placeholder="Search artists or songs" id="headerSearch"
                           value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <button type="submit" class="search-submit">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
            
            <!-- Conditional Navigation based on login status -->
            <?php if ($isLoggedIn): ?>
                <!-- Logged in: Show profile menu -->
                <div class="profile-menu">
                    <button class="profile-btn" onclick="toggleProfileDropdown()">
                        <img src="<?php echo htmlspecialchars($userAvatar); ?>" 
                             alt="<?php echo htmlspecialchars($userDisplayName); ?>" 
                             class="profile-avatar">
                        <span class="profile-name"><?php echo htmlspecialchars($userDisplayName); ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="profile-dropdown" id="profileDropdown">
                        <div class="profile-info">
                            <img src="<?php echo htmlspecialchars($userAvatar); ?>" 
                                 alt="<?php echo htmlspecialchars($userDisplayName); ?>" 
                                 class="dropdown-avatar">
                            <div class="profile-details">
                                <div class="profile-name-large"><?php echo htmlspecialchars($userDisplayName); ?></div>
                                <div class="profile-email"><?php echo htmlspecialchars($currentUser['email']); ?></div>
                                <div class="profile-subscription">
                                    <span class="subscription-badge <?php echo $currentUser['subscription_type']; ?>">
                                        <?php echo ucfirst($currentUser['subscription_type']); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a href="profile.php" class="profile-link">
                            <i class="fas fa-user"></i>
                            Profile
                        </a>
                        <a href="subscription.php" class="profile-link">
                            <i class="fas fa-crown"></i>
                            Subscription
                            <?php if ($currentUser['subscription_type'] === 'free'): ?>
                                <span class="upgrade-badge">Upgrade</span>
                            <?php endif; ?>
                        </a>
                        <a href="#" class="profile-link" onclick="showCredits()">
                            <i class="fas fa-coins"></i>
                            Credits
                            <span class="credits-count"><?php echo $currentUser['credits']; ?></span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="api/logout.php" class="profile-link logout-link">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <!-- Not logged in: Show login button -->
                <div class="auth-actions">
                    <a href="auth.php" class="login-btn">
                        <i class="fas fa-sign-in-alt"></i>
                        Login
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</header>

<!-- Flash Messages -->
<?php 
$flashMessage = getFlashMessage();
if ($flashMessage): 
?>
<div class="flash-message flash-<?php echo $flashMessage['type']; ?>" id="flashMessage">
    <div class="flash-content">
        <i class="fas fa-<?php echo $flashMessage['type'] === 'error' ? 'exclamation-circle' : ($flashMessage['type'] === 'success' ? 'check-circle' : 'info-circle'); ?>"></i>
        <span><?php echo htmlspecialchars($flashMessage['message']); ?></span>
        <button class="flash-close" onclick="closeFlashMessage()">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>
<?php endif; ?>

<style>
/* Additional styles for the header component */
.search-form {
    display: flex;
    align-items: center;
    width: 100%;
}

.search-submit {
    background: none;
    border: none;
    color: var(--text-secondary);
    cursor: pointer;
    padding: 8px;
    margin-left: -40px;
    z-index: 1;
    position: relative;
}

.search-submit:hover {
    color: var(--accent-blue);
}

.profile-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid var(--accent-blue);
}

.profile-name {
    font-size: 14px;
    font-weight: 500;
    margin-left: 8px;
    color: var(--text-primary);
}

.profile-btn {
    display: flex;
    align-items: center;
    background: none;
    border: none;
    color: var(--text-primary);
    cursor: pointer;
    padding: 8px 12px;
    border-radius: 8px;
    transition: all var(--transition-speed);
}

.profile-btn:hover {
    background-color: var(--bg-accent);
}

.profile-dropdown {
    position: absolute;
    top: 100%;
    right: 0;
    background-color: var(--bg-secondary);
    border: 1px solid var(--bg-accent);
    border-radius: 12px;
    box-shadow: var(--card-shadow);
    min-width: 280px;
    z-index: 1000;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all var(--transition-speed);
}

.profile-dropdown.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.profile-info {
    padding: 16px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.dropdown-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    object-fit: cover;
}

.profile-name-large {
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 4px;
}

.profile-email {
    font-size: 12px;
    color: var(--text-secondary);
    margin-bottom: 8px;
}

.subscription-badge {
    font-size: 10px;
    padding: 2px 8px;
    border-radius: 12px;
    font-weight: 600;
    text-transform: uppercase;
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

.dropdown-divider {
    height: 1px;
    background-color: var(--bg-accent);
    margin: 8px 0;
}

.profile-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    color: var(--text-primary);
    text-decoration: none;
    transition: background-color var(--transition-speed);
    position: relative;
}

.profile-link:hover {
    background-color: var(--bg-accent);
}

.profile-link i {
    width: 16px;
    text-align: center;
}

.upgrade-badge {
    background-color: var(--accent-orange);
    color: var(--bg-primary);
    font-size: 10px;
    padding: 2px 6px;
    border-radius: 8px;
    font-weight: 600;
    margin-left: auto;
}

.credits-count {
    background-color: var(--accent-blue);
    color: var(--bg-primary);
    font-size: 12px;
    padding: 2px 8px;
    border-radius: 12px;
    font-weight: 600;
    margin-left: auto;
}

.logout-link {
    color: var(--accent-red) !important;
}

.login-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    background-color: var(--accent-blue);
    color: var(--bg-primary);
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    transition: all var(--transition-speed);
}

.login-btn:hover {
    background-color: var(--accent-green);
    transform: translateY(-1px);
}

/* Flash Messages */
.flash-message {
    position: fixed;
    top: 80px;
    right: 20px;
    z-index: 1001;
    max-width: 400px;
    border-radius: 8px;
    box-shadow: var(--card-shadow);
    animation: slideInRight 0.3s ease-out;
}

.flash-success {
    background-color: var(--accent-blue);
    color: var(--bg-primary);
}

.flash-error {
    background-color: var(--accent-red);
    color: var(--text-primary);
}

.flash-info {
    background-color: var(--bg-secondary);
    color: var(--text-primary);
    border: 1px solid var(--bg-accent);
}

.flash-content {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px;
}

.flash-close {
    background: none;
    border: none;
    color: inherit;
    cursor: pointer;
    margin-left: auto;
    padding: 4px;
    border-radius: 4px;
    transition: background-color var(--transition-speed);
}

.flash-close:hover {
    background-color: rgba(255, 255, 255, 0.1);
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

/* Mobile responsiveness */
@media (max-width: 768px) {
    .profile-name {
        display: none;
    }
    
    .profile-dropdown {
        min-width: 260px;
        right: -20px;
    }
    
    .flash-message {
        right: 10px;
        left: 10px;
        max-width: none;
    }
}
</style>

<script>
// Header component JavaScript
function toggleProfileDropdown() {
    const dropdown = document.getElementById('profileDropdown');
    dropdown.classList.toggle('show');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const profileMenu = document.querySelector('.profile-menu');
    const dropdown = document.getElementById('profileDropdown');
    
    if (dropdown && !profileMenu.contains(event.target)) {
        dropdown.classList.remove('show');
    }
});

// Close flash message
function closeFlashMessage() {
    const flashMessage = document.getElementById('flashMessage');
    if (flashMessage) {
        flashMessage.style.animation = 'slideOutRight 0.3s ease-out';
        setTimeout(() => {
            flashMessage.remove();
        }, 300);
    }
}

// Auto-close flash message after 5 seconds
setTimeout(() => {
    closeFlashMessage();
}, 5000);

// Show credits modal (placeholder)
function showCredits() {
    alert('Credits: <?php echo $currentUser['credits'] ?? 0; ?>');
}
</script>
