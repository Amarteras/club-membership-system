# Club Membership System - Laravel Backend

This is the Laravel backend API for the Club Membership System. It provides RESTful API endpoints for user authentication, registration, and membership management.

## Features

- ✅ User registration with profile picture upload
- ✅ User authentication with Laravel Sanctum
- ✅ Membership management (Silver, Gold, Platinum)
- ✅ Profile management
- ✅ File upload handling
- ✅ CORS enabled for frontend communication

## API Endpoints

### Public Routes
- `POST /api/register` - User registration
- `POST /api/login` - User login
- `GET /api/memberships` - Get available membership types

### Protected Routes (Require Authentication)
- `POST /api/logout` - User logout
- `GET /api/user` - Get authenticated user info
- `GET /api/profile` - Get user profile
- `PUT /api/profile` - Update user profile

## Setup Instructions

### 1. Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL/MariaDB
- Web server (Apache/Nginx) or PHP built-in server

### 2. Installation

1. **Clone or navigate to the backend directory:**
   ```bash
   cd club-backend
   ```

2. **Install dependencies:**
   ```bash
   composer install
   ```

3. **Copy environment file:**
   ```bash
   cp .env.example .env
   ```

4. **Configure database in `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=club_membership
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Generate application key:**
   ```bash
   php artisan key:generate
   ```

6. **Run migrations:**
   ```bash
   php artisan migrate
   ```

7. **Seed the database with membership types:**
   ```bash
   php artisan db:seed --class=MembershipSeeder
   ```

8. **Create storage link for file uploads:**
   ```bash
   php artisan storage:link
   ```

### 3. Running the Application

#### Option 1: Laravel's Built-in Server (Development)
```bash
php artisan serve
```
The API will be available at `http://localhost:8000/api`

#### Option 2: Using a Web Server (Production)
Configure your web server (Apache/Nginx) to point to the `public` directory.

### 4. Frontend Configuration

Update the `API_BASE_URL` in your frontend JavaScript files to match your backend URL:

```javascript
const API_BASE_URL = 'http://localhost:8000/api';
```

## Database Structure

### Tables
- `users` - User accounts
- `memberships` - Membership types (Silver, Gold, Platinum)
- `members` - User membership records
- `personal_access_tokens` - Sanctum authentication tokens

### Sample API Requests

#### Registration
```bash
curl -X POST http://localhost:8000/api/register \
  -F "name=John Doe" \
  -F "email=john@example.com" \
  -F "password=password123" \
  -F "password_confirmation=password123" \
  -F "membership_type=silver" \
  -F "profile_picture=@/path/to/image.jpg"
```

#### Login
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

#### Get User Profile (Authenticated)
```bash
curl -X GET http://localhost:8000/api/profile \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

## Security Features

- Password hashing with Laravel's built-in hashing
- CSRF protection (disabled for API routes)
- CORS configuration for frontend communication
- Token-based authentication with Laravel Sanctum
- Input validation and sanitization
- File upload validation

## File Structure

```
club-backend/
├── app/
│   ├── Http/Controllers/Api/
│   │   ├── AuthController.php
│   │   └── UserController.php
│   └── Models/
│       ├── User.php
│       ├── Membership.php
│       └── Member.php
├── database/
│   ├── migrations/
│   └── seeders/
├── routes/
│   └── api.php
├── config/
│   └── cors.php
└── storage/
    └── app/public/
```

## Troubleshooting

### Common Issues

1. **CORS Errors**: Ensure CORS is properly configured in `config/cors.php`
2. **File Upload Issues**: Check storage permissions and ensure storage link is created
3. **Database Connection**: Verify database credentials in `.env`
4. **Token Issues**: Ensure Sanctum is properly configured

### Debug Mode

For development, you can enable debug mode in `.env`:
```env
APP_DEBUG=true
```

## Next Steps

- Add more API endpoints for activities, payments, etc.
- Implement email verification
- Add admin panel endpoints
- Implement payment gateway integration
- Add activity booking functionality
