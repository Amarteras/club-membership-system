// API Configuration
// For local development
const LOCAL_API_URL = 'http://127.0.0.1:8003/api';

// For production - when served from same domain as backend
const getProductionApiUrl = () => {
    // If served from the same domain as the backend, use relative path
    if (window.location.hostname === 'club-membership-system.onrender.com') {
        return window.location.origin + '/api';
    }
    // Fallback to full URL
    return 'https://club-membership-system.onrender.com/api';
};

// Automatically detect environment
const API_BASE_URL = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1' 
    ? LOCAL_API_URL 
    : getProductionApiUrl();

// Export for use in other JS files
window.API_CONFIG = {
    BASE_URL: API_BASE_URL,
    ENDPOINTS: {
        HEALTH: '/health',
        LOGIN: '/login',
        LOGOUT: '/logout',
        REGISTER: '/register',
        USER: '/user',
        PROFILE: '/profile',
        USERS: '/users',
        MEMBERSHIPS: '/memberships',
        MEMBERS: '/members',
        BOOKINGS: '/bookings',
        ADMIN: {
            DASHBOARD: '/admin/dashboard',
            USERS: '/admin/users'
        }
    }
};

// Helper function to build full API URLs
window.buildApiUrl = function(endpoint) {
    return API_BASE_URL + endpoint;
};

// Helper function for API requests with error handling
window.apiRequest = async function(endpoint, options = {}) {
    const url = buildApiUrl(endpoint);
    const defaultOptions = {
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        }
    };

    // Add auth token if available
    const token = localStorage.getItem('auth_token');
    if (token) {
        defaultOptions.headers['Authorization'] = `Bearer ${token}`;
    }

    const finalOptions = { ...defaultOptions, ...options };
    
    try {
        const response = await fetch(url, finalOptions);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        return await response.json();
    } catch (error) {
        console.error('API Request failed:', error);
        throw error;
    }
};

console.log('API Configuration loaded:', {
    baseUrl: API_BASE_URL,
    environment: window.location.hostname === 'localhost' ? 'development' : 'production'
});
