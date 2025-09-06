// Marketplace Management Functionality

// Global variables for data management
let marketplaceProducts = [];
let marketplaceOrders = [];
let marketplaceStats = {
  totalProducts: 0,
  totalOrders: 0,
  pendingOrders: 0,
  totalRevenue: 0
};

let currentTab = 'products';
let currentPage = 1;
let itemsPerPage = 10;
let filteredProducts = [...marketplaceProducts];
let filteredOrders = [...marketplaceOrders];
let editingProductId = null;

// Initialize marketplace management
function initializeMarketplace() {
  loadMarketplaceStats();
  loadProductsTable();
  setupFilters();
  setupPagination();
}

// Load marketplace statistics from backend
async function loadMarketplaceStats() {
  try {
    const response = await fetch('/admin/api/marketplace/stats.php');
    const stats = await response.json();

    if (stats.success) {
      marketplaceStats = stats.data;
      // Animate numbers
      animateNumber('totalProducts', stats.data.totalProducts);
      animateNumber('totalOrders', stats.data.totalOrders);
      animateNumber('pendingOrders', stats.data.pendingOrders);
      animateNumber('totalRevenue', stats.data.totalRevenue);
    } else {
      showNotification('Failed to load marketplace statistics', 'error');
    }
  } catch (error) {
    console.error('Error loading marketplace stats:', error);
    showNotification('Error loading marketplace statistics', 'error');
  }
}

// Tab switching
function switchTab(tab) {
  currentTab = tab;
  
  // Update tab buttons
  document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
  event.target.classList.add('active');
  
  // Show/hide tab content
  document.getElementById('productsTab').style.display = tab === 'products' ? 'block' : 'none';
  document.getElementById('ordersTab').style.display = tab === 'orders' ? 'block' : 'none';
  
  // Load appropriate table
  if (tab === 'products') {
    loadProductsTable();
  } else {
    loadOrdersTable();
  }
  
  currentPage = 1;
  updatePaginationInfo();
}

// Load products table from backend
async function loadProductsTable() {
  const tbody = document.getElementById('productsTableBody');
  if (!tbody) return;

  try {
    const params = new URLSearchParams({
      page: currentPage,
      limit: itemsPerPage,
      search: document.getElementById('searchProducts')?.value || '',
      category: document.getElementById('categoryFilter')?.value || ''
    });

    const response = await fetch(`/admin/api/marketplace/products.php?${params}`);
    const result = await response.json();

    if (result.success) {
      marketplaceProducts = result.data.products;
      filteredProducts = marketplaceProducts;

      const productsHTML = marketplaceProducts.map(product => `
        <tr>
          <td class="product-image-cell">
            <img src="${product.image}" alt="${product.name}" class="product-image-thumb">
          </td>
          <td class="product-details">
            <div class="product-name">${product.name}</div>
            <div class="product-description">${product.description}</div>
          </td>
          <td>
            <span class="category-badge category-${product.category}">${getCategoryName(product.category)}</span>
          </td>
          <td class="price-cell">KSH ${product.price.toLocaleString()}</td>
          <td class="sales-count">${product.sales}</td>
          <td>
            <span class="status-badge status-${product.status}">${product.status}</span>
          </td>
          <td class="table-actions">
            <button class="action-btn edit" onclick="editProduct(${product.id})" title="Edit">
              <i class="fas fa-edit"></i>
            </button>
            <button class="action-btn delete" onclick="deleteProduct(${product.id})" title="Delete">
              <i class="fas fa-trash"></i>
            </button>
          </td>
        </tr>
      `).join('');

      tbody.innerHTML = productsHTML;
      updatePaginationInfo(result.data.totalPages, result.data.totalProducts);
    } else {
      showNotification('Failed to load products', 'error');
    }
  } catch (error) {
    console.error('Error loading products:', error);
    showNotification('Error loading products', 'error');
  }
}

// Load orders table
function loadOrdersTable() {
  const tbody = document.getElementById('ordersTableBody');
  if (!tbody) return;
  
  const startIndex = (currentPage - 1) * itemsPerPage;
  const endIndex = startIndex + itemsPerPage;
  const paginatedOrders = filteredOrders.slice(startIndex, endIndex);
  
  const ordersHTML = paginatedOrders.map(order => `
    <tr>
      <td class="order-id">${order.id}</td>
      <td class="customer-info">
        <div class="customer-name">${order.customerName}</div>
        <div class="customer-email">${order.customerEmail}</div>
      </td>
      <td class="order-product">${order.productName}</td>
      <td class="order-amount">KSH ${order.amount.toLocaleString()}</td>
      <td class="order-date">${formatDate(order.date)}</td>
      <td>
        <span class="status-badge status-${order.status}">${order.status}</span>
      </td>
      <td class="table-actions">
        ${order.status === 'pending' ? `
          <button class="action-btn deliver" onclick="markAsDelivered('${order.id}')" title="Mark as Delivered">
            <i class="fas fa-check"></i>
          </button>
          <button class="action-btn cancel" onclick="cancelOrder('${order.id}')" title="Cancel Order">
            <i class="fas fa-times"></i>
          </button>
        ` : `
          <button class="action-btn edit" onclick="viewOrder('${order.id}')" title="View Details">
            <i class="fas fa-eye"></i>
          </button>
        `}
      </td>
    </tr>
  `).join('');
  
  tbody.innerHTML = ordersHTML;
  updatePaginationInfo();
}

// Setup filters
function setupFilters() {
  const searchProducts = document.getElementById('searchProducts');
  const categoryFilter = document.getElementById('categoryFilter');
  const searchOrders = document.getElementById('searchOrders');
  const statusFilter = document.getElementById('statusFilter');
  
  if (searchProducts) {
    searchProducts.addEventListener('input', filterProducts);
  }
  
  if (categoryFilter) {
    categoryFilter.addEventListener('change', filterProducts);
  }
  
  if (searchOrders) {
    searchOrders.addEventListener('input', filterOrders);
  }
  
  if (statusFilter) {
    statusFilter.addEventListener('change', filterOrders);
  }
}

// Filter products
function filterProducts() {
  const searchTerm = document.getElementById('searchProducts').value.toLowerCase();
  const categoryFilter = document.getElementById('categoryFilter').value;
  
  filteredProducts = marketplaceProducts.filter(product => {
    const matchesSearch = product.name.toLowerCase().includes(searchTerm) || 
                         product.description.toLowerCase().includes(searchTerm);
    const matchesCategory = !categoryFilter || product.category === categoryFilter;
    
    return matchesSearch && matchesCategory;
  });
  
  currentPage = 1;
  loadProductsTable();
}

// Filter orders
function filterOrders() {
  const searchTerm = document.getElementById('searchOrders').value.toLowerCase();
  const statusFilter = document.getElementById('statusFilter').value;
  
  filteredOrders = marketplaceOrders.filter(order => {
    const matchesSearch = order.customerName.toLowerCase().includes(searchTerm) || 
                         order.customerEmail.toLowerCase().includes(searchTerm) ||
                         order.productName.toLowerCase().includes(searchTerm) ||
                         order.id.toLowerCase().includes(searchTerm);
    const matchesStatus = !statusFilter || order.status === statusFilter;
    
    return matchesSearch && matchesStatus;
  });
  
  currentPage = 1;
  loadOrdersTable();
}

// Pagination
function setupPagination() {
  updatePaginationInfo();
}

function changePage(direction) {
  const currentData = currentTab === 'products' ? filteredProducts : filteredOrders;
  const totalPages = Math.ceil(currentData.length / itemsPerPage);
  const newPage = currentPage + direction;
  
  if (newPage >= 1 && newPage <= totalPages) {
    currentPage = newPage;
    if (currentTab === 'products') {
      loadProductsTable();
    } else {
      loadOrdersTable();
    }
  }
}

function updatePaginationInfo() {
  const currentData = currentTab === 'products' ? filteredProducts : filteredOrders;
  const totalPages = Math.ceil(currentData.length / itemsPerPage);
  const pageInfo = document.getElementById('pageInfo');
  const prevBtn = document.getElementById('prevPage');
  const nextBtn = document.getElementById('nextPage');
  
  if (pageInfo) {
    pageInfo.textContent = `Page ${currentPage} of ${totalPages}`;
  }
  
  if (prevBtn) {
    prevBtn.disabled = currentPage === 1;
  }
  
  if (nextBtn) {
    nextBtn.disabled = currentPage === totalPages;
  }
}

// Utility functions
function getCategoryName(category) {
  const categoryNames = {
    'lower-thirds': 'Lower Thirds',
    'logos': 'DJ Logos',
    'drops': 'Audio Drops',
    'templates': 'Templates'
  };
  return categoryNames[category] || category;
}

function formatDate(dateString) {
  const date = new Date(dateString);
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  });
}

// Product modal functions
function openAddProductModal() {
  editingProductId = null;
  document.getElementById('productModalTitle').textContent = 'Add New Product';
  document.getElementById('productForm').reset();
  clearProductImagePreview();
  document.getElementById('productModal').classList.add('active');
  document.body.style.overflow = 'hidden';
}

function editProduct(productId) {
  const product = marketplaceProducts.find(p => p.id === productId);
  if (!product) return;

  editingProductId = productId;
  document.getElementById('productModalTitle').textContent = 'Edit Product';

  // Populate form
  document.getElementById('productName').value = product.name;
  document.getElementById('productCategory').value = product.category;
  document.getElementById('productPrice').value = product.price;
  document.getElementById('productStatus').value = product.status;
  document.getElementById('productDescription').value = product.description;
  document.getElementById('productFeatures').value = product.features.join('\n');

  // Show image preview
  if (product.image) {
    showProductImagePreview(product.image);
  }

  document.getElementById('productModal').classList.add('active');
  document.body.style.overflow = 'hidden';
}

function closeProductModal() {
  document.getElementById('productModal').classList.remove('active');
  document.body.style.overflow = '';
  editingProductId = null;
}

function deleteProduct(productId) {
  const product = marketplaceProducts.find(p => p.id === productId);
  if (!product) return;

  if (confirm(`Are you sure you want to delete "${product.name}"?`)) {
    marketplaceProducts = marketplaceProducts.filter(p => p.id !== productId);
    filterProducts();
    loadMarketplaceStats();
    showNotification('Product deleted successfully', 'success');
  }
}

// Order management functions
function markAsDelivered(orderId) {
  const order = marketplaceOrders.find(o => o.id === orderId);
  if (!order) return;

  if (confirm(`Mark order ${orderId} as delivered?`)) {
    order.status = 'delivered';
    loadOrdersTable();
    loadMarketplaceStats();
    showNotification('Order marked as delivered', 'success');
  }
}

function cancelOrder(orderId) {
  const order = marketplaceOrders.find(o => o.id === orderId);
  if (!order) return;

  if (confirm(`Cancel order ${orderId}?`)) {
    order.status = 'cancelled';
    loadOrdersTable();
    loadMarketplaceStats();
    showNotification('Order cancelled', 'success');
  }
}

function viewOrder(orderId) {
  const order = marketplaceOrders.find(o => o.id === orderId);
  if (!order) return;

  alert(`Order Details:\n\nOrder ID: ${order.id}\nCustomer: ${order.customerName}\nEmail: ${order.customerEmail}\nProduct: ${order.productName}\nAmount: KSH ${order.amount.toLocaleString()}\nDate: ${formatDate(order.date)}\nStatus: ${order.status}`);
}

// Product image handling
function switchProductImageInput(type) {
  const uploadArea = document.getElementById('productImageUploadArea');
  const urlArea = document.getElementById('productImageUrlArea');
  const tabs = document.querySelectorAll('.tab-btn');

  tabs.forEach(tab => tab.classList.remove('active'));

  if (type === 'upload') {
    uploadArea.style.display = 'block';
    urlArea.style.display = 'none';
    tabs[0].classList.add('active');
    clearProductImageUrlPreview();
  } else {
    uploadArea.style.display = 'none';
    urlArea.style.display = 'block';
    tabs[1].classList.add('active');
    clearProductImagePreview();
  }
}

function handleProductImageUpload(input) {
  handleFileUpload(input, (dataUrl, file) => {
    showProductImagePreview(dataUrl);
  });
}

function handleProductImageUrl(input) {
  const url = input.value.trim();
  if (url) {
    try {
      new URL(url);
      showProductImageUrlPreview(url);
    } catch (e) {
      showNotification('Please enter a valid image URL', 'error');
      input.value = '';
    }
  } else {
    clearProductImageUrlPreview();
  }
}

function showProductImagePreview(src) {
  const placeholder = document.querySelector('#productImageUploadArea .upload-placeholder');
  const preview = document.getElementById('productImagePreview');
  const previewImg = document.getElementById('productImagePreviewImg');

  placeholder.style.display = 'none';
  preview.style.display = 'block';
  previewImg.src = src;
}

function showProductImageUrlPreview(src) {
  const preview = document.getElementById('productImageUrlPreview');
  const previewImg = document.getElementById('productImageUrlPreviewImg');

  preview.style.display = 'block';
  previewImg.src = src;

  previewImg.onerror = function() {
    showNotification('Failed to load image from URL', 'error');
    clearProductImageUrlPreview();
  };
}

function removeProductImage() {
  clearProductImagePreview();
  document.getElementById('productImage').value = '';
}

function removeProductImageUrl() {
  clearProductImageUrlPreview();
  document.getElementById('productImageUrl').value = '';
}

function clearProductImagePreview() {
  const placeholder = document.querySelector('#productImageUploadArea .upload-placeholder');
  const preview = document.getElementById('productImagePreview');

  placeholder.style.display = 'block';
  preview.style.display = 'none';
}

function clearProductImageUrlPreview() {
  const preview = document.getElementById('productImageUrlPreview');
  preview.style.display = 'none';
}

// Export functions
function exportProducts() {
  const exportData = filteredProducts.map(product => ({
    Name: product.name,
    Description: product.description,
    Category: getCategoryName(product.category),
    'Price (KSH)': product.price,
    Sales: product.sales,
    Status: product.status,
    Features: product.features.join('; ')
  }));

  exportToCSV(exportData, 'marketplace-products.csv');
  showNotification('Products exported successfully', 'success');
}

function exportOrders() {
  const exportData = filteredOrders.map(order => ({
    'Order ID': order.id,
    'Customer Name': order.customerName,
    'Customer Email': order.customerEmail,
    Product: order.productName,
    'Amount (KSH)': order.amount,
    Date: order.date,
    Status: order.status
  }));

  exportToCSV(exportData, 'marketplace-orders.csv');
  showNotification('Orders exported successfully', 'success');
}

// Form submission for products
async function submitProductForm(formData, isEdit = false) {
  try {
    const url = isEdit ? '/admin/api/marketplace/update-product.php' : '/admin/api/marketplace/add-product.php';
    const response = await fetch(url, {
      method: 'POST',
      body: formData
    });

    const result = await response.json();

    if (result.success) {
      showNotification(isEdit ? 'Product updated successfully' : 'Product added successfully', 'success');
      closeProductModal();
      loadProductsTable();
      loadMarketplaceStats();
    } else {
      showNotification(result.message || 'Failed to save product', 'error');
    }
  } catch (error) {
    console.error('Error submitting product form:', error);
    showNotification('Error saving product', 'error');
  }
}

// Initialize marketplace management
document.addEventListener('DOMContentLoaded', () => {
  const productForm = document.getElementById('productForm');
  if (productForm) {
    productForm.addEventListener('submit', async (e) => {
      e.preventDefault();

      if (!validateForm(productForm)) {
        return;
      }

      const formData = new FormData(productForm);

      // Add editing product ID if updating
      if (editingProductId) {
        formData.append('product_id', editingProductId);
      }

      // Handle image data
      const imagePreview = document.getElementById('productImagePreviewImg');
      const imageUrlPreview = document.getElementById('productImageUrlPreviewImg');

      if (imagePreview && imagePreview.src && !imagePreview.src.includes('data:')) {
        formData.append('image_url', imagePreview.src);
      } else if (imageUrlPreview && imageUrlPreview.src) {
        formData.append('image_url', imageUrlPreview.src);
      }

      await submitProductForm(formData, !!editingProductId);
    });
  }

  // Initialize marketplace management
  if (document.getElementById('productsTableBody')) {
    initializeMarketplace();
  }
});
