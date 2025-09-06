<?php
// Admin Head Component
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
$full_title = $page_title . ' - Bossman Edits Admin';

// Page-specific CSS files
$page_css = [
    'songs' => 'songs.css',
    'marketplace' => 'marketplace.css',
    'users' => 'users.css',
    'analytics' => 'analytics.css',
    'ai-tools' => 'ai-tools.css'
];

// Page-specific JS files
$page_js = [
    'songs' => 'songs.js',
    'marketplace' => 'marketplace.js',
    'users' => 'users.js',
    'analytics' => 'analytics.js',
    'ai-tools' => 'ai-tools.js'
];
?>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<meta name="description" content="Bossman Edits Admin Panel - Manage songs, marketplace, users and analytics">
<title><?php echo htmlspecialchars($full_title); ?></title>

<!-- Favicon -->
<link rel="icon" type="image/x-icon" href="../favicon.ico">
<link rel="apple-touch-icon" sizes="180x180" href="../apple-touch-icon.png">

<!-- CSS Files -->
<link rel="stylesheet" href="admin.css">
<?php if (isset($page_css[$current_page])): ?>
<link rel="stylesheet" href="<?php echo $page_css[$current_page]; ?>">
<?php endif; ?>

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Admin Theme Variables -->
<style>
:root {
    --admin-primary: #1e293b;
    --admin-secondary: #334155;
    --admin-accent: #3b82f6;
    --admin-success: #10b981;
    --admin-warning: #f59e0b;
    --admin-danger: #ef4444;
    --admin-info: #06b6d4;
    
    --admin-bg: #f8fafc;
    --admin-surface: #ffffff;
    --admin-border: #e2e8f0;
    --admin-text-primary: #1e293b;
    --admin-text-secondary: #64748b;
    
    --admin-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
    --admin-shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    --admin-transition: all 0.2s ease-in-out;
    
    --admin-border-radius: 8px;
    --admin-border-radius-lg: 12px;
}

/* Dark mode support */
@media (prefers-color-scheme: dark) {
    :root {
        --admin-bg: #0f172a;
        --admin-surface: #1e293b;
        --admin-border: #334155;
        --admin-text-primary: #f1f5f9;
        --admin-text-secondary: #94a3b8;
    }
}

/* Loading spinner */
.loading-spinner {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 3px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    border-top-color: #fff;
    animation: spin 1s ease-in-out infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Notification styles */
.notification-dropdown {
    position: absolute;
    top: 100%;
    right: 0;
    width: 320px;
    background-color: var(--admin-surface);
    border: 1px solid var(--admin-border);
    border-radius: var(--admin-border-radius-lg);
    box-shadow: var(--admin-shadow-lg);
    z-index: 1000;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: var(--admin-transition);
}

.notification-dropdown.active {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.user-dropdown {
    position: absolute;
    top: 100%;
    right: 0;
    width: 200px;
    background-color: var(--admin-surface);
    border: 1px solid var(--admin-border);
    border-radius: var(--admin-border-radius);
    box-shadow: var(--admin-shadow-lg);
    z-index: 1000;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: var(--admin-transition);
}

.user-dropdown.active {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}
</style>

<!-- Security Headers -->
<meta http-equiv="X-Content-Type-Options" content="nosniff">
<meta http-equiv="X-Frame-Options" content="DENY">
<meta http-equiv="X-XSS-Protection" content="1; mode=block">

<!-- Preload critical resources -->
<link rel="preload" href="admin.css" as="style">
<link rel="preload" href="admin.js" as="script">
<?php if (isset($page_css[$current_page])): ?>
<link rel="preload" href="<?php echo $page_css[$current_page]; ?>" as="style">
<?php endif; ?>
<?php if (isset($page_js[$current_page])): ?>
<link rel="preload" href="<?php echo $page_js[$current_page]; ?>" as="script">
<?php endif; ?>

<!-- JavaScript Files (loaded at end of body) -->
<script>
// Global admin configuration
window.ADMIN_CONFIG = {
    apiBase: '/admin/api',
    currentPage: '<?php echo $current_page; ?>',
    csrfToken: '<?php echo $_SESSION['csrf_token'] ?? ''; ?>',
    userId: <?php echo $_SESSION['admin_id'] ?? 'null'; ?>,
    permissions: <?php echo json_encode($_SESSION['admin_permissions'] ?? []); ?>
};

// Global error handler
window.addEventListener('error', function(e) {
    console.error('Global error:', e.error);
    // Could send to error logging service
});

// Global unhandled promise rejection handler
window.addEventListener('unhandledrejection', function(e) {
    console.error('Unhandled promise rejection:', e.reason);
    // Could send to error logging service
});
</script>
