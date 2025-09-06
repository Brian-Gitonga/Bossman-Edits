<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'components/head.php'; ?>
</head>
<body>
    <?php include 'components/nav.php'; ?>

    <!-- Main Content -->
    <main class="admin-main">
        <?php include 'components/header.php'; ?>

        <!-- Dashboard Content -->
        <div class="admin-content">
            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-music"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" id="totalSongs">0</h3>
                        <p class="stat-label">Total Songs</p>
                        <span class="stat-change positive">+12% this month</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" id="totalUsers">0</h3>
                        <p class="stat-label">Total Users</p>
                        <span class="stat-change positive">+8% this month</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-download"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" id="totalDownloads">0</h3>
                        <p class="stat-label">Total Downloads</p>
                        <span class="stat-change positive">+23% this month</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-store"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" id="marketplaceItems">0</h3>
                        <p class="stat-label">Marketplace Items</p>
                        <span class="stat-change positive">+5% this month</span>
                    </div>
                </div>
            </div>

            <!-- Dashboard Grid -->
            <div class="dashboard-grid">
                <!-- Recent Activity -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h2 class="card-title">Recent Activity</h2>
                        <button class="card-action" onclick="refreshActivity()">
                            <i class="fas fa-refresh"></i>
                        </button>
                    </div>
                    <div class="card-content">
                        <div class="activity-list" id="recentActivity">
                            <!-- Activity items will be populated by JavaScript -->
                        </div>
                    </div>
                </div>

                <!-- Popular Songs -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h2 class="card-title">Popular Songs</h2>
                        <a href="songs.php" class="card-action">View All</a>
                    </div>
                    <div class="card-content">
                        <div class="popular-songs-list" id="popularSongs">
                            <!-- Popular songs will be populated by JavaScript -->
                        </div>
                    </div>
                </div>

                <!-- Revenue Chart -->
                <div class="dashboard-card chart-card">
                    <div class="card-header">
                        <h2 class="card-title">Revenue Overview</h2>
                        <div class="chart-controls">
                            <button class="chart-btn active" onclick="switchRevenueChart('week')">Week</button>
                            <button class="chart-btn" onclick="switchRevenueChart('month')">Month</button>
                        </div>
                    </div>
                    <div class="card-content">
                        <canvas id="revenueChart" width="400" height="200"></canvas>
                    </div>
                </div>

                <!-- System Status -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h2 class="card-title">System Status</h2>
                        <span class="status-indicator online" id="systemStatusIndicator"></span>
                    </div>
                    <div class="card-content">
                        <div class="system-metrics">
                            <div class="metric">
                                <span class="metric-label">Server Uptime</span>
                                <span class="metric-value" id="serverUptime">99.9%</span>
                            </div>
                            <div class="metric">
                                <span class="metric-label">Database Status</span>
                                <span class="metric-value status-online" id="databaseStatus">Online</span>
                            </div>
                            <div class="metric">
                                <span class="metric-label">AI Services</span>
                                <span class="metric-value status-online" id="aiServicesStatus">Active</span>
                            </div>
                            <div class="metric">
                                <span class="metric-label">Storage Usage</span>
                                <span class="metric-value" id="storageUsage">67%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <div class="action-card" onclick="window.location.href='songs.php'">
                    <div class="action-icon">
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="action-content">
                        <h3>Add New Song</h3>
                        <p>Upload and manage new music tracks</p>
                    </div>
                </div>
                <div class="action-card" onclick="window.location.href='marketplace.php'">
                    <div class="action-icon">
                        <i class="fas fa-store"></i>
                    </div>
                    <div class="action-content">
                        <h3>Manage Marketplace</h3>
                        <p>Add products and manage orders</p>
                    </div>
                </div>
                <div class="action-card" onclick="window.location.href='users.php'">
                    <div class="action-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="action-content">
                        <h3>User Management</h3>
                        <p>View and manage user accounts</p>
                    </div>
                </div>
                <div class="action-card" onclick="window.location.href='ai-tools.php'">
                    <div class="action-icon">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div class="action-content">
                        <h3>AI Tools</h3>
                        <p>Configure AI features and analytics</p>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="dashboard-card full-width">
                <div class="card-header">
                    <h2 class="card-title">Recent Orders</h2>
                    <a href="marketplace.php" class="card-action">View All Orders</a>
                </div>
                <div class="card-content">
                    <div class="orders-table-container">
                        <table class="orders-table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Product</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody id="recentOrdersTable">
                                <!-- Recent orders will be populated by JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'components/footer.php'; ?>
    
    <script src="admin.js"></script>
    <script>
        // Dashboard-specific functionality
        async function loadDashboardData() {
            try {
                // Load dashboard statistics
                const statsResponse = await fetch('/admin/api/dashboard/stats.php');
                const statsResult = await statsResponse.json();
                
                if (statsResult.success) {
                    animateNumber('totalSongs', statsResult.data.totalSongs);
                    animateNumber('totalUsers', statsResult.data.totalUsers);
                    animateNumber('totalDownloads', statsResult.data.totalDownloads);
                    animateNumber('marketplaceItems', statsResult.data.marketplaceItems);
                }
                
                // Load recent activity
                loadRecentActivity();
                
                // Load popular songs
                loadPopularSongs();
                
                // Load recent orders
                loadRecentOrders();
                
                // Load system status
                loadSystemStatus();
                
                // Initialize revenue chart
                initializeRevenueChart();
                
            } catch (error) {
                console.error('Error loading dashboard data:', error);
                showNotification('Error loading dashboard data', 'error');
            }
        }
        
        async function loadRecentActivity() {
            try {
                const response = await fetch('/admin/api/dashboard/recent-activity.php');
                const result = await response.json();
                
                if (result.success) {
                    const activityList = document.getElementById('recentActivity');
                    activityList.innerHTML = result.data.map(activity => `
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-${getActivityIcon(activity.type)}"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-description">${activity.description}</div>
                                <div class="activity-time">${formatTimeAgo(activity.created_at)}</div>
                            </div>
                        </div>
                    `).join('');
                }
            } catch (error) {
                console.error('Error loading recent activity:', error);
            }
        }
        
        async function loadPopularSongs() {
            try {
                const response = await fetch('/admin/api/dashboard/popular-songs.php');
                const result = await response.json();
                
                if (result.success) {
                    const songsList = document.getElementById('popularSongs');
                    songsList.innerHTML = result.data.map(song => `
                        <div class="popular-song-item">
                            <img src="${song.cover_image}" alt="${song.title}" class="song-thumb">
                            <div class="song-info">
                                <div class="song-title">${song.title}</div>
                                <div class="song-artist">${song.artist}</div>
                            </div>
                            <div class="song-downloads">${song.total_downloads}</div>
                        </div>
                    `).join('');
                }
            } catch (error) {
                console.error('Error loading popular songs:', error);
            }
        }
        
        async function loadRecentOrders() {
            try {
                const response = await fetch('/admin/api/dashboard/recent-orders.php');
                const result = await response.json();
                
                if (result.success) {
                    const ordersTable = document.getElementById('recentOrdersTable');
                    ordersTable.innerHTML = result.data.map(order => `
                        <tr>
                            <td class="order-id">${order.order_number}</td>
                            <td class="customer-name">${order.customer_name}</td>
                            <td class="product-name">${order.product_name}</td>
                            <td class="order-amount">KSH ${order.total_amount.toLocaleString()}</td>
                            <td><span class="status-badge status-${order.status}">${order.status}</span></td>
                            <td class="order-date">${formatDate(order.created_at)}</td>
                        </tr>
                    `).join('');
                }
            } catch (error) {
                console.error('Error loading recent orders:', error);
            }
        }
        
        async function loadSystemStatus() {
            try {
                const response = await fetch('/admin/api/system-status.php');
                const result = await response.json();
                
                if (result.success) {
                    const status = result.data;
                    document.getElementById('serverUptime').textContent = status.uptime;
                    document.getElementById('databaseStatus').textContent = status.database;
                    document.getElementById('aiServicesStatus').textContent = status.aiServices;
                    document.getElementById('storageUsage').textContent = status.storage;
                    
                    const indicator = document.getElementById('systemStatusIndicator');
                    indicator.className = `status-indicator ${status.overall}`;
                }
            } catch (error) {
                console.error('Error loading system status:', error);
            }
        }
        
        function initializeRevenueChart() {
            const canvas = document.getElementById('revenueChart');
            if (!canvas) return;
            
            const ctx = canvas.getContext('2d');
            // Simple chart implementation - can be replaced with Chart.js
            drawSimpleChart(ctx, [12000, 15000, 18000, 22000, 25000, 28000, 32000]);
        }
        
        function refreshActivity() {
            loadRecentActivity();
            showNotification('Activity refreshed', 'success');
        }
        
        function switchRevenueChart(period) {
            document.querySelectorAll('.chart-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            // Load different data based on period
            initializeRevenueChart();
        }
        
        // Initialize dashboard when page loads
        document.addEventListener('DOMContentLoaded', () => {
            loadDashboardData();
        });
    </script>
</body>
</html>
