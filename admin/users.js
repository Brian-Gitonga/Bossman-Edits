// User Management Functionality

// Global variables for data management
let usersData = [];
let orderHistory = [];
let activityLog = [];
let userStats = {
  totalUsers: 0,
  premiumUsers: 0,
  totalRevenue: 0,
  monthlyRevenue: 0
};

let currentUserTab = 'users';
let currentPage = 1;
let itemsPerPage = 10;
let filteredUsers = [...usersData];
let filteredOrders = [...orderHistory];
let filteredActivity = [...activityLog];

// Initialize user management
function initializeUserManagement() {
  loadUserStats();
  loadUsersTable();
  setupUserFilters();
  setupPagination();
  initializeRevenueChart();
}

// Load user statistics from backend
async function loadUserStats() {
  try {
    const response = await fetch('/admin/api/users/stats.php');
    const result = await response.json();

    if (result.success) {
      userStats = result.data;
      // Animate numbers
      animateNumber('totalUsers', result.data.totalUsers);
      animateNumber('premiumUsers', result.data.premiumUsers);
      animateNumber('totalRevenue', result.data.totalRevenue);
      animateNumber('monthlyRevenue', result.data.monthlyRevenue);
    } else {
      showNotification('Failed to load user statistics', 'error');
    }
  } catch (error) {
    console.error('Error loading user stats:', error);
    showNotification('Error loading user statistics', 'error');
  }
}

// Initialize revenue chart
function initializeRevenueChart() {
  const canvas = document.getElementById('revenueChart');
  if (!canvas) return;
  
  const ctx = canvas.getContext('2d');
  
  // Simple chart implementation (you can replace with Chart.js for more features)
  const monthlyData = [12000, 15000, 18000, 22000, 25000, 28000];
  const months = ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  
  drawChart(ctx, monthlyData, months);
}

function drawChart(ctx, data, labels) {
  const canvas = ctx.canvas;
  const width = canvas.width;
  const height = canvas.height;
  const padding = 40;
  
  // Clear canvas
  ctx.clearRect(0, 0, width, height);
  
  // Set styles
  ctx.strokeStyle = '#3b82f6';
  ctx.fillStyle = '#3b82f6';
  ctx.lineWidth = 3;
  ctx.font = '12px Inter';
  
  // Calculate dimensions
  const chartWidth = width - padding * 2;
  const chartHeight = height - padding * 2;
  const maxValue = Math.max(...data);
  const stepX = chartWidth / (data.length - 1);
  
  // Draw axes
  ctx.strokeStyle = '#e2e8f0';
  ctx.lineWidth = 1;
  ctx.beginPath();
  ctx.moveTo(padding, padding);
  ctx.lineTo(padding, height - padding);
  ctx.lineTo(width - padding, height - padding);
  ctx.stroke();
  
  // Draw data line
  ctx.strokeStyle = '#3b82f6';
  ctx.lineWidth = 3;
  ctx.beginPath();
  
  data.forEach((value, index) => {
    const x = padding + index * stepX;
    const y = height - padding - (value / maxValue) * chartHeight;
    
    if (index === 0) {
      ctx.moveTo(x, y);
    } else {
      ctx.lineTo(x, y);
    }
  });
  
  ctx.stroke();
  
  // Draw data points
  ctx.fillStyle = '#3b82f6';
  data.forEach((value, index) => {
    const x = padding + index * stepX;
    const y = height - padding - (value / maxValue) * chartHeight;
    
    ctx.beginPath();
    ctx.arc(x, y, 4, 0, 2 * Math.PI);
    ctx.fill();
  });
  
  // Draw labels
  ctx.fillStyle = '#64748b';
  ctx.textAlign = 'center';
  labels.forEach((label, index) => {
    const x = padding + index * stepX;
    ctx.fillText(label, x, height - padding + 20);
  });
}

// Tab switching
function switchUserTab(tab) {
  currentUserTab = tab;
  
  // Update tab buttons
  document.querySelectorAll('.user-tabs .tab-btn').forEach(btn => btn.classList.remove('active'));
  event.target.classList.add('active');
  
  // Show/hide tab content
  document.getElementById('usersTab').style.display = tab === 'users' ? 'block' : 'none';
  document.getElementById('ordersTab').style.display = tab === 'orders' ? 'block' : 'none';
  document.getElementById('activityTab').style.display = tab === 'activity' ? 'block' : 'none';
  
  // Load appropriate content
  if (tab === 'users') {
    loadUsersTable();
  } else if (tab === 'orders') {
    loadOrderHistory();
  } else if (tab === 'activity') {
    loadActivityLog();
  }
  
  currentPage = 1;
  updatePaginationInfo();
}

// Load users table
function loadUsersTable() {
  const tbody = document.getElementById('usersTableBody');
  if (!tbody) return;
  
  const startIndex = (currentPage - 1) * itemsPerPage;
  const endIndex = startIndex + itemsPerPage;
  const paginatedUsers = filteredUsers.slice(startIndex, endIndex);
  
  const usersHTML = paginatedUsers.map(user => `
    <tr>
      <td class="user-info">
        <div class="user-avatar">${user.djName.charAt(0)}</div>
        <div class="user-details">
          <div class="user-name">${user.djName}</div>
          <div class="user-username">@${user.username}</div>
        </div>
      </td>
      <td class="dj-name">${user.djName}</td>
      <td class="user-email">${user.email}</td>
      <td>
        <span class="subscription-badge subscription-${user.subscription}">${user.subscription}</span>
      </td>
      <td class="credits-count">${user.credits}</td>
      <td class="join-date">${formatDate(user.joinDate)}</td>
      <td>
        <span class="status-badge status-${user.status}">${user.status}</span>
      </td>
      <td class="table-actions">
        <button class="action-btn view" onclick="viewUser(${user.id})" title="View Details">
          <i class="fas fa-eye"></i>
        </button>
        <button class="action-btn edit" onclick="editUser(${user.id})" title="Edit User">
          <i class="fas fa-edit"></i>
        </button>
        <button class="action-btn ${user.status === 'active' ? 'suspend' : 'edit'}" 
                onclick="${user.status === 'active' ? 'suspendUser' : 'activateUser'}(${user.id})" 
                title="${user.status === 'active' ? 'Suspend User' : 'Activate User'}">
          <i class="fas fa-${user.status === 'active' ? 'ban' : 'check'}"></i>
        </button>
      </td>
    </tr>
  `).join('');
  
  tbody.innerHTML = usersHTML;
  updatePaginationInfo();
}

// Load order history
function loadOrderHistory() {
  // Load order summary
  const totalOrders = orderHistory.length;
  const completedOrders = orderHistory.filter(order => order.status === 'completed').length;
  const averageOrderValue = orderHistory.reduce((sum, order) => sum + order.amount, 0) / totalOrders;
  
  document.getElementById('totalOrdersCount').textContent = totalOrders;
  document.getElementById('completedOrdersCount').textContent = completedOrders;
  document.getElementById('averageOrderValue').textContent = `KSH ${Math.round(averageOrderValue).toLocaleString()}`;
  
  // Load order table
  const tbody = document.getElementById('orderHistoryTableBody');
  if (!tbody) return;
  
  const startIndex = (currentPage - 1) * itemsPerPage;
  const endIndex = startIndex + itemsPerPage;
  const paginatedOrders = filteredOrders.slice(startIndex, endIndex);
  
  const ordersHTML = paginatedOrders.map(order => {
    const user = usersData.find(u => u.id === order.userId);
    return `
      <tr>
        <td class="order-id">${order.id}</td>
        <td class="user-info">
          <div class="user-name">${user ? user.djName : 'Unknown'}</div>
          <div class="user-email">${user ? user.email : 'N/A'}</div>
        </td>
        <td>
          <span class="order-type-badge order-type-${order.type}">${order.type}</span>
        </td>
        <td>${order.item}</td>
        <td class="order-amount">KSH ${order.amount.toLocaleString()}</td>
        <td class="order-date">${formatDate(order.date)}</td>
        <td>
          <span class="status-badge status-${order.status === 'completed' ? 'active' : order.status}">${order.status}</span>
        </td>
      </tr>
    `;
  }).join('');
  
  tbody.innerHTML = ordersHTML;
  updatePaginationInfo();
}

// Load activity log
function loadActivityLog() {
  const activityContainer = document.getElementById('activityLog');
  if (!activityContainer) return;

  const startIndex = (currentPage - 1) * itemsPerPage;
  const endIndex = startIndex + itemsPerPage;
  const paginatedActivity = filteredActivity.slice(startIndex, endIndex);

  const activityHTML = paginatedActivity.map(activity => {
    const user = usersData.find(u => u.id === activity.userId);
    return `
      <div class="activity-item activity-${activity.type}">
        <div class="activity-icon">
          <i class="fas fa-${getActivityIcon(activity.type)}"></i>
        </div>
        <div class="activity-content">
          <div class="activity-title">${activity.description}</div>
          <div class="activity-description">User: ${user ? user.djName : 'Unknown'}</div>
          <div class="activity-time">${formatDateTime(activity.timestamp)}</div>
        </div>
      </div>
    `;
  }).join('');

  activityContainer.innerHTML = activityHTML;
  updatePaginationInfo();
}

// Setup filters
function setupUserFilters() {
  const searchUsers = document.getElementById('searchUsers');
  const subscriptionFilter = document.getElementById('subscriptionFilter');
  const statusFilter = document.getElementById('statusFilter');
  const activityTypeFilter = document.getElementById('activityTypeFilter');
  const activityDateFilter = document.getElementById('activityDateFilter');

  if (searchUsers) {
    searchUsers.addEventListener('input', filterUsers);
  }

  if (subscriptionFilter) {
    subscriptionFilter.addEventListener('change', filterUsers);
  }

  if (statusFilter) {
    statusFilter.addEventListener('change', filterUsers);
  }

  if (activityTypeFilter) {
    activityTypeFilter.addEventListener('change', filterActivity);
  }

  if (activityDateFilter) {
    activityDateFilter.addEventListener('change', filterActivity);
  }
}

// Filter users
function filterUsers() {
  const searchTerm = document.getElementById('searchUsers').value.toLowerCase();
  const subscriptionFilter = document.getElementById('subscriptionFilter').value;
  const statusFilter = document.getElementById('statusFilter').value;

  filteredUsers = usersData.filter(user => {
    const matchesSearch = user.djName.toLowerCase().includes(searchTerm) ||
                         user.email.toLowerCase().includes(searchTerm) ||
                         user.username.toLowerCase().includes(searchTerm);
    const matchesSubscription = !subscriptionFilter || user.subscription === subscriptionFilter;
    const matchesStatus = !statusFilter || user.status === statusFilter;

    return matchesSearch && matchesSubscription && matchesStatus;
  });

  currentPage = 1;
  loadUsersTable();
}

// Filter activity
function filterActivity() {
  const typeFilter = document.getElementById('activityTypeFilter').value;
  const dateFilter = document.getElementById('activityDateFilter').value;

  filteredActivity = activityLog.filter(activity => {
    const matchesType = !typeFilter || activity.type === typeFilter;
    const matchesDate = !dateFilter || activity.timestamp.startsWith(dateFilter);

    return matchesType && matchesDate;
  });

  currentPage = 1;
  loadActivityLog();
}

// User management functions
function viewUser(userId) {
  const user = usersData.find(u => u.id === userId);
  if (!user) return;

  const userOrders = orderHistory.filter(order => order.userId === userId);
  const userActivity = activityLog.filter(activity => activity.userId === userId);

  const userDetailsHTML = `
    <div class="user-profile">
      <div class="user-avatar-large">${user.djName.charAt(0)}</div>
      <h3>${user.djName}</h3>
      <p>@${user.username}</p>
      <p>${user.email}</p>
    </div>

    <div class="user-stats-grid">
      <div class="user-stat">
        <h4>Subscription</h4>
        <span class="subscription-badge subscription-${user.subscription}">${user.subscription}</span>
      </div>
      <div class="user-stat">
        <h4>Credits</h4>
        <p>${user.credits}</p>
      </div>
      <div class="user-stat">
        <h4>Total Spent</h4>
        <p>KSH ${user.totalSpent.toLocaleString()}</p>
      </div>
      <div class="user-stat">
        <h4>Downloads</h4>
        <p>${user.downloads}</p>
      </div>
    </div>

    <div class="user-recent-orders">
      <h4>Recent Orders (${userOrders.length})</h4>
      ${userOrders.slice(0, 3).map(order => `
        <div class="order-item">
          <span>${order.item}</span>
          <span>KSH ${order.amount.toLocaleString()}</span>
          <span>${formatDate(order.date)}</span>
        </div>
      `).join('')}
    </div>
  `;

  document.getElementById('userDetails').innerHTML = userDetailsHTML;
  document.getElementById('userModal').classList.add('active');
  document.body.style.overflow = 'hidden';
}

function closeUserModal() {
  document.getElementById('userModal').classList.remove('active');
  document.body.style.overflow = '';
}

function editUser(userId) {
  const user = usersData.find(u => u.id === userId);
  if (!user) return;

  // Simple edit functionality - in a real app, this would open a proper edit form
  const newDjName = prompt('Edit DJ Name:', user.djName);
  if (newDjName && newDjName !== user.djName) {
    user.djName = newDjName;
    loadUsersTable();
    showNotification('User updated successfully', 'success');
  }
}

function suspendUser(userId) {
  const user = usersData.find(u => u.id === userId);
  if (!user) return;

  if (confirm(`Suspend user ${user.djName}?`)) {
    user.status = 'suspended';
    loadUsersTable();
    showNotification('User suspended successfully', 'success');
  }
}

function activateUser(userId) {
  const user = usersData.find(u => u.id === userId);
  if (!user) return;

  if (confirm(`Activate user ${user.djName}?`)) {
    user.status = 'active';
    loadUsersTable();
    showNotification('User activated successfully', 'success');
  }
}

// Chart switching
function switchChart(type) {
  document.querySelectorAll('.chart-btn').forEach(btn => btn.classList.remove('active'));
  event.target.classList.add('active');

  // In a real app, this would load different chart data
  initializeRevenueChart();
}

// Pagination
function setupPagination() {
  updatePaginationInfo();
}

function changePage(direction) {
  let currentData;
  if (currentUserTab === 'users') {
    currentData = filteredUsers;
  } else if (currentUserTab === 'orders') {
    currentData = filteredOrders;
  } else {
    currentData = filteredActivity;
  }

  const totalPages = Math.ceil(currentData.length / itemsPerPage);
  const newPage = currentPage + direction;

  if (newPage >= 1 && newPage <= totalPages) {
    currentPage = newPage;

    if (currentUserTab === 'users') {
      loadUsersTable();
    } else if (currentUserTab === 'orders') {
      loadOrderHistory();
    } else {
      loadActivityLog();
    }
  }
}

function updatePaginationInfo() {
  let currentData;
  if (currentUserTab === 'users') {
    currentData = filteredUsers;
  } else if (currentUserTab === 'orders') {
    currentData = filteredOrders;
  } else {
    currentData = filteredActivity;
  }

  const totalPages = Math.ceil(currentData.length / itemsPerPage);
  const pageInfo = document.getElementById('pageInfo');
  const prevBtn = document.getElementById('prevPage');
  const nextBtn = document.getElementById('nextPage');

  if (pageInfo) {
    pageInfo.textContent = `Page ${currentPage} of ${totalPages}`;
  }

  if (prevBtn) {
    prevBtn.disabled = currentPage === 1;
  }

  if (nextBtn) {
    nextBtn.disabled = currentPage === totalPages;
  }
}

// Export functions
function exportUsers() {
  const exportData = filteredUsers.map(user => ({
    'DJ Name': user.djName,
    Username: user.username,
    Email: user.email,
    Subscription: user.subscription,
    Credits: user.credits,
    'Join Date': user.joinDate,
    Status: user.status,
    'Total Spent': user.totalSpent,
    Downloads: user.downloads
  }));

  exportToCSV(exportData, 'users-data.csv');
  showNotification('Users exported successfully', 'success');
}

// Utility functions
function getActivityIcon(type) {
  const icons = {
    login: 'sign-in-alt',
    download: 'download',
    purchase: 'shopping-cart',
    subscription: 'crown'
  };
  return icons[type] || 'info-circle';
}

function formatDate(dateString) {
  const date = new Date(dateString);
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  });
}

function formatDateTime(dateTimeString) {
  const date = new Date(dateTimeString);
  return date.toLocaleString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', () => {
  if (document.getElementById('usersTableBody')) {
    initializeUserManagement();
  }
});
