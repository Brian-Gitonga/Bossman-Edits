<?php
// Admin Header Component
session_start();

// Get page title based on current page
$page_titles = [
    'index' => 'Dashboard',
    'songs' => 'Songs Management',
    'marketplace' => 'Marketplace Management',
    'users' => 'User Management',
    'analytics' => 'Analytics',
    'ai-tools' => 'AI Tools'
];

$current_page = basename($_SERVER['PHP_SELF'], '.php');
$page_title = isset($page_titles[$current_page]) ? $page_titles[$current_page] : 'Admin Panel';

// Get admin user info (placeholder for now)
$admin_user = [
    'name' => $_SESSION['admin_name'] ?? 'Admin',
    'role' => $_SESSION['admin_role'] ?? 'Super Admin',
    'avatar' => $_SESSION['admin_avatar'] ?? null
];
?>

<!-- Top Bar -->
<header class="admin-header">
    <div class="header-left">
        <button class="sidebar-toggle" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>
        <h1 class="page-title"><?php echo htmlspecialchars($page_title); ?></h1>
    </div>
    <div class="header-right">
        <!-- Notifications -->
        <div class="header-notifications">
            <button class="notification-btn" onclick="toggleNotifications()">
                <i class="fas fa-bell"></i>
                <span class="notification-badge" id="notificationCount">3</span>
            </button>
            <div class="notifications-dropdown" id="notificationsDropdown">
                <div class="notifications-header">
                    <h3>Notifications</h3>
                    <button class="mark-all-read" onclick="markAllNotificationsRead()">Mark all read</button>
                </div>
                <div class="notifications-list" id="notificationsList">
                    <!-- Notifications will be loaded here -->
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <?php if ($current_page !== 'songs'): ?>
        <button class="btn-primary" onclick="window.location.href='songs.php'">
            <i class="fas fa-plus"></i>
            Add Song
        </button>
        <?php endif; ?>

        <?php if ($current_page !== 'marketplace'): ?>
        <button class="btn-secondary" onclick="window.location.href='marketplace.php'">
            <i class="fas fa-store"></i>
            Marketplace
        </button>
        <?php endif; ?>

        <!-- Admin User Info -->
        <div class="admin-user" onclick="toggleUserMenu()">
            <div class="user-avatar">
                <?php if ($admin_user['avatar']): ?>
                    <img src="<?php echo htmlspecialchars($admin_user['avatar']); ?>" alt="Admin Avatar">
                <?php else: ?>
                    <i class="fas fa-user-shield"></i>
                <?php endif; ?>
            </div>
            <div class="user-info">
                <span class="user-name"><?php echo htmlspecialchars($admin_user['name']); ?></span>
                <span class="user-role"><?php echo htmlspecialchars($admin_user['role']); ?></span>
            </div>
            <i class="fas fa-chevron-down user-dropdown-arrow"></i>
        </div>

        <!-- User Dropdown Menu -->
        <div class="user-dropdown" id="userDropdown">
            <a href="profile.php" class="dropdown-item">
                <i class="fas fa-user"></i>
                Profile Settings
            </a>
            <a href="settings.php" class="dropdown-item">
                <i class="fas fa-cog"></i>
                System Settings
            </a>
            <div class="dropdown-divider"></div>
            <a href="logout.php" class="dropdown-item logout">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </div>
    </div>
</header>

<script>
// Header functionality
function toggleSidebar() {
    const sidebar = document.querySelector('.admin-sidebar');
    sidebar.classList.toggle('active');
}

function toggleNotifications() {
    const dropdown = document.getElementById('notificationsDropdown');
    dropdown.classList.toggle('active');
    
    // Close user menu if open
    document.getElementById('userDropdown').classList.remove('active');
}

function toggleUserMenu() {
    const dropdown = document.getElementById('userDropdown');
    dropdown.classList.toggle('active');
    
    // Close notifications if open
    document.getElementById('notificationsDropdown').classList.remove('active');
}

function markAllNotificationsRead() {
    // This will be implemented with backend integration
    document.getElementById('notificationCount').style.display = 'none';
    showNotification('All notifications marked as read', 'success');
}

// Close dropdowns when clicking outside
document.addEventListener('click', function(event) {
    const notificationsBtn = document.querySelector('.notification-btn');
    const notificationsDropdown = document.getElementById('notificationsDropdown');
    const userMenu = document.querySelector('.admin-user');
    const userDropdown = document.getElementById('userDropdown');
    
    if (!notificationsBtn.contains(event.target)) {
        notificationsDropdown.classList.remove('active');
    }
    
    if (!userMenu.contains(event.target)) {
        userDropdown.classList.remove('active');
    }
});

// Load notifications on page load
document.addEventListener('DOMContentLoaded', function() {
    loadNotifications();
});

async function loadNotifications() {
    try {
        const response = await fetch('/admin/api/notifications.php');
        const result = await response.json();
        
        if (result.success) {
            const notificationsList = document.getElementById('notificationsList');
            const notificationCount = document.getElementById('notificationCount');
            
            if (result.data.length > 0) {
                notificationsList.innerHTML = result.data.map(notification => `
                    <div class="notification-item ${notification.read ? 'read' : 'unread'}">
                        <div class="notification-icon">
                            <i class="fas fa-${notification.icon}"></i>
                        </div>
                        <div class="notification-content">
                            <div class="notification-title">${notification.title}</div>
                            <div class="notification-message">${notification.message}</div>
                            <div class="notification-time">${notification.time}</div>
                        </div>
                    </div>
                `).join('');
                
                const unreadCount = result.data.filter(n => !n.read).length;
                if (unreadCount > 0) {
                    notificationCount.textContent = unreadCount;
                    notificationCount.style.display = 'block';
                } else {
                    notificationCount.style.display = 'none';
                }
            } else {
                notificationsList.innerHTML = '<div class="no-notifications">No notifications</div>';
                notificationCount.style.display = 'none';
            }
        }
    } catch (error) {
        console.error('Error loading notifications:', error);
    }
}
</script>
