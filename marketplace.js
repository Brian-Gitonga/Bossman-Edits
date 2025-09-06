// Marketplace products data
const marketplaceProducts = [
  {
    id: 1,
    title: "Professional DJ Lower Thirds Pack",
    category: "lower-thirds",
    description: "High-quality animated lower thirds for your DJ streams and videos. Includes 15 different styles.",
    price: 29.99,
    image: "https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=300&h=200&fit=crop",
    features: ["15 animated templates", "4K resolution", "After Effects files", "Easy customization"],
    popular: true
  },
  {
    id: 2,
    title: "3D DJ Logo Animation Bundle",
    category: "logos",
    description: "Stunning 3D logo animations perfect for DJ intros and outros. Multiple styles included.",
    price: 49.99,
    image: "https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=300&h=200&fit=crop",
    features: ["10 logo templates", "3D animations", "Customizable colors", "Multiple formats"],
    popular: false
  },
  {
    id: 3,
    title: "Custom DJ Drops Collection",
    category: "drops",
    description: "Professional voice drops and sound effects to enhance your DJ sets and mixes.",
    price: 19.99,
    image: "https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=300&h=200&fit=crop",
    features: ["25 voice drops", "High-quality audio", "Multiple voices", "Instant download"],
    popular: true
  },
  {
    id: 4,
    title: "Afrobeat Visual Templates",
    category: "templates",
    description: "Vibrant visual templates inspired by African culture and Afrobeat music.",
    price: 34.99,
    image: "https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=300&h=200&fit=crop",
    features: ["20 templates", "African-inspired design", "Motion graphics", "Easy editing"],
    popular: false
  },
  {
    id: 5,
    title: "Electronic Music Lower Thirds",
    category: "lower-thirds",
    description: "Futuristic lower thirds perfect for electronic and EDM content.",
    price: 24.99,
    image: "https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=300&h=200&fit=crop",
    features: ["12 templates", "Neon effects", "Customizable text", "HD quality"],
    popular: false
  },
  {
    id: 6,
    title: "Premium DJ Logo Pack",
    category: "logos",
    description: "Collection of premium DJ logos with modern designs and animations.",
    price: 39.99,
    image: "https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=300&h=200&fit=crop",
    features: ["8 logo designs", "Vector files", "Multiple formats", "Commercial license"],
    popular: true
  }
]

// Function to render products
function renderProducts(products = marketplaceProducts) {
  const productsTable = document.getElementById('productsTable')

  const productsHTML = products.map(product => `
    <div class="product-row" data-category="${product.category}">
      ${product.popular ? '<div class="popular-badge">Popular</div>' : ''}

      <div class="product-image-cell">
        <img src="${product.image}" alt="${product.title}" class="product-image">
      </div>

      <div class="product-name-cell">
        <div class="product-title">${product.title}</div>
        <div class="product-description">${product.description}</div>
      </div>

      <div class="product-category-cell">
        <span class="product-category category-${product.category}">${getCategoryName(product.category)}</span>
      </div>

      <div class="product-price-cell">
        KSH ${(product.price * 130).toFixed(0)}
      </div>

      <div class="product-actions-cell">
        <button class="buy-btn" onclick="purchaseProduct(${product.id})">
          <i class="fas fa-shopping-cart"></i>
          Buy Now
        </button>
      </div>
    </div>
  `).join('')

  productsTable.innerHTML = productsHTML
}

// Function to get category display name
function getCategoryName(category) {
  const categoryNames = {
    'lower-thirds': 'Lower Thirds',
    'logos': '3D Logos',
    'drops': 'DJ Drops',
    'templates': 'Templates'
  }
  return categoryNames[category] || category
}

// Function to filter products by category
function filterProducts(category) {
  const filteredProducts = category === 'all' 
    ? marketplaceProducts 
    : marketplaceProducts.filter(product => product.category === category)
  
  renderProducts(filteredProducts)
}

// Function to handle product purchase
function purchaseProduct(productId) {
  const product = marketplaceProducts.find(p => p.id === productId)
  if (product) {
    openCheckoutModal(product)
  }
}

// Checkout functionality
let selectedProduct = null

function openCheckoutModal(product) {
  selectedProduct = product

  // Update modal content
  document.getElementById('checkoutProductTitle').textContent = product.title
  document.getElementById('checkoutProductPrice').textContent = `KSH ${(product.price * 130).toFixed(0)}` // Convert USD to KSH
  document.getElementById('checkoutProductImage').src = product.image
  document.getElementById('checkoutProductDescription').textContent = product.description

  // Show checkout modal
  const modal = document.getElementById('checkoutModal')
  modal.classList.add('active')
  document.body.style.overflow = 'hidden'
}

function closeCheckoutModal() {
  const modal = document.getElementById('checkoutModal')
  modal.classList.remove('active')
  document.body.style.overflow = ''
  selectedProduct = null
}

function proceedToOrder() {
  const email = document.getElementById('customerEmail').value
  const couponCode = document.getElementById('couponCode').value

  if (!email) {
    alert('Please enter your email address')
    return
  }

  if (!validateEmail(email)) {
    alert('Please enter a valid email address')
    return
  }

  // Process order
  const orderData = {
    product: selectedProduct,
    email: email,
    couponCode: couponCode,
    orderDate: new Date().toISOString(),
    orderId: generateOrderId()
  }

  // Show order confirmation
  showOrderConfirmation(orderData)
}

function validateEmail(email) {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
  return emailRegex.test(email)
}

function generateOrderId() {
  return 'BO' + Date.now().toString().slice(-8)
}

function applyCoupon() {
  const couponCode = document.getElementById('couponCode').value
  const priceElement = document.getElementById('checkoutProductPrice')
  const originalPrice = selectedProduct.price * 130

  // Simple coupon validation
  const validCoupons = {
    'WELCOME10': 0.1,
    'SAVE20': 0.2,
    'NEWUSER': 0.15
  }

  if (validCoupons[couponCode.toUpperCase()]) {
    const discount = validCoupons[couponCode.toUpperCase()]
    const discountedPrice = originalPrice * (1 - discount)
    priceElement.innerHTML = `<span style="text-decoration: line-through; color: var(--text-secondary);">KSH ${originalPrice.toFixed(0)}</span> KSH ${discountedPrice.toFixed(0)}`

    // Show success message
    const couponMessage = document.getElementById('couponMessage')
    couponMessage.textContent = `Coupon applied! ${(discount * 100)}% discount`
    couponMessage.style.color = 'var(--accent-blue)'
    couponMessage.style.display = 'block'
  } else {
    const couponMessage = document.getElementById('couponMessage')
    couponMessage.textContent = 'Invalid coupon code'
    couponMessage.style.color = 'var(--accent-red)'
    couponMessage.style.display = 'block'
  }
}

function showOrderConfirmation(orderData) {
  closeCheckoutModal()

  // Create confirmation modal
  const confirmationHTML = `
    <div class="modal-overlay active" id="confirmationModal">
      <div class="modal-container">
        <div class="modal-header">
          <h2 class="modal-title">Order Confirmed!</h2>
        </div>
        <div class="modal-content">
          <div class="order-confirmation">
            <div class="confirmation-icon">
              <i class="fas fa-check-circle"></i>
            </div>
            <h3>Thank you for your order!</h3>
            <div class="order-details">
              <p><strong>Order ID:</strong> ${orderData.orderId}</p>
              <p><strong>Product:</strong> ${orderData.product.title}</p>
              <p><strong>Email:</strong> ${orderData.email}</p>
              <p><strong>Payment:</strong> Payment After Delivery</p>
            </div>
            <div class="delivery-info">
              <h4>What happens next?</h4>
              <ul>
                <li>You'll receive an email confirmation shortly</li>
                <li>We'll prepare your digital assets</li>
                <li>Download links will be sent to your email</li>
                <li>Payment instructions will be included</li>
              </ul>
            </div>
            <button class="confirmation-btn" onclick="closeConfirmationModal()">
              Continue Shopping
            </button>
          </div>
        </div>
      </div>
    </div>
  `

  document.body.insertAdjacentHTML('beforeend', confirmationHTML)
}

function closeConfirmationModal() {
  const modal = document.getElementById('confirmationModal')
  if (modal) {
    modal.remove()
  }
  document.body.style.overflow = ''
}

// Initialize marketplace
document.addEventListener('DOMContentLoaded', () => {
  renderProducts()
  
  // Category filter functionality
  const categoryBtns = document.querySelectorAll('.category-btn')
  categoryBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      // Remove active class from all buttons
      categoryBtns.forEach(b => b.classList.remove('active'))
      
      // Add active class to clicked button
      btn.classList.add('active')
      
      // Filter products
      const category = btn.getAttribute('data-category')
      filterProducts(category)
    })
  })
  
  // Search functionality
  const searchInput = document.querySelector('.search input')
  if (searchInput) {
    searchInput.addEventListener('input', (e) => {
      const searchTerm = e.target.value.toLowerCase()
      const filteredProducts = marketplaceProducts.filter(product => 
        product.title.toLowerCase().includes(searchTerm) ||
        product.description.toLowerCase().includes(searchTerm) ||
        product.category.toLowerCase().includes(searchTerm)
      )
      renderProducts(filteredProducts)
    })
  }
})
