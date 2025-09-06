// Authentication functionality
let currentForm = 'login';

// Form switching
function showLogin() {
  document.getElementById('loginCard').classList.remove('hidden');
  document.getElementById('registerCard').classList.add('hidden');
  currentForm = 'login';
  clearForms();
}

function showRegister() {
  document.getElementById('loginCard').classList.add('hidden');
  document.getElementById('registerCard').classList.remove('hidden');
  currentForm = 'register';
  clearForms();
}

// Password visibility toggle
function togglePassword(inputId) {
  const input = document.getElementById(inputId);
  const toggle = input.parentElement.querySelector('.password-toggle i');
  
  if (input.type === 'password') {
    input.type = 'text';
    toggle.classList.remove('fa-eye');
    toggle.classList.add('fa-eye-slash');
  } else {
    input.type = 'password';
    toggle.classList.remove('fa-eye-slash');
    toggle.classList.add('fa-eye');
  }
}

// Form validation
function validateEmail(email) {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return emailRegex.test(email);
}

function validatePassword(password) {
  // At least 6 characters - Updated validation
  console.log('Password validation called with:', password, 'Length:', password.length);
  const isValid = password.length >= 6;
  console.log('Password is valid:', isValid);
  return isValid;
}

function validateUsername(username) {
  // 3-20 characters, alphanumeric and underscores only
  const usernameRegex = /^[a-zA-Z0-9_]{3,20}$/;
  return usernameRegex.test(username);
}

function validateDJName(djName) {
  // 2-50 characters, letters, numbers, spaces, and common DJ prefixes
  const djNameRegex = /^[a-zA-Z0-9\s\-_]{2,50}$/;
  return djNameRegex.test(djName.trim());
}

// Show validation message
function showValidationMessage(inputId, message, type = 'error') {
  const formGroup = document.getElementById(inputId).parentElement;
  
  // Remove existing messages
  const existingMessage = formGroup.querySelector('.error-message, .success-message');
  if (existingMessage) {
    existingMessage.remove();
  }
  
  // Remove existing classes
  formGroup.classList.remove('error', 'success');
  
  if (message) {
    // Add new message
    const messageDiv = document.createElement('div');
    messageDiv.className = `${type}-message`;
    messageDiv.innerHTML = `<i class="fas fa-${type === 'error' ? 'exclamation-circle' : 'check-circle'}"></i> ${message}`;
    formGroup.appendChild(messageDiv);
    
    // Add class to form group
    formGroup.classList.add(type);
  }
}

// Clear all forms
function clearForms() {
  document.querySelectorAll('.auth-form').forEach(form => {
    form.reset();
    form.querySelectorAll('.form-group').forEach(group => {
      group.classList.remove('error', 'success');
      const message = group.querySelector('.error-message, .success-message');
      if (message) message.remove();
    });
  });
}

// Login form submission
function handleLogin(event) {
  event.preventDefault();

  const email = document.getElementById('loginEmail').value.trim();
  const password = document.getElementById('loginPassword').value;
  const rememberMe = document.getElementById('rememberMe').checked;

  let isValid = true;

  // Validate email
  if (!email) {
    showValidationMessage('loginEmail', 'Email is required');
    isValid = false;
  } else if (!validateEmail(email)) {
    showValidationMessage('loginEmail', 'Please enter a valid email address');
    isValid = false;
  } else {
    showValidationMessage('loginEmail', '', 'success');
  }

  // Validate password
  if (!password) {
    showValidationMessage('loginPassword', 'Password is required');
    isValid = false;
  } else {
    showValidationMessage('loginPassword', '', 'success');
  }

  if (isValid) {
    // Show loading state
    const submitBtn = event.target.querySelector('.auth-btn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing In...';
    submitBtn.classList.add('loading');
    submitBtn.disabled = true;

    // Make API call to login endpoint
    fetch('api/login.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        email: email,
        password: password,
        rememberMe: rememberMe
      })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Success - redirect to index page
        window.location.href = data.redirect || 'index.php';
      } else {
        // Show error message
        showValidationMessage('loginPassword', data.message);

        // Reset button
        submitBtn.innerHTML = originalText;
        submitBtn.classList.remove('loading');
        submitBtn.disabled = false;
      }
    })
    .catch(error => {
      console.error('Login error:', error);
      showValidationMessage('loginPassword', 'An error occurred. Please try again.');

      // Reset button
      submitBtn.innerHTML = originalText;
      submitBtn.classList.remove('loading');
      submitBtn.disabled = false;
    });
  }
}

// Register form submission
function handleRegister(event) {
  event.preventDefault();

  const djName = document.getElementById('djName').value.trim();
  const email = document.getElementById('registerEmail').value.trim();
  const username = document.getElementById('username').value.trim();
  const password = document.getElementById('registerPassword').value;
  const confirmPassword = document.getElementById('confirmPassword').value;
  const agreeTerms = document.getElementById('agreeTerms').checked;

  let isValid = true;

  // Validate DJ name
  if (!djName) {
    showValidationMessage('djName', 'DJ name is required');
    isValid = false;
  } else if (!validateDJName(djName)) {
    showValidationMessage('djName', 'DJ name must be 2-50 characters');
    isValid = false;
  } else {
    showValidationMessage('djName', '', 'success');
  }

  // Validate email
  if (!email) {
    showValidationMessage('registerEmail', 'Email is required');
    isValid = false;
  } else if (!validateEmail(email)) {
    showValidationMessage('registerEmail', 'Please enter a valid email address');
    isValid = false;
  } else {
    showValidationMessage('registerEmail', '', 'success');
  }

  // Validate username
  if (!username) {
    showValidationMessage('username', 'Username is required');
    isValid = false;
  } else if (!validateUsername(username)) {
    showValidationMessage('username', 'Username must be 3-20 characters, letters, numbers, and underscores only');
    isValid = false;
  } else {
    showValidationMessage('username', '', 'success');
  }

  // Validate password
  if (!password) {
    showValidationMessage('registerPassword', 'Password is required');
    isValid = false;
  } else if (!validatePassword(password)) {
    showValidationMessage('registerPassword', 'Password must be at least 6 characters long');
    isValid = false;
  } else {
    showValidationMessage('registerPassword', '', 'success');
  }

  // Validate confirm password
  if (!confirmPassword) {
    showValidationMessage('confirmPassword', 'Please confirm your password');
    isValid = false;
  } else if (password !== confirmPassword) {
    showValidationMessage('confirmPassword', 'Passwords do not match');
    isValid = false;
  } else {
    showValidationMessage('confirmPassword', '', 'success');
  }

  // Validate terms agreement
  if (!agreeTerms) {
    alert('Please agree to the Terms of Service');
    isValid = false;
  }

  if (isValid) {
    // Show loading state
    const submitBtn = event.target.querySelector('.auth-btn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Account...';
    submitBtn.classList.add('loading');
    submitBtn.disabled = true;

    // Make API call to register endpoint
    fetch('api/register.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        djName: djName,
        email: email,
        username: username,
        password: password,
        confirmPassword: confirmPassword
      })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Success - redirect to index page
        window.location.href = data.redirect || 'index.php';
      } else {
        // Show error message on the most relevant field
        if (data.message.toLowerCase().includes('email')) {
          showValidationMessage('registerEmail', data.message);
        } else if (data.message.toLowerCase().includes('username')) {
          showValidationMessage('username', data.message);
        } else if (data.message.toLowerCase().includes('password')) {
          showValidationMessage('registerPassword', data.message);
        } else {
          showValidationMessage('djName', data.message);
        }

        // Reset button
        submitBtn.innerHTML = originalText;
        submitBtn.classList.remove('loading');
        submitBtn.disabled = false;
      }
    })
    .catch(error => {
      console.error('Registration error:', error);
      showValidationMessage('djName', 'An error occurred. Please try again.');

      // Reset button
      submitBtn.innerHTML = originalText;
      submitBtn.classList.remove('loading');
      submitBtn.disabled = false;
    });
  }
}

// Initialize page
document.addEventListener('DOMContentLoaded', () => {
  // Add form event listeners
  document.getElementById('loginForm').addEventListener('submit', handleLogin);
  document.getElementById('registerForm').addEventListener('submit', handleRegister);
  
  // Real-time validation
  document.getElementById('registerEmail').addEventListener('blur', (e) => {
    const email = e.target.value.trim();
    if (email && !validateEmail(email)) {
      showValidationMessage('registerEmail', 'Please enter a valid email address');
    }
  });
  
  document.getElementById('username').addEventListener('blur', (e) => {
    const username = e.target.value.trim();
    if (username && !validateUsername(username)) {
      showValidationMessage('username', 'Username must be 3-20 characters, letters, numbers, and underscores only');
    }
  });
  
  document.getElementById('registerPassword').addEventListener('blur', (e) => {
    const password = e.target.value;
    if (password && !validatePassword(password)) {
      showValidationMessage('registerPassword', 'Password must be at least 6 characters long');
    }
  });
  
  document.getElementById('confirmPassword').addEventListener('blur', (e) => {
    const password = document.getElementById('registerPassword').value;
    const confirmPassword = e.target.value;
    if (confirmPassword && password !== confirmPassword) {
      showValidationMessage('confirmPassword', 'Passwords do not match');
    }
  });
});
