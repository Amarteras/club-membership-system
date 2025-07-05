# Club Membership System - Frontend

This is the frontend for the Club Membership System, built with HTML, CSS, and JavaScript. It communicates with the Laravel backend API.

## Features

- ✅ User registration with profile picture upload
- ✅ User login and authentication
- ✅ Interactive membership selection
- ✅ User dashboard
- ✅ Responsive design
- ✅ Token-based authentication

## Setup Instructions

### 1. Prerequisites
- A web server (Apache, Nginx, or any local server)
- The Laravel backend must be running

### 2. Configuration

1. **Update API URL**: Open the JavaScript files and update the `API_BASE_URL` to match your Laravel backend:

   ```javascript
   // In js/register.js, js/login.js, js/dashboard.js
   const API_BASE_URL = 'http://localhost:8000/api';
   ```

2. **Ensure CORS is enabled** on the Laravel backend (already configured)

### 3. Running the Frontend

#### Option 1: Using a Local Server (Recommended)
```bash
# Using Python 3
python -m http.server 3000

# Using Python 2
python -m SimpleHTTPServer 3000

# Using Node.js (if you have http-server installed)
npx http-server -p 3000
```

Then open `http://localhost:3000` in your browser.

#### Option 2: Using XAMPP/WAMP/MAMP
Place the frontend files in your web server's document root (e.g., `htdocs` for XAMPP).

#### Option 3: Direct File Access
You can open the HTML files directly in your browser, but some features might not work due to CORS restrictions.

### 4. Backend Requirements

Make sure your Laravel backend is running:
```bash
cd ../club-backend
php artisan serve
```

The backend should be accessible at `http://localhost:8000`

## File Structure

```
club-frontend/
├── index.html              # Main entry point (redirects to login)
├── register.html           # Registration page
├── login.html              # Login page
├── dashboard.html          # User dashboard
├── css/
│   ├── style.css           # Main styles
│   ├── register.css        # Registration page styles
│   └── dashboard.css       # Dashboard styles
├── js/
│   ├── register.js         # Registration functionality
│   ├── login.js            # Login functionality
│   └── dashboard.js        # Dashboard functionality
└── img/
    └── leisure.jpg         # Background image
```

## API Communication

The frontend communicates with the Laravel backend using the following endpoints:

### Authentication
- `POST /api/register` - User registration
- `POST /api/login` - User login
- `POST /api/logout` - User logout

### User Data
- `GET /api/user` - Get authenticated user info
- `GET /api/profile` - Get user profile
- `PUT /api/profile` - Update user profile

### Public Data
- `GET /api/memberships` - Get available membership types

## Authentication Flow

1. **Registration**: User fills form → JavaScript sends data to API → Token stored in localStorage
2. **Login**: User enters credentials → JavaScript sends to API → Token stored in localStorage
3. **Protected Pages**: Check for token in localStorage → Redirect to login if not found
4. **Logout**: Clear localStorage → Call logout API → Redirect to login

## Browser Compatibility

- Modern browsers with ES6+ support
- Responsive design for mobile devices
- Graceful degradation for older browsers

## Troubleshooting

### Common Issues

1. **CORS Errors**: Ensure the Laravel backend is running and CORS is configured
2. **API Connection**: Check that the `API_BASE_URL` matches your backend URL
3. **File Upload**: Ensure the backend storage is properly configured
4. **Authentication**: Check browser console for token-related errors

### Debug Mode

Open browser developer tools (F12) to see:
- Network requests to the API
- JavaScript console errors
- Local storage contents

## Development

### Adding New Pages

1. Create a new HTML file
2. Add corresponding CSS in the `css/` directory
3. Add JavaScript functionality in the `js/` directory
4. Update navigation links

### Styling

The project uses:
- Custom CSS with responsive design
- Google Fonts (Inter)
- CSS Grid and Flexbox for layouts

### JavaScript

The JavaScript uses:
- ES6+ features (async/await, fetch API)
- Local storage for token management
- Event-driven architecture

## Security Notes

- Tokens are stored in localStorage (consider httpOnly cookies for production)
- API communication uses HTTPS in production
- Input validation happens on both frontend and backend
- File uploads are validated and sanitized

## Next Steps

- Add more pages (profile, activities, payments)
- Implement real-time features
- Add offline functionality
- Implement progressive web app features
- Add more interactive elements 