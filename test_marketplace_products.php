<?php
/**
 * Marketplace Products Test Page
 * 
 * This page tests the marketplace and product detail functionality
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
    <title>Marketplace Products Test - Bossman Edits</title>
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
        .product-preview {
            background-color: var(--bg-primary);
            padding: 15px;
            border-radius: 6px;
            margin: 10px 0;
            display: flex;
            gap: 15px;
            align-items: center;
        }
        .product-preview img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
        }
        .product-info h4 {
            color: var(--text-primary);
            margin-bottom: 5px;
        }
        .product-info p {
            color: var(--text-secondary);
            margin: 2px 0;
            font-size: 14px;
        }
        .test-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="test-container">
        <h1 style="color: var(--accent-blue); margin-bottom: 30px;">
            <i class="fas fa-store"></i> Marketplace Products Test
        </h1>
        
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
        
        <!-- Marketplace Products Table Test -->
        <div class="test-section">
            <h2>Marketplace Products Table Test</h2>
            <?php
            try {
                // Check if marketplace_products table exists and has data
                $productCount = fetchRow("SELECT COUNT(*) as count FROM marketplace_products")['count'];
                $activeProductCount = fetchRow("SELECT COUNT(*) as count FROM marketplace_products WHERE status = 'active'")['count'];
                
                echo '<div class="result success">✓ Marketplace products table exists</div>';
                echo '<div class="result info">Total products: ' . $productCount . '</div>';
                echo '<div class="result info">Active products: ' . $activeProductCount . '</div>';
                
                if ($activeProductCount == 0) {
                    echo '<div class="result error">⚠ No active products found. You may need to add sample data.</div>';
                }
                
                // Test categories
                $categories = fetchAll("SELECT DISTINCT category FROM marketplace_products WHERE status = 'active'");
                if (!empty($categories)) {
                    echo '<div class="result success">✓ Found ' . count($categories) . ' product categories</div>';
                    $categoryNames = array_map(function($c) { return $c['category']; }, $categories);
                    echo '<div class="result info">Categories: ' . implode(', ', $categoryNames) . '</div>';
                }
                
            } catch (Exception $e) {
                echo '<div class="result error">✗ Marketplace products table error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
            ?>
        </div>
        
        <!-- Sample Products Display -->
        <div class="test-section">
            <h2>Sample Products Data</h2>
            <?php
            try {
                // Get first 5 products to display
                $sampleProducts = fetchAll("
                    SELECT id, name, description, category, price, discount_price, currency, image, is_featured, total_sales
                    FROM marketplace_products 
                    WHERE status = 'active' 
                    ORDER BY is_featured DESC, created_at DESC 
                    LIMIT 5
                ");
                
                if (empty($sampleProducts)) {
                    echo '<div class="result error">No products found in database</div>';
                    echo '<div class="result info">You can add sample data using the seed_sample_data.php script</div>';
                } else {
                    echo '<div class="result success">✓ Found ' . count($sampleProducts) . ' sample products</div>';
                    
                    foreach ($sampleProducts as $product) {
                        $finalPrice = $product['discount_price'] && $product['discount_price'] < $product['price'] ? $product['discount_price'] : $product['price'];
                        $formattedPrice = number_format($finalPrice, 0) . ' ' . $product['currency'];
                        
                        echo '<div class="product-preview">';
                        echo '<img src="' . htmlspecialchars($product['image'] ?: 'https://images.unsplash.com/photo-1611532736597-de2d4265fba3?w=80&h=80&fit=crop') . '" alt="Product">';
                        echo '<div class="product-info">';
                        echo '<h4>' . htmlspecialchars($product['name']) . '</h4>';
                        echo '<p><strong>Category:</strong> ' . htmlspecialchars($product['category']) . '</p>';
                        echo '<p><strong>Price:</strong> ' . $formattedPrice . '</p>';
                        echo '<p><strong>Sales:</strong> ' . number_format($product['total_sales']) . '</p>';
                        echo '<p><strong>Featured:</strong> ' . ($product['is_featured'] ? 'Yes' : 'No') . '</p>';
                        echo '</div>';
                        echo '<div>';
                        echo '<a href="product-detail.php?id=' . $product['id'] . '" class="test-button">View Details</a>';
                        echo '</div>';
                        echo '</div>';
                    }
                }
                
            } catch (Exception $e) {
                echo '<div class="result error">✗ Error fetching products: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
            ?>
        </div>
        
        <!-- Marketplace Functionality Test -->
        <div class="test-section">
            <h2>Marketplace Functionality Test</h2>
            <div class="result info">Test all marketplace features to ensure they work properly</div>
            
            <h3 style="color: var(--text-primary); margin: 20px 0 10px 0;">Category Filters:</h3>
            <div class="test-grid">
                <a href="marketplace.php" class="test-button">All Products</a>
                <a href="marketplace.php?category=lower-thirds" class="test-button">Lower Thirds</a>
                <a href="marketplace.php?category=logos" class="test-button">Logos</a>
                <a href="marketplace.php?category=drops" class="test-button">DJ Drops</a>
                <a href="marketplace.php?category=templates" class="test-button">Templates</a>
                <a href="marketplace.php?category=graphics" class="test-button">Graphics</a>
            </div>
            
            <h3 style="color: var(--text-primary); margin: 20px 0 10px 0;">Search & Sort:</h3>
            <div class="test-grid">
                <a href="marketplace.php?search=DJ" class="test-button">Search: "DJ"</a>
                <a href="marketplace.php?search=logo" class="test-button">Search: "logo"</a>
                <a href="marketplace.php?sort=price_low" class="test-button">Sort: Price Low</a>
                <a href="marketplace.php?sort=price_high" class="test-button">Sort: Price High</a>
                <a href="marketplace.php?sort=newest" class="test-button">Sort: Newest</a>
                <a href="marketplace.php?sort=popular" class="test-button">Sort: Popular</a>
            </div>
            
            <h3 style="color: var(--text-primary); margin: 20px 0 10px 0;">Combined Filters:</h3>
            <div class="test-grid">
                <a href="marketplace.php?category=logos&sort=price_low" class="test-button">Logos + Price Low</a>
                <a href="marketplace.php?search=DJ&category=drops" class="test-button">Search "DJ" + Drops</a>
                <a href="marketplace.php?category=templates&sort=popular" class="test-button">Templates + Popular</a>
            </div>
        </div>
        
        <!-- Product Detail Page Test -->
        <div class="test-section">
            <h2>Product Detail Page Test</h2>
            <div class="result info">Test product detail page functionality</div>
            
            <?php
            try {
                // Get a sample product for testing
                $testProduct = fetchRow("SELECT id, name FROM marketplace_products WHERE status = 'active' LIMIT 1");
                
                if ($testProduct) {
                    echo '<div class="result success">✓ Test product available: ' . htmlspecialchars($testProduct['name']) . '</div>';
                    echo '<div class="test-grid">';
                    echo '<a href="product-detail.php?id=' . $testProduct['id'] . '" class="test-button">View Product Detail</a>';
                    echo '<a href="product-detail.php?id=999999" class="test-button">Test Invalid Product ID</a>';
                    echo '</div>';
                } else {
                    echo '<div class="result error">No test product available</div>';
                }
                
            } catch (Exception $e) {
                echo '<div class="result error">✗ Error getting test product: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
            ?>
            
            <h3 style="color: var(--text-primary); margin: 20px 0 10px 0;">Features to Test:</h3>
            <ul style="color: var(--text-secondary); line-height: 1.6;">
                <li>✓ Product information displays correctly from database</li>
                <li>✓ Image gallery functionality (if images available)</li>
                <li>✓ Tabs switching (Details, Instructions, Downloads, Reviews)</li>
                <li>✓ Related products display</li>
                <li>✓ Add to cart and wishlist buttons</li>
                <li>✓ Responsive design on mobile devices</li>
                <li>✓ Breadcrumb navigation</li>
            </ul>
        </div>
        
        <!-- Database Query Performance Test -->
        <div class="test-section">
            <h2>Database Query Performance Test</h2>
            <?php
            try {
                $startTime = microtime(true);
                
                // Test marketplace query performance
                $marketplaceQuery = "
                    SELECT mp.*,
                           CASE 
                               WHEN mp.discount_price IS NOT NULL AND mp.discount_price < mp.price 
                               THEN mp.discount_price 
                               ELSE mp.price 
                           END as final_price
                    FROM marketplace_products mp 
                    WHERE mp.status = 'active'
                    ORDER BY mp.is_featured DESC, mp.created_at DESC
                    LIMIT 12
                ";
                $products = fetchAll($marketplaceQuery);
                
                $marketplaceTime = microtime(true) - $startTime;
                
                echo '<div class="result success">✓ Marketplace query executed in ' . number_format($marketplaceTime * 1000, 2) . 'ms</div>';
                echo '<div class="result info">Retrieved ' . count($products) . ' products</div>';
                
                // Test product detail query performance
                if (!empty($products)) {
                    $startTime = microtime(true);
                    
                    $productDetailQuery = "
                        SELECT mp.*,
                               CASE 
                                   WHEN mp.discount_price IS NOT NULL AND mp.discount_price < mp.price 
                                   THEN mp.discount_price 
                                   ELSE mp.price 
                               END as final_price
                        FROM marketplace_products mp 
                        WHERE mp.id = ? AND mp.status = 'active'
                    ";
                    $productDetail = fetchRow($productDetailQuery, [$products[0]['id']]);
                    
                    $detailTime = microtime(true) - $startTime;
                    
                    echo '<div class="result success">✓ Product detail query executed in ' . number_format($detailTime * 1000, 2) . 'ms</div>';
                }
                
            } catch (Exception $e) {
                echo '<div class="result error">✗ Query performance test error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
            ?>
        </div>
        
        <!-- Quick Actions -->
        <div class="test-section">
            <h2>Quick Test Actions</h2>
            <div class="test-grid">
                <a href="marketplace.php" class="test-button">
                    <i class="fas fa-store"></i> View Marketplace
                </a>
                <a href="seed_sample_data.php" class="test-button">
                    <i class="fas fa-database"></i> Add Sample Data
                </a>
                <a href="test_navigation_dynamic.php" class="test-button">
                    <i class="fas fa-route"></i> Full Navigation Test
                </a>
                <a href="index.php" class="test-button">
                    <i class="fas fa-home"></i> Back to Home
                </a>
            </div>
        </div>
    </div>
</body>
</html>
