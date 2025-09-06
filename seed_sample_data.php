<?php
/**
 * Sample Data Seeder
 * 
 * This script adds sample songs and marketplace products to test dynamic content
 */

require_once 'config/database.php';

// Set content type
header('Content-Type: text/html; charset=UTF-8');

// Check if seeding is requested
$seedRequested = isset($_POST['seed']) && $_POST['seed'] === 'true';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sample Data Seeder - Bossman Edits</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .seed-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: var(--bg-secondary);
            border-radius: 12px;
            box-shadow: var(--card-shadow);
        }
        .seed-section {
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
        .seed-button {
            background-color: var(--accent-blue);
            color: var(--bg-primary);
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            margin: 10px 5px;
        }
        .seed-button:hover {
            background-color: var(--accent-green);
        }
    </style>
</head>
<body>
    <div class="seed-container">
        <h1 style="color: var(--accent-blue); margin-bottom: 30px;">Sample Data Seeder</h1>
        
        <?php if ($seedRequested): ?>
            <div class="seed-section">
                <h2>Seeding Results</h2>
                <?php
                try {
                    $pdo = getDBConnection();
                    $successCount = 0;
                    $errorCount = 0;
                    
                    // Sample songs data
                    $sampleSongs = [
                        [
                            'title' => 'Midnight Vibes (DJ Remix)',
                            'artist' => 'DJ Kenzo ft. Sauti Sol',
                            'genre' => 'Afrobeat',
                            'bpm' => 128,
                            'musical_key' => 'Am',
                            'monetization_status' => 'monetizable',
                            'cover_image' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=300&h=300&fit=crop',
                            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                            'is_featured' => 1,
                            'is_trending' => 1
                        ],
                        [
                            'title' => 'Afrobeat Fusion',
                            'artist' => 'DJ Maphorisa x Kabza De Small',
                            'genre' => 'Afrobeat',
                            'bpm' => 112,
                            'musical_key' => 'Gm',
                            'monetization_status' => 'limited',
                            'cover_image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=300&h=300&fit=crop',
                            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                            'is_featured' => 0,
                            'is_trending' => 1
                        ],
                        [
                            'title' => 'Electronic Dreams',
                            'artist' => 'DJ Snake x Diplo',
                            'genre' => 'Electronic',
                            'bpm' => 140,
                            'musical_key' => 'Dm',
                            'monetization_status' => 'monetizable',
                            'cover_image' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=300&h=300&fit=crop',
                            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                            'is_featured' => 1,
                            'is_trending' => 0
                        ],
                        [
                            'title' => 'Bongo Flava Mix',
                            'artist' => 'Diamond Platnumz x Harmonize',
                            'genre' => 'Bongo',
                            'bpm' => 120,
                            'musical_key' => 'C',
                            'monetization_status' => 'monetizable',
                            'cover_image' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=300&h=300&fit=crop',
                            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                            'is_featured' => 0,
                            'is_trending' => 1
                        ],
                        [
                            'title' => 'Kenyan Beats',
                            'artist' => 'Nyashinski x Bien',
                            'genre' => 'Kenyan',
                            'bpm' => 110,
                            'musical_key' => 'F',
                            'monetization_status' => 'monetizable',
                            'cover_image' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=300&h=300&fit=crop',
                            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                            'is_featured' => 1,
                            'is_trending' => 0
                        ]
                    ];
                    
                    // Insert songs
                    foreach ($sampleSongs as $song) {
                        try {
                            $songId = insertRecord(
                                "INSERT INTO songs (title, artist, genre, bpm, musical_key, monetization_status, cover_image, youtube_url, is_featured, is_trending, is_active, total_downloads, release_date) 
                                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, CURDATE())",
                                [
                                    $song['title'],
                                    $song['artist'],
                                    $song['genre'],
                                    $song['bpm'],
                                    $song['musical_key'],
                                    $song['monetization_status'],
                                    $song['cover_image'],
                                    $song['youtube_url'],
                                    $song['is_featured'],
                                    $song['is_trending'],
                                    rand(50, 500)
                                ]
                            );
                            
                            // Add sample files for each song
                            $fileTypes = ['original', 'acapella', 'instrumental', 'extended'];
                            foreach ($fileTypes as $type) {
                                insertRecord(
                                    "INSERT INTO song_files (song_id, file_type, file_path, file_url, is_available) VALUES (?, ?, ?, ?, ?)",
                                    [$songId, $type, "/files/{$songId}_{$type}.mp3", "https://example.com/files/{$songId}_{$type}.mp3", rand(0, 1)]
                                );
                            }
                            
                            echo '<div class="result success">✓ Added song: ' . htmlspecialchars($song['title']) . '</div>';
                            $successCount++;
                        } catch (Exception $e) {
                            echo '<div class="result error">✗ Failed to add song: ' . htmlspecialchars($song['title']) . ' - ' . $e->getMessage() . '</div>';
                            $errorCount++;
                        }
                    }
                    
                    // Sample marketplace products
                    $sampleProducts = [
                        [
                            'name' => 'Professional DJ Lower Third Pack',
                            'description' => 'High-quality animated lower thirds perfect for DJ streams and videos. Includes 10 different styles with customizable text.',
                            'category' => 'lower-thirds',
                            'price' => 2500,
                            'discount_price' => 1999,
                            'currency' => 'KSH',
                            'image' => 'https://images.unsplash.com/photo-1611532736597-de2d4265fba3?w=300&h=300&fit=crop',
                            'is_featured' => 1
                        ],
                        [
                            'name' => '3D DJ Logo Animation',
                            'description' => 'Stunning 3D logo animation template. Easily customize with your DJ name and brand colors.',
                            'category' => 'logos',
                            'price' => 3500,
                            'currency' => 'KSH',
                            'image' => 'https://images.unsplash.com/photo-1611532736597-de2d4265fba3?w=300&h=300&fit=crop',
                            'is_featured' => 1
                        ],
                        [
                            'name' => 'Custom DJ Drop Pack',
                            'description' => 'Professional DJ drops recorded by top voice artists. Perfect for radio shows and mixes.',
                            'category' => 'drops',
                            'price' => 1500,
                            'currency' => 'KSH',
                            'image' => 'https://images.unsplash.com/photo-1611532736597-de2d4265fba3?w=300&h=300&fit=crop',
                            'is_featured' => 0
                        ],
                        [
                            'name' => 'DJ Stream Overlay Template',
                            'description' => 'Complete streaming overlay package with animated elements, chat box, and now playing display.',
                            'category' => 'templates',
                            'price' => 4000,
                            'discount_price' => 3200,
                            'currency' => 'KSH',
                            'image' => 'https://images.unsplash.com/photo-1611532736597-de2d4265fba3?w=300&h=300&fit=crop',
                            'is_featured' => 1
                        ],
                        [
                            'name' => 'Music Visualizer Graphics',
                            'description' => 'Dynamic music visualizer graphics for your DJ performances. Multiple styles included.',
                            'category' => 'graphics',
                            'price' => 2000,
                            'currency' => 'KSH',
                            'image' => 'https://images.unsplash.com/photo-1611532736597-de2d4265fba3?w=300&h=300&fit=crop',
                            'is_featured' => 0
                        ]
                    ];
                    
                    // Insert products
                    foreach ($sampleProducts as $product) {
                        try {
                            insertRecord(
                                "INSERT INTO marketplace_products (name, description, category, price, discount_price, currency, image, is_featured, status, total_sales) 
                                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active', ?)",
                                [
                                    $product['name'],
                                    $product['description'],
                                    $product['category'],
                                    $product['price'],
                                    $product['discount_price'] ?? null,
                                    $product['currency'],
                                    $product['image'],
                                    $product['is_featured'],
                                    rand(10, 100)
                                ]
                            );
                            
                            echo '<div class="result success">✓ Added product: ' . htmlspecialchars($product['name']) . '</div>';
                            $successCount++;
                        } catch (Exception $e) {
                            echo '<div class="result error">✗ Failed to add product: ' . htmlspecialchars($product['name']) . ' - ' . $e->getMessage() . '</div>';
                            $errorCount++;
                        }
                    }
                    
                    echo '<div class="result success">✓ Seeding completed: ' . $successCount . ' items added successfully</div>';
                    if ($errorCount > 0) {
                        echo '<div class="result error">⚠ ' . $errorCount . ' items failed to add</div>';
                    }
                    
                } catch (Exception $e) {
                    echo '<div class="result error">✗ Seeding failed: ' . htmlspecialchars($e->getMessage()) . '</div>';
                }
                ?>
            </div>
        <?php endif; ?>
        
        <!-- Current Data Status -->
        <div class="seed-section">
            <h2>Current Database Status</h2>
            <?php
            try {
                $songCount = fetchRow("SELECT COUNT(*) as count FROM songs WHERE is_active = 1")['count'];
                $productCount = fetchRow("SELECT COUNT(*) as count FROM marketplace_products WHERE status = 'active'")['count'];
                $userCount = fetchRow("SELECT COUNT(*) as count FROM users WHERE is_active = 1")['count'];
                
                echo '<div class="result success">✓ Songs: ' . $songCount . '</div>';
                echo '<div class="result success">✓ Products: ' . $productCount . '</div>';
                echo '<div class="result success">✓ Users: ' . $userCount . '</div>';
            } catch (Exception $e) {
                echo '<div class="result error">✗ Cannot check database status: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
            ?>
        </div>
        
        <!-- Seeding Actions -->
        <div class="seed-section">
            <h2>Seeding Actions</h2>
            <p style="color: var(--text-primary); margin-bottom: 20px;">
                Add sample songs and marketplace products to test the dynamic content functionality.
            </p>
            
            <form method="post" style="display: inline;">
                <input type="hidden" name="seed" value="true">
                <button type="submit" class="seed-button">
                    Add Sample Data
                </button>
            </form>
            
            <button class="seed-button" onclick="window.location.href='test_navigation_dynamic.php'">
                Test Navigation & Content
            </button>
            
            <button class="seed-button" onclick="window.location.href='index.php'">
                View Dynamic Index
            </button>
            
            <button class="seed-button" onclick="window.location.href='marketplace.php'">
                View Dynamic Marketplace
            </button>
        </div>
    </div>
</body>
</html>
