<?php
// Include session management
require_once 'config/session.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Playlist Maker - Bossman Edits</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="ai-playlist.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'components/header.php'; ?>

    <!-- Main Content -->
    <main class="main">
        <!-- AI Playlist Hero -->
        <section class="ai-hero">
            <div class="hero-content">
                <div class="hero-badges">
                    <div class="ai-badge">
                        <i class="fas fa-robot"></i>
                        AI POWERED
                    </div>
                </div>
                <h1 class="hero-title">AI Playlist Maker</h1>
                <p class="hero-subtitle">Create perfect playlists with artificial intelligence</p>
                <p class="hero-description">Tell our AI what you're looking for and get personalized playlists featuring the best East African music.</p>
            </div>
        </section>

        <!-- Suggestion Cards -->
        <section class="suggestions-section">
            <h2 class="suggestions-title">Popular Playlist Ideas</h2>
            <div class="suggestions-grid">
                <div class="suggestion-card" onclick="generatePlaylist('Pawa Bongo Mix 2025 Latest Playlist ft Jay Melody, Diamond Platnumz, Harmonize')">
                    <div class="suggestion-icon">
                        <i class="fas fa-fire"></i>
                    </div>
                    <div class="suggestion-content">
                        <h3>Pawa Bongo Mix 2025</h3>
                        <p>Latest hits ft Jay Melody, Diamond Platnumz, Harmonize</p>
                    </div>
                </div>

                <div class="suggestion-card" onclick="generatePlaylist('Afrobeat Workout Mix with Burna Boy, Wizkid, Davido vibes')">
                    <div class="suggestion-icon">
                        <i class="fas fa-dumbbell"></i>
                    </div>
                    <div class="suggestion-content">
                        <h3>Afrobeat Workout</h3>
                        <p>High energy mix with Burna Boy, Wizkid, Davido vibes</p>
                    </div>
                </div>

                <div class="suggestion-card" onclick="generatePlaylist('Kenyan Gengetone Mix 2025 ft Ethic, Boondocks Gang, Sailors')">
                    <div class="suggestion-icon">
                        <i class="fas fa-headphones"></i>
                    </div>
                    <div class="suggestion-content">
                        <h3>Kenyan Gengetone</h3>
                        <p>Fresh Gengetone ft Ethic, Boondocks Gang, Sailors</p>
                    </div>
                </div>

                <div class="suggestion-card" onclick="generatePlaylist('East African Love Songs - Romantic Bongo and Afrobeat')">
                    <div class="suggestion-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <div class="suggestion-content">
                        <h3>East African Love</h3>
                        <p>Romantic Bongo and Afrobeat love songs</p>
                    </div>
                </div>

                <div class="suggestion-card" onclick="generatePlaylist('DJ Mix Ready - Extended Versions and Instrumentals')">
                    <div class="suggestion-icon">
                        <i class="fas fa-turntable"></i>
                    </div>
                    <div class="suggestion-content">
                        <h3>DJ Mix Ready</h3>
                        <p>Extended versions and instrumentals for DJs</p>
                    </div>
                </div>

                <div class="suggestion-card" onclick="generatePlaylist('Throwback East African Classics - 2010s Hits')">
                    <div class="suggestion-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="suggestion-content">
                        <h3>Throwback Classics</h3>
                        <p>2010s East African hits and classics</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Chat Interface -->
        <section class="chat-section">
            <div class="chat-container">
                <div class="chat-header">
                    <div class="chat-avatar">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div class="chat-info">
                        <h3>AI Playlist Assistant</h3>
                        <p class="chat-status">Online</p>
                    </div>
                </div>

                <div class="chat-messages" id="chatMessages">
                    <div class="message ai-message">
                        <div class="message-avatar">
                            <i class="fas fa-robot"></i>
                        </div>
                        <div class="message-content">
                            <p>Hello! I'm your AI Playlist Assistant. Tell me what kind of playlist you'd like to create, and I'll help you build the perfect mix!</p>
                            <span class="message-time">Just now</span>
                        </div>
                    </div>
                </div>

                <div class="chat-input-container">
                    <div class="chat-input">
                        <input type="text" id="chatInput" placeholder="Describe your perfect playlist..." maxlength="500">
                        <button class="send-btn" onclick="sendMessage()">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                    <div class="input-suggestions">
                        <button class="suggestion-chip" onclick="fillInput('Create a party mix with latest Bongo hits')">Party Mix</button>
                        <button class="suggestion-chip" onclick="fillInput('Chill Afrobeat for studying')">Study Music</button>
                        <button class="suggestion-chip" onclick="fillInput('High energy workout playlist')">Workout</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Generated Playlist -->
        <section class="playlist-section" id="playlistSection" style="display: none;">
            <div class="playlist-container">
                <div class="playlist-header">
                    <h2 class="playlist-title" id="playlistTitle">Your AI Generated Playlist</h2>
                    <div class="playlist-actions">
                        <button class="playlist-btn" onclick="downloadPlaylist()">
                            <i class="fas fa-download"></i>
                            Download All
                        </button>
                        <button class="playlist-btn secondary" onclick="regeneratePlaylist()">
                            <i class="fas fa-sync-alt"></i>
                            Regenerate
                        </button>
                    </div>
                </div>
                <div class="chart-table">
                    <div class="table-header desktop-only">
                        <div class="table-col rank-col">#</div>
                        <div class="table-col song-col">Song</div>
                        <div class="table-col bpm-col">BPM</div>
                        <div class="table-col key-col">Key</div>
                        <div class="table-col status-col">Status</div>
                        <div class="table-col release-col">Release</div>
                        <div class="table-col actions-col">Actions</div>
                    </div>

                    <div class="chart-container" id="playlistTracks">
                        <!-- Generated tracks will appear here -->
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3 class="footer-title">Company</h3>
                    <ul class="footer-links">
                        <li><a href="#" class="footer-link">About</a></li>
                        <li><a href="#" class="footer-link">Jobs</a></li>
                        <li><a href="#" class="footer-link">For the Record</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3 class="footer-title">Communities</h3>
                    <ul class="footer-links">
                        <li><a href="#" class="footer-link">For Artists</a></li>
                        <li><a href="#" class="footer-link">Developers</a></li>
                        <li><a href="#" class="footer-link">Advertising</a></li>
                        <li><a href="#" class="footer-link">Investors</a></li>
                        <li><a href="#" class="footer-link">Vendors</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3 class="footer-title">Useful Links</h3>
                    <ul class="footer-links">
                        <li><a href="#" class="footer-link">Support</a></li>
                        <li><a href="#" class="footer-link">Free Mobile App</a></li>
                        <li><a href="#" class="footer-link">Consumer Rights</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3 class="footer-title">Bossman Edits Plans</h3>
                    <ul class="footer-links">
                        <li><a href="#" class="footer-link">Premium Individual</a></li>
                        <li><a href="#" class="footer-link">Premium Duo</a></li>
                        <li><a href="#" class="footer-link">Premium Family</a></li>
                        <li><a href="#" class="footer-link">Premium Student</a></li>
                        <li><a href="#" class="footer-link">Bossman Free</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-social">
                <div class="social-links">
                    <a href="#" class="social-link" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="Facebook">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="YouTube">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="TikTok">
                        <i class="fab fa-tiktok"></i>
                    </a>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="footer-legal">
                    <a href="#" class="legal-link">Legal</a>
                    <a href="#" class="legal-link">Privacy Center</a>
                    <a href="#" class="legal-link">Privacy Policy</a>
                    <a href="#" class="legal-link">Cookies</a>
                    <a href="#" class="legal-link">About Ads</a>
                    <a href="#" class="legal-link">Accessibility</a>
                </div>
                <div class="footer-copyright">
                    <p>&copy; 2025 Bossman Edits</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="ai-playlist.js"></script>
</body>
</html>
