<?php
// Include session management and database
require_once 'config/session.php';
require_once 'config/database.php';

// Get product ID from URL
$productId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$productId) {
    header('Location: marketplace.php');
    exit;
}

try {
    // Get product details from database
    $productQuery = "
        SELECT mp.*,
               CASE 
                   WHEN mp.discount_price IS NOT NULL AND mp.discount_price < mp.price 
                   THEN mp.discount_price 
                   ELSE mp.price 
               END as final_price,
               CASE 
                   WHEN mp.discount_price IS NOT NULL AND mp.discount_price < mp.price 
                   THEN ROUND(((mp.price - mp.discount_price) / mp.price) * 100) 
                   ELSE 0 
               END as discount_percentage
        FROM marketplace_products mp 
        WHERE mp.id = ? AND mp.status = 'active'
    ";
    
    $product = fetchRow($productQuery, [$productId]);
    
    if (!$product) {
        header('Location: marketplace.php');
        exit;
    }
    
    // Process product data
    if (empty($product['image'])) {
        $product['image'] = 'https://images.unsplash.com/photo-1611532736597-de2d4265fba3?w=600&h=400&fit=crop';
    }
    
    // Parse gallery images
    $product['gallery'] = [];
    if ($product['gallery_images']) {
        $product['gallery'] = json_decode($product['gallery_images'], true) ?: [];
    }
    
    // Parse features
    $product['features_list'] = [];
    if ($product['features']) {
        $product['features_list'] = json_decode($product['features'], true) ?: [];
    }
    
    // Parse preview files
    $product['preview_files_list'] = [];
    if ($product['preview_files']) {
        $product['preview_files_list'] = json_decode($product['preview_files'], true) ?: [];
    }
    
    // Parse download files
    $product['download_files_list'] = [];
    if ($product['download_files']) {
        $product['download_files_list'] = json_decode($product['download_files'], true) ?: [];
    }
    
    // Format price
    $product['formatted_price'] = number_format($product['final_price'], 0) . ' ' . $product['currency'];
    if ($product['discount_percentage'] > 0) {
        $product['formatted_original_price'] = number_format($product['price'], 0) . ' ' . $product['currency'];
    }
    
    // Get related products from same category
    $relatedQuery = "
        SELECT id, name, image, price, discount_price, currency, is_featured
        FROM marketplace_products 
        WHERE category = ? AND id != ? AND status = 'active' 
        ORDER BY is_featured DESC, total_sales DESC 
        LIMIT 4
    ";
    $relatedProducts = fetchAll($relatedQuery, [$product['category'], $productId]);
    
    // Process related products
    foreach ($relatedProducts as &$related) {
        if (empty($related['image'])) {
            $related['image'] = 'https://images.unsplash.com/photo-1611532736597-de2d4265fba3?w=300&h=200&fit=crop';
        }
        $finalPrice = $related['discount_price'] && $related['discount_price'] < $related['price'] ? $related['discount_price'] : $related['price'];
        $related['formatted_price'] = number_format($finalPrice, 0) . ' ' . $related['currency'];
    }
    
} catch (Exception $e) {
    error_log("Product detail page error: " . $e->getMessage());
    header('Location: marketplace.php');
    exit;
}

// Helper function for category display names
function getCategoryDisplayName($category) {
    $names = [
        'lower-thirds' => 'Lower Thirds',
        'logos' => 'Logos',
        'drops' => 'Drops',
        'templates' => 'Templates',
        'graphics' => 'Graphics',
        'presets' => 'Presets'
    ];
    return $names[$category] ?? ucfirst($category);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Bossman Edits Marketplace</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="marketplace.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <meta name="description" content="<?php echo htmlspecialchars(substr($product['description'], 0, 160)); ?>">
</head>
<body>
    <?php include 'components/header.php'; ?>

    <!-- Main Content -->
    <main class="main">
        <!-- Breadcrumb -->
        <section class="breadcrumb">
            <div class="breadcrumb-container">
                <a href="index.php" class="breadcrumb-link">Home</a>
                <i class="fas fa-chevron-right"></i>
                <a href="marketplace.php" class="breadcrumb-link">Marketplace</a>
                <i class="fas fa-chevron-right"></i>
                <a href="marketplace.php?category=<?php echo urlencode($product['category']); ?>" class="breadcrumb-link">
                    <?php echo getCategoryDisplayName($product['category']); ?>
                </a>
                <i class="fas fa-chevron-right"></i>
                <span class="breadcrumb-current"><?php echo htmlspecialchars($product['name']); ?></span>
            </div>
        </section>

        <!-- Product Detail -->
        <section class="product-detail">
            <div class="product-detail-container">
                <!-- Product Images -->
                <div class="product-images">
                    <div class="main-image">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             id="mainProductImage">
                        <?php if ($product['is_featured']): ?>
                            <div class="featured-badge">
                                <i class="fas fa-star"></i> Featured
                            </div>
                        <?php endif; ?>
                        <?php if ($product['discount_percentage'] > 0): ?>
                            <div class="discount-badge">
                                -<?php echo $product['discount_percentage']; ?>%
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (!empty($product['gallery'])): ?>
                        <div class="image-gallery">
                            <div class="gallery-thumbnail active" onclick="changeMainImage('<?php echo htmlspecialchars($product['image']); ?>')">
                                <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="Main image">
                            </div>
                            <?php foreach ($product['gallery'] as $index => $galleryImage): ?>
                                <div class="gallery-thumbnail" onclick="changeMainImage('<?php echo htmlspecialchars($galleryImage); ?>')">
                                    <img src="<?php echo htmlspecialchars($galleryImage); ?>" alt="Gallery image <?php echo $index + 1; ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Product Info -->
                <div class="product-info">
                    <div class="product-header">
                        <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>
                        <div class="product-meta">
                            <span class="category-badge"><?php echo getCategoryDisplayName($product['category']); ?></span>
                            <?php if ($product['rating_avg'] > 0): ?>
                                <div class="rating">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star <?php echo $i <= $product['rating_avg'] ? 'active' : ''; ?>"></i>
                                    <?php endfor; ?>
                                    <span class="rating-text">(<?php echo $product['rating_count']; ?> reviews)</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="product-pricing">
                        <?php if ($product['discount_percentage'] > 0): ?>
                            <span class="original-price"><?php echo $product['formatted_original_price']; ?></span>
                        <?php endif; ?>
                        <span class="current-price"><?php echo $product['formatted_price']; ?></span>
                        <?php if ($product['discount_percentage'] > 0): ?>
                            <span class="savings">Save <?php echo $product['discount_percentage']; ?>%</span>
                        <?php endif; ?>
                    </div>

                    <div class="product-description">
                        <h3>Description</h3>
                        <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                    </div>

                    <?php if (!empty($product['features_list'])): ?>
                        <div class="product-features">
                            <h3>Features</h3>
                            <ul class="features-list">
                                <?php foreach ($product['features_list'] as $feature): ?>
                                    <li><i class="fas fa-check"></i> <?php echo htmlspecialchars($feature); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if ($product['requirements']): ?>
                        <div class="product-requirements">
                            <h3>Requirements</h3>
                            <p><?php echo nl2br(htmlspecialchars($product['requirements'])); ?></p>
                        </div>
                    <?php endif; ?>

                    <div class="product-actions">
                        <button class="btn-primary add-to-cart" onclick="addToCart(<?php echo $product['id']; ?>)">
                            <i class="fas fa-shopping-cart"></i>
                            Add to Cart - <?php echo $product['formatted_price']; ?>
                        </button>
                        
                        <?php if (!empty($product['preview_files_list'])): ?>
                            <button class="btn-secondary preview-btn" onclick="showPreview()">
                                <i class="fas fa-play"></i>
                                Preview
                            </button>
                        <?php endif; ?>
                        
                        <button class="btn-secondary wishlist-btn" onclick="addToWishlist(<?php echo $product['id']; ?>)">
                            <i class="fas fa-heart"></i>
                            Add to Wishlist
                        </button>
                    </div>

                    <div class="product-stats">
                        <div class="stat-item">
                            <i class="fas fa-download"></i>
                            <span><?php echo number_format($product['total_sales']); ?> sales</span>
                        </div>
                        <div class="stat-item">
                            <i class="fas fa-calendar"></i>
                            <span>Added <?php echo date('M j, Y', strtotime($product['created_at'])); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Product Details Tabs -->
        <section class="product-tabs">
            <div class="product-tabs-container">
                <div class="tabs-nav">
                    <button class="tab-btn active" onclick="showTab('details')">Details</button>
                    <?php if ($product['instructions']): ?>
                        <button class="tab-btn" onclick="showTab('instructions')">Instructions</button>
                    <?php endif; ?>
                    <?php if (!empty($product['download_files_list'])): ?>
                        <button class="tab-btn" onclick="showTab('downloads')">Downloads</button>
                    <?php endif; ?>
                    <button class="tab-btn" onclick="showTab('reviews')">Reviews</button>
                </div>

                <div class="tabs-content">
                    <div id="details-tab" class="tab-content active">
                        <div class="product-details-grid">
                            <div class="detail-item">
                                <strong>Category:</strong>
                                <span><?php echo getCategoryDisplayName($product['category']); ?></span>
                            </div>
                            <?php if ($product['subcategory']): ?>
                                <div class="detail-item">
                                    <strong>Subcategory:</strong>
                                    <span><?php echo htmlspecialchars($product['subcategory']); ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="detail-item">
                                <strong>Total Sales:</strong>
                                <span><?php echo number_format($product['total_sales']); ?></span>
                            </div>
                            <div class="detail-item">
                                <strong>Revenue Generated:</strong>
                                <span><?php echo number_format($product['total_revenue'], 2); ?> <?php echo $product['currency']; ?></span>
                            </div>
                            <?php if ($product['rating_avg'] > 0): ?>
                                <div class="detail-item">
                                    <strong>Average Rating:</strong>
                                    <span><?php echo number_format($product['rating_avg'], 1); ?>/5.0</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if ($product['instructions']): ?>
                        <div id="instructions-tab" class="tab-content">
                            <div class="instructions-content">
                                <h3>How to Use</h3>
                                <div class="instructions-text">
                                    <?php echo nl2br(htmlspecialchars($product['instructions'])); ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($product['download_files_list'])): ?>
                        <div id="downloads-tab" class="tab-content">
                            <div class="downloads-content">
                                <h3>Available Downloads</h3>
                                <div class="download-files">
                                    <?php foreach ($product['download_files_list'] as $file): ?>
                                        <div class="download-item">
                                            <div class="file-info">
                                                <i class="fas fa-file-download"></i>
                                                <span class="file-name"><?php echo htmlspecialchars($file['name'] ?? 'Download File'); ?></span>
                                                <?php if (isset($file['size'])): ?>
                                                    <span class="file-size">(<?php echo htmlspecialchars($file['size']); ?>)</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="file-description">
                                                <?php echo htmlspecialchars($file['description'] ?? ''); ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="download-note">
                                    <i class="fas fa-info-circle"></i>
                                    <span>Files will be available for download after purchase</span>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div id="reviews-tab" class="tab-content">
                        <div class="reviews-content">
                            <div class="reviews-summary">
                                <h3>Customer Reviews</h3>
                                <?php if ($product['rating_count'] > 0): ?>
                                    <div class="rating-summary">
                                        <div class="rating-average">
                                            <span class="rating-number"><?php echo number_format($product['rating_avg'], 1); ?></span>
                                            <div class="rating-stars">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <i class="fas fa-star <?php echo $i <= $product['rating_avg'] ? 'active' : ''; ?>"></i>
                                                <?php endfor; ?>
                                            </div>
                                            <span class="rating-count"><?php echo $product['rating_count']; ?> reviews</span>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <p class="no-reviews">No reviews yet. Be the first to review this product!</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Related Products -->
        <?php if (!empty($relatedProducts)): ?>
            <section class="related-products">
                <div class="related-products-container">
                    <h2>Related Products</h2>
                    <div class="related-products-grid">
                        <?php foreach ($relatedProducts as $related): ?>
                            <div class="related-product-card" onclick="viewProduct(<?php echo $related['id']; ?>)">
                                <div class="related-product-image">
                                    <img src="<?php echo htmlspecialchars($related['image']); ?>"
                                         alt="<?php echo htmlspecialchars($related['name']); ?>">
                                    <?php if ($related['is_featured']): ?>
                                        <div class="featured-badge">Featured</div>
                                    <?php endif; ?>
                                </div>
                                <div class="related-product-info">
                                    <h4><?php echo htmlspecialchars($related['name']); ?></h4>
                                    <div class="related-product-price">
                                        <?php if ($related['discount_price'] && $related['discount_price'] < $related['price']): ?>
                                            <span class="original-price"><?php echo number_format($related['price'], 0) . ' ' . $related['currency']; ?></span>
                                        <?php endif; ?>
                                        <span class="current-price"><?php echo $related['formatted_price']; ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>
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

    <!-- JavaScript -->
    <script>
        // Product detail functionality
        function viewProduct(productId) {
            window.location.href = 'product-detail.php?id=' + productId;
        }

        function addToCart(productId) {
            // In a real application, this would add the product to cart
            alert('Product added to cart! (Product ID: ' + productId + ')');
        }

        function addToWishlist(productId) {
            // In a real application, this would add to wishlist
            alert('Product added to wishlist! (Product ID: ' + productId + ')');
        }

        function showPreview() {
            // In a real application, this would show preview modal
            alert('Preview functionality would be implemented here');
        }

        // Image gallery functionality
        function changeMainImage(imageSrc) {
            document.getElementById('mainProductImage').src = imageSrc;

            // Update active thumbnail
            document.querySelectorAll('.gallery-thumbnail').forEach(thumb => {
                thumb.classList.remove('active');
            });
            event.target.closest('.gallery-thumbnail').classList.add('active');
        }

        // Tabs functionality
        function showTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });

            // Remove active class from all tab buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            // Show selected tab content
            document.getElementById(tabName + '-tab').classList.add('active');

            // Add active class to clicked tab button
            event.target.classList.add('active');
        }
    </script>

    <!-- Product Detail Page Styles -->
    <style>
        /* Breadcrumb */
        .breadcrumb {
            background-color: var(--bg-secondary);
            padding: 20px 0;
            border-bottom: 1px solid var(--bg-accent);
        }

        .breadcrumb-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }

        .breadcrumb-link {
            color: var(--text-secondary);
            text-decoration: none;
            transition: color var(--transition-speed);
        }

        .breadcrumb-link:hover {
            color: var(--accent-blue);
        }

        .breadcrumb-current {
            color: var(--text-primary);
            font-weight: 500;
        }

        /* Product Detail */
        .product-detail {
            padding: 40px 0;
        }

        .product-detail-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: start;
        }

        /* Product Images */
        .product-images {
            position: sticky;
            top: 100px;
        }

        .main-image {
            position: relative;
            margin-bottom: 20px;
            border-radius: 12px;
            overflow: hidden;
            background-color: var(--bg-accent);
        }

        .main-image img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            display: block;
        }

        .featured-badge, .discount-badge {
            position: absolute;
            top: 15px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .featured-badge {
            left: 15px;
            background-color: var(--accent-orange);
            color: var(--bg-primary);
        }

        .discount-badge {
            right: 15px;
            background-color: var(--accent-red);
            color: var(--text-primary);
        }

        .image-gallery {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .gallery-thumbnail {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid transparent;
            transition: border-color var(--transition-speed);
        }

        .gallery-thumbnail.active {
            border-color: var(--accent-blue);
        }

        .gallery-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Product Info */
        .product-info {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .product-header h1 {
            font-size: 32px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .product-meta {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .category-badge {
            background-color: var(--bg-accent);
            color: var(--text-secondary);
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .rating {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .rating .fas.fa-star {
            color: var(--text-secondary);
            font-size: 14px;
        }

        .rating .fas.fa-star.active {
            color: var(--accent-orange);
        }

        .rating-text {
            color: var(--text-secondary);
            font-size: 14px;
        }

        /* Product Pricing */
        .product-pricing {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .original-price {
            font-size: 18px;
            color: var(--text-secondary);
            text-decoration: line-through;
        }

        .current-price {
            font-size: 28px;
            font-weight: 700;
            color: var(--accent-blue);
        }

        .savings {
            background-color: var(--accent-green);
            color: var(--bg-primary);
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        /* Product Description and Features */
        .product-description h3,
        .product-features h3,
        .product-requirements h3 {
            color: var(--text-primary);
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .product-description p,
        .product-requirements p {
            color: var(--text-secondary);
            line-height: 1.6;
        }

        .features-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .features-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
            color: var(--text-secondary);
        }

        .features-list .fas.fa-check {
            color: var(--accent-green);
            font-size: 14px;
        }

        /* Product Actions */
        .product-actions {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .add-to-cart {
            background-color: var(--accent-blue);
            color: var(--bg-primary);
            border: none;
            padding: 15px 30px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color var(--transition-speed);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .add-to-cart:hover {
            background-color: var(--accent-green);
        }

        .preview-btn, .wishlist-btn {
            background-color: var(--bg-accent);
            color: var(--text-primary);
            border: 1px solid var(--bg-accent);
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all var(--transition-speed);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .preview-btn:hover, .wishlist-btn:hover {
            background-color: var(--accent-blue);
            color: var(--bg-primary);
            border-color: var(--accent-blue);
        }

        /* Product Stats */
        .product-stats {
            display: flex;
            gap: 30px;
            padding: 20px 0;
            border-top: 1px solid var(--bg-accent);
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-secondary);
            font-size: 14px;
        }

        .stat-item i {
            color: var(--accent-blue);
        }

        /* Product Tabs */
        .product-tabs {
            padding: 40px 0;
            background-color: var(--bg-secondary);
        }

        .product-tabs-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .tabs-nav {
            display: flex;
            gap: 0;
            margin-bottom: 30px;
            border-bottom: 1px solid var(--bg-accent);
        }

        .tab-btn {
            background: none;
            border: none;
            padding: 15px 30px;
            color: var(--text-secondary);
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: all var(--transition-speed);
        }

        .tab-btn.active {
            color: var(--accent-blue);
            border-bottom-color: var(--accent-blue);
        }

        .tab-btn:hover {
            color: var(--text-primary);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .product-details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            padding: 15px;
            background-color: var(--bg-primary);
            border-radius: 8px;
        }

        .detail-item strong {
            color: var(--text-primary);
        }

        .detail-item span {
            color: var(--text-secondary);
        }

        /* Instructions and Downloads */
        .instructions-content, .downloads-content {
            background-color: var(--bg-primary);
            padding: 30px;
            border-radius: 12px;
        }

        .instructions-text {
            color: var(--text-secondary);
            line-height: 1.6;
        }

        .download-files {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 20px;
        }

        .download-item {
            padding: 20px;
            background-color: var(--bg-accent);
            border-radius: 8px;
        }

        .file-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }

        .file-info i {
            color: var(--accent-blue);
        }

        .file-name {
            font-weight: 600;
            color: var(--text-primary);
        }

        .file-size {
            color: var(--text-secondary);
            font-size: 14px;
        }

        .file-description {
            color: var(--text-secondary);
            font-size: 14px;
        }

        .download-note {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px;
            background-color: var(--bg-accent);
            border-radius: 8px;
            color: var(--text-secondary);
            font-size: 14px;
        }

        .download-note i {
            color: var(--accent-blue);
        }

        /* Reviews */
        .reviews-content {
            background-color: var(--bg-primary);
            padding: 30px;
            border-radius: 12px;
        }

        .rating-summary {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-top: 20px;
        }

        .rating-average {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .rating-number {
            font-size: 36px;
            font-weight: 700;
            color: var(--accent-blue);
        }

        .rating-stars {
            display: flex;
            gap: 4px;
        }

        .rating-stars .fas.fa-star {
            color: var(--text-secondary);
            font-size: 18px;
        }

        .rating-stars .fas.fa-star.active {
            color: var(--accent-orange);
        }

        .rating-count {
            color: var(--text-secondary);
            font-size: 14px;
        }

        .no-reviews {
            color: var(--text-secondary);
            font-style: italic;
            text-align: center;
            padding: 40px 20px;
        }

        /* Related Products */
        .related-products {
            padding: 60px 0;
        }

        .related-products-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .related-products h2 {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 30px;
            text-align: center;
        }

        .related-products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .related-product-card {
            background-color: var(--bg-secondary);
            border-radius: 12px;
            overflow: hidden;
            cursor: pointer;
            transition: transform var(--transition-speed), box-shadow var(--transition-speed);
            box-shadow: var(--card-shadow);
        }

        .related-product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .related-product-image {
            position: relative;
            height: 200px;
            overflow: hidden;
        }

        .related-product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform var(--transition-speed);
        }

        .related-product-card:hover .related-product-image img {
            transform: scale(1.05);
        }

        .related-product-image .featured-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background-color: var(--accent-orange);
            color: var(--bg-primary);
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 600;
        }

        .related-product-info {
            padding: 20px;
        }

        .related-product-info h4 {
            font-size: 16px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 10px;
            line-height: 1.3;
        }

        .related-product-price {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .related-product-price .original-price {
            font-size: 14px;
            color: var(--text-secondary);
            text-decoration: line-through;
        }

        .related-product-price .current-price {
            font-size: 16px;
            font-weight: 600;
            color: var(--accent-blue);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .product-detail-container {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .product-images {
                position: static;
            }

            .main-image {
                height: 300px;
            }

            .product-header h1 {
                font-size: 24px;
            }

            .current-price {
                font-size: 24px;
            }

            .product-actions {
                position: sticky;
                bottom: 20px;
                background-color: var(--bg-primary);
                padding: 20px;
                border-radius: 12px;
                box-shadow: var(--card-shadow);
                z-index: 10;
            }

            .tabs-nav {
                flex-wrap: wrap;
            }

            .tab-btn {
                padding: 12px 20px;
                font-size: 14px;
            }

            .product-details-grid {
                grid-template-columns: 1fr;
            }

            .related-products-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 20px;
            }

            .product-stats {
                flex-direction: column;
                gap: 15px;
            }
        }

        @media (max-width: 480px) {
            .breadcrumb-container {
                font-size: 12px;
                gap: 8px;
            }

            .product-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .product-pricing {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .related-products-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</body>
</html>
