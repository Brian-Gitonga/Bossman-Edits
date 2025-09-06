// AI Tools Management Functionality

// Global variables for AI data management
let aiStats = {
  totalAiRequests: 0,
  playlistsGenerated: 0,
  aiAccuracy: 0,
  modelUsage: 0
};

let aiPlaylists = [];
let trainingData = [];
let currentAiTab = 'playlist';

// Initialize AI tools management
function initializeAiTools() {
  loadAiStats();
  loadAiPlaylists();
  loadTrainingDataStats();
  loadAiSettings();
  setupAiCharts();
}

// Load AI statistics from backend
async function loadAiStats() {
  try {
    const response = await fetch('/admin/api/ai/stats.php');
    const result = await response.json();
    
    if (result.success) {
      aiStats = result.data;
      // Animate numbers
      animateNumber('totalAiRequests', result.data.totalAiRequests);
      animateNumber('playlistsGenerated', result.data.playlistsGenerated);
      animateNumber('aiAccuracy', result.data.aiAccuracy);
      animateNumber('modelUsage', result.data.modelUsage);
    } else {
      showNotification('Failed to load AI statistics', 'error');
    }
  } catch (error) {
    console.error('Error loading AI stats:', error);
    showNotification('Error loading AI statistics', 'error');
  }
}

// Load AI playlists from backend
async function loadAiPlaylists() {
  try {
    const response = await fetch('/admin/api/ai/playlists.php');
    const result = await response.json();
    
    if (result.success) {
      aiPlaylists = result.data.playlists;
      displayAiPlaylists();
    } else {
      showNotification('Failed to load AI playlists', 'error');
    }
  } catch (error) {
    console.error('Error loading AI playlists:', error);
    showNotification('Error loading AI playlists', 'error');
  }
}

// Display AI playlists table
function displayAiPlaylists() {
  const tbody = document.getElementById('playlistsTableBody');
  if (!tbody) return;
  
  const playlistsHTML = aiPlaylists.map(playlist => `
    <tr>
      <td class="user-info">
        <div class="user-name">${playlist.user_name || 'Anonymous'}</div>
        <div class="user-email">${playlist.user_email || 'N/A'}</div>
      </td>
      <td class="playlist-prompt">
        <div class="prompt-text">${playlist.prompt.substring(0, 50)}${playlist.prompt.length > 50 ? '...' : ''}</div>
        <div class="prompt-type">${playlist.playlist_type || 'General'}</div>
      </td>
      <td class="songs-count">${playlist.generated_songs ? JSON.parse(playlist.generated_songs).length : 0}</td>
      <td class="ai-model">${playlist.ai_model_used || 'Unknown'}</td>
      <td class="confidence-score">
        <div class="confidence-bar">
          <div class="confidence-fill" style="width: ${(playlist.ai_confidence_score || 0) * 100}%"></div>
        </div>
        <span>${((playlist.ai_confidence_score || 0) * 100).toFixed(1)}%</span>
      </td>
      <td class="user-feedback">
        <span class="feedback-badge feedback-${playlist.user_feedback || 'neutral'}">${playlist.user_feedback || 'No feedback'}</span>
      </td>
      <td class="created-date">${formatDateTime(playlist.created_at)}</td>
      <td class="table-actions">
        <button class="action-btn view" onclick="viewPlaylistDetails(${playlist.id})" title="View Details">
          <i class="fas fa-eye"></i>
        </button>
        <button class="action-btn analyze" onclick="analyzePlaylist(${playlist.id})" title="Analyze">
          <i class="fas fa-chart-line"></i>
        </button>
      </td>
    </tr>
  `).join('');
  
  tbody.innerHTML = playlistsHTML;
}

// Tab switching for AI tools
function switchAiTab(tab) {
  currentAiTab = tab;
  
  // Update tab buttons
  document.querySelectorAll('.ai-tabs .tab-btn').forEach(btn => btn.classList.remove('active'));
  event.target.classList.add('active');
  
  // Show/hide tab content
  document.getElementById('playlistTab').style.display = tab === 'playlist' ? 'block' : 'none';
  document.getElementById('analyticsTab').style.display = tab === 'analytics' ? 'block' : 'none';
  document.getElementById('trainingTab').style.display = tab === 'training' ? 'block' : 'none';
  document.getElementById('settingsTab').style.display = tab === 'settings' ? 'block' : 'none';
  
  // Load tab-specific content
  if (tab === 'analytics') {
    loadAiAnalytics();
  } else if (tab === 'training') {
    loadTrainingDataStats();
  } else if (tab === 'settings') {
    loadAiSettings();
  }
}

// Load AI analytics data
async function loadAiAnalytics() {
  try {
    const response = await fetch('/admin/api/ai/analytics.php');
    const result = await response.json();
    
    if (result.success) {
      updateAiCharts(result.data);
    } else {
      showNotification('Failed to load AI analytics', 'error');
    }
  } catch (error) {
    console.error('Error loading AI analytics:', error);
    showNotification('Error loading AI analytics', 'error');
  }
}

// Load training data statistics
async function loadTrainingDataStats() {
  try {
    const response = await fetch('/admin/api/ai/training-stats.php');
    const result = await response.json();
    
    if (result.success) {
      document.getElementById('userPreferencesCount').textContent = result.data.userPreferences.toLocaleString();
      document.getElementById('playlistFeedbackCount').textContent = result.data.playlistFeedback.toLocaleString();
      document.getElementById('songInteractionsCount').textContent = result.data.songInteractions.toLocaleString();
      document.getElementById('searchQueriesCount').textContent = result.data.searchQueries.toLocaleString();
    } else {
      showNotification('Failed to load training data stats', 'error');
    }
  } catch (error) {
    console.error('Error loading training data stats:', error);
    showNotification('Error loading training data stats', 'error');
  }
}

// Load AI settings
async function loadAiSettings() {
  try {
    const response = await fetch('/admin/api/ai/settings.php');
    const result = await response.json();
    
    if (result.success) {
      const settings = result.data;
      document.getElementById('aiModel').value = settings.ai_model || 'anthropic/claude-3-sonnet';
      document.getElementById('apiKey').value = settings.api_key || '';
      document.getElementById('maxTokens').value = settings.max_tokens || 1000;
      document.getElementById('temperature').value = settings.temperature || 0.7;
      document.getElementById('playlistEnabled').checked = settings.playlist_enabled !== false;
      document.getElementById('recommendationsEnabled').checked = settings.recommendations_enabled !== false;
      document.getElementById('rateLimitPerHour').value = settings.rate_limit_per_hour || 100;
      document.getElementById('confidenceThreshold').value = settings.confidence_threshold || 0.8;
    } else {
      showNotification('Failed to load AI settings', 'error');
    }
  } catch (error) {
    console.error('Error loading AI settings:', error);
    showNotification('Error loading AI settings', 'error');
  }
}

// Setup AI charts
function setupAiCharts() {
  // Initialize empty charts - will be populated when analytics tab is loaded
  const chartIds = ['aiRequestsChart', 'satisfactionChart', 'modelPerformanceChart', 'genreChart'];
  
  chartIds.forEach(chartId => {
    const canvas = document.getElementById(chartId);
    if (canvas) {
      const ctx = canvas.getContext('2d');
      ctx.fillStyle = '#64748b';
      ctx.font = '14px Inter';
      ctx.textAlign = 'center';
      ctx.fillText('Loading chart data...', canvas.width / 2, canvas.height / 2);
    }
  });
}

// Update AI charts with data
function updateAiCharts(data) {
  // AI Requests Chart
  if (data.dailyRequests) {
    drawLineChart('aiRequestsChart', data.dailyRequests, 'AI Requests');
  }
  
  // Satisfaction Chart
  if (data.satisfaction) {
    drawPieChart('satisfactionChart', data.satisfaction, 'User Satisfaction');
  }
  
  // Model Performance Chart
  if (data.modelPerformance) {
    drawBarChart('modelPerformanceChart', data.modelPerformance, 'Model Performance');
  }
  
  // Genre Chart
  if (data.popularGenres) {
    drawBarChart('genreChart', data.popularGenres, 'Popular Genres');
  }
}

// Simple chart drawing functions (can be replaced with Chart.js for more features)
function drawLineChart(canvasId, data, title) {
  const canvas = document.getElementById(canvasId);
  if (!canvas) return;
  
  const ctx = canvas.getContext('2d');
  const width = canvas.width;
  const height = canvas.height;
  const padding = 40;
  
  // Clear canvas
  ctx.clearRect(0, 0, width, height);
  
  // Draw title
  ctx.fillStyle = '#1e293b';
  ctx.font = '16px Inter';
  ctx.textAlign = 'center';
  ctx.fillText(title, width / 2, 20);
  
  // Draw chart (simplified implementation)
  ctx.strokeStyle = '#3b82f6';
  ctx.lineWidth = 2;
  ctx.beginPath();
  
  const chartWidth = width - padding * 2;
  const chartHeight = height - padding * 2 - 30;
  const maxValue = Math.max(...data.map(d => d.value));
  
  data.forEach((point, index) => {
    const x = padding + (index / (data.length - 1)) * chartWidth;
    const y = padding + 30 + chartHeight - (point.value / maxValue) * chartHeight;
    
    if (index === 0) {
      ctx.moveTo(x, y);
    } else {
      ctx.lineTo(x, y);
    }
  });
  
  ctx.stroke();
}

function drawPieChart(canvasId, data, title) {
  const canvas = document.getElementById(canvasId);
  if (!canvas) return;
  
  const ctx = canvas.getContext('2d');
  const width = canvas.width;
  const height = canvas.height;
  const centerX = width / 2;
  const centerY = height / 2 + 10;
  const radius = Math.min(width, height) / 3;
  
  // Clear canvas
  ctx.clearRect(0, 0, width, height);
  
  // Draw title
  ctx.fillStyle = '#1e293b';
  ctx.font = '16px Inter';
  ctx.textAlign = 'center';
  ctx.fillText(title, width / 2, 20);
  
  // Draw pie chart (simplified implementation)
  const total = data.reduce((sum, item) => sum + item.value, 0);
  let currentAngle = 0;
  const colors = ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'];
  
  data.forEach((item, index) => {
    const sliceAngle = (item.value / total) * 2 * Math.PI;
    
    ctx.fillStyle = colors[index % colors.length];
    ctx.beginPath();
    ctx.moveTo(centerX, centerY);
    ctx.arc(centerX, centerY, radius, currentAngle, currentAngle + sliceAngle);
    ctx.closePath();
    ctx.fill();
    
    currentAngle += sliceAngle;
  });
}

function drawBarChart(canvasId, data, title) {
  const canvas = document.getElementById(canvasId);
  if (!canvas) return;
  
  const ctx = canvas.getContext('2d');
  const width = canvas.width;
  const height = canvas.height;
  const padding = 40;
  
  // Clear canvas
  ctx.clearRect(0, 0, width, height);
  
  // Draw title
  ctx.fillStyle = '#1e293b';
  ctx.font = '16px Inter';
  ctx.textAlign = 'center';
  ctx.fillText(title, width / 2, 20);
  
  // Draw bar chart (simplified implementation)
  const chartWidth = width - padding * 2;
  const chartHeight = height - padding * 2 - 30;
  const barWidth = chartWidth / data.length * 0.8;
  const maxValue = Math.max(...data.map(d => d.value));
  
  data.forEach((item, index) => {
    const barHeight = (item.value / maxValue) * chartHeight;
    const x = padding + index * (chartWidth / data.length) + (chartWidth / data.length - barWidth) / 2;
    const y = padding + 30 + chartHeight - barHeight;
    
    ctx.fillStyle = '#3b82f6';
    ctx.fillRect(x, y, barWidth, barHeight);
    
    // Draw label
    ctx.fillStyle = '#64748b';
    ctx.font = '12px Inter';
    ctx.textAlign = 'center';
    ctx.fillText(item.label, x + barWidth / 2, height - 10);
  });
}

// AI Tools Actions
function refreshPlaylists() {
  loadAiPlaylists();
  showNotification('Playlists refreshed', 'success');
}

function viewPlaylistDetails(playlistId) {
  const playlist = aiPlaylists.find(p => p.id === playlistId);
  if (!playlist) return;
  
  // This would open a detailed modal - placeholder for now
  alert(`Playlist Details:\n\nUser: ${playlist.user_name || 'Anonymous'}\nPrompt: ${playlist.prompt}\nSongs: ${playlist.generated_songs ? JSON.parse(playlist.generated_songs).length : 0}\nConfidence: ${((playlist.ai_confidence_score || 0) * 100).toFixed(1)}%`);
}

function analyzePlaylist(playlistId) {
  // This would perform detailed analysis - placeholder for now
  showNotification('Analyzing playlist...', 'info');
  
  setTimeout(() => {
    showNotification('Playlist analysis complete', 'success');
  }, 2000);
}

function exportTrainingData() {
  showNotification('Exporting training data...', 'info');
  
  // This would trigger a backend export
  setTimeout(() => {
    showNotification('Training data exported successfully', 'success');
  }, 3000);
}

function processTrainingData() {
  showNotification('Processing training data...', 'info');
  
  // This would trigger backend processing
  setTimeout(() => {
    showNotification('Training data processed successfully', 'success');
    loadTrainingDataStats();
  }, 5000);
}

function cleanTrainingData() {
  if (confirm('Are you sure you want to clean training data? This will remove outdated and low-quality data.')) {
    showNotification('Cleaning training data...', 'info');
    
    setTimeout(() => {
      showNotification('Training data cleaned successfully', 'success');
      loadTrainingDataStats();
    }, 4000);
  }
}

async function testAiConnection() {
  const apiKey = document.getElementById('apiKey').value;
  const model = document.getElementById('aiModel').value;
  
  if (!apiKey) {
    showNotification('Please enter an API key first', 'warning');
    return;
  }
  
  showNotification('Testing AI connection...', 'info');
  
  try {
    const response = await fetch('/admin/api/ai/test-connection.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        api_key: apiKey,
        model: model
      })
    });
    
    const result = await response.json();
    
    if (result.success) {
      showNotification('AI connection successful!', 'success');
    } else {
      showNotification(result.message || 'AI connection failed', 'error');
    }
  } catch (error) {
    console.error('Error testing AI connection:', error);
    showNotification('Error testing AI connection', 'error');
  }
}

// AI Settings Form Submission
document.addEventListener('DOMContentLoaded', () => {
  const aiSettingsForm = document.getElementById('aiSettingsForm');
  if (aiSettingsForm) {
    aiSettingsForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      
      const formData = new FormData(aiSettingsForm);
      const settings = Object.fromEntries(formData.entries());
      
      // Convert checkboxes to boolean
      settings.playlist_enabled = formData.has('playlist_enabled');
      settings.recommendations_enabled = formData.has('recommendations_enabled');
      
      try {
        const response = await fetch('/admin/api/ai/save-settings.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify(settings)
        });
        
        const result = await response.json();
        
        if (result.success) {
          showNotification('AI settings saved successfully', 'success');
        } else {
          showNotification(result.message || 'Failed to save AI settings', 'error');
        }
      } catch (error) {
        console.error('Error saving AI settings:', error);
        showNotification('Error saving AI settings', 'error');
      }
    });
  }
  
  // Initialize AI tools management
  if (document.getElementById('playlistsTableBody')) {
    initializeAiTools();
  }
});

// Utility functions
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
