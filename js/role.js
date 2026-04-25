/**
 * role.js - Role-based access control and redirection for JusticeBridge
 * Handles user role validation, page access restrictions, and dashboard routing
 */

// Role configuration
const RoleConfig = {
    admin: {
        name: 'Administrator',
        dashboard: '/justicebridge/admin/admin-dashboard.php',
        allowedPages: [
            'admin-dashboard.php',
            'manage-users.php',
            'manage-police.php',
            'manage-complaints.php',
            'settings.php'
        ],
        redirectTo: '/justicebridge/admin/admin-dashboard.php',
        permissions: [
            'view_all_complaints',
            'manage_users',
            'manage_police',
            'assign_complaints',
            'view_statistics',
            'system_settings'
        ]
    },
    
    police: {
        name: 'Police Officer',
        dashboard: '/justicebridge/police/police-dashboard.php',
        allowedPages: [
            'police-dashboard.php',
            'police-view.php',
            'update-status.php',
            'history.php'
        ],
        redirectTo: '/justicebridge/police/police-dashboard.php',
        permissions: [
            'view_assigned_complaints',
            'update_complaint_status',
            'view_complaint_details',
            'add_investigation_notes'
        ]
    },
    
    citizen: {
        name: 'Citizen',
        dashboard: '/justicebridge/user/user-dashboard.php',
        allowedPages: [
            'user-dashboard.php',
            'profile.php',
            'guide.php'
        ],
        redirectTo: '/justicebridge/user/user-dashboard.php',
        permissions: [
            'file_complaint',
            'track_complaint',
            'view_own_complaints',
            'update_profile',
            'submit_feedback'
        ]
    }
};

// Role Manager
class RoleManager {
    constructor() {
        this.currentUser = this.getCurrentUser();
        this.currentPath = window.location.pathname;
    }
    
    // Get current user from localStorage or session
    getCurrentUser() {
        const userData = localStorage.getItem('user_data');
        if (userData) {
            return JSON.parse(userData);
        }
        
        // Check for session data from PHP
        const sessionUser = sessionStorage.getItem('user_data');
        if (sessionUser) {
            return JSON.parse(sessionUser);
        }
        
        return null;
    }
    
    // Get user role
    getUserRole() {
        return this.currentUser ? this.currentUser.role : null;
    }
    
    // Check if user is logged in
    isLoggedIn() {
        return this.currentUser !== null && 
               localStorage.getItem('auth_token') !== null;
    }
    
    // Check if user has specific permission
    hasPermission(permission) {
        if (!this.currentUser) return false;
        
        const role = this.currentUser.role;
        const config = RoleConfig[role];
        
        return config && config.permissions.includes(permission);
    }
    
    // Check if user can access current page
    canAccessCurrentPage() {
        if (!this.isLoggedIn()) {
            // Allow access to public pages
            const publicPages = [
                'index.php',
                'login.php',
                'signup.php',
                'complaint.php',
                'track.php',
                'dashboard.php',
                'feedback.php',
                'about.php'
            ];
            
            const currentFile = this.currentPath.split('/').pop();
            return publicPages.includes(currentFile);
        }
        
        const userRole = this.getUserRole();
        const config = RoleConfig[userRole];
        
        if (!config) return false;
        
        // Check if current page is allowed for this role
        const currentFile = this.currentPath.split('/').pop();
        const isAllowed = config.allowedPages.includes(currentFile);
        
        // Special case for dashboard - always redirect to role-specific dashboard
        if (currentFile === 'dashboard.php' && userRole !== 'citizen') {
            return false;
        }
        
        return isAllowed;
    }
    
    // Redirect to appropriate dashboard based on role
    redirectToDashboard() {
        if (!this.isLoggedIn()) {
            window.location.href = '/justicebridge/login.php';
            return;
        }
        
        const userRole = this.getUserRole();
        const config = RoleConfig[userRole];
        
        if (config && config.dashboard) {
            window.location.href = config.dashboard;
        } else {
            window.location.href = '/justicebridge/login.php';
        }
    }
    
    // Redirect to login with return URL
    redirectToLogin() {
        const returnUrl = encodeURIComponent(window.location.pathname);
        window.location.href = `/justicebridge/login.php?return=${returnUrl}`;
    }
    
    // Get dashboard link for current user
    getDashboardLink() {
        const userRole = this.getUserRole();
        const config = RoleConfig[userRole];
        return config ? config.dashboard : '/justicebridge/user/user-dashboard.php';
    }
    
    // Get navigation menu items based on role
    getNavMenu() {
        const userRole = this.getUserRole();
        
        const commonMenu = [
            { url: '/justicebridge/index.php', icon: 'fas fa-home', label: 'Home' },
            { url: '/justicebridge/complaint.php', icon: 'fas fa-file-alt', label: 'File Complaint' },
            { url: '/justicebridge/track.php', icon: 'fas fa-search', label: 'Track' },
            { url: '/justicebridge/dashboard.php', icon: 'fas fa-chart-line', label: 'Dashboard' },
            { url: '/justicebridge/feedback.php', icon: 'fas fa-comment', label: 'Feedback' },
            { url: '/justicebridge/about.php', icon: 'fas fa-info-circle', label: 'About' }
        ];
        
        const roleMenus = {
            admin: [
                { url: '/justicebridge/admin/admin-dashboard.php', icon: 'fas fa-tachometer-alt', label: 'Admin Dashboard' },
                { url: '/justicebridge/admin/manage-users.php', icon: 'fas fa-users', label: 'Manage Users' },
                { url: '/justicebridge/admin/manage-police.php', icon: 'fas fa-shield-alt', label: 'Manage Police' },
                { url: '/justicebridge/admin/manage-complaints.php', icon: 'fas fa-file-alt', label: 'Manage Complaints' },
                { url: '/justicebridge/admin/settings.php', icon: 'fas fa-cog', label: 'Settings' }
            ],
            police: [
                { url: '/justicebridge/police/police-dashboard.php', icon: 'fas fa-tachometer-alt', label: 'Police Dashboard' },
                { url: '/justicebridge/police/police-view.php', icon: 'fas fa-eye', label: 'View Complaints' },
                { url: '/justicebridge/police/update-status.php', icon: 'fas fa-edit', label: 'Update Status' },
                { url: '/justicebridge/police/history.php', icon: 'fas fa-history', label: 'History' }
            ],
            citizen: [
                { url: '/justicebridge/user/user-dashboard.php', icon: 'fas fa-tachometer-alt', label: 'My Dashboard' },
                { url: '/justicebridge/user/profile.php', icon: 'fas fa-user', label: 'My Profile' },
                { url: '/justicebridge/user/guide.php', icon: 'fas fa-book', label: 'User Guide' }
            ]
        };
        
        if (userRole && roleMenus[userRole]) {
            return [...commonMenu, ...roleMenus[userRole]];
        }
        
        return commonMenu;
    }
    
    // Get role-specific actions
    getRoleActions() {
        const userRole = this.getUserRole();
        
        const actions = {
            admin: [
                { name: 'View Reports', icon: 'fas fa-chart-bar', action: () => window.location.href = '/justicebridge/admin/admin-dashboard.php' },
                { name: 'Add Police Officer', icon: 'fas fa-user-plus', action: () => window.location.href = '/justicebridge/admin/manage-police.php' },
                { name: 'Assign Complaints', icon: 'fas fa-tasks', action: () => window.location.href = '/justicebridge/admin/manage-complaints.php' }
            ],
            police: [
                { name: 'View Assigned Cases', icon: 'fas fa-folder-open', action: () => window.location.href = '/justicebridge/police/police-view.php' },
                { name: 'Update Status', icon: 'fas fa-sync-alt', action: () => window.location.href = '/justicebridge/police/update-status.php' },
                { name: 'View History', icon: 'fas fa-history', action: () => window.location.href = '/justicebridge/police/history.php' }
            ],
            citizen: [
                { name: 'File Complaint', icon: 'fas fa-plus-circle', action: () => window.location.href = '/justicebridge/complaint.php' },
                { name: 'Track Complaint', icon: 'fas fa-search', action: () => window.location.href = '/justicebridge/track.php' },
                { name: 'Update Profile', icon: 'fas fa-user-edit', action: () => window.location.href = '/justicebridge/user/profile.php' }
            ]
        };
        
        return userRole ? actions[userRole] || [] : [];
    }
    
    // Check if user has access to specific complaint
    canAccessComplaint(complaintUserId, complaintAssignedTo) {
        const userRole = this.getUserRole();
        const userId = this.currentUser ? this.currentUser.id : null;
        
        switch(userRole) {
            case 'admin':
                return true; // Admin can access all complaints
            case 'police':
                return complaintAssignedTo === userId; // Police can only access assigned complaints
            case 'citizen':
                return complaintUserId === userId; // Citizens can only access their own complaints
            default:
                return false;
        }
    }
    
    // Get role badge CSS class
    getRoleBadgeClass() {
        const userRole = this.getUserRole();
        switch(userRole) {
            case 'admin': return 'badge-admin';
            case 'police': return 'badge-police';
            case 'citizen': return 'badge-citizen';
            default: return 'badge-guest';
        }
    }
    
    // Get role display name
    getRoleDisplayName() {
        const userRole = this.getUserRole();
        const config = RoleConfig[userRole];
        return config ? config.name : 'Guest';
    }
}

// Page Access Guard
class PageGuard {
    constructor() {
        this.roleManager = new RoleManager();
    }
    
    // Check and enforce page access
    enforceAccess() {
        // Skip for API and static assets
        if (this.isApiOrAsset()) {
            return true;
        }
        
        if (!this.roleManager.isLoggedIn()) {
            // Allow public pages
            if (this.isPublicPage()) {
                return true;
            }
            // Redirect to login
            this.roleManager.redirectToLogin();
            return false;
        }
        
        // Check if user can access current page
        if (!this.roleManager.canAccessCurrentPage()) {
            this.roleManager.redirectToDashboard();
            return false;
        }
        
        return true;
    }
    
    isApiOrAsset() {
        const path = window.location.pathname;
        return path.includes('/api/') || 
               path.includes('/css/') || 
               path.includes('/js/') || 
               path.includes('/images/') ||
               path.match(/\.(css|js|jpg|png|gif|svg|ico)$/i);
    }
    
    isPublicPage() {
        const publicPages = [
            'index.php', 'login.php', 'signup.php', 
            'complaint.php', 'track.php', 'dashboard.php',
            'feedback.php', 'about.php'
        ];
        const currentFile = window.location.pathname.split('/').pop();
        return publicPages.includes(currentFile);
    }
}

// Dynamic Navigation Builder
class NavigationBuilder {
    constructor() {
        this.roleManager = new RoleManager();
    }
    
    // Build navigation menu HTML
    buildMenu(containerId) {
        const container = document.getElementById(containerId);
        if (!container) return;
        
        const menu = this.roleManager.getNavMenu();
        const isLoggedIn = this.roleManager.isLoggedIn();
        const userRole = this.roleManager.getUserRole();
        
        let html = '<ul class="nav-links">';
        
        menu.forEach(item => {
            html += `<li><a href="${item.url}"><i class="${item.icon}"></i> ${item.label}</a></li>`;
        });
        
        if (isLoggedIn) {
            html += `<li><a href="/justicebridge/logout.php" class="btn-logout-nav"><i class="fas fa-sign-out-alt"></i> Logout</a></li>`;
            html += `<li><span class="user-badge ${this.roleManager.getRoleBadgeClass()}"><i class="fas fa-user"></i> ${this.roleManager.getRoleDisplayName()}</span></li>`;
        } else {
            html += `<li><a href="/justicebridge/login.php" class="btn-login-nav"><i class="fas fa-sign-in-alt"></i> Login</a></li>`;
        }
        
        html += '</ul>';
        container.innerHTML = html;
    }
    
    // Build action buttons based on role
    buildActionButtons(containerId) {
        const container = document.getElementById(containerId);
        if (!container) return;
        
        const actions = this.roleManager.getRoleActions();
        
        if (actions.length === 0) {
            container.style.display = 'none';
            return;
        }
        
        let html = '<div class="action-buttons">';
        actions.forEach(action => {
            html += `<button onclick="${action.action.toString().match(/function[^}]+}/)?.[0] || 'alert(\'Coming soon\')'}" class="btn-action">
                        <i class="${action.icon}"></i> ${action.name}
                    </button>`;
        });
        html += '</div>';
        
        container.innerHTML = html;
    }
    
    // Show role-specific welcome message
    showWelcomeMessage() {
        const welcomeContainer = document.getElementById('welcomeMessage');
        if (!welcomeContainer) return;
        
        const userName = this.roleManager.currentUser?.name || '';
        const roleDisplay = this.roleManager.getRoleDisplayName();
        
        let message = '';
        switch(this.roleManager.getUserRole()) {
            case 'admin':
                message = `Welcome back, ${userName}! You have full administrative access.`;
                break;
            case 'police':
                message = `Welcome back, Officer ${userName}! You have ${this.roleManager.hasPermission('view_assigned_complaints') ? 'access to' : 'no'} assigned cases.`;
                break;
            default:
                message = `Welcome back, ${userName}! Track your complaints and access justice resources.`;
        }
        
        welcomeContainer.innerHTML = `
            <div class="welcome-card">
                <i class="fas fa-hand-wave"></i>
                <h3>${message}</h3>
                <p>Role: ${roleDisplay}</p>
            </div>
        `;
    }
}

// Initialize role-based protection on page load
document.addEventListener('DOMContentLoaded', () => {
    const pageGuard = new PageGuard();
    pageGuard.enforceAccess();
    
    // Build navigation if navbar container exists
    const navBuilder = new NavigationBuilder();
    if (document.getElementById('navbar-container')) {
        navBuilder.buildMenu('navbar-container');
    }
    
    // Build action buttons if container exists
    if (document.getElementById('action-buttons-container')) {
        navBuilder.buildActionButtons('action-buttons-container');
    }
    
    // Show welcome message if container exists
    if (document.getElementById('welcomeMessage')) {
        navBuilder.showWelcomeMessage();
    }
});

// Export for use in other files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { RoleManager, PageGuard, NavigationBuilder, RoleConfig };
}