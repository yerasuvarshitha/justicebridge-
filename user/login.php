<?php
require_once '../db.php';
require_once '../auth.php';

$error = '';
$success = '';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: ' . getRoleRedirect());
    exit();
}

// Get return URL if any
$returnUrl = $_GET['return'] ?? '';
if (!validateReturnUrl($returnUrl)) {
    $returnUrl = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember_me = isset($_POST['remember_me']) ? true : false;
    $userIp = $_SERVER['REMOTE_ADDR'];
    
    // Call login function from auth.php
    $result = loginUser($conn, $email, $password, $userIp);
    
    if ($result['success']) {
        // Set remember me cookie if requested
        if ($remember_me) {
            $token = bin2hex(random_bytes(32));
            setcookie('remember_token', $token, time() + (86400 * 30), '/', '', true, true);
        }
        
        // Redirect to return URL or role-based dashboard
        if (!empty($returnUrl)) {
            header('Location: ' . $returnUrl);
        } else {
            header('Location: ' . getRoleRedirect());
        }
        exit();
    } else {
        $error = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | JusticeBridge</title>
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
            padding: 1rem;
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
        
        .login-container {
            background: white;
            border-radius: 1.5rem;
            overflow: hidden;
            max-width: 440px;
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
        
        .login-header {
            background: linear-gradient(135deg, #2c7a4d 0%, #1e6f9f 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .login-header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }
        
        .login-header p {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .login-header .justice-icon {
            font-size: 3rem;
            margin-bottom: 0.5rem;
        }
        
        .login-body {
            padding: 2rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #333;
            font-size: 0.9rem;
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
        }
        
        input {
            width: 100%;
            padding: 0.85rem 1rem 0.85rem 2.5rem;
            border: 1.5px solid #e5e7eb;
            border-radius: 0.75rem;
            font-family: inherit;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        
        input:focus {
            outline: none;
            border-color: #2c7a4d;
            box-shadow: 0 0 0 3px rgba(44, 122, 77, 0.1);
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
        
        .btn-login {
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
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(44, 122, 77, 0.4);
        }
        
        .btn-login:active {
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
        
        .register-link {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 0.9rem;
        }
        
        .register-link a {
            color: #2c7a4d;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        
        .register-link a:hover {
            color: #1e6f9f;
            text-decoration: underline;
        }
        
        .forgot-password {
            text-align: right;
            margin-top: 0.5rem;
        }
        
        .forgot-password a {
            color: #9ca3af;
            text-decoration: none;
            font-size: 0.8rem;
            transition: color 0.3s;
        }
        
        .forgot-password a:hover {
            color: #2c7a4d;
        }
        
        .demo-credentials {
            background: #f9fafb;
            border-radius: 0.75rem;
            padding: 1rem;
            margin-top: 1.5rem;
            font-size: 0.8rem;
            border: 1px solid #e5e7eb;
        }
        
        .demo-credentials p {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #374151;
        }
        
        .demo-credentials ul {
            list-style: none;
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .demo-credentials li {
            color: #6b7280;
            font-size: 0.75rem;
        }
        
        .demo-credentials li strong {
            color: #2c7a4d;
        }
        
        .demo-credentials li {
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .demo-credentials li:hover {
            background: #e5e7eb;
            padding: 0.2rem 0.5rem;
            border-radius: 0.5rem;
        }
        
        .social-login {
            margin-top: 1.5rem;
            text-align: center;
        }
        
        .social-login p {
            color: #9ca3af;
            font-size: 0.8rem;
            margin-bottom: 0.8rem;
            position: relative;
        }
        
        .social-login p::before,
        .social-login p::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 30%;
            height: 1px;
            background: #e5e7eb;
        }
        
        .social-login p::before {
            left: 0;
        }
        
        .social-login p::after {
            right: 0;
        }
        
        .social-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }
        
        .social-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid #e5e7eb;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .social-btn:hover {
            background: #f9fafb;
            transform: translateY(-2px);
        }
        
        .social-btn i {
            font-size: 1.2rem;
        }
        
        .social-btn.google i { color: #ea4335; }
        .social-btn.facebook i { color: #1877f2; }
        
        @media (max-width: 480px) {
            .login-header { padding: 1.5rem; }
            .login-body { padding: 1.5rem; }
            .demo-credentials ul { flex-direction: column; gap: 0.5rem; }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="justice-icon">
                <i class="fas fa-balance-scale"></i>
            </div>
            <h1>JusticeBridge</h1>
            <p>Welcome back to justice, accountability & transparency</p>
        </div>
        <div class="login-body">
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="loginForm">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-group">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" required placeholder="Enter your email address" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" required placeholder="Enter your password">
                    </div>
                    <div class="forgot-password">
                        <a href="forgot-password.php"><i class="fas fa-question-circle"></i> Forgot password?</a>
                    </div>
                </div>
                
                <div class="checkbox-group">
                    <input type="checkbox" name="remember_me" id="remember_me">
                    <label for="remember_me">Remember me</label>
                </div>
                
                <button type="submit" class="btn-login" id="loginBtn">
                    <i class="fas fa-sign-in-alt"></i>
                    Sign In
                </button>
            </form>
            
            <div class="social-login">
                <p>Or continue with</p>
                <div class="social-buttons">
                    <button class="social-btn google" onclick="alert('Google login coming soon')">
                        <i class="fab fa-google"></i>
                    </button>
                    <button class="social-btn facebook" onclick="alert('Facebook login coming soon')">
                        <i class="fab fa-facebook-f"></i>
                    </button>
                </div>
            </div>
            
            <div class="register-link">
                Don't have an account? <a href="signup.php">Create Account</a>
                <br>
                <small style="font-size: 0.75rem;">Free registration for citizens</small>
            </div>
            
            <div class="demo-credentials">
                <p><i class="fas fa-info-circle"></i> Demo Credentials (click to auto-fill)</p>
                <ul>
                    <li onclick="fillCredentials('citizen')"><strong>Citizen:</strong> amit@example.com / citizen123</li>
                    <li onclick="fillCredentials('police')"><strong>Police:</strong> rajesh.kumar@police.gov.in / police123</li>
                    <li onclick="fillCredentials('admin')"><strong>Admin:</strong> admin@justicebridge.com / admin123</li>
                </ul>
            </div>
        </div>
    </div>
    
    <script>
        // Password visibility toggle
        document.addEventListener('DOMContentLoaded', function() {
            const passwordField = document.getElementById('password');
            if (passwordField) {
                const parent = passwordField.parentElement;
                const toggleBtn = document.createElement('i');
                toggleBtn.className = 'fas fa-eye-slash';
                toggleBtn.style.cssText = 'position: absolute; right: 1rem; cursor: pointer; color: #999; z-index: 2; font-size: 1rem;';
                toggleBtn.onclick = function() {
                    const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordField.setAttribute('type', type);
                    this.className = type === 'password' ? 'fas fa-eye-slash' : 'fas fa-eye';
                };
                parent.appendChild(toggleBtn);
            }
        });
        
        // Auto-fill demo credentials
        function fillCredentials(role) {
            const emailField = document.getElementById('email');
            const passwordField = document.getElementById('password');
            
            switch(role) {
                case 'citizen':
                    emailField.value = 'amit@example.com';
                    passwordField.value = 'citizen123';
                    break;
                case 'police':
                    emailField.value = 'rajesh.kumar@police.gov.in';
                    passwordField.value = 'police123';
                    break;
                case 'admin':
                    emailField.value = 'admin@justicebridge.com';
                    passwordField.value = 'admin123';
                    break;
            }
            
            // Highlight effect
            emailField.style.borderColor = '#2c7a4d';
            passwordField.style.borderColor = '#2c7a4d';
            setTimeout(() => {
                emailField.style.borderColor = '#e5e7eb';
                passwordField.style.borderColor = '#e5e7eb';
            }, 1000);
        }
        
        // Form submission loading state
        document.getElementById('loginForm').addEventListener('submit', function() {
            const btn = document.getElementById('loginBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing in...';
        });
    </script>
</body>
</html>