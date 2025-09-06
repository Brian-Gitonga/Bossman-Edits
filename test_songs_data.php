<?php
/**
 * Songs Data Test
 * 
 * This page tests the songs database integration for the index page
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
    <title>Songs Data Test - Bossman Edits</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .test-container {
            max-width: 1000px;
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
        .song-preview {
            background-color: var(--bg-primary);
            padding: 15px;
            border-radius: 6px;
            margin: 10px 0;
        }
        .song-preview h4 {
            color: var(--text-primary);
            margin-bottom: 10px;
        }
        .song-preview p {
            color: var(--text-secondary);
            margin: 5px 0;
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
    </style>
</head>
<body>
    <div class="test-container">
        <h1 style="color: var(--accent-blue); margin-bottom: 30px;">Songs Database Integration Test</h1>
        
        <!-- Database Connection Test -->
        <div class="test-section">
            <h2>Database Connection Test</h2>
            <?php
            try {
                $dbTest = testDBConnection();
                if ($dbTest) {
                    echo '<div class="result success">✓ Database connection successful</div>';
                } else {
                    echo '<div class="result error">✗ Database connection failed</div>';
                }
            } catch (Exception $e) {
                echo '<div class="result error">✗ Database error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
            ?>
        </div>
        
        <!-- Songs Table Test -->
        <div class="test-section">
            <h2>Songs Table Test</h2>
            <?php
            try {
                // Check if songs table exists and has data
                $songCount = fetchRow("SELECT COUNT(*) as count FROM songs")['count'];
                $activeSongCount = fetchRow("SELECT COUNT(*) as count FROM songs WHERE is_active = 1")['count'];
                
                echo '<div class="result success">✓ Songs table exists</div>';
                echo '<div class="result info">Total songs: ' . $songCount . '</div>';
                echo '<div class="result info">Active songs: ' . $activeSongCount . '</div>';
                
                if ($activeSongCount == 0) {
                    echo '<div class="result error">⚠ No active songs found. You may need to add sample data.</div>';
                }
                
            } catch (Exception $e) {
                echo '<div class="result error">✗ Songs table error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
            ?>
        </div>
        
        <!-- Sample Songs Data -->
        <div class="test-section">
            <h2>Sample Songs Data</h2>
            <?php
            try {
                // Get first 5 songs to display
                $sampleSongs = fetchAll("SELECT * FROM songs WHERE is_active = 1 ORDER BY created_at DESC LIMIT 5");
                
                if (empty($sampleSongs)) {
                    echo '<div class="result error">No songs found in database</div>';
                    echo '<div class="result info">You can add sample data using the seed_sample_data.php script</div>';
                } else {
                    echo '<div class="result success">✓ Found ' . count($sampleSongs) . ' sample songs</div>';
                    
                    foreach ($sampleSongs as $song) {
                        echo '<div class="song-preview">';
                        echo '<h4>' . htmlspecialchars($song['title']) . '</h4>';
                        echo '<p><strong>Artist:</strong> ' . htmlspecialchars($song['artist']) . '</p>';
                        echo '<p><strong>Genre:</strong> ' . htmlspecialchars($song['genre']) . '</p>';
                        echo '<p><strong>BPM:</strong> ' . ($song['bpm'] ?? 'N/A') . '</p>';
                        echo '<p><strong>Key:</strong> ' . htmlspecialchars($song['musical_key'] ?? 'N/A') . '</p>';
                        echo '<p><strong>Status:</strong> ' . htmlspecialchars($song['monetization_status']) . '</p>';
                        echo '<p><strong>Featured:</strong> ' . ($song['is_featured'] ? 'Yes' : 'No') . '</p>';
                        echo '<p><strong>Trending:</strong> ' . ($song['is_trending'] ? 'Yes' : 'No') . '</p>';
                        echo '</div>';
                    }
                }
                
            } catch (Exception $e) {
                echo '<div class="result error">✗ Error fetching songs: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
            ?>
        </div>
        
        <!-- Song Files Test -->
        <div class="test-section">
            <h2>Song Files Integration Test</h2>
            <?php
            try {
                // Check song_files table
                $fileCount = fetchRow("SELECT COUNT(*) as count FROM song_files")['count'];
                echo '<div class="result info">Total song files: ' . $fileCount . '</div>';
                
                // Test the file availability query used in index.php
                $testQuery = "
                    SELECT s.title, s.artist,
                           GROUP_CONCAT(
                               CONCAT(sf.file_type, ':', sf.is_available) 
                               SEPARATOR ','
                           ) as file_availability
                    FROM songs s 
                    LEFT JOIN song_files sf ON s.id = sf.song_id 
                    WHERE s.is_active = 1
                    GROUP BY s.id 
                    LIMIT 3
                ";
                
                $testResults = fetchAll($testQuery);
                
                if (!empty($testResults)) {
                    echo '<div class="result success">✓ File availability query working</div>';
                    
                    foreach ($testResults as $result) {
                        echo '<div class="song-preview">';
                        echo '<h4>' . htmlspecialchars($result['title']) . ' - ' . htmlspecialchars($result['artist']) . '</h4>';
                        echo '<p><strong>Available Files:</strong> ' . ($result['file_availability'] ?? 'None') . '</p>';
                        echo '</div>';
                    }
                } else {
                    echo '<div class="result error">No results from file availability query</div>';
                }
                
            } catch (Exception $e) {
                echo '<div class="result error">✗ Song files error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
            ?>
        </div>
        
        <!-- Genres Test -->
        <div class="test-section">
            <h2>Genres Test</h2>
            <?php
            try {
                $genres = fetchAll("SELECT DISTINCT genre FROM songs WHERE is_active = 1 ORDER BY genre");
                
                if (!empty($genres)) {
                    echo '<div class="result success">✓ Found ' . count($genres) . ' genres</div>';
                    echo '<div class="result info">Genres: ';
                    $genreNames = array_map(function($g) { return $g['genre']; }, $genres);
                    echo implode(', ', $genreNames);
                    echo '</div>';
                } else {
                    echo '<div class="result error">No genres found</div>';
                }
                
            } catch (Exception $e) {
                echo '<div class="result error">✗ Genres error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
            ?>
        </div>
        
        <!-- Actions -->
        <div class="test-section">
            <h2>Test Actions</h2>
            <a href="index.php" class="test-button">View Dynamic Index Page</a>
            <a href="seed_sample_data.php" class="test-button">Add Sample Data</a>
            <a href="test_navigation_dynamic.php" class="test-button">Full Navigation Test</a>
        </div>
    </div>
</body>
</html>
