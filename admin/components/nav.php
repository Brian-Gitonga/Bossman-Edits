<?php
// Admin Navigation Component
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>

<!-- Admin Sidebar -->
<aside class="admin-sidebar">
    <div class="sidebar-header">
        <div class="admin-logo">
            <i class="fas fa-crown"></i>
            <span>Bossman Admin</span>
        </div>
    </div>
    
    <nav class="sidebar-nav">
        <ul class="nav-list">
            <li class="nav-item">
                <a href="index.php" class="nav-link <?php echo ($current_page === 'index') ? 'active' : ''; ?>">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="songs.php" class="nav-link <?php echo ($current_page === 'songs') ? 'active' : ''; ?>">
                    <i class="fas fa-music"></i>
                    <span>Songs Management</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="marketplace.php" class="nav-link <?php echo ($current_page === 'marketplace') ? 'active' : ''; ?>">
                    <i class="fas fa-store"></i>
                    <span>Marketplace</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="users.php" class="nav-link <?php echo ($current_page === 'users') ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i>
                    <span>User Management</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="analytics.php" class="nav-link <?php echo ($current_page === 'analytics') ? 'active' : ''; ?>">
                    <i class="fas fa-chart-bar"></i>
                    <span>Analytics</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="ai-tools.php" class="nav-link <?php echo ($current_page === 'ai-tools') ? 'active' : ''; ?>">
                    <i class="fas fa-robot"></i>
                    <span>AI Tools</span>
                </a>
            </li>
        </ul>
    </nav>
    
    <div class="sidebar-footer">
        <a href="../index.php" class="back-to-site">
            <i class="fas fa-arrow-left"></i>
            <span>Back to Site</span>
        </a>
        <div class="admin-version">
            <small>v2.0.0</small>
        </div>
    </div>
</aside>
