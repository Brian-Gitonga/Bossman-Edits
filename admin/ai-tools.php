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

        <!-- AI Tools Content -->
        <div class="admin-content">
            <!-- AI Stats -->
            <div class="ai-stats">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" id="totalAiRequests">0</h3>
                        <p class="stat-label">AI Requests Today</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-list-music"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" id="playlistsGenerated">0</h3>
                        <p class="stat-label">Playlists Generated</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-thumbs-up"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" id="aiAccuracy">0</h3>
                        <p class="stat-label">AI Accuracy %</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-brain"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" id="modelUsage">0</h3>
                        <p class="stat-label">Model API Calls</p>
                    </div>
                </div>
            </div>

            <!-- AI Tools Tabs -->
            <div class="ai-tabs">
                <button class="tab-btn active" onclick="switchAiTab('playlist')">Playlist Generation</button>
                <button class="tab-btn" onclick="switchAiTab('analytics')">AI Analytics</button>
                <button class="tab-btn" onclick="switchAiTab('training')">Training Data</button>
                <button class="tab-btn" onclick="switchAiTab('settings')">AI Settings</button>
            </div>

            <!-- Playlist Generation Tab -->
            <div class="tab-content" id="playlistTab">
                <div class="ai-tool-section">
                    <h2>AI Playlist Generation Monitor</h2>
                    <p>Monitor and manage AI-generated playlists from user requests</p>
                    
                    <!-- Recent AI Playlists -->
                    <div class="recent-playlists">
                        <div class="section-header">
                            <h3>Recent AI Playlists</h3>
                            <button class="btn-secondary" onclick="refreshPlaylists()">
                                <i class="fas fa-refresh"></i>
                                Refresh
                            </button>
                        </div>
                        
                        <div class="playlists-table-container">
                            <table class="playlists-table">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Prompt</th>
                                        <th>Songs Generated</th>
                                        <th>AI Model</th>
                                        <th>Confidence</th>
                                        <th>Feedback</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="playlistsTableBody">
                                    <!-- Playlists will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- AI Analytics Tab -->
            <div class="tab-content" id="analyticsTab" style="display: none;">
                <div class="ai-tool-section">
                    <h2>AI Performance Analytics</h2>
                    <p>Analyze AI model performance and user satisfaction</p>
                    
                    <!-- AI Performance Charts -->
                    <div class="ai-charts-grid">
                        <div class="chart-container">
                            <h3>Daily AI Requests</h3>
                            <canvas id="aiRequestsChart" width="400" height="200"></canvas>
                        </div>
                        <div class="chart-container">
                            <h3>User Satisfaction</h3>
                            <canvas id="satisfactionChart" width="400" height="200"></canvas>
                        </div>
                        <div class="chart-container">
                            <h3>Model Performance</h3>
                            <canvas id="modelPerformanceChart" width="400" height="200"></canvas>
                        </div>
                        <div class="chart-container">
                            <h3>Popular Genres</h3>
                            <canvas id="genreChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Training Data Tab -->
            <div class="tab-content" id="trainingTab" style="display: none;">
                <div class="ai-tool-section">
                    <h2>AI Training Data Management</h2>
                    <p>Manage training data for improving AI recommendations</p>
                    
                    <!-- Training Data Actions -->
                    <div class="training-actions">
                        <button class="btn-primary" onclick="exportTrainingData()">
                            <i class="fas fa-download"></i>
                            Export Training Data
                        </button>
                        <button class="btn-secondary" onclick="processTrainingData()">
                            <i class="fas fa-cog"></i>
                            Process New Data
                        </button>
                        <button class="btn-warning" onclick="cleanTrainingData()">
                            <i class="fas fa-broom"></i>
                            Clean Data
                        </button>
                    </div>
                    
                    <!-- Training Data Stats -->
                    <div class="training-stats">
                        <div class="training-stat">
                            <h4>User Preferences</h4>
                            <p class="stat-value" id="userPreferencesCount">0</p>
                        </div>
                        <div class="training-stat">
                            <h4>Playlist Feedback</h4>
                            <p class="stat-value" id="playlistFeedbackCount">0</p>
                        </div>
                        <div class="training-stat">
                            <h4>Song Interactions</h4>
                            <p class="stat-value" id="songInteractionsCount">0</p>
                        </div>
                        <div class="training-stat">
                            <h4>Search Queries</h4>
                            <p class="stat-value" id="searchQueriesCount">0</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- AI Settings Tab -->
            <div class="tab-content" id="settingsTab" style="display: none;">
                <div class="ai-tool-section">
                    <h2>AI Configuration Settings</h2>
                    <p>Configure AI models and parameters</p>
                    
                    <!-- AI Settings Form -->
                    <form class="ai-settings-form" id="aiSettingsForm">
                        <div class="settings-grid">
                            <div class="setting-group">
                                <label for="aiModel">Primary AI Model</label>
                                <select id="aiModel" name="ai_model">
                                    <option value="anthropic/claude-3-sonnet">Claude 3 Sonnet</option>
                                    <option value="anthropic/claude-3-haiku">Claude 3 Haiku</option>
                                    <option value="openai/gpt-4">GPT-4</option>
                                    <option value="openai/gpt-3.5-turbo">GPT-3.5 Turbo</option>
                                </select>
                            </div>
                            
                            <div class="setting-group">
                                <label for="apiKey">OpenRouter API Key</label>
                                <input type="password" id="apiKey" name="api_key" placeholder="Enter API key">
                            </div>
                            
                            <div class="setting-group">
                                <label for="maxTokens">Max Tokens</label>
                                <input type="number" id="maxTokens" name="max_tokens" value="1000" min="100" max="4000">
                            </div>
                            
                            <div class="setting-group">
                                <label for="temperature">Temperature</label>
                                <input type="number" id="temperature" name="temperature" value="0.7" min="0" max="2" step="0.1">
                            </div>
                            
                            <div class="setting-group">
                                <label for="playlistEnabled">Enable AI Playlists</label>
                                <input type="checkbox" id="playlistEnabled" name="playlist_enabled" checked>
                            </div>
                            
                            <div class="setting-group">
                                <label for="recommendationsEnabled">Enable AI Recommendations</label>
                                <input type="checkbox" id="recommendationsEnabled" name="recommendations_enabled" checked>
                            </div>
                            
                            <div class="setting-group">
                                <label for="rateLimitPerHour">Rate Limit (per hour)</label>
                                <input type="number" id="rateLimitPerHour" name="rate_limit_per_hour" value="100" min="10" max="1000">
                            </div>
                            
                            <div class="setting-group">
                                <label for="confidenceThreshold">Confidence Threshold</label>
                                <input type="number" id="confidenceThreshold" name="confidence_threshold" value="0.8" min="0.1" max="1" step="0.1">
                            </div>
                        </div>
                        
                        <div class="settings-actions">
                            <button type="button" class="btn-secondary" onclick="testAiConnection()">
                                <i class="fas fa-plug"></i>
                                Test Connection
                            </button>
                            <button type="submit" class="btn-primary">
                                <i class="fas fa-save"></i>
                                Save Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <?php include 'components/footer.php'; ?>
    
    <script src="admin.js"></script>
    <script src="ai-tools.js"></script>
</body>
</html>
