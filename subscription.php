<?php
// Include session management
require_once 'config/session.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Plans - Bossman Edits</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="subscription.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'components/header.php'; ?>

    <!-- Main Content -->
    <main class="main">
        <!-- Subscription Hero -->
        <section class="subscription-hero">
            <div class="hero-content">
                <div class="hero-badges">
                    <div class="subscription-badge">
                        <i class="fas fa-crown"></i>
                        PREMIUM PLANS
                    </div>
                </div>
                <h1 class="hero-title">Choose Your Plan</h1>
                <p class="hero-subtitle">Unlock unlimited downloads and premium features</p>
                <p class="hero-description">Get access to thousands of DJ tracks, extended versions, acapellas, and instrumentals from top East African artists.</p>
            </div>
        </section>

        <!-- Pricing Plans -->
        <section class="pricing-section">
            <div class="pricing-container">
                <div class="pricing-grid">
                    <!-- Basic Plan -->
                    <div class="pricing-card">
                        <div class="plan-header">
                            <h3 class="plan-name">Basic</h3>
                            <div class="plan-price">
                                <span class="currency">KSH</span>
                                <span class="amount">100</span>
                                <span class="period">/month</span>
                            </div>
                        </div>
                        <div class="plan-features">
                            <div class="feature-item">
                                <i class="fas fa-check"></i>
                                <span>50 Download Credits</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-check"></i>
                                <span>Standard Quality (320kbps)</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-check"></i>
                                <span>Basic Support</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-check"></i>
                                <span>Mobile App Access</span>
                            </div>
                        </div>
                        <button class="plan-btn" onclick="selectPlan('basic', 100, 50)">
                            Choose Basic
                        </button>
                    </div>

                    <!-- Premium Plan -->
                    <div class="pricing-card popular">
                        <div class="popular-badge">Most Popular</div>
                        <div class="plan-header">
                            <h3 class="plan-name">Premium</h3>
                            <div class="plan-price">
                                <span class="currency">KSH</span>
                                <span class="amount">250</span>
                                <span class="period">/month</span>
                            </div>
                        </div>
                        <div class="plan-features">
                            <div class="feature-item">
                                <i class="fas fa-check"></i>
                                <span>150 Download Credits</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-check"></i>
                                <span>High Quality (FLAC)</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-check"></i>
                                <span>Priority Support</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-check"></i>
                                <span>Early Access to New Releases</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-check"></i>
                                <span>AI Playlist Generator</span>
                            </div>
                        </div>
                        <button class="plan-btn" onclick="selectPlan('premium', 250, 150)">
                            Choose Premium
                        </button>
                    </div>

                    <!-- Pro Plan -->
                    <div class="pricing-card">
                        <div class="plan-header">
                            <h3 class="plan-name">Pro</h3>
                            <div class="plan-price">
                                <span class="currency">KSH</span>
                                <span class="amount">500</span>
                                <span class="period">/month</span>
                            </div>
                        </div>
                        <div class="plan-features">
                            <div class="feature-item">
                                <i class="fas fa-check"></i>
                                <span>Unlimited Downloads</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-check"></i>
                                <span>Studio Quality (24-bit)</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-check"></i>
                                <span>24/7 Premium Support</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-check"></i>
                                <span>Exclusive Content</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-check"></i>
                                <span>Commercial License</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-check"></i>
                                <span>Marketplace Discounts</span>
                            </div>
                        </div>
                        <button class="plan-btn" onclick="selectPlan('pro', 500, 'unlimited')">
                            Choose Pro
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Checkout Modal -->
    <div class="modal-overlay" id="checkoutModal">
        <div class="modal-container checkout-modal">
            <div class="modal-header">
                <h2 class="modal-title">Complete Your Subscription</h2>
                <button class="modal-close" id="closeCheckoutModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-content">
                <div class="checkout-content">
                    <div class="plan-summary">
                        <h3 id="selectedPlanName">Premium Plan</h3>
                        <div class="plan-details">
                            <div class="detail-row">
                                <span>Monthly Price:</span>
                                <span id="planPrice">KSH 250</span>
                            </div>
                            <div class="detail-row">
                                <span>Download Credits:</span>
                                <span id="planCredits">150 credits</span>
                            </div>
                        </div>
                    </div>

                    <div class="payment-section">
                        <h3>Payment Method</h3>
                        <div class="payment-method">
                            <div class="mpesa-option selected">
                                <div class="payment-icon">
                                    <i class="fas fa-mobile-alt"></i>
                                </div>
                                <div class="payment-info">
                                    <h4>M-Pesa</h4>
                                    <p>Pay with your mobile money</p>
                                </div>
                                <div class="payment-check">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                        </div>

                        <div class="phone-input">
                            <label for="phoneNumber">M-Pesa Phone Number</label>
                            <input type="tel" id="phoneNumber" placeholder="254712345678" required>
                        </div>
                    </div>

                    <div class="coupon-section">
                        <h3>Coupon Code</h3>
                        <div class="coupon-input-group">
                            <input type="text" id="subscriptionCoupon" placeholder="Enter coupon code" maxlength="20">
                            <button type="button" class="apply-coupon-btn" onclick="applySubscriptionCoupon()">Apply</button>
                        </div>
                        <div id="subscriptionCouponMessage" class="coupon-message"></div>
                        <div class="available-coupons">
                            <p class="coupon-hint">Try: WELCOME10, STUDENT20, NEWDJ15</p>
                        </div>
                    </div>

                    <div class="checkout-actions">
                        <button class="checkout-btn" onclick="processPayment()">
                            <i class="fas fa-lock"></i>
                            Subscribe Now
                        </button>
                        <p class="checkout-note">You will receive an M-Pesa prompt on your phone</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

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

    <script src="subscription.js"></script>
</body>
</html>
