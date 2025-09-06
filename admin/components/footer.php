<?php
// Admin Footer Component
?>

<!-- Admin Footer -->
<footer class="admin-footer">
    <div class="footer-content">
        <div class="footer-left">
            <p>&copy; <?php echo date('Y'); ?> Bossman Edits. All rights reserved.</p>
            <div class="footer-links">
                <a href="../privacy.php">Privacy Policy</a>
                <a href="../terms.php">Terms of Service</a>
                <a href="../support.php">Support</a>
            </div>
        </div>
        <div class="footer-right">
            <div class="system-status">
                <span class="status-indicator online" id="systemStatus"></span>
                <span class="status-text">System Online</span>
            </div>
            <div class="footer-version">
                <small>Admin Panel v2.0.0</small>
            </div>
        </div>
    </div>
</footer>

<style>
.admin-footer {
    background-color: var(--admin-surface);
    border-top: 1px solid var(--admin-border);
    padding: 16px 24px;
    margin-top: auto;
}

.footer-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1200px;
    margin: 0 auto;
}

.footer-left p {
    color: var(--admin-text-secondary);
    font-size: 14px;
    margin: 0 0 8px 0;
}

.footer-links {
    display: flex;
    gap: 16px;
}

.footer-links a {
    color: var(--admin-text-secondary);
    text-decoration: none;
    font-size: 13px;
    transition: var(--admin-transition);
}

.footer-links a:hover {
    color: var(--admin-accent);
}

.footer-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

.system-status {
    display: flex;
    align-items: center;
    gap: 8px;
}

.status-indicator {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: var(--admin-success);
    animation: pulse 2s infinite;
}

.status-indicator.offline {
    background-color: var(--admin-danger);
}

.status-text {
    color: var(--admin-text-secondary);
    font-size: 13px;
}

.footer-version {
    color: var(--admin-text-secondary);
    font-size: 12px;
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(16, 185, 129, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
    }
}

@media (max-width: 768px) {
    .footer-content {
        flex-direction: column;
        gap: 16px;
        text-align: center;
    }
    
    .footer-links {
        justify-content: center;
    }
}
</style>

<script>
// Check system status
async function checkSystemStatus() {
    try {
        const response = await fetch('/admin/api/system-status.php');
        const result = await response.json();
        
        const statusIndicator = document.getElementById('systemStatus');
        const statusText = document.querySelector('.status-text');
        
        if (result.success && result.data.status === 'online') {
            statusIndicator.className = 'status-indicator online';
            statusText.textContent = 'System Online';
        } else {
            statusIndicator.className = 'status-indicator offline';
            statusText.textContent = 'System Issues';
        }
    } catch (error) {
        const statusIndicator = document.getElementById('systemStatus');
        const statusText = document.querySelector('.status-text');
        statusIndicator.className = 'status-indicator offline';
        statusText.textContent = 'Connection Error';
    }
}

// Check system status every 30 seconds
setInterval(checkSystemStatus, 30000);

// Initial status check
document.addEventListener('DOMContentLoaded', checkSystemStatus);
</script>
