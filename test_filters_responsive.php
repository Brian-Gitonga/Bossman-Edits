<?php
/**
 * Filter and Responsive Test Page
 * 
 * This page tests the filtering functionality and responsive behavior
 */

require_once 'config/database.php';

// Set content type
header('Content-Type: text/html; charset=UTF-8');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filter & Responsive Test - Bossman Edits</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .test-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
            background-color: var(--bg-secondary);
            border-radius: 12px;
            box-shadow: var(--card-shadow);
        }
        .test-section {
            margin-bottom: 30px;
            padding: 20px;
            background-color: var(--bg-accent);
            border-radius: 8px;
        }
        .result {
            padding: 10px;
            margin: 10px 0;
            border-radius: 6px;
            font-family: monospace;
        }
        .success {
            background-color: rgba(74, 222, 128, 0.2);
            color: var(--accent-blue);
            border: 1px solid var(--accent-blue);
        }
        .error {
            background-color: rgba(236, 72, 153, 0.2);
            color: var(--accent-red);
            border: 1px solid var(--accent-red);
        }
        .info {
            background-color: rgba(59, 130, 246, 0.2);
            color: var(--accent-green);
            border: 1px solid var(--accent-green);
        }
        .test-button {
            background-color: var(--accent-blue);
            color: var(--bg-primary);
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            margin: 5px;
            text-decoration: none;
            display: inline-block;
        }
        .test-button:hover {
            background-color: var(--accent-green);
        }
        .filter-test {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 15px;
        }
        .responsive-test {
            border: 2px solid var(--accent-blue);
            padding: 20px;
            margin: 15px 0;
            border-radius: 8px;
        }
        .screen-size {
            font-weight: bold;
            color: var(--accent-blue);
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="test-container">
        <h1 style="color: var(--accent-blue); margin-bottom: 30px;">
            <i class="fas fa-filter"></i> Filter & Responsive Test
        </h1>
        
        <!-- Filter Functionality Test -->
        <div class="test-section">
            <h2><i class="fas fa-search"></i> Filter Functionality Test</h2>
            <div class="result info">Test all filter combinations to ensure they work properly</div>
            
            <h3 style="color: var(--text-primary); margin: 20px 0 10px 0;">Genre Filters:</h3>
            <div class="filter-test">
                <a href="index.php" class="test-button">All Genres</a>
                <a href="index.php?genre=afrobeat" class="test-button">Afrobeat</a>
                <a href="index.php?genre=bongo" class="test-button">Bongo</a>
                <a href="index.php?genre=electronic" class="test-button">Electronic</a>
                <a href="index.php?genre=kenyan" class="test-button">Kenyan</a>
            </div>
            
            <h3 style="color: var(--text-primary); margin: 20px 0 10px 0;">BPM Filters:</h3>
            <div class="filter-test">
                <a href="index.php?bpm=all" class="test-button">All BPM</a>
                <a href="index.php?bpm=60-90" class="test-button">60-90 BPM</a>
                <a href="index.php?bpm=90-120" class="test-button">90-120 BPM</a>
                <a href="index.php?bpm=120-150" class="test-button">120-150 BPM</a>
                <a href="index.php?bpm=150+" class="test-button">150+ BPM</a>
            </div>
            
            <h3 style="color: var(--text-primary); margin: 20px 0 10px 0;">Search Tests:</h3>
            <div class="filter-test">
                <a href="index.php?search=DJ" class="test-button">Search: "DJ"</a>
                <a href="index.php?search=remix" class="test-button">Search: "remix"</a>
                <a href="index.php?search=beats" class="test-button">Search: "beats"</a>
            </div>
            
            <h3 style="color: var(--text-primary); margin: 20px 0 10px 0;">Combined Filters:</h3>
            <div class="filter-test">
                <a href="index.php?genre=afrobeat&bpm=120-150" class="test-button">Afrobeat + 120-150 BPM</a>
                <a href="index.php?search=DJ&bpm=90-120" class="test-button">Search "DJ" + 90-120 BPM</a>
                <a href="index.php?genre=electronic&search=beats&bpm=150+" class="test-button">Electronic + "beats" + 150+ BPM</a>
            </div>
        </div>
        
        <!-- Responsive Behavior Test -->
        <div class="test-section">
            <h2><i class="fas fa-mobile-alt"></i> Responsive Behavior Test</h2>
            <div class="result info">Resize your browser window to test responsive behavior</div>
            
            <div class="responsive-test">
                <div class="screen-size">Desktop View (> 768px):</div>
                <ul style="color: var(--text-secondary); line-height: 1.6;">
                    <li>✓ Desktop chart table should be visible</li>
                    <li>✓ Mobile chart should be hidden</li>
                    <li>✓ Full table layout with all columns</li>
                    <li>✓ Horizontal scrolling if needed</li>
                </ul>
            </div>
            
            <div class="responsive-test">
                <div class="screen-size">Mobile View (≤ 768px):</div>
                <ul style="color: var(--text-secondary); line-height: 1.6;">
                    <li>✓ Mobile chart should be visible</li>
                    <li>✓ Desktop chart table should be hidden</li>
                    <li>✓ Card-based layout for songs</li>
                    <li>✓ Expandable details for each song</li>
                </ul>
            </div>
            
            <div class="result success">
                Current Screen Width: <span id="screenWidth"></span>px
            </div>
        </div>
        
        <!-- BPM Sorting Test -->
        <div class="test-section">
            <h2><i class="fas fa-sort-numeric-up"></i> BPM Sorting Test</h2>
            <div class="result info">When BPM filter is applied, songs should be sorted by BPM (low to high)</div>
            
            <div class="filter-test">
                <a href="index.php?bpm=60-90" class="test-button">Test 60-90 BPM Sorting</a>
                <a href="index.php?bpm=90-120" class="test-button">Test 90-120 BPM Sorting</a>
                <a href="index.php?bpm=120-150" class="test-button">Test 120-150 BPM Sorting</a>
                <a href="index.php?bpm=150+" class="test-button">Test 150+ BPM Sorting</a>
            </div>
            
            <div class="result success">
                ✓ Songs should appear in ascending BPM order when BPM filter is active
            </div>
        </div>
        
        <!-- Pagination Test -->
        <div class="test-section">
            <h2><i class="fas fa-list-ol"></i> Pagination with Filters Test</h2>
            <div class="result info">Test that filters are preserved when navigating between pages</div>
            
            <div class="filter-test">
                <a href="index.php?genre=afrobeat&page=1" class="test-button">Afrobeat Page 1</a>
                <a href="index.php?genre=afrobeat&page=2" class="test-button">Afrobeat Page 2</a>
                <a href="index.php?bpm=120-150&page=1" class="test-button">120-150 BPM Page 1</a>
                <a href="index.php?search=DJ&page=1" class="test-button">Search "DJ" Page 1</a>
            </div>
            
            <div class="result success">
                ✓ Filter parameters should be preserved in pagination URLs
            </div>
        </div>
        
        <!-- Database Query Test -->
        <div class="test-section">
            <h2><i class="fas fa-database"></i> Database Query Test</h2>
            <?php
            try {
                // Test BPM filter queries
                $testQueries = [
                    'All songs' => "SELECT COUNT(*) as count FROM songs WHERE is_active = 1",
                    'BPM 60-90' => "SELECT COUNT(*) as count FROM songs WHERE is_active = 1 AND bpm >= 60 AND bpm <= 90",
                    'BPM 90-120' => "SELECT COUNT(*) as count FROM songs WHERE is_active = 1 AND bpm >= 90 AND bpm <= 120",
                    'BPM 120-150' => "SELECT COUNT(*) as count FROM songs WHERE is_active = 1 AND bpm >= 120 AND bpm <= 150",
                    'BPM 150+' => "SELECT COUNT(*) as count FROM songs WHERE is_active = 1 AND bpm >= 150",
                ];
                
                foreach ($testQueries as $label => $query) {
                    $result = fetchRow($query);
                    echo '<div class="result success">✓ ' . $label . ': ' . $result['count'] . ' songs</div>';
                }
                
                // Test combined filters
                $combinedQuery = "SELECT COUNT(*) as count FROM songs WHERE is_active = 1 AND genre = 'afrobeat' AND bpm >= 120 AND bpm <= 150";
                $combinedResult = fetchRow($combinedQuery);
                echo '<div class="result info">Combined (Afrobeat + 120-150 BPM): ' . $combinedResult['count'] . ' songs</div>';
                
            } catch (Exception $e) {
                echo '<div class="result error">✗ Database query error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
            ?>
        </div>
        
        <!-- Quick Actions -->
        <div class="test-section">
            <h2><i class="fas fa-tools"></i> Quick Test Actions</h2>
            <div class="filter-test">
                <a href="index.php" class="test-button">
                    <i class="fas fa-home"></i> View Index Page
                </a>
                <a href="seed_sample_data.php" class="test-button">
                    <i class="fas fa-database"></i> Add Sample Data
                </a>
                <a href="test_navigation_dynamic.php" class="test-button">
                    <i class="fas fa-route"></i> Full Navigation Test
                </a>
                <button class="test-button" onclick="testResponsive()">
                    <i class="fas fa-mobile-alt"></i> Test Responsive
                </button>
            </div>
        </div>
    </div>
    
    <script>
        // Update screen width display
        function updateScreenWidth() {
            document.getElementById('screenWidth').textContent = window.innerWidth;
        }
        
        // Test responsive behavior
        function testResponsive() {
            const width = window.innerWidth;
            let message = `Current screen width: ${width}px\n\n`;
            
            if (width > 768) {
                message += "Desktop view should be active:\n";
                message += "- Desktop chart visible\n";
                message += "- Mobile chart hidden\n";
            } else {
                message += "Mobile view should be active:\n";
                message += "- Mobile chart visible\n";
                message += "- Desktop chart hidden\n";
            }
            
            alert(message);
        }
        
        // Initialize
        updateScreenWidth();
        window.addEventListener('resize', updateScreenWidth);
        
        // Auto-test responsive behavior
        setInterval(() => {
            updateScreenWidth();
        }, 1000);
    </script>
</body>
</html>
