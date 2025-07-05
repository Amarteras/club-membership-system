// API Configuration
// For local development
const LOCAL_API_URL = 'http://127.0.0.1:8003/api';

// For production (Railway) - update this after backend deployment
const PRODUCTION_API_URL = 'https://club-membership-system-production.up.railway.app/';

// Automatically detect environment
const API_BASE_URL = window.location.hostname === 'localhost' ? LOCAL_API_URL : PRODUCTION_API_URL;

// Export for use in other JS files
window.API_CONFIG = {
    BASE_URL: API_BASE_URL,
    ENDPOINTS: {
        LOGIN: '/login',
        REGISTER: '/register',
        USERS: '/users',
        MEMBERSHIPS: '/memberships',
        MEMBERS: '/members',
        BOOKINGS: '/bookings'
    }
};

console.log('API Base URL:', API_BASE_URL);
