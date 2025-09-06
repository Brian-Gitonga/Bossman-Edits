<?php
// Include session management and database
require_once 'config/session.php';
require_once 'config/database.php';

// Pagination settings
$productsPerPage = 12;
$currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($currentPage - 1) * $productsPerPage;

// Filter settings
$categoryFilter = isset($_GET['category']) && $_GET['category'] !== 'all' ? sanitizeInput($_GET['category']) : null;
$searchQuery = isset($_GET['search']) ? sanitizeInput($_GET['search']) : null;
$sortBy = isset($_GET['sort']) ? sanitizeInput($_GET['sort']) : 'featured';

// Build query conditions
$whereConditions = ['mp.status = "active"'];
$queryParams = [];

if ($categoryFilter) {
    $whereConditions[] = 'mp.category = ?';
    $queryParams[] = $categoryFilter;
}

if ($searchQuery) {
    $whereConditions[] = '(mp.name LIKE ? OR mp.description LIKE ?)';
    $searchTerm = "%$searchQuery%";
    $queryParams[] = $searchTerm;
    $queryParams[] = $searchTerm;
}

$whereClause = implode(' AND ', $whereConditions);

// Determine sort order
$orderBy = 'mp.is_featured DESC, mp.created_at DESC';
switch ($sortBy) {
    case 'price_low':
        $orderBy = 'mp.price ASC';
        break;
    case 'price_high':
        $orderBy = 'mp.price DESC';
        break;
    case 'newest':
        $orderBy = 'mp.created_at DESC';
        break;
    case 'popular':
        $orderBy = 'mp.total_sales DESC';
        break;
    case 'rating':
        $orderBy = 'mp.rating_avg DESC';
        break;
}

try {
    // Get total count for pagination
    $countQuery = "SELECT COUNT(*) as total FROM marketplace_products mp WHERE $whereClause";
    $totalResult = fetchRow($countQuery, $queryParams);
    $totalProducts = $totalResult['total'];
    $totalPages = ceil($totalProducts / $productsPerPage);

    // Get products
    $productsQuery = "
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
        WHERE $whereClause
        ORDER BY $orderBy
        LIMIT ? OFFSET ?
    ";

    $products = fetchAll($productsQuery, array_merge($queryParams, [$productsPerPage, $offset]));

    // Process products data
    foreach ($products as &$product) {
        // Set default image if none exists
        if (empty($product['image'])) {
            $product['image'] = 'https://images.unsplash.com/photo-1611532736597-de2d4265fba3?w=300&h=300&fit=crop';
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

        // Format price
        $product['formatted_price'] = number_format($product['final_price'], 0) . ' ' . $product['currency'];
        if ($product['discount_percentage'] > 0) {
            $product['formatted_original_price'] = number_format($product['price'], 0) . ' ' . $product['currency'];
        }
    }

    // Get available categories for filter
    $categoriesQuery = "SELECT DISTINCT category FROM marketplace_products WHERE status = 'active' ORDER BY category";
    $categories = fetchAll($categoriesQuery);

    // Get featured products for hero section
    $featuredQuery = "SELECT * FROM marketplace_products WHERE status = 'active' AND is_featured = 1 ORDER BY total_sales DESC LIMIT 3";
    $featuredProducts = fetchAll($featuredQuery);

} catch (Exception $e) {
    error_log("Marketplace page database error: " . $e->getMessage());
    // Fallback to empty arrays
    $products = [];
    $categories = [];
    $featuredProducts = [];
    $totalProducts = 0;
    $totalPages = 1;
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
    <title>Marketplace - Bossman Edits</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="marketplace.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'components/header.php'; ?>

    <!-- Main Content -->
    <main class="main">
        <!-- Marketplace Hero -->
        <section class="marketplace-hero">
            <div class="hero-content">
                <div class="hero-badges">
                    <div class="marketplace-badge">
                        <i class="fas fa-store"></i>
                        MARKETPLACE
                    </div>
                    <div class="trending-badge">
                        <i class="fas fa-fire"></i>
                        HOT DEALS
                    </div>
                </div>
                <h1 class="hero-title">DJ Production Assets</h1>
                <p class="hero-subtitle">Professional tools for your music</p>
                <p class="hero-description">Browse our collection of lower thirds, 3D logos, DJ drops, and more to enhance your DJ performances and productions.</p>
            </div>
        </section>

        <!-- Product Categories -->
        <section class="product-categories">
            <div class="category-filters">
                <a href="?<?php echo $searchQuery ? 'search=' . urlencode($searchQuery) : ''; ?>"
                   class="category-btn <?php echo !$categoryFilter ? 'active' : ''; ?>">
                    All Products
                </a>
                <?php foreach ($categories as $category): ?>
                    <a href="?category=<?php echo urlencode($category['category']); ?><?php echo $searchQuery ? '&search=' . urlencode($searchQuery) : ''; ?>"
                       class="category-btn <?php echo $categoryFilter === $category['category'] ? 'active' : ''; ?>">
                        <?php echo getCategoryDisplayName($category['category']); ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Search and Sort Controls -->
            <div class="marketplace-controls">
                <div class="search-section">
                    <form method="GET" class="search-form">
                        <?php if ($categoryFilter): ?>
                            <input type="hidden" name="category" value="<?php echo htmlspecialchars($categoryFilter); ?>">
                        <?php endif; ?>
                        <div class="search-input-group">
                            <input type="text" name="search" placeholder="Search products..."
                                   value="<?php echo htmlspecialchars($searchQuery ?? ''); ?>" class="search-input">
                            <button type="submit" class="search-btn">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="sort-section">
                    <form method="GET" class="sort-form">
                        <?php if ($categoryFilter): ?>
                            <input type="hidden" name="category" value="<?php echo htmlspecialchars($categoryFilter); ?>">
                        <?php endif; ?>
                        <?php if ($searchQuery): ?>
                            <input type="hidden" name="search" value="<?php echo htmlspecialchars($searchQuery); ?>">
                        <?php endif; ?>
                        <select name="sort" onchange="this.form.submit()" class="sort-select">
                            <option value="featured" <?php echo $sortBy === 'featured' ? 'selected' : ''; ?>>Featured</option>
                            <option value="newest" <?php echo $sortBy === 'newest' ? 'selected' : ''; ?>>Newest</option>
                            <option value="popular" <?php echo $sortBy === 'popular' ? 'selected' : ''; ?>>Most Popular</option>
                            <option value="price_low" <?php echo $sortBy === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="price_high" <?php echo $sortBy === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                            <option value="rating" <?php echo $sortBy === 'rating' ? 'selected' : ''; ?>>Highest Rated</option>
                        </select>
                    </form>
                </div>
            </div>
        </section>

        <!-- Products Table -->
        <section class="products-section">
            <!-- Results Info -->
            <div class="results-info">
                <span>
                    Showing <?php echo $offset + 1; ?>-<?php echo min($offset + $productsPerPage, $totalProducts); ?> of <?php echo $totalProducts; ?> products
                    <?php if ($categoryFilter): ?>
                        in <?php echo getCategoryDisplayName($categoryFilter); ?>
                    <?php endif; ?>
                    <?php if ($searchQuery): ?>
                        for "<?php echo htmlspecialchars($searchQuery); ?>"
                    <?php endif; ?>
                </span>
            </div>

            <div class="products-table">
                <div class="table-header desktop-only">
                    <div class="table-col image-col">Product</div>
                    <div class="table-col name-col">Name</div>
                    <div class="table-col category-col">Category</div>
                    <div class="table-col price-col">Price</div>
                    <div class="table-col actions-col">Actions</div>
                </div>

                <div class="table-body" id="productsTable">
                    <?php if (empty($products)): ?>
                        <div class="no-products">
                            <i class="fas fa-store" style="font-size: 48px; color: var(--text-secondary); margin-bottom: 20px;"></i>
                            <h3>No Products Found</h3>
                            <p>No products match your current filters. Try adjusting your search or category filter.</p>
                            <?php if ($searchQuery || $categoryFilter): ?>
                                <a href="marketplace.php" class="btn-primary">Clear Filters</a>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <!-- Desktop View -->
                        <div class="desktop-products">
                            <?php foreach ($products as $product): ?>
                                <div class="product-row">
                                    <div class="table-col image-col">
                                        <img src="<?php echo htmlspecialchars($product['image']); ?>"
                                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                                             class="product-image">
                                    </div>
                                    <div class="table-col name-col">
                                        <div class="product-info">
                                            <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                                            <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 100)); ?>...</p>
                                            <?php if ($product['is_featured']): ?>
                                                <span class="featured-badge">Featured</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="table-col category-col">
                                        <span class="category-badge"><?php echo getCategoryDisplayName($product['category']); ?></span>
                                    </div>
                                    <div class="table-col price-col">
                                        <div class="price-info">
                                            <?php if ($product['discount_percentage'] > 0): ?>
                                                <span class="original-price"><?php echo $product['formatted_original_price']; ?></span>
                                                <span class="discount-badge">-<?php echo $product['discount_percentage']; ?>%</span>
                                            <?php endif; ?>
                                            <span class="current-price"><?php echo $product['formatted_price']; ?></span>
                                        </div>
                                    </div>
                                    <div class="table-col actions-col">
                                        <div class="product-actions">
                                            <button class="btn-primary" onclick="viewProduct(<?php echo $product['id']; ?>)">
                                                <i class="fas fa-eye"></i> View
                                            </button>
                                            <button class="btn-secondary" onclick="addToCart(<?php echo $product['id']; ?>)">
                                                <i class="fas fa-shopping-cart"></i> Buy
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Mobile View -->
                        <div class="mobile-products">
                            <?php foreach ($products as $product): ?>
                                <div class="product-card">
                                    <div class="product-image-container">
                                        <img src="<?php echo htmlspecialchars($product['image']); ?>"
                                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                                             class="product-image">
                                        <?php if ($product['is_featured']): ?>
                                            <span class="featured-badge">Featured</span>
                                        <?php endif; ?>
                                        <?php if ($product['discount_percentage'] > 0): ?>
                                            <span class="discount-badge">-<?php echo $product['discount_percentage']; ?>%</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="product-details">
                                        <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                                        <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 80)); ?>...</p>
                                        <span class="category-badge"><?php echo getCategoryDisplayName($product['category']); ?></span>
                                        <div class="price-info">
                                            <?php if ($product['discount_percentage'] > 0): ?>
                                                <span class="original-price"><?php echo $product['formatted_original_price']; ?></span>
                                            <?php endif; ?>
                                            <span class="current-price"><?php echo $product['formatted_price']; ?></span>
                                        </div>
                                        <div class="product-actions">
                                            <button class="btn-primary" onclick="viewProduct(<?php echo $product['id']; ?>)">
                                                <i class="fas fa-eye"></i> View
                                            </button>
                                            <button class="btn-secondary" onclick="addToCart(<?php echo $product['id']; ?>)">
                                                <i class="fas fa-shopping-cart"></i> Buy
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($currentPage > 1): ?>
                        <a href="?page=<?php echo $currentPage - 1; ?><?php echo $categoryFilter ? '&category=' . urlencode($categoryFilter) : ''; ?><?php echo $searchQuery ? '&search=' . urlencode($searchQuery) : ''; ?><?php echo $sortBy !== 'featured' ? '&sort=' . urlencode($sortBy) : ''; ?>" class="pagination-btn">
                            <i class="fas fa-chevron-left"></i> Previous
                        </a>
                    <?php endif; ?>

                    <div class="pagination-numbers">
                        <?php
                        $startPage = max(1, $currentPage - 2);
                        $endPage = min($totalPages, $currentPage + 2);

                        if ($startPage > 1): ?>
                            <a href="?page=1<?php echo $categoryFilter ? '&category=' . urlencode($categoryFilter) : ''; ?><?php echo $searchQuery ? '&search=' . urlencode($searchQuery) : ''; ?><?php echo $sortBy !== 'featured' ? '&sort=' . urlencode($sortBy) : ''; ?>" class="pagination-number">1</a>
                            <?php if ($startPage > 2): ?>
                                <span class="pagination-ellipsis">...</span>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                            <a href="?page=<?php echo $i; ?><?php echo $categoryFilter ? '&category=' . urlencode($categoryFilter) : ''; ?><?php echo $searchQuery ? '&search=' . urlencode($searchQuery) : ''; ?><?php echo $sortBy !== 'featured' ? '&sort=' . urlencode($sortBy) : ''; ?>"
                               class="pagination-number <?php echo $i == $currentPage ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($endPage < $totalPages): ?>
                            <?php if ($endPage < $totalPages - 1): ?>
                                <span class="pagination-ellipsis">...</span>
                            <?php endif; ?>
                            <a href="?page=<?php echo $totalPages; ?><?php echo $categoryFilter ? '&category=' . urlencode($categoryFilter) : ''; ?><?php echo $searchQuery ? '&search=' . urlencode($searchQuery) : ''; ?><?php echo $sortBy !== 'featured' ? '&sort=' . urlencode($sortBy) : ''; ?>" class="pagination-number"><?php echo $totalPages; ?></a>
                        <?php endif; ?>
                    </div>

                    <?php if ($currentPage < $totalPages): ?>
                        <a href="?page=<?php echo $currentPage + 1; ?><?php echo $categoryFilter ? '&category=' . urlencode($categoryFilter) : ''; ?><?php echo $searchQuery ? '&search=' . urlencode($searchQuery) : ''; ?><?php echo $sortBy !== 'featured' ? '&sort=' . urlencode($sortBy) : ''; ?>" class="pagination-btn">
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

    <!-- Checkout Modal -->
    <div class="modal-overlay" id="checkoutModal">
        <div class="modal-container checkout-modal">
            <div class="modal-header">
                <h2 class="modal-title">Place Your Order</h2>
                <button class="modal-close" onclick="closeCheckoutModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-content">
                <div class="checkout-content">
                    <div class="product-summary">
                        <img id="checkoutProductImage" src="" alt="Product" class="checkout-product-image">
                        <div class="product-info">
                            <h3 id="checkoutProductTitle">Product Title</h3>
                            <p id="checkoutProductDescription">Product description</p>
                            <div class="product-price" id="checkoutProductPrice">KSH 0</div>
                        </div>
                    </div>

                    <div class="order-form">
                        <div class="form-section">
                            <h4>Delivery Information</h4>
                            <p class="delivery-note">Since this is a digital product, we only need your email address for delivery.</p>

                            <div class="form-group">
                                <label for="customerEmail">Email Address *</label>
                                <input type="email" id="customerEmail" placeholder="your@email.com" required>
                            </div>
                        </div>

                        <div class="form-section">
                            <h4>Coupon Code</h4>
                            <div class="coupon-section">
                                <div class="form-group">
                                    <input type="text" id="couponCode" placeholder="Enter coupon code">
                                    <button type="button" class="coupon-btn" onclick="applyCoupon()">Apply</button>
                                </div>
                                <div id="couponMessage" class="coupon-message"></div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h4>Payment Method</h4>
                            <div class="payment-option selected">
                                <div class="payment-icon">
                                    <i class="fas fa-truck"></i>
                                </div>
                                <div class="payment-info">
                                    <h5>Payment After Delivery</h5>
                                    <p>Pay after you receive the digital assets via email</p>
                                </div>
                                <div class="payment-check">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                        </div>

                        <div class="order-actions">
                            <button class="order-btn" onclick="proceedToOrder()">
                                <i class="fas fa-shopping-cart"></i>
                                Place Order
                            </button>
                            <p class="order-note">You will receive download links and payment instructions via email</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="marketplace.js"></script>
    <script>
        // Marketplace functionality
        function viewProduct(productId) {
            // Redirect to product detail page
            window.location.href = 'product-detail.php?id=' + productId;
        }

        function addToCart(productId) {
            // In a real application, this would add the product to cart
            alert('Added product ID ' + productId + ' to cart!');
        }

        // Add some styling for the new elements
        const style = document.createElement('style');
        style.textContent = `
            .no-products {
                text-align: center;
                padding: 60px 20px;
                color: var(--text-secondary);
            }
            .no-products h3 {
                color: var(--text-primary);
                margin: 20px 0 10px 0;
            }
            .no-products p {
                margin-bottom: 30px;
                font-size: 16px;
            }
            .results-info {
                padding: 20px 0;
                color: var(--text-secondary);
                font-size: 14px;
                border-bottom: 1px solid var(--bg-accent);
                margin-bottom: 20px;
            }
            .marketplace-controls {
                display: flex;
                gap: 20px;
                align-items: center;
                margin-top: 20px;
                flex-wrap: wrap;
            }
            .search-form, .sort-form {
                display: flex;
                align-items: center;
            }
            .search-input-group {
                display: flex;
                border: 1px solid var(--bg-accent);
                border-radius: 6px;
                overflow: hidden;
            }
            .search-input {
                padding: 10px 15px;
                border: none;
                background-color: var(--bg-secondary);
                color: var(--text-primary);
                min-width: 250px;
            }
            .search-btn {
                padding: 10px 15px;
                border: none;
                background-color: var(--accent-blue);
                color: var(--bg-primary);
                cursor: pointer;
            }
            .sort-select {
                padding: 10px 15px;
                border: 1px solid var(--bg-accent);
                border-radius: 6px;
                background-color: var(--bg-secondary);
                color: var(--text-primary);
                cursor: pointer;
            }
            .featured-badge {
                background-color: var(--accent-orange);
                color: var(--bg-primary);
                font-size: 10px;
                padding: 2px 8px;
                border-radius: 12px;
                font-weight: 600;
                text-transform: uppercase;
            }
            .discount-badge {
                background-color: var(--accent-red);
                color: var(--text-primary);
                font-size: 10px;
                padding: 2px 8px;
                border-radius: 12px;
                font-weight: 600;
            }
            .original-price {
                text-decoration: line-through;
                color: var(--text-secondary);
                font-size: 12px;
                margin-right: 8px;
            }
            .current-price {
                color: var(--accent-blue);
                font-weight: 600;
            }
            .category-badge {
                background-color: var(--bg-accent);
                color: var(--text-secondary);
                font-size: 12px;
                padding: 4px 8px;
                border-radius: 4px;
            }
            .product-actions {
                display: flex;
                gap: 8px;
            }
            .product-actions .btn-primary,
            .product-actions .btn-secondary {
                padding: 8px 12px;
                font-size: 12px;
            }
            .mobile-products {
                display: none;
            }
            .desktop-products {
                display: block;
            }
            @media (max-width: 768px) {
                .mobile-products {
                    display: block;
                }
                .desktop-products {
                    display: none;
                }
                .marketplace-controls {
                    flex-direction: column;
                    align-items: stretch;
                }
                .search-input {
                    min-width: auto;
                    width: 100%;
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
