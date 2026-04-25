/**
 * auth.js - Authentication handling for JusticeBridge
 * Handles login, signup, logout, session management, and token handling
 */

// API endpoints (update based on your server configuration)
const API_BASE_URL = window.location.origin + '/justicebridge';

// Auth service object
const AuthService = {
    // Store auth token and user data
    setAuthData(token, userData) {
        localStorage.setItem('auth_token', token);
        localStorage.setItem('user_data', JSON.stringify(userData));
        sessionStorage.setItem('is_logged_in', 'true');
    },

    // Get auth token
    getToken() {
        return localStorage.getItem('auth_token');
    },

    // Get user data
    getUserData() {
        const userData = localStorage.getItem('user_data');
        return userData ? JSON.parse(userData) : null;
    },

    // Check if user is logged in
    isLoggedIn() {
        return localStorage.getItem('auth_token') !== null && 
               sessionStorage.getItem('is_logged_in') === 'true';
    },

    // Get user role
    getUserRole() {
        const userData = this.getUserData();
        return userData ? userData.role : null;
    },

    // Get user name
    getUserName() {
        const userData = this.getUserData();
        return userData ? userData.name : null;
    },

    // Clear auth data (logout)
    clearAuthData() {
        localStorage.removeItem('auth_token');
        localStorage.removeItem('user_data');
        sessionStorage.removeItem('is_logged_in');
        sessionStorage.clear();
    },

    // Login function
    async login(email, password) {
        try {
            const response = await fetch(`${API_BASE_URL}/api/login.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ email, password })
            });

            const data = await response.json();

            if (data.success) {
                this.setAuthData(data.token, data.user);
                return { success: true, user: data.user, role: data.user.role };
            } else {
                return { success: false, message: data.message };
            }
        } catch (error) {
            console.error('Login error:', error);
            return { success: false, message: 'Network error. Please try again.' };
        }
    },

    // Signup function
    async signup(userData) {
        try {
            const response = await fetch(`${API_BASE_URL}/api/signup.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(userData)
            });

            const data = await response.json();

            if (data.success) {
                return { success: true, message: data.message };
            } else {
                return { success: false, message: data.message };
            }
        } catch (error) {
            console.error('Signup error:', error);
            return { success: false, message: 'Network error. Please try again.' };
        }
    },

    // Logout function
    async logout() {
        const token = this.getToken();
        if (token) {
            try {
                await fetch(`${API_BASE_URL}/api/logout.php`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${token}`
                    }
                });
            } catch (error) {
                console.error('Logout error:', error);
            }
        }
        this.clearAuthData();
        window.location.href = '/justicebridge/login.php';
    },

    // Verify token with server
    async verifyToken() {
        const token = this.getToken();
        if (!token) return false;

        try {
            const response = await fetch(`${API_BASE_URL}/api/verify.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`
                }
            });
            const data = await response.json();
            return data.valid;
        } catch (error) {
            return false;
        }
    },

    // Update user profile
    async updateProfile(profileData) {
        const token = this.getToken();
        if (!token) return { success: false, message: 'Not authenticated' };

        try {
            const response = await fetch(`${API_BASE_URL}/api/update-profile.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify(profileData)
            });
            return await response.json();
        } catch (error) {
            return { success: false, message: 'Network error' };
        }
    },

    // Change password
    async changePassword(currentPassword, newPassword) {
        const token = this.getToken();
        if (!token) return { success: false, message: 'Not authenticated' };

        try {
            const response = await fetch(`${API_BASE_URL}/api/change-password.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify({ current_password: currentPassword, new_password: newPassword })
            });
            return await response.json();
        } catch (error) {
            return { success: false, message: 'Network error' };
        }
    }
};

// Login Form Handler
class LoginHandler {
    constructor(formId) {
        this.form = document.getElementById(formId);
        this.init();
    }

    init() {
        if (this.form) {
            this.form.addEventListener('submit', (e) => this.handleSubmit(e));
        }
    }

    async handleSubmit(e) {
        e.preventDefault();
        
        const email = this.form.querySelector('[name="email"]').value;
        const password = this.form.querySelector('[name="password"]').value;
        
        // Show loading state
        const submitBtn = this.form.querySelector('[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging in...';
        
        // Clear previous errors
        this.clearErrors();
        
        // Validate inputs
        if (!this.validateEmail(email)) {
            this.showError('Please enter a valid email address.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            return;
        }
        
        if (!password || password.length < 6) {
            this.showError('Password must be at least 6 characters.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            return;
        }
        
        // Attempt login
        const result = await AuthService.login(email, password);
        
        if (result.success) {
            // Redirect based on role
            this.redirectByRole(result.role);
        } else {
            this.showError(result.message);
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    }
    
    validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    showError(message) {
        let errorDiv = this.form.querySelector('.error-message');
        if (!errorDiv) {
            errorDiv = document.createElement('div');
            errorDiv.className = 'error-message alert alert-error';
            this.form.insertBefore(errorDiv, this.form.firstChild);
        }
        errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
        errorDiv.style.display = 'block';
        
        setTimeout(() => {
            errorDiv.style.display = 'none';
        }, 5000);
    }
    
    clearErrors() {
        const errorDiv = this.form.querySelector('.error-message');
        if (errorDiv) {
            errorDiv.style.display = 'none';
        }
    }
    
    redirectByRole(role) {
        switch(role) {
            case 'admin':
                window.location.href = '/justicebridge/admin/admin-dashboard.php';
                break;
            case 'police':
                window.location.href = '/justicebridge/police/police-dashboard.php';
                break;
            default:
                window.location.href = '/justicebridge/user/user-dashboard.php';
        }
    }
}

// Signup Form Handler
class SignupHandler {
    constructor(formId) {
        this.form = document.getElementById(formId);
        this.init();
    }

    init() {
        if (this.form) {
            this.form.addEventListener('submit', (e) => this.handleSubmit(e));
            this.setupPasswordStrength();
            this.setupPasswordMatch();
        }
    }
    
    setupPasswordStrength() {
        const passwordInput = this.form.querySelector('[name="password"]');
        if (passwordInput) {
            passwordInput.addEventListener('input', () => this.checkPasswordStrength());
        }
    }
    
    setupPasswordMatch() {
        const passwordInput = this.form.querySelector('[name="password"]');
        const confirmInput = this.form.querySelector('[name="confirm_password"]');
        
        if (passwordInput && confirmInput) {
            confirmInput.addEventListener('input', () => this.checkPasswordMatch());
        }
    }
    
    checkPasswordStrength() {
        const password = this.form.querySelector('[name="password"]').value;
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
            case 0: case 1: width = 20; text = 'Weak'; color = '#dc2626'; break;
            case 2: width = 40; text = 'Fair'; color = '#f59e0b'; break;
            case 3: width = 60; text = 'Good'; color = '#10b981'; break;
            case 4: width = 80; text = 'Strong'; color = '#059669'; break;
            case 5: width = 100; text = 'Very Strong'; color = '#2c7a4d'; break;
        }
        
        if (strengthBar) {
            strengthBar.style.width = width + '%';
            strengthBar.style.backgroundColor = color;
        }
        if (strengthText) {
            strengthText.textContent = text;
            strengthText.style.color = color;
        }
    }
    
    checkPasswordMatch() {
        const password = this.form.querySelector('[name="password"]').value;
        const confirm = this.form.querySelector('[name="confirm_password"]').value;
        const confirmInput = this.form.querySelector('[name="confirm_password"]');
        
        if (confirm.length > 0) {
            if (password !== confirm) {
                confirmInput.style.borderColor = '#dc2626';
                confirmInput.style.boxShadow = '0 0 0 3px rgba(220,38,38,0.1)';
            } else {
                confirmInput.style.borderColor = '#10b981';
                confirmInput.style.boxShadow = '0 0 0 3px rgba(16,185,129,0.1)';
            }
        } else {
            confirmInput.style.borderColor = '#e5e7eb';
            confirmInput.style.boxShadow = 'none';
        }
    }
    
    async handleSubmit(e) {
        e.preventDefault();
        
        const formData = {
            name: this.form.querySelector('[name="name"]').value,
            email: this.form.querySelector('[name="email"]').value,
            password: this.form.querySelector('[name="password"]').value,
            confirm_password: this.form.querySelector('[name="confirm_password"]').value,
            phone: this.form.querySelector('[name="phone"]')?.value || '',
            agree_terms: this.form.querySelector('[name="agree_terms"]')?.checked || false
        };
        
        // Show loading state
        const submitBtn = this.form.querySelector('[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating account...';
        
        // Clear previous errors
        this.clearErrors();
        
        // Validate inputs
        if (!formData.name || formData.name.length < 2) {
            this.showError('Please enter your full name.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            return;
        }
        
        if (!this.validateEmail(formData.email)) {
            this.showError('Please enter a valid email address.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            return;
        }
        
        if (formData.password.length < 6) {
            this.showError('Password must be at least 6 characters.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            return;
        }
        
        if (formData.password !== formData.confirm_password) {
            this.showError('Passwords do not match.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            return;
        }
        
        if (!formData.agree_terms) {
            this.showError('You must agree to the Terms of Service.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            return;
        }
        
        // Attempt signup
        const result = await AuthService.signup(formData);
        
        if (result.success) {
            this.showSuccess(result.message);
            setTimeout(() => {
                window.location.href = '/justicebridge/login.php';
            }, 2000);
        } else {
            this.showError(result.message);
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    }
    
    validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    showError(message) {
        let errorDiv = this.form.querySelector('.error-message');
        if (!errorDiv) {
            errorDiv = document.createElement('div');
            errorDiv.className = 'error-message alert alert-error';
            this.form.insertBefore(errorDiv, this.form.firstChild);
        }
        errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
        errorDiv.style.display = 'block';
    }
    
    showSuccess(message) {
        let successDiv = this.form.querySelector('.success-message');
        if (!successDiv) {
            successDiv = document.createElement('div');
            successDiv.className = 'success-message alert alert-success';
            this.form.insertBefore(successDiv, this.form.firstChild);
        }
        successDiv.innerHTML = `<i class="fas fa-check-circle"></i> ${message}`;
        successDiv.style.display = 'block';
    }
    
    clearErrors() {
        const errorDiv = this.form.querySelector('.error-message');
        const successDiv = this.form.querySelector('.success-message');
        if (errorDiv) errorDiv.style.display = 'none';
        if (successDiv) successDiv.style.display = 'none';
    }
}

// Session Manager
class SessionManager {
    constructor() {
        this.sessionTimeout = 30 * 60 * 1000; // 30 minutes
        this.checkInterval = 60 * 1000; // Check every minute
        this.lastActivity = Date.now();
        this.init();
    }
    
    init() {
        this.trackActivity();
        this.startSessionCheck();
    }
    
    trackActivity() {
        const events = ['click', 'keypress', 'mousemove', 'scroll'];
        events.forEach(event => {
            document.addEventListener(event, () => {
                this.lastActivity = Date.now();
                this.updateSession();
            });
        });
    }
    
    startSessionCheck() {
        setInterval(() => {
            if (AuthService.isLoggedIn()) {
                const inactiveTime = Date.now() - this.lastActivity;
                if (inactiveTime > this.sessionTimeout) {
                    this.showSessionExpiredWarning();
                }
            }
        }, this.checkInterval);
    }
    
    updateSession() {
        if (AuthService.isLoggedIn()) {
            // Refresh session token
            fetch('/justicebridge/api/refresh-session.php', {
                method: 'POST',
                headers: {
                    'Authorization': `Bearer ${AuthService.getToken()}`
                }
            }).catch(console.error);
        }
    }
    
    showSessionExpiredWarning() {
        const warning = document.createElement('div');
        warning.className = 'session-warning';
        warning.innerHTML = `
            <div class="session-warning-content">
                <i class="fas fa-clock"></i>
                <p>Your session is about to expire due to inactivity.</p>
                <button onclick="location.reload()">Stay Logged In</button>
                <button onclick="AuthService.logout()">Logout</button>
            </div>
        `;
        document.body.appendChild(warning);
        
        setTimeout(() => {
            AuthService.logout();
        }, 30000);
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    // Initialize login handler if on login page
    if (document.getElementById('loginForm')) {
        new LoginHandler('loginForm');
    }
    
    // Initialize signup handler if on signup page
    if (document.getElementById('signupForm')) {
        new SignupHandler('signupForm');
    }
    
    // Initialize session manager for logged-in users
    if (AuthService.isLoggedIn()) {
        new SessionManager();
    }
});

// Export for use in other files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { AuthService, LoginHandler, SignupHandler, SessionManager };
}