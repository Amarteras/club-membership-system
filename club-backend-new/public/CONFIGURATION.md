# Frontend Configuration - Club Membership System

## Overview
The frontend has been successfully configured to work with the deployed Laravel backend on Render. The system automatically detects the environment and uses the appropriate API URL.

## Configuration Details

### API Configuration (`js/config.js`)
- **Local Development**: `http://127.0.0.1:8003/api`
- **Production (Render)**: `https://club-membership-system.onrender.com/api`
- **Auto-detection**: Based on hostname (localhost/127.0.0.1 = local, otherwise = production)

### Global Variables Available
- `window.API_CONFIG.BASE_URL` - Current API base URL
- `window.API_CONFIG.ENDPOINTS` - Object containing all available endpoints
- `window.buildApiUrl(endpoint)` - Helper function to build full API URLs
- `window.apiRequest(endpoint, options)` - Helper function for API requests with error handling

### Updated Files
All JavaScript files have been updated to use the global configuration:

1. **`js/login.js`** - Login functionality
2. **`js/register.js`** - Registration form (no API calls, redirects to payment)
3. **`js/payment.js`** - Payment processing and final registration API call
4. **`js/dashboard.js`** - User dashboard with booking history and logout
5. **`js/admin_dashboard.js`** - Admin dashboard with user management

### HTML Files Updated
All HTML files now load `config.js` before their respective JavaScript files:

1. **`login.html`** - Login page
2. **`register.html`** - Registration page
3. **`payment.html`** - Payment processing page
4. **`dashboard.html`** - User dashboard
5. **`admin_dashboard.html`** - Admin dashboard

### Testing
- **`test.html`** - API configuration test page to verify:
  - Configuration loading
  - Environment detection
  - API health check
  - Available endpoints

## Usage Examples

### Making API Calls
```javascript
// Using the helper function (recommended)
const data = await window.apiRequest('/login', {
    method: 'POST',
    body: JSON.stringify({ email, password })
});

// Using buildApiUrl with fetch
const response = await fetch(window.buildApiUrl('/health'));

// Accessing endpoints
const loginUrl = window.API_CONFIG.BASE_URL + window.API_CONFIG.ENDPOINTS.LOGIN;
```

### Environment Detection
```javascript
const isLocal = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1';
const apiUrl = window.API_CONFIG.BASE_URL;
```

## Deployment Notes

### For Local Development:
- Ensure Laravel backend is running on `http://127.0.0.1:8003`
- Open any HTML file in browser directly or serve with a local server

### For Production:
- Frontend can be deployed to any static hosting service
- No configuration changes needed - automatic environment detection
- Backend is already deployed on Render at `https://club-membership-system.onrender.com`

## Available API Endpoints

The backend provides the following endpoints (as documented in `/api/` route):

- `GET /api/health` - Health check
- `POST /api/login` - User login
- `POST /api/logout` - User logout  
- `POST /api/register` - User registration
- `GET /api/user` - Get current user info
- `GET /api/memberships` - Get membership types
- `GET /api/members` - Get members (admin only)
- `GET /api/bookings` - Get user bookings
- `GET /api/admin/dashboard` - Admin dashboard data
- `GET /api/admin/users` - Get all users (admin only)
- `POST /api/admin/users` - Create user (admin only)
- `PUT /api/admin/users/{id}` - Update user (admin only)
- `DELETE /api/admin/users/{id}` - Delete user (admin only)

## Security Features

1. **Authentication**: JWT tokens stored in localStorage
2. **Authorization**: Bearer token headers for protected routes
3. **CORS**: Configured on backend for cross-origin requests
4. **Error Handling**: Comprehensive error handling in API helper functions

## Testing the Configuration

1. Open `test.html` in a browser
2. Click "Test API Health" to verify backend connectivity
3. Click "Test API Endpoints" to see available endpoints
4. Check browser console for any configuration errors

## Troubleshooting

### Common Issues:
1. **CORS errors**: Backend CORS is configured, but check browser console
2. **Authentication errors**: Ensure token is stored and valid
3. **Network errors**: Check if backend URL is accessible

### Debugging:
- Open browser Developer Tools (F12)
- Check Console tab for JavaScript errors
- Check Network tab for API request/response details
- Use `test.html` for quick configuration verification

The frontend is now fully configured and ready for use with the deployed backend!
