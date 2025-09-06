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

        <!-- User Management Content -->
        <div class="admin-content">
            <!-- User Stats -->
            <div class="user-stats">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" id="totalUsers">0</h3>
                        <p class="stat-label">Total Users</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-crown"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" id="premiumUsers">0</h3>
                        <p class="stat-label">Premium Users</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" id="totalRevenue">0</h3>
                        <p class="stat-label">Total Revenue (KSH)</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" id="monthlyRevenue">0</h3>
                        <p class="stat-label">Monthly Revenue (KSH)</p>
                    </div>
                </div>
            </div>

            <!-- Revenue Chart -->
            <div class="revenue-chart-container">
                <div class="chart-header">
                    <h2>Revenue Analytics</h2>
                    <div class="chart-controls">
                        <button class="chart-btn active" onclick="switchChart('monthly')">Monthly</button>
                        <button class="chart-btn" onclick="switchChart('yearly')">Yearly</button>
                    </div>
                </div>
                <div class="chart-content">
                    <canvas id="revenueChart" width="400" height="200"></canvas>
                </div>
            </div>

            <!-- Tabs -->
            <div class="user-tabs">
                <button class="tab-btn active" onclick="switchUserTab('users')">Users</button>
                <button class="tab-btn" onclick="switchUserTab('orders')">Order History</button>
                <button class="tab-btn" onclick="switchUserTab('activity')">Activity Log</button>
            </div>

            <!-- Users Tab -->
            <div class="tab-content" id="usersTab">
                <!-- User Filters -->
                <div class="user-filters">
                    <div class="filter-group">
                        <input type="text" id="searchUsers" placeholder="Search users..." class="search-input">
                        <i class="fas fa-search search-icon"></i>
                    </div>
                    <div class="filter-group">
                        <select id="subscriptionFilter" class="filter-select">
                            <option value="">All Subscriptions</option>
                            <option value="free">Free</option>
                            <option value="premium">Premium</option>
                            <option value="pro">Pro</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <select id="statusFilter" class="filter-select">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                    <div class="filter-actions">
                        <button class="btn-secondary" onclick="exportUsers()">
                            <i class="fas fa-download"></i>
                            Export
                        </button>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="users-table-container">
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>DJ Name</th>
                                <th>Email</th>
                                <th>Subscription</th>
                                <th>Credits</th>
                                <th>Joined</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody">
                            <!-- Users will be populated by JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Order History Tab -->
            <div class="tab-content" id="ordersTab" style="display: none;">
                <div class="orders-summary">
                    <div class="summary-card">
                        <h3>Total Orders</h3>
                        <p class="summary-number" id="totalOrdersCount">0</p>
                    </div>
                    <div class="summary-card">
                        <h3>Completed Orders</h3>
                        <p class="summary-number" id="completedOrdersCount">0</p>
                    </div>
                    <div class="summary-card">
                        <h3>Average Order Value</h3>
                        <p class="summary-number" id="averageOrderValue">KSH 0</p>
                    </div>
                </div>

                <!-- Order History Table -->
                <div class="order-history-table-container">
                    <table class="order-history-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>User</th>
                                <th>Type</th>
                                <th>Item</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="orderHistoryTableBody">
                            <!-- Order history will be populated by JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Activity Log Tab -->
            <div class="tab-content" id="activityTab" style="display: none;">
                <div class="activity-filters">
                    <div class="filter-group">
                        <select id="activityTypeFilter" class="filter-select">
                            <option value="">All Activities</option>
                            <option value="login">Login</option>
                            <option value="download">Download</option>
                            <option value="purchase">Purchase</option>
                            <option value="subscription">Subscription</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <input type="date" id="activityDateFilter" class="filter-select">
                    </div>
                </div>

                <!-- Activity Log -->
                <div class="activity-log" id="activityLog">
                    <!-- Activity items will be populated by JavaScript -->
                </div>
            </div>

            <!-- Pagination -->
            <div class="pagination">
                <button class="pagination-btn" id="prevPage" onclick="changePage(-1)">
                    <i class="fas fa-chevron-left"></i>
                    Previous
                </button>
                <div class="pagination-info">
                    <span id="pageInfo">Page 1 of 5</span>
                </div>
                <button class="pagination-btn" id="nextPage" onclick="changePage(1)">
                    Next
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </main>

    <!-- User Details Modal -->
    <div class="modal-overlay" id="userModal">
        <div class="modal-container user-modal">
            <div class="modal-header">
                <h2 class="modal-title" id="userModalTitle">User Details</h2>
                <button class="modal-close" onclick="closeUserModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-content">
                <div class="user-details" id="userDetails">
                    <!-- User details will be populated by JavaScript -->
                </div>
            </div>
        </div>
    </div>

    <?php include 'components/footer.php'; ?>
    
    <script src="admin.js"></script>
    <script src="users.js"></script>
</body>
</html>
