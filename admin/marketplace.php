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

        <!-- Marketplace Content -->
        <div class="admin-content">
            <!-- Marketplace Stats -->
            <div class="marketplace-stats">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" id="totalProducts">0</h3>
                        <p class="stat-label">Total Products</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" id="totalOrders">0</h3>
                        <p class="stat-label">Total Orders</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" id="pendingOrders">0</h3>
                        <p class="stat-label">Pending Orders</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" id="totalRevenue">0</h3>
                        <p class="stat-label">Total Revenue (KSH)</p>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="marketplace-tabs">
                <button class="tab-btn active" onclick="switchTab('products')">Products</button>
                <button class="tab-btn" onclick="switchTab('orders')">Orders</button>
            </div>

            <!-- Products Tab -->
            <div class="tab-content" id="productsTab">
                <!-- Products Filters -->
                <div class="marketplace-filters">
                    <div class="filter-group">
                        <input type="text" id="searchProducts" placeholder="Search products..." class="search-input">
                        <i class="fas fa-search search-icon"></i>
                    </div>
                    <div class="filter-group">
                        <select id="categoryFilter" class="filter-select">
                            <option value="">All Categories</option>
                            <option value="lower-thirds">Lower Thirds</option>
                            <option value="logos">DJ Logos</option>
                            <option value="drops">Audio Drops</option>
                            <option value="templates">Templates</option>
                        </select>
                    </div>
                    <div class="filter-actions">
                        <button class="btn-secondary" onclick="exportProducts()">
                            <i class="fas fa-download"></i>
                            Export
                        </button>
                    </div>
                </div>

                <!-- Products Table -->
                <div class="products-table-container">
                    <table class="products-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Product Details</th>
                                <th>Category</th>
                                <th>Price (KSH)</th>
                                <th>Sales</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="productsTableBody">
                            <!-- Products will be populated by JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Orders Tab -->
            <div class="tab-content" id="ordersTab" style="display: none;">
                <!-- Orders Filters -->
                <div class="marketplace-filters">
                    <div class="filter-group">
                        <input type="text" id="searchOrders" placeholder="Search orders..." class="search-input">
                        <i class="fas fa-search search-icon"></i>
                    </div>
                    <div class="filter-group">
                        <select id="statusFilter" class="filter-select">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="delivered">Delivered</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="filter-actions">
                        <button class="btn-secondary" onclick="exportOrders()">
                            <i class="fas fa-download"></i>
                            Export
                        </button>
                    </div>
                </div>

                <!-- Orders Table -->
                <div class="orders-table-container">
                    <table class="orders-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Product</th>
                                <th>Amount (KSH)</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="ordersTableBody">
                            <!-- Orders will be populated by JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="pagination">
                <button class="pagination-btn" id="prevPage" onclick="changePage(-1)">
                    <i class="fas fa-chevron-left"></i>
                    Previous
                </button>
                <div class="pagination-info">
                    <span id="pageInfo">Page 1 of 5</span>
                </div>
                <button class="pagination-btn" id="nextPage" onclick="changePage(1)">
                    Next
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </main>

    <!-- Add/Edit Product Modal -->
    <div class="modal-overlay" id="productModal">
        <div class="modal-container product-modal">
            <div class="modal-header">
                <h2 class="modal-title" id="productModalTitle">Add New Product</h2>
                <button class="modal-close" onclick="closeProductModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-content">
                <form class="product-form" id="productForm">
                    <div class="form-grid">
                        <!-- Product Image -->
                        <div class="form-group full-width">
                            <label>Product Image</label>
                            <div class="image-input-options">
                                <div class="input-option-tabs">
                                    <button type="button" class="tab-btn active" onclick="switchProductImageInput('upload')">Upload File</button>
                                    <button type="button" class="tab-btn" onclick="switchProductImageInput('url')">Image URL</button>
                                </div>
                                <div class="input-option-content">
                                    <div class="file-upload-area" id="productImageUploadArea">
                                        <input type="file" id="productImage" name="product_image" accept="image/*" onchange="handleProductImageUpload(this)">
                                        <div class="upload-placeholder">
                                            <i class="fas fa-image"></i>
                                            <p>Click to upload product image</p>
                                            <span>JPEG, PNG, GIF up to 5MB</span>
                                        </div>
                                        <div class="upload-preview" id="productImagePreview" style="display: none;">
                                            <img id="productImagePreviewImg" src="" alt="Product preview">
                                            <button type="button" class="remove-image" onclick="removeProductImage()">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="url-input-area" id="productImageUrlArea" style="display: none;">
                                        <input type="url" id="productImageUrl" name="product_image_url" placeholder="https://example.com/image.jpg" onchange="handleProductImageUrl(this)">
                                        <div class="url-preview" id="productImageUrlPreview" style="display: none;">
                                            <img id="productImageUrlPreviewImg" src="" alt="Product preview">
                                            <button type="button" class="remove-image" onclick="removeProductImageUrl()">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Product Details -->
                        <div class="form-group">
                            <label for="productName">Product Name *</label>
                            <input type="text" id="productName" name="product_name" required>
                        </div>

                        <div class="form-group">
                            <label for="productCategory">Category *</label>
                            <select id="productCategory" name="product_category" required>
                                <option value="">Select Category</option>
                                <option value="lower-thirds">Lower Thirds</option>
                                <option value="logos">DJ Logos</option>
                                <option value="drops">Audio Drops</option>
                                <option value="templates">Templates</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="productPrice">Price (KSH) *</label>
                            <input type="number" id="productPrice" name="product_price" min="0" step="0.01" required>
                        </div>

                        <div class="form-group">
                            <label for="productStatus">Status *</label>
                            <select id="productStatus" name="product_status" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>

                        <div class="form-group full-width">
                            <label for="productDescription">Description *</label>
                            <textarea id="productDescription" name="product_description" rows="4" required></textarea>
                        </div>

                        <div class="form-group full-width">
                            <label for="productFeatures">Features (one per line)</label>
                            <textarea id="productFeatures" name="product_features" rows="3" placeholder="High quality design&#10;Easy to customize&#10;Multiple formats included"></textarea>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn-secondary" onclick="closeProductModal()">Cancel</button>
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-save"></i>
                            Save Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include 'components/footer.php'; ?>
    
    <script src="admin.js"></script>
    <script src="marketplace.js"></script>
</body>
</html>
