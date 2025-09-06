<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Validation Test - Bossman Edits</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .test-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background-color: var(--bg-secondary);
            border-radius: 12px;
            box-shadow: var(--card-shadow);
        }
        .test-form {
            background-color: var(--bg-accent);
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-primary);
            font-weight: 500;
        }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--bg-accent);
            border-radius: 6px;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            font-size: 16px;
        }
        .test-result {
            padding: 12px;
            margin: 10px 0;
            border-radius: 6px;
            font-weight: 500;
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
            margin: 10px 5px;
        }
        .test-button:hover {
            background-color: var(--accent-green);
        }
        .examples {
            background-color: var(--bg-primary);
            padding: 15px;
            border-radius: 6px;
            margin: 15px 0;
        }
        .examples h4 {
            color: var(--text-primary);
            margin-bottom: 10px;
        }
        .examples ul {
            color: var(--text-secondary);
            margin-left: 20px;
        }
        .examples li {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="test-container">
        <h1 style="color: var(--accent-blue); text-align: center; margin-bottom: 30px;">
            Password Validation Test
        </h1>
        
        <div class="test-result info">
            <strong>Current Password Requirements:</strong> Minimum 6 characters (any characters allowed)
        </div>
        
        <div class="test-form">
            <h3 style="color: var(--text-primary); margin-bottom: 20px;">Test Password Validation</h3>
            
            <div class="form-group">
                <label for="testPassword">Enter a password to test:</label>
                <input type="password" id="testPassword" placeholder="Enter password here">
            </div>
            
            <div class="form-group">
                <label for="showPassword">
                    <input type="checkbox" id="showPassword" onchange="togglePasswordVisibility()"> 
                    Show password
                </label>
            </div>
            
            <div id="validationResult"></div>
            
            <button class="test-button" onclick="testPasswordValidation()">Test Password</button>
            <button class="test-button" onclick="clearTest()">Clear</button>
        </div>
        
        <div class="examples">
            <h4>Valid Password Examples (6+ characters):</h4>
            <ul>
                <li><strong>test123</strong> - 7 characters ✓</li>
                <li><strong>mypass</strong> - 6 characters ✓</li>
                <li><strong>123456</strong> - 6 characters ✓</li>
                <li><strong>simple</strong> - 6 characters ✓</li>
                <li><strong>password</strong> - 8 characters ✓</li>
                <li><strong>abc123</strong> - 6 characters ✓</li>
            </ul>
        </div>
        
        <div class="examples">
            <h4>Invalid Password Examples (less than 6 characters):</h4>
            <ul>
                <li><strong>test</strong> - 4 characters ✗</li>
                <li><strong>12345</strong> - 5 characters ✗</li>
                <li><strong>abc</strong> - 3 characters ✗</li>
                <li><strong>hi</strong> - 2 characters ✗</li>
            </ul>
        </div>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="auth.php" class="test-button">Go to Registration Page</a>
            <a href="verify_setup.php" class="test-button">Back to Setup Verification</a>
        </div>
        
        <!-- Backend Validation Test -->
        <div class="test-form">
            <h3 style="color: var(--text-primary); margin-bottom: 20px;">Test Backend Registration</h3>
            <p style="color: var(--text-secondary); margin-bottom: 15px;">
                This will test the actual registration API with a simple password:
            </p>
            
            <div class="form-group">
                <label for="testEmail">Email:</label>
                <input type="email" id="testEmail" value="testuser@example.com">
            </div>
            
            <div class="form-group">
                <label for="testUsername">Username:</label>
                <input type="text" id="testUsername" value="testuser123">
            </div>
            
            <div class="form-group">
                <label for="testDjName">DJ Name:</label>
                <input type="text" id="testDjName" value="DJ Test">
            </div>
            
            <div class="form-group">
                <label for="testRegPassword">Password (6 characters):</label>
                <input type="password" id="testRegPassword" value="test123">
            </div>
            
            <div class="form-group">
                <label for="testConfirmPassword">Confirm Password:</label>
                <input type="password" id="testConfirmPassword" value="test123">
            </div>
            
            <button class="test-button" onclick="testBackendRegistration()">Test Backend Registration</button>
            
            <div id="backendResult"></div>
        </div>
    </div>
    
    <script>
        // Include the same validation function from auth.js
        function validatePassword(password) {
            // At least 6 characters - Updated validation
            console.log('Password validation called with:', password, 'Length:', password.length);
            const isValid = password.length >= 6;
            console.log('Password is valid:', isValid);
            return isValid;
        }
        
        function testPasswordValidation() {
            const password = document.getElementById('testPassword').value;
            const result = document.getElementById('validationResult');
            
            if (!password) {
                result.innerHTML = '<div class="test-result info">Please enter a password to test</div>';
                return;
            }
            
            const isValid = validatePassword(password);
            const length = password.length;
            
            if (isValid) {
                result.innerHTML = `<div class="test-result success">✓ Password is VALID<br>Length: ${length} characters (minimum 6 required)</div>`;
            } else {
                result.innerHTML = `<div class="test-result error">✗ Password is INVALID<br>Length: ${length} characters (minimum 6 required)</div>`;
            }
        }
        
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('testPassword');
            const showPassword = document.getElementById('showPassword');
            
            if (showPassword.checked) {
                passwordInput.type = 'text';
            } else {
                passwordInput.type = 'password';
            }
        }
        
        function clearTest() {
            document.getElementById('testPassword').value = '';
            document.getElementById('validationResult').innerHTML = '';
        }
        
        // Test password validation on input
        document.getElementById('testPassword').addEventListener('input', testPasswordValidation);
        
        // Test backend registration
        function testBackendRegistration() {
            const email = document.getElementById('testEmail').value;
            const username = document.getElementById('testUsername').value;
            const djName = document.getElementById('testDjName').value;
            const password = document.getElementById('testRegPassword').value;
            const confirmPassword = document.getElementById('testConfirmPassword').value;
            const result = document.getElementById('backendResult');
            
            result.innerHTML = '<div class="test-result info">Testing backend registration...</div>';
            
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
                    result.innerHTML = '<div class="test-result success">✓ Backend registration successful! Password validation is working correctly.</div>';
                } else {
                    result.innerHTML = `<div class="test-result error">✗ Backend registration failed: ${data.message}</div>`;
                }
            })
            .catch(error => {
                result.innerHTML = `<div class="test-result error">✗ Network error: ${error.message}</div>`;
            });
        }
    </script>
</body>
</html>
