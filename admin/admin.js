// Admin Dashboard Functionality

// Sample data for dashboard
const dashboardData = {
  stats: {
    totalSongs: 156,
    totalUsers: 1247,
    totalDownloads: 8934,
    totalProducts: 23
  },
  recentActivity: [
    {
      type: 'user_register',
      title: 'New user registered',
      description: 'DJ Maestro joined the platform',
      time: '2 minutes ago',
      icon: 'fas fa-user-plus',
      color: '#10b981'
    },
    {
      type: 'song_upload',
      title: 'New song uploaded',
      description: 'Midnight Vibes by DJ Kenzo',
      time: '15 minutes ago',
      icon: 'fas fa-music',
      color: '#3b82f6'
    },
    {
      type: 'download',
      title: 'High download activity',
      description: 'Afrobeat Fusion reached 100 downloads',
      time: '1 hour ago',
      icon: 'fas fa-download',
      color: '#f59e0b'
    },
    {
      type: 'purchase',
      title: 'Marketplace purchase',
      description: 'DJ Logo Pack purchased',
      time: '2 hours ago',
      icon: 'fas fa-shopping-cart',
      color: '#ef4444'
    }
  ],
  popularSongs: [
    {
      title: 'Midnight Vibes',
      artist: 'DJ Kenzo ft. Sauti Sol',
      cover: 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=80&h=80&fit=crop',
      downloads: 234
    },
    {
      title: 'Afrobeat Fusion',
      artist: 'DJ Maphorisa',
      cover: 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=80&h=80&fit=crop',
      downloads: 189
    },
    {
      title: 'Bongo Beats',
      artist: 'Diamond Platnumz',
      cover: 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=80&h=80&fit=crop',
      downloads: 156
    },
    {
      title: 'Kenyan Vibes',
      artist: 'Ethic Entertainment',
      cover: 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=80&h=80&fit=crop',
      downloads: 143
    }
  ]
};

// Initialize dashboard
function initializeDashboard() {
  loadStats();
  loadRecentActivity();
  loadPopularSongs();
  
  // Add animation to stats cards
  animateStats();
}

// Load statistics
function loadStats() {
  const stats = dashboardData.stats;
  
  // Animate numbers counting up
  animateNumber('totalSongs', stats.totalSongs);
  animateNumber('totalUsers', stats.totalUsers);
  animateNumber('totalDownloads', stats.totalDownloads);
  animateNumber('totalProducts', stats.totalProducts);
}

// Animate number counting
function animateNumber(elementId, targetNumber) {
  const element = document.getElementById(elementId);
  if (!element) return;
  
  const duration = 2000; // 2 seconds
  const steps = 60;
  const increment = targetNumber / steps;
  let current = 0;
  
  const timer = setInterval(() => {
    current += increment;
    if (current >= targetNumber) {
      current = targetNumber;
      clearInterval(timer);
    }
    element.textContent = Math.floor(current).toLocaleString();
  }, duration / steps);
}

// Load recent activity
function loadRecentActivity() {
  const activityContainer = document.getElementById('recentActivity');
  if (!activityContainer) return;
  
  const activityHTML = dashboardData.recentActivity.map(activity => `
    <div class="activity-item">
      <div class="activity-icon" style="background-color: ${activity.color}">
        <i class="${activity.icon}"></i>
      </div>
      <div class="activity-content">
        <div class="activity-title">${activity.title}</div>
        <div class="activity-description">${activity.description}</div>
        <div class="activity-time">${activity.time}</div>
      </div>
    </div>
  `).join('');
  
  activityContainer.innerHTML = activityHTML;
}

// Load popular songs
function loadPopularSongs() {
  const songsContainer = document.getElementById('popularSongs');
  if (!songsContainer) return;
  
  const songsHTML = dashboardData.popularSongs.map(song => `
    <div class="popular-song-card">
      <img src="${song.cover}" alt="${song.title}" class="song-cover">
      <div class="song-title">${song.title}</div>
      <div class="song-artist">${song.artist}</div>
      <div class="song-downloads">${song.downloads} downloads</div>
    </div>
  `).join('');
  
  songsContainer.innerHTML = songsHTML;
}

// Animate stats cards on scroll
function animateStats() {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
      }
    });
  }, {
    threshold: 0.1
  });
  
  document.querySelectorAll('.stat-card').forEach((card, index) => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    card.style.transition = `all 0.6s ease ${index * 0.1}s`;
    observer.observe(card);
  });
}

// Sidebar toggle for mobile
function toggleSidebar() {
  const sidebar = document.querySelector('.admin-sidebar');
  sidebar.classList.toggle('active');
}

// Close sidebar when clicking outside on mobile
document.addEventListener('click', (e) => {
  const sidebar = document.querySelector('.admin-sidebar');
  const toggleBtn = document.querySelector('.sidebar-toggle');
  
  if (window.innerWidth <= 768 && 
      !sidebar.contains(e.target) && 
      !toggleBtn.contains(e.target) && 
      sidebar.classList.contains('active')) {
    sidebar.classList.remove('active');
  }
});

// Handle window resize
window.addEventListener('resize', () => {
  const sidebar = document.querySelector('.admin-sidebar');
  if (window.innerWidth > 768) {
    sidebar.classList.remove('active');
  }
});

// Utility functions for other admin pages
function showNotification(message, type = 'success') {
  const notification = document.createElement('div');
  notification.className = `notification notification-${type}`;
  notification.innerHTML = `
    <div class="notification-content">
      <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
      <span>${message}</span>
    </div>
    <button class="notification-close" onclick="this.parentElement.remove()">
      <i class="fas fa-times"></i>
    </button>
  `;
  
  document.body.appendChild(notification);
  
  // Auto remove after 5 seconds
  setTimeout(() => {
    if (notification.parentElement) {
      notification.remove();
    }
  }, 5000);
}

// Form validation helper
function validateForm(formElement) {
  const inputs = formElement.querySelectorAll('input[required], textarea[required], select[required]');
  let isValid = true;
  
  inputs.forEach(input => {
    const errorElement = input.parentElement.querySelector('.error-message');
    
    if (!input.value.trim()) {
      isValid = false;
      input.classList.add('error');
      
      if (!errorElement) {
        const error = document.createElement('div');
        error.className = 'error-message';
        error.textContent = 'This field is required';
        input.parentElement.appendChild(error);
      }
    } else {
      input.classList.remove('error');
      if (errorElement) {
        errorElement.remove();
      }
    }
  });
  
  return isValid;
}

// File upload helper
function handleFileUpload(inputElement, callback) {
  const file = inputElement.files[0];
  if (!file) return;
  
  // Validate file type
  const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
  if (!allowedTypes.includes(file.type)) {
    showNotification('Please select a valid image file (JPEG, PNG, GIF, or WebP)', 'error');
    return;
  }
  
  // Validate file size (max 5MB)
  if (file.size > 5 * 1024 * 1024) {
    showNotification('File size must be less than 5MB', 'error');
    return;
  }
  
  // Create preview
  const reader = new FileReader();
  reader.onload = function(e) {
    if (callback) {
      callback(e.target.result, file);
    }
  };
  reader.readAsDataURL(file);
}

// Data export helper
function exportToCSV(data, filename) {
  const csv = convertToCSV(data);
  const blob = new Blob([csv], { type: 'text/csv' });
  const url = window.URL.createObjectURL(blob);
  
  const a = document.createElement('a');
  a.href = url;
  a.download = filename;
  a.click();
  
  window.URL.revokeObjectURL(url);
}

function convertToCSV(data) {
  if (!data.length) return '';
  
  const headers = Object.keys(data[0]);
  const csvHeaders = headers.join(',');
  
  const csvRows = data.map(row => {
    return headers.map(header => {
      const value = row[header];
      return typeof value === 'string' ? `"${value.replace(/"/g, '""')}"` : value;
    }).join(',');
  });
  
  return [csvHeaders, ...csvRows].join('\n');
}

// Initialize dashboard when page loads
document.addEventListener('DOMContentLoaded', () => {
  if (document.getElementById('totalSongs')) {
    initializeDashboard();
  }
});
