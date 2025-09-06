<?php
// Include session management to check if user is already logged in
require_once 'config/session.php';

// Redirect if already logged in
requireLogout('index.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bossman Edits</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="auth.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'components/header.php'; ?>

    <!-- Main Content -->
    <main class="main">
        <div class="auth-container">
            <!-- Login Form -->
            <div class="auth-card" id="loginCard">
                <div class="auth-header">
                    <h1 class="auth-title">Welcome Back</h1>
                    <p class="auth-subtitle">Sign in to your DJ account</p>
                </div>
                
                <form class="auth-form" id="loginForm">
                    <div class="form-group">
                        <label for="loginEmail">Email Address</label>
                        <input type="email" id="loginEmail" required>
                        <i class="fas fa-envelope form-icon"></i>
                    </div>
                    
                    <div class="form-group">
                        <label for="loginPassword">Password</label>
                        <input type="password" id="loginPassword" required>
                        <i class="fas fa-lock form-icon"></i>
                        <button type="button" class="password-toggle" onclick="togglePassword('loginPassword')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    
                    <div class="form-options">
                        <label class="checkbox-label">
                            <input type="checkbox" id="rememberMe">
                            <span class="checkmark"></span>
                            Remember me
                        </label>
                        <a href="#" class="forgot-link">Forgot password?</a>
                    </div>
                    
                    <button type="submit" class="auth-btn">
                        <i class="fas fa-sign-in-alt"></i>
                        Sign In
                    </button>
                </form>
                
                <div class="auth-footer">
                    <p>Don't have an account? <a href="#" onclick="showRegister()" class="switch-link">Sign up</a></p>
                </div>
            </div>

            <!-- Register Form -->
            <div class="auth-card hidden" id="registerCard">
                <div class="auth-header">
                    <h1 class="auth-title">Join Bossman Edits</h1>
                    <p class="auth-subtitle">Create your DJ account</p>
                </div>
                
                <form class="auth-form" id="registerForm">
                    <div class="form-group">
                        <label for="djName">DJ Name</label>
                        <input type="text" id="djName" placeholder="DJ Maestro" required>
                        <i class="fas fa-user form-icon"></i>
                    </div>
                    
                    <div class="form-group">
                        <label for="registerEmail">Email Address</label>
                        <input type="email" id="registerEmail" required>
                        <i class="fas fa-envelope form-icon"></i>
                    </div>
                    
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" placeholder="djmaestro" required>
                        <i class="fas fa-at form-icon"></i>
                    </div>
                    
                    <div class="form-group">
                        <label for="registerPassword">Password</label>
                        <input type="password" id="registerPassword" required>
                        <i class="fas fa-lock form-icon"></i>
                        <button type="button" class="password-toggle" onclick="togglePassword('registerPassword')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password</label>
                        <input type="password" id="confirmPassword" required>
                        <i class="fas fa-lock form-icon"></i>
                        <button type="button" class="password-toggle" onclick="togglePassword('confirmPassword')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    
                    <div class="form-options">
                        <label class="checkbox-label">
                            <input type="checkbox" id="agreeTerms" required>
                            <span class="checkmark"></span>
                            I agree to the <a href="#" class="terms-link">Terms of Service</a>
                        </label>
                    </div>
                    
                    <button type="submit" class="auth-btn">
                        <i class="fas fa-user-plus"></i>
                        Create Account
                    </button>
                </form>
                
                <div class="auth-footer">
                    <p>Already have an account? <a href="#" onclick="showLogin()" class="switch-link">Sign in</a></p>
                </div>
            </div>
        </div>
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

    <script src="auth.js?v=<?php echo time(); ?>"></script>
</body>
</html>
