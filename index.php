<?php
// Include session management and database
require_once 'config/session.php';
require_once 'config/database.php';

// Pagination settings
$songsPerPage = isset($_GET['per_page']) ? max(10, min(50, intval($_GET['per_page']))) : 20;
$currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($currentPage - 1) * $songsPerPage;

// Filter settings
$genreFilter = isset($_GET['genre']) && $_GET['genre'] !== 'all' ? sanitizeInput($_GET['genre']) : null;
$searchQuery = isset($_GET['search']) ? sanitizeInput($_GET['search']) : null;
$bpmFilter = isset($_GET['bpm']) && $_GET['bpm'] !== 'all' ? sanitizeInput($_GET['bpm']) : null;

// Build query conditions
$whereConditions = ['s.is_active = 1'];
$queryParams = [];

if ($genreFilter) {
    $whereConditions[] = 's.genre = ?';
    $queryParams[] = $genreFilter;
}

if ($searchQuery) {
    $whereConditions[] = '(s.title LIKE ? OR s.artist LIKE ? OR s.album LIKE ?)';
    $searchTerm = "%$searchQuery%";
    $queryParams[] = $searchTerm;
    $queryParams[] = $searchTerm;
    $queryParams[] = $searchTerm;
}

if ($bpmFilter) {
    switch ($bpmFilter) {
        case '60-90':
            $whereConditions[] = 's.bpm >= 60 AND s.bpm <= 90';
            break;
        case '90-120':
            $whereConditions[] = 's.bpm >= 90 AND s.bpm <= 120';
            break;
        case '120-150':
            $whereConditions[] = 's.bpm >= 120 AND s.bpm <= 150';
            break;
        case '150+':
            $whereConditions[] = 's.bpm >= 150';
            break;
    }
}

$whereClause = implode(' AND ', $whereConditions);

try {
    // Get total count for pagination
    $countQuery = "SELECT COUNT(*) as total FROM songs s WHERE $whereClause";
    $totalResult = fetchRow($countQuery, $queryParams);
    $totalSongs = $totalResult['total'];
    $totalPages = ceil($totalSongs / $songsPerPage);

    // Determine sort order - if BPM filter is active, sort by BPM
    $orderBy = $bpmFilter ? 's.bpm ASC, s.is_featured DESC, s.is_trending DESC' : 's.is_featured DESC, s.is_trending DESC, s.total_downloads DESC, s.created_at DESC';

    // Get songs with file availability
    $songsQuery = "
        SELECT s.*,
               GROUP_CONCAT(
                   CONCAT(sf.file_type, ':', sf.is_available)
                   SEPARATOR ','
               ) as file_availability
        FROM songs s
        LEFT JOIN song_files sf ON s.id = sf.song_id
        WHERE $whereClause
        GROUP BY s.id
        ORDER BY $orderBy
        LIMIT ? OFFSET ?
    ";

    $songs = fetchAll($songsQuery, array_merge($queryParams, [$songsPerPage, $offset]));

    // Process file availability for each song
    foreach ($songs as $index => &$song) {
        // Calculate rank number based on current page and position
        $song['rank_number'] = $offset + $index + 1;

        $song['downloads'] = [
            'acapella' => false,
            'instrumental' => false,
            'extended' => false,
            'original' => false
        ];

        if ($song['file_availability']) {
            $files = explode(',', $song['file_availability']);
            foreach ($files as $file) {
                if (strpos($file, ':') !== false) {
                    list($type, $available) = explode(':', $file);
                    if ($available == '1') {
                        $song['downloads'][$type] = true;
                    }
                }
            }
        }

        // Set default cover image if none exists
        if (empty($song['cover_image'])) {
            $song['cover_image'] = 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=300&h=300&fit=crop';
        }

        // Format release date
        if ($song['release_date']) {
            $song['formatted_date'] = date('M j, Y', strtotime($song['release_date']));
        } else {
            $song['formatted_date'] = 'Unknown';
        }

        // Determine if song is new (within last 7 days)
        $song['is_new'] = $song['created_at'] && (strtotime($song['created_at']) > strtotime('-7 days'));
    }

    // Get available genres for filter
    $genresQuery = "SELECT DISTINCT genre FROM songs WHERE is_active = 1 ORDER BY genre";
    $genres = fetchAll($genresQuery);

} catch (Exception $e) {
    error_log("Index page database error: " . $e->getMessage());
    // Fallback to empty arrays
    $songs = [];
    $genres = [];
    $totalSongs = 0;
    $totalPages = 1;
}

// Helper functions for display
function getStatusClass($status) {
    switch ($status) {
        case 'monetizable': return 'available';
        case 'limited': return 'limited';
        case 'blocked': return 'unavailable';
        default: return 'unavailable';
    }
}

function getStatusText($status) {
    switch ($status) {
        case 'monetizable': return 'Available';
        case 'limited': return 'Limited';
        case 'blocked': return 'Blocked';
        default: return 'Unknown';
    }
}

// Helper function to build pagination URL parameters
function buildPaginationParams($page = null) {
    global $genreFilter, $searchQuery, $bpmFilter, $songsPerPage;

    $params = [];
    if ($page !== null) {
        $params[] = 'page=' . $page;
    }
    if ($genreFilter) {
        $params[] = 'genre=' . urlencode($genreFilter);
    }
    if ($searchQuery) {
        $params[] = 'search=' . urlencode($searchQuery);
    }
    if ($bpmFilter) {
        $params[] = 'bpm=' . urlencode($bpmFilter);
    }
    if ($songsPerPage != 20) {
        $params[] = 'per_page=' . $songsPerPage;
    }

    return empty($params) ? '' : '?' . implode('&', $params);
}

// Helper function to get BPM display name
function getBpmDisplayName($bpmFilter) {
    switch ($bpmFilter) {
        case '60-90': return '60-90 BPM';
        case '90-120': return '90-120 BPM';
        case '120-150': return '120-150 BPM';
        case '150+': return '150+ BPM';
        default: return 'All BPM';
    }
}

// Helper function to build BPM filter URL
function buildBpmFilterUrl($bpmValue) {
    global $genreFilter, $searchQuery, $songsPerPage;

    $params = ['page=1']; // Reset to page 1 when changing filters

    if ($genreFilter) {
        $params[] = 'genre=' . urlencode($genreFilter);
    }
    if ($searchQuery) {
        $params[] = 'search=' . urlencode($searchQuery);
    }
    if ($bpmValue !== 'all') {
        $params[] = 'bpm=' . urlencode($bpmValue);
    }
    if ($songsPerPage != 20) {
        $params[] = 'per_page=' . $songsPerPage;
    }

    return '?' . implode('&', $params);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DJ Charts - Weekly Top DJ Songs</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'components/header.php'; ?>

    <!-- Main Content -->
    <main class="main">
        <!-- Hero Banner -->
        <section class="hero">
            <div class="hero-content">
                <div class="hero-badges">
                    <div class="country-badge">KENYA</div>
                    <div class="trending-badge">
                        <i class="fas fa-fire"></i>
                        TRENDING
                    </div>
                </div>
                <h1 class="hero-title">WEEKLY TOP DJ Extends</h1>
                <p class="hero-subtitle">Top August edits</p>
                <p class="hero-description">The week's most popular Acapella, Instrumentals, and Extended versions of DJ songs and remixes.</p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number">500K+</span>
                        <span class="stat-label">Downloads</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">50+</span>
                        <span class="stat-label">Artists</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">Weekly</span>
                        <span class="stat-label">Updates</span>
                    </div>
                </div>
            </div>
            <div class="hero-carousel">
                <div class="carousel-container">
                    <div class="carousel-track" id="carouselTrack">
                        <div class="carousel-slide active">
                            <img src="images/Bongo.jpg" alt="Bongo Music">
                            <div class="slide-overlay">
                                <h3>Bongo Flava</h3>
                                <p>East African Vibes</p>
                            </div>
                        </div>
                        <div class="carousel-slide">
                            <img src="https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=400&h=300&fit=crop" alt="Afrobeat Music">
                            <div class="slide-overlay">
                                <h3>Afrobeat</h3>
                                <p>African Rhythms</p>
                            </div>
                        </div>
                        <div class="carousel-slide">
                            <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400&h=300&fit=crop" alt="Electronic Music">
                            <div class="slide-overlay">
                                <h3>Electronic</h3>
                                <p>Digital Beats</p>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-btn prev" onclick="changeSlide(-1)">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="carousel-btn next" onclick="changeSlide(1)">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
                <div class="carousel-indicators">
                    <button class="indicator active" onclick="goToSlide(0)"></button>
                    <button class="indicator" onclick="goToSlide(1)"></button>
                    <button class="indicator" onclick="goToSlide(2)"></button>
                </div>
            </div>
        </section>

        <!-- Controls -->
        <section class="controls">
            <div class="controls-left">
                <!-- Updated time dropdown with new options -->
                <div class="dropdown">
                    <button class="dropdown-btn">
                        <span>1 month ago</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="dropdown-content">
                        <a href="#">1 month ago</a>
                        <a href="#">1 year</a>
                        <a href="#">All time</a>
                    </div>
                </div>
                <!-- Changed from "Most Popular" to "YouTube Status" dropdown -->
                <div class="dropdown">
                    <button class="dropdown-btn">
                        <span>YouTube Status</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="dropdown-content">
                        <a href="#">Monetizable</a>
                        <a href="#">Not monetizable</a>
                        <a href="#">Blocked</a>
                    </div>
                </div>
                <!-- BPM Filter dropdown -->
                <div class="dropdown">
                    <button class="dropdown-btn">
                        <span><?php echo $bpmFilter ? getBpmDisplayName($bpmFilter) : 'All BPM'; ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="dropdown-content">
                        <a href="<?php echo buildBpmFilterUrl('all'); ?>">All BPM</a>
                        <a href="<?php echo buildBpmFilterUrl('60-90'); ?>" <?php echo $bpmFilter === '60-90' ? 'class="active"' : ''; ?>>60-90 BPM</a>
                        <a href="<?php echo buildBpmFilterUrl('90-120'); ?>" <?php echo $bpmFilter === '90-120' ? 'class="active"' : ''; ?>>90-120 BPM</a>
                        <a href="<?php echo buildBpmFilterUrl('120-150'); ?>" <?php echo $bpmFilter === '120-150' ? 'class="active"' : ''; ?>>120-150 BPM</a>
                        <a href="<?php echo buildBpmFilterUrl('150+'); ?>" <?php echo $bpmFilter === '150+' ? 'class="active"' : ''; ?>>150+ BPM</a>
                    </div>
                </div>
            </div>
            <div class="controls-right">
                <button class="bulk-download-btn" onclick="openBulkDownloadModal()">
                    <i class="fas fa-download"></i>
                    Bulk Download
                </button>
                <button class="view-btn active">
                    <i class="fas fa-list"></i>
                </button>
                <button class="view-btn">
                    <i class="fas fa-th-large"></i>
                </button>
            </div>
        </section>

        <!-- Chart Table -->
        <section class="chart">
            <div class="chart-header desktop-only">
                <div class="chart-col rank-col">Rank</div>
                <div class="chart-col song-col">Song</div>
                <div class="chart-col bpm-col">BPM</div>
                <div class="chart-col key-col">Key</div>
                <div class="chart-col status-col">Status</div>
                <div class="chart-col date-col">Release Date</div>
                <div class="chart-col actions-col">Downloads</div>
            </div>

            <!-- Songs Per Page Selector -->
            <div class="chart-controls">
                <div class="songs-per-page">
                    <label for="songsPerPage">Songs per page:</label>
                    <div class="dropdown songs-dropdown">
                        <button class="dropdown-btn" id="songsPerPageBtn">
                            <span id="songsPerPageText">20</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="dropdown-content" id="songsPerPageDropdown">
                            <a href="#" onclick="setSongsPerPage(10, this)">10</a>
                            <a href="#" onclick="setSongsPerPage(20, this)" class="active">20</a>
                            <a href="#" onclick="setSongsPerPage(50, this)">50</a>
                        </div>
                    </div>
                </div>
                <div class="chart-info">
                    <span id="chartInfo">
                        Showing <?php echo $offset + 1; ?>-<?php echo min($offset + $songsPerPage, $totalSongs); ?> of <?php echo $totalSongs; ?> songs
                        <?php if ($genreFilter): ?>
                            (genre: <?php echo htmlspecialchars($genreFilter); ?>)
                        <?php endif; ?>
                        <?php if ($bpmFilter): ?>
                            (BPM: <?php echo htmlspecialchars($bpmFilter); ?>)
                        <?php endif; ?>
                        <?php if ($searchQuery): ?>
                            (search: "<?php echo htmlspecialchars($searchQuery); ?>")
                        <?php endif; ?>
                    </span>
                </div>
            </div>

            <div class="chart-body" id="chartBody">
                <?php if (empty($songs)): ?>
                    <div class="no-songs">
                        <i class="fas fa-music" style="font-size: 48px; color: var(--text-secondary); margin-bottom: 20px;"></i>
                        <h3>No Songs Found</h3>
                        <p>No songs match your current filters. Try adjusting your search or genre filter.</p>
                        <?php if ($searchQuery || $genreFilter || $bpmFilter): ?>
                            <a href="index.php" class="btn-primary">Clear Filters</a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <!-- Desktop View -->
                    <div class="desktop-chart">
                        <?php foreach ($songs as $index => $song): ?>
                            <div class="chart-item">
                                <div class="rank <?php echo $song['is_new'] ? 'new' : ''; ?>"><?php echo $song['rank_number']; ?></div>
                                <div class="song-info">
                                    <img src="<?php echo htmlspecialchars($song['cover_image']); ?>"
                                         alt="<?php echo htmlspecialchars($song['title']); ?>"
                                         class="song-cover"
                                         onclick="openYouTubeVideo('<?php echo htmlspecialchars($song['youtube_url'] ?? ''); ?>')"
                                         title="Watch on YouTube">
                                    <div class="song-details">
                                        <h3><?php echo htmlspecialchars($song['title']); ?></h3>
                                        <p><?php echo htmlspecialchars($song['artist']); ?></p>
                                        <span class="genre-tag"><?php echo htmlspecialchars($song['genre']); ?></span>
                                    </div>
                                </div>
                                <div class="bpm"><?php echo $song['bpm'] ?? 'N/A'; ?></div>
                                <div class="key"><?php echo htmlspecialchars($song['musical_key'] ?? 'N/A'); ?></div>
                                <div class="status-badge <?php echo getStatusClass($song['monetization_status']); ?>">
                                    <?php echo getStatusText($song['monetization_status']); ?>
                                </div>
                                <div class="release-date"><?php echo $song['formatted_date']; ?></div>
                                <div class="download-menu">
                                    <button class="download-btn" onclick="openDownloadModal({
                                        title: '<?php echo addslashes($song['title']); ?>',
                                        artist: '<?php echo addslashes($song['artist']); ?>',
                                        downloads: {
                                            acapella: <?php echo $song['downloads']['acapella'] ? 'true' : 'false'; ?>,
                                            instrumental: <?php echo $song['downloads']['instrumental'] ? 'true' : 'false'; ?>,
                                            extended: <?php echo $song['downloads']['extended'] ? 'true' : 'false'; ?>
                                        }
                                    })">
                                        <i class="fas fa-download"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Mobile View -->
                    <div class="mobile-chart">
                        <?php foreach ($songs as $index => $song): ?>
                            <div class="chart-item mobile-view" data-song-id="<?php echo $index; ?>">
                                <div class="mobile-chart-main">
                                    <div class="song-info">
                                        <img src="<?php echo htmlspecialchars($song['cover_image']); ?>"
                                             alt="<?php echo htmlspecialchars($song['title']); ?>"
                                             class="song-cover"
                                             onclick="openYouTubeVideo('<?php echo htmlspecialchars($song['youtube_url'] ?? ''); ?>')"
                                             title="Watch on YouTube">
                                        <div class="song-details">
                                            <h3><?php echo htmlspecialchars($song['title']); ?></h3>
                                            <p><?php echo htmlspecialchars($song['artist']); ?></p>
                                            <span class="genre-tag"><?php echo htmlspecialchars($song['genre']); ?></span>
                                        </div>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <div class="rank <?php echo $song['is_new'] ? 'new' : ''; ?>" style="font-size: 18px;"><?php echo $song['rank_number']; ?></div>
                                        <button class="mobile-expand-btn" onclick="toggleMobileDetails(<?php echo $index; ?>)">
                                            <i class="fas fa-chevron-down"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="mobile-chart-details" id="details-<?php echo $index; ?>">
                                    <div class="mobile-detail-row">
                                        <span class="mobile-detail-label">BPM</span>
                                        <span class="mobile-detail-value"><?php echo $song['bpm'] ?? 'N/A'; ?></span>
                                    </div>
                                    <div class="mobile-detail-row">
                                        <span class="mobile-detail-label">Key</span>
                                        <span class="mobile-detail-value"><?php echo htmlspecialchars($song['musical_key'] ?? 'N/A'); ?></span>
                                    </div>
                                    <div class="mobile-detail-row">
                                        <span class="mobile-detail-label">Status</span>
                                        <span class="mobile-detail-value">
                                            <span class="status-badge <?php echo getStatusClass($song['monetization_status']); ?>">
                                                <?php echo getStatusText($song['monetization_status']); ?>
                                            </span>
                                        </span>
                                    </div>
                                    <div class="mobile-detail-row">
                                        <span class="mobile-detail-label">Release Date</span>
                                        <span class="mobile-detail-value"><?php echo $song['formatted_date']; ?></span>
                                    </div>
                                </div>
                                <div class="download-menu">
                                    <button class="download-btn" onclick="openDownloadModal({
                                        title: '<?php echo addslashes($song['title']); ?>',
                                        artist: '<?php echo addslashes($song['artist']); ?>',
                                        downloads: {
                                            acapella: <?php echo $song['downloads']['acapella'] ? 'true' : 'false'; ?>,
                                            instrumental: <?php echo $song['downloads']['instrumental'] ? 'true' : 'false'; ?>,
                                            extended: <?php echo $song['downloads']['extended'] ? 'true' : 'false'; ?>
                                        }
                                    })">
                                        <i class="fas fa-download"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($currentPage > 1): ?>
                        <a href="<?php echo buildPaginationParams($currentPage - 1); ?>" class="pagination-btn">
                            <i class="fas fa-chevron-left"></i> Previous
                        </a>
                    <?php endif; ?>

                    <div class="pagination-numbers">
                        <?php
                        $startPage = max(1, $currentPage - 2);
                        $endPage = min($totalPages, $currentPage + 2);

                        if ($startPage > 1): ?>
                            <a href="<?php echo buildPaginationParams(1); ?>" class="pagination-number">1</a>
                            <?php if ($startPage > 2): ?>
                                <span class="pagination-ellipsis">...</span>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                            <a href="<?php echo buildPaginationParams($i); ?>"
                               class="pagination-number <?php echo $i == $currentPage ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($endPage < $totalPages): ?>
                            <?php if ($endPage < $totalPages - 1): ?>
                                <span class="pagination-ellipsis">...</span>
                            <?php endif; ?>
                            <a href="<?php echo buildPaginationParams($totalPages); ?>" class="pagination-number"><?php echo $totalPages; ?></a>
                        <?php endif; ?>
                    </div>

                    <?php if ($currentPage < $totalPages): ?>
                        <a href="<?php echo buildPaginationParams($currentPage + 1); ?>" class="pagination-btn">
                            Next <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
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
                    <h3 class="footer-title">DJ Charts Plans</h3>
                    <ul class="footer-links">
                        <li><a href="#" class="footer-link">Premium Individual</a></li>
                        <li><a href="#" class="footer-link">Premium Duo</a></li>
                        <li><a href="#" class="footer-link">Premium Family</a></li>
                        <li><a href="#" class="footer-link">Premium Student</a></li>
                        <li><a href="#" class="footer-link">DJ Charts Free</a></li>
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
                    <p>&copy; 2025 DJ Charts</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Download Modal -->
    <div class="modal-overlay" id="downloadModal">
        <div class="modal-container">
            <div class="modal-header">
                <h2 class="modal-title" id="modalSongTitle">Download Options</h2>
                <button class="modal-close" id="closeModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-content">
                <div class="download-sections">
                    <div class="download-section" data-type="acapella">
                        <div class="section-header">
                            <div class="section-icon">
                                <i class="fas fa-microphone"></i>
                            </div>
                            <div class="section-info">
                                <h3 class="section-title">Acapella</h3>
                                <p class="section-description">Vocal track only</p>
                            </div>
                        </div>
                        <div class="section-status" id="acapellaStatus">
                            <span class="status-badge available">Available</span>
                            <button class="download-section-btn" data-type="acapella">
                                <i class="fas fa-download"></i>
                                Download
                            </button>
                        </div>
                    </div>

                    <div class="download-section" data-type="instrumental">
                        <div class="section-header">
                            <div class="section-icon">
                                <i class="fas fa-music"></i>
                            </div>
                            <div class="section-info">
                                <h3 class="section-title">Instrumental</h3>
                                <p class="section-description">Music track without vocals</p>
                            </div>
                        </div>
                        <div class="section-status" id="instrumentalStatus">
                            <span class="status-badge available">Available</span>
                            <button class="download-section-btn" data-type="instrumental">
                                <i class="fas fa-download"></i>
                                Download
                            </button>
                        </div>
                    </div>

                    <div class="download-section" data-type="extended">
                        <div class="section-header">
                            <div class="section-icon">
                                <i class="fas fa-expand-arrows-alt"></i>
                            </div>
                            <div class="section-info">
                                <h3 class="section-title">Extended</h3>
                                <p class="section-description">Full length version</p>
                            </div>
                        </div>
                        <div class="section-status" id="extendedStatus">
                            <span class="status-badge available">Available</span>
                            <button class="download-section-btn" data-type="extended">
                                <i class="fas fa-download"></i>
                                Download
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Download Modal -->
    <div class="modal-overlay" id="bulkDownloadModal">
        <div class="modal-container bulk-modal">
            <div class="modal-header">
                <h2 class="modal-title">Bulk Download</h2>
                <button class="modal-close" onclick="closeBulkDownloadModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-content">
                <div class="bulk-download-content">
                    <div class="download-filters">
                        <h3>Download Type</h3>
                        <div class="filter-options">
                            <label class="filter-option">
                                <input type="radio" name="downloadType" value="all" checked>
                                <span class="filter-label">All Available</span>
                            </label>
                            <label class="filter-option">
                                <input type="radio" name="downloadType" value="acapella">
                                <span class="filter-label">Acapellas Only</span>
                            </label>
                            <label class="filter-option">
                                <input type="radio" name="downloadType" value="instrumental">
                                <span class="filter-label">Instrumentals Only</span>
                            </label>
                            <label class="filter-option">
                                <input type="radio" name="downloadType" value="extended">
                                <span class="filter-label">Extended Only</span>
                            </label>
                        </div>
                    </div>

                    <div class="song-selection">
                        <div class="selection-header">
                            <h3>Select Songs</h3>
                            <div class="selection-controls">
                                <button class="select-all-btn" onclick="selectAllSongs()">Select All</button>
                                <button class="deselect-all-btn" onclick="deselectAllSongs()">Deselect All</button>
                            </div>
                        </div>
                        <div class="song-list" id="bulkSongList">
                            <!-- Songs will be populated here -->
                        </div>
                    </div>

                    <div class="bulk-actions">
                        <div class="download-summary">
                            <span id="selectedCount">0</span> songs selected
                        </div>
                        <button class="bulk-download-confirm-btn" onclick="confirmBulkDownload()">
                            <i class="fas fa-download"></i>
                            Download Selected
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>

    <!-- Additional CSS for dynamic content -->
    <style>
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin: 30px 0;
            flex-wrap: wrap;
        }

        .pagination-btn, .pagination-number {
            padding: 10px 15px;
            background-color: var(--bg-accent);
            color: var(--text-primary);
            text-decoration: none;
            border-radius: 6px;
            border: 1px solid var(--bg-accent);
            transition: all var(--transition-speed);
            font-weight: 500;
        }

        .pagination-btn:hover, .pagination-number:hover {
            background-color: var(--accent-blue);
            color: var(--bg-primary);
            border-color: var(--accent-blue);
        }

        .pagination-number.active {
            background-color: var(--accent-blue);
            color: var(--bg-primary);
            border-color: var(--accent-blue);
        }

        .pagination-ellipsis {
            color: var(--text-secondary);
            padding: 10px 5px;
        }

        .no-songs {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-secondary);
        }

        .no-songs h3 {
            color: var(--text-primary);
            margin: 20px 0 10px 0;
        }

        .no-songs p {
            margin-bottom: 30px;
            font-size: 16px;
        }

        /* Responsive Chart Display - Fix duplicate table issue */
        .desktop-chart {
            display: block;
        }

        .mobile-chart {
            display: none;
        }

        @media (max-width: 768px) {
            .desktop-chart {
                display: none;
            }

            .mobile-chart {
                display: block;
            }

            .pagination {
                gap: 5px;
            }

            .pagination-btn, .pagination-number {
                padding: 8px 12px;
                font-size: 14px;
            }
        }

        /* Additional styling for filter dropdowns */
        .dropdown-content a.active {
            background-color: var(--accent-blue);
            color: var(--bg-primary);
        }

        .dropdown-content a:hover {
            background-color: var(--bg-accent);
            color: var(--text-primary);
        }

        .dropdown-content a.active:hover {
            background-color: var(--accent-green);
            color: var(--bg-primary);
        }
    </style>
</body>
</html>
