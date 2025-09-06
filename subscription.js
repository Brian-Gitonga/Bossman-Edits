// Subscription page functionality
let selectedPlan = null;

// Plan selection function
function selectPlan(planType, price, credits) {
  selectedPlan = {
    type: planType,
    price: price,
    credits: credits,
    originalPrice: price,
    discountApplied: false,
    discountAmount: 0
  };

  // Update modal content
  document.getElementById('selectedPlanName').textContent = `${planType.charAt(0).toUpperCase() + planType.slice(1)} Plan`;
  document.getElementById('planPrice').textContent = `KSH ${price}`;
  document.getElementById('planCredits').textContent = credits === 'unlimited' ? 'Unlimited downloads' : `${credits} credits`;

  // Reset coupon state
  document.getElementById('subscriptionCoupon').value = '';
  document.getElementById('subscriptionCouponMessage').style.display = 'none';

  // Show checkout modal
  openCheckoutModal();
}

// Modal functions
function openCheckoutModal() {
  const modal = document.getElementById('checkoutModal');
  modal.classList.add('active');
  document.body.style.overflow = 'hidden';
}

function closeCheckoutModal() {
  const modal = document.getElementById('checkoutModal');
  modal.classList.remove('active');
  document.body.style.overflow = '';
}

// Payment processing
function processPayment() {
  const phoneNumber = document.getElementById('phoneNumber').value;
  
  if (!phoneNumber) {
    alert('Please enter your M-Pesa phone number');
    return;
  }
  
  if (!validatePhoneNumber(phoneNumber)) {
    alert('Please enter a valid Kenyan phone number (e.g., 254712345678)');
    return;
  }
  
  if (!selectedPlan) {
    alert('Please select a plan first');
    return;
  }
  
  // Simulate M-Pesa payment process
  const checkoutBtn = document.querySelector('.checkout-btn');
  const originalText = checkoutBtn.innerHTML;
  
  checkoutBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
  checkoutBtn.disabled = true;
  
  setTimeout(() => {
    // Simulate successful payment
    let paymentMessage = `M-Pesa payment request sent to ${phoneNumber}\n\nPlan: ${selectedPlan.type.charAt(0).toUpperCase() + selectedPlan.type.slice(1)}\nAmount: KSH ${selectedPlan.price}`;

    if (selectedPlan.discountApplied) {
      paymentMessage += `\nOriginal Price: KSH ${selectedPlan.originalPrice}\nDiscount: KSH ${selectedPlan.discountAmount} (${selectedPlan.couponCode})`;
    }

    paymentMessage += '\n\nPlease check your phone and enter your M-Pesa PIN to complete the payment.';

    alert(paymentMessage);

    // Reset button
    checkoutBtn.innerHTML = originalText;
    checkoutBtn.disabled = false;

    // Close modal
    closeCheckoutModal();

    // Redirect to success page or profile
    setTimeout(() => {
      window.location.href = 'profile.html';
    }, 2000);

  }, 3000);
}

// Phone number validation
function validatePhoneNumber(phone) {
  // Kenyan phone number format: 254XXXXXXXXX
  const phoneRegex = /^254[17]\d{8}$/;
  return phoneRegex.test(phone);
}

// Format phone number as user types
function formatPhoneNumber(input) {
  let value = input.value.replace(/\D/g, ''); // Remove non-digits
  
  // Ensure it starts with 254
  if (value.length > 0 && !value.startsWith('254')) {
    if (value.startsWith('0')) {
      value = '254' + value.substring(1);
    } else if (value.startsWith('7') || value.startsWith('1')) {
      value = '254' + value;
    }
  }
  
  // Limit to 12 digits (254XXXXXXXXX)
  if (value.length > 12) {
    value = value.substring(0, 12);
  }
  
  input.value = value;
}

// Initialize page
document.addEventListener('DOMContentLoaded', () => {
  // Modal close functionality
  const closeBtn = document.getElementById('closeCheckoutModal');
  const modal = document.getElementById('checkoutModal');
  
  closeBtn.addEventListener('click', closeCheckoutModal);
  
  // Close modal when clicking backdrop
  modal.addEventListener('click', (e) => {
    if (e.target === modal) {
      closeCheckoutModal();
    }
  });
  
  // Close modal with Escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal.classList.contains('active')) {
      closeCheckoutModal();
    }
  });
  
  // Phone number formatting
  const phoneInput = document.getElementById('phoneNumber');
  phoneInput.addEventListener('input', (e) => {
    formatPhoneNumber(e.target);
  });
  
  // Add placeholder formatting
  phoneInput.addEventListener('focus', (e) => {
    if (!e.target.value) {
      e.target.value = '254';
    }
  });
  
  // Animate pricing cards on scroll
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };
  
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
      }
    });
  }, observerOptions);
  
  // Observe pricing cards
  document.querySelectorAll('.pricing-card').forEach((card, index) => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(30px)';
    card.style.transition = `all 0.6s ease ${index * 0.1}s`;
    observer.observe(card);
  });
  
  // Add hover effects to plan buttons
  document.querySelectorAll('.plan-btn').forEach(btn => {
    btn.addEventListener('mouseenter', (e) => {
      e.target.style.transform = 'translateY(-2px) scale(1.02)';
    });
    
    btn.addEventListener('mouseleave', (e) => {
      e.target.style.transform = 'translateY(0) scale(1)';
    });
  });
  
  // Add click animation to pricing cards
  document.querySelectorAll('.pricing-card').forEach(card => {
    card.addEventListener('click', (e) => {
      if (!e.target.classList.contains('plan-btn')) {
        const btn = card.querySelector('.plan-btn');
        btn.click();
      }
    });
  });
});

// Add some utility functions for enhanced UX
function showLoadingState(element, loadingText) {
  const originalText = element.innerHTML;
  element.innerHTML = `<i class="fas fa-spinner fa-spin"></i> ${loadingText}`;
  element.disabled = true;
  return originalText;
}

function hideLoadingState(element, originalText) {
  element.innerHTML = originalText;
  element.disabled = false;
}

// Subscription Coupon System
const subscriptionCoupons = {
  'WELCOME10': { discount: 0.10, description: '10% off first month' },
  'STUDENT20': { discount: 0.20, description: '20% student discount' },
  'NEWDJ15': { discount: 0.15, description: '15% new DJ discount' },
  'SAVE25': { discount: 0.25, description: '25% limited time offer' },
  'FIRST30': { discount: 0.30, description: '30% first month special' }
};

function applySubscriptionCoupon() {
  const couponInput = document.getElementById('subscriptionCoupon');
  const couponMessage = document.getElementById('subscriptionCouponMessage');
  const planPriceElement = document.getElementById('planPrice');

  const couponCode = couponInput.value.trim().toUpperCase();

  if (!couponCode) {
    showCouponMessage('Please enter a coupon code', 'error');
    return;
  }

  if (!selectedPlan) {
    showCouponMessage('Please select a plan first', 'error');
    return;
  }

  if (subscriptionCoupons[couponCode]) {
    const coupon = subscriptionCoupons[couponCode];
    const discountAmount = selectedPlan.originalPrice * coupon.discount;
    const discountedPrice = selectedPlan.originalPrice - discountAmount;

    // Update selected plan
    selectedPlan.price = Math.round(discountedPrice);
    selectedPlan.discountApplied = true;
    selectedPlan.discountAmount = Math.round(discountAmount);
    selectedPlan.couponCode = couponCode;

    // Update UI
    planPriceElement.innerHTML = `
      <span class="original-price">KSH ${selectedPlan.originalPrice}</span>
      <span class="discounted-price">KSH ${selectedPlan.price}</span>
    `;
    planPriceElement.classList.add('price-update');

    setTimeout(() => {
      planPriceElement.classList.remove('price-update');
    }, 500);

    showCouponMessage(`${coupon.description} applied! You save KSH ${selectedPlan.discountAmount}`, 'success');

    // Disable input and button
    couponInput.disabled = true;
    document.querySelector('.apply-coupon-btn').disabled = true;
    document.querySelector('.apply-coupon-btn').textContent = 'Applied';

  } else {
    showCouponMessage('Invalid coupon code. Please try again.', 'error');
  }
}

function showCouponMessage(message, type) {
  const messageElement = document.getElementById('subscriptionCouponMessage');
  messageElement.textContent = message;
  messageElement.className = `coupon-message ${type}`;
  messageElement.style.display = 'block';

  if (type === 'error') {
    setTimeout(() => {
      messageElement.style.display = 'none';
    }, 3000);
  }
}

// Add success animation
function showSuccessMessage(message) {
  const successDiv = document.createElement('div');
  successDiv.className = 'success-message';
  successDiv.innerHTML = `
    <div class="success-content">
      <i class="fas fa-check-circle"></i>
      <p>${message}</p>
    </div>
  `;

  document.body.appendChild(successDiv);

  setTimeout(() => {
    successDiv.remove();
  }, 3000);
}
