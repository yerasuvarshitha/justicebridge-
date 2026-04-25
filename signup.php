<?php
require_once 'db.php';
require_once 'auth.php';

$error = '';
$success = '';

// Redirect if already logged in
if (isLoggedIn()) {
    switch($_SESSION['user_role']) {
        case 'admin':
            header('Location: admin/admin-dashboard.php');
            break;
        case 'police':
            header('Location: police/police-dashboard.php');
            break;
        default:
            header('Location: user/user-dashboard.php');
    }
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $role = trim($_POST['role'] ?? 'user'); // Get role from form
    $agree_terms = isset($_POST['agree_terms']) ? true : false;
    
    // Validation
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (!$agree_terms) {
        $error = 'You must agree to the Terms of Service and Privacy Policy.';
    } else {
        // Validate role (only allow 'user' or 'police' from signup, admin must be created by admin)
        $allowedRoles = ['user', 'police', 'admin'];
        if (!in_array($role, $allowedRoles)) {
            $role = 'user';
        }
        
        // Register user with selected role
        $result = registerUserWithRole($conn, $name, $email, $password, $phone, $role);
        
        if ($result['success']) {
            $success = 'Account created successfully! Please login to continue.';
            $_POST = array();
        } else {
            $error = $result['message'];
        }
    }
}

// Custom function to register with role
function registerUserWithRole($conn, $name, $email, $password, $phone, $role) {
    if (empty($name) || empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'Name, email, and password are required.'];
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'Invalid email format.'];
    }
    
    if (strlen($password) < 6) {
        return ['success' => false, 'message' => 'Password must be at least 6 characters.'];
    }
    
    // Check if email already exists
    $checkSql = "SELECT id FROM users WHERE email = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    
    if ($checkResult->num_rows > 0) {
        $checkStmt->close();
        return ['success' => false, 'message' => 'Email already registered.'];
    }
    $checkStmt->close();
    
    // Hash password and insert user
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (name, email, password, phone, role, is_verified) VALUES (?, ?, ?, ?, ?, TRUE)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $name, $email, $hashedPassword, $phone, $role);
    
    if ($stmt->execute()) {
        $userId = $stmt->insert_id;
        $stmt->close();
        return ['success' => true, 'message' => 'Registration successful!', 'user_id' => $userId];
    } else {
        $error = $stmt->error;
        $stmt->close();
        return ['success' => false, 'message' => 'Registration failed: ' . $error];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | JusticeBridge</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            position: relative;
        }
        
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" opacity="0.05"><path fill="white" d="M20,20 L80,20 L80,80 L20,80 Z"/><circle cx="50" cy="50" r="10"/></svg>') repeat;
            pointer-events: none;
        }
        
        .signup-container {
            background: white;
            border-radius: 1.5rem;
            overflow: hidden;
            max-width: 550px;
            width: 100%;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            position: relative;
            z-index: 1;
            animation: fadeInUp 0.5s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .signup-header {
            background: linear-gradient(135deg, #2c7a4d 0%, #1e6f9f 100%);
            color: white;
            padding: 1.8rem;
            text-align: center;
        }
        
        .signup-header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 0.3rem;
        }
        
        .signup-header p {
            font-size: 0.85rem;
            opacity: 0.9;
        }
        
        .signup-header .justice-icon {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        
        .signup-body {
            padding: 2rem;
        }
        
        .form-group {
            margin-bottom: 1.2rem;
        }
        
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #333;
            font-size: 0.85rem;
        }
        
        .label-required {
            color: #dc2626;
            margin-left: 0.2rem;
        }
        
        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .input-group i {
            position: absolute;
            left: 1rem;
            color: #999;
            font-size: 1rem;
            z-index: 1;
        }
        
        input, select {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 2.5rem;
            border: 1.5px solid #e5e7eb;
            border-radius: 0.75rem;
            font-family: inherit;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        input:focus, select:focus {
            outline: none;
            border-color: #2c7a4d;
            box-shadow: 0 0 0 3px rgba(44, 122, 77, 0.1);
        }
        
        .row-2col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 1rem 0;
        }
        
        .checkbox-group input {
            width: auto;
            padding: 0;
            margin: 0;
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        
        .checkbox-group label {
            margin: 0;
            font-weight: normal;
            font-size: 0.85rem;
            color: #555;
            cursor: pointer;
        }
        
        .checkbox-group a {
            color: #2c7a4d;
            text-decoration: none;
            font-weight: 500;
        }
        
        .checkbox-group a:hover {
            text-decoration: underline;
        }
        
        .btn-signup {
            width: 100%;
            padding: 0.85rem;
            background: linear-gradient(135deg, #2c7a4d 0%, #1e6f9f 100%);
            color: white;
            border: none;
            border-radius: 0.75rem;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-top: 0.5rem;
        }
        
        .btn-signup:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(44, 122, 77, 0.4);
        }
        
        .btn-signup:active {
            transform: translateY(0);
        }
        
        .alert {
            padding: 0.85rem 1rem;
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .alert-error {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        
        .alert-success {
            background: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }
        
        .alert i {
            font-size: 1rem;
        }
        
        .alert a {
            color: #dc2626;
            text-decoration: underline;
        }
        
        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 0.9rem;
        }
        
        .login-link a {
            color: #2c7a4d;
            text-decoration: none;
            font-weight: 600;
        }
        
        .login-link a:hover {
            color: #1e6f9f;
            text-decoration: underline;
        }
        
        .password-strength {
            margin-top: 0.5rem;
            font-size: 0.7rem;
        }
        
        .strength-bar {
            height: 4px;
            background: #e5e7eb;
            border-radius: 2px;
            margin-top: 0.3rem;
            overflow: hidden;
        }
        
        .strength-bar-fill {
            height: 100%;
            width: 0%;
            transition: width 0.3s ease;
        }
        
        .strength-text {
            color: #6b7280;
        }
        
        .role-select {
            cursor: pointer;
        }
        
        .role-select option {
            padding: 0.5rem;
        }
        
        @media (max-width: 480px) {
            .signup-header { padding: 1.5rem; }
            .signup-body { padding: 1.5rem; }
            .row-2col { grid-template-columns: 1fr; gap: 1rem; }
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <div class="signup-header">
            <div class="justice-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <h1>Create Account</h1>
            <p>Join JusticeBridge and empower your voice</p>
        </div>
        <div class="signup-body">
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="signupForm">
                <div class="form-group">
                    <label>Full Name <span class="label-required">*</span></label>
                    <div class="input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" name="name" required placeholder="Enter your full name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Email Address <span class="label-required">*</span></label>
                    <div class="input-group">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" required placeholder="Enter your email address" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="row-2col">
                    <div class="form-group">
                        <label>Password <span class="label-required">*</span></label>
                        <div class="input-group">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" id="password" required placeholder="Create a password" onkeyup="checkPasswordStrength()">
                        </div>
                        <div class="password-strength" id="passwordStrength">
                            <div class="strength-bar">
                                <div class="strength-bar-fill" id="strengthBarFill"></div>
                            </div>
                            <span class="strength-text" id="strengthText"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Confirm Password <span class="label-required">*</span></label>
                        <div class="input-group">
                            <i class="fas fa-check-circle"></i>
                            <input type="password" name="confirm_password" id="confirm_password" required placeholder="Confirm your password">
                        </div>
                    </div>
                </div>
                
                <div class="row-2col">
                    <div class="form-group">
                        <label>Phone Number</label>
                        <div class="input-group">
                            <i class="fas fa-phone"></i>
                            <input type="tel" name="phone" placeholder="Enter your phone number (optional)" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Register As <span class="label-required">*</span></label>
                        <div class="input-group">
                            <i class="fas fa-user-tag"></i>
                            <select name="role" class="role-select" required>
    <option value="user" <?php echo (isset($_POST['role']) && $_POST['role'] == 'user') ? 'selected' : ''; ?>>Citizen</option>
    
    <option value="admin" <?php echo (isset($_POST['role']) && $_POST['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
    
    <option value="police" <?php echo (isset($_POST['role']) && $_POST['role'] == 'police') ? 'selected' : ''; ?>>Police Officer</option>
</select>
                        </div>
                    </div>
                </div>
                
                <div class="checkbox-group">
                    <input type="checkbox" name="agree_terms" id="agree_terms" required>
                    <label for="agree_terms">
                        I agree to the <a href="#" target="_blank">Terms of Service</a> and 
                        <a href="#" target="_blank">Privacy Policy</a>
                    </label>
                </div>
                
                <button type="submit" class="btn-signup">
                    <i class="fas fa-user-plus"></i>
                    Create Account
                </button>
            </form>
            
            <div class="login-link">
                Already have an account? <a href="login.php">Sign In</a>
            </div>
            
            <div style="margin-top: 1rem; text-align: center; font-size: 0.7rem; color: #9ca3af;">
                <i class="fas fa-shield-alt"></i> Your information is secure and protected
            </div>
        </div>
    </div>
    
    <script>
        // Password strength checker
        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const strengthBar = document.getElementById('strengthBarFill');
            const strengthText = document.getElementById('strengthText');
            
            let strength = 0;
            
            if (password.length >= 6) strength++;
            if (password.length >= 10) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;
            
            let width = 0;
            let text = '';
            let color = '';
            
            switch(strength) {
                case 0:
                case 1:
                    width = 20;
                    text = 'Weak';
                    color = '#dc2626';
                    break;
                case 2:
                    width = 40;
                    text = 'Fair';
                    color = '#f59e0b';
                    break;
                case 3:
                    width = 60;
                    text = 'Good';
                    color = '#10b981';
                    break;
                case 4:
                    width = 80;
                    text = 'Strong';
                    color = '#059669';
                    break;
                case 5:
                    width = 100;
                    text = 'Very Strong';
                    color = '#2c7a4d';
                    break;
            }
            
            if (password.length === 0) {
                width = 0;
                text = '';
            }
            
            strengthBar.style.width = width + '%';
            strengthBar.style.backgroundColor = color;
            strengthText.textContent = text;
            strengthText.style.color = color;
        }
        
        // Password confirmation validation
        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirm = this.value;
            const confirmField = this;
            
            if (confirm.length > 0) {
                if (password !== confirm) {
                    confirmField.style.borderColor = '#dc2626';
                    confirmField.style.boxShadow = '0 0 0 3px rgba(220, 38, 38, 0.1)';
                } else {
                    confirmField.style.borderColor = '#10b981';
                    confirmField.style.boxShadow = '0 0 0 3px rgba(16, 185, 129, 0.1)';
                }
            } else {
                confirmField.style.borderColor = '#e5e7eb';
                confirmField.style.boxShadow = 'none';
            }
        });
        
        // Real-time validation for password match
        document.getElementById('password').addEventListener('input', function() {
            const confirm = document.getElementById('confirm_password').value;
            if (confirm.length > 0) {
                const event = new Event('input');
                document.getElementById('confirm_password').dispatchEvent(event);
            }
        });
        
        // Form submission validation
        document.getElementById('signupForm').addEventListener('submit', function(e) {
            const agreeTerms = document.getElementById('agree_terms');
            if (!agreeTerms.checked) {
                e.preventDefault();
                alert('Please agree to the Terms of Service and Privacy Policy');
                return false;
            }
            return true;
        });
    </script>
</body>
</html>