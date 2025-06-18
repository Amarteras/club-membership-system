# Club Membership System

This project is a modern club membership management system with a **Laravel API backend** and a **frontend built with HTML, CSS, and JavaScript**.

## Project Structure

```
project/
├── club-backend/    # Laravel API backend (no Blade, pure API)
├── club-frontend/   # Static frontend (HTML, CSS, JS)
```

---

## Features
- User registration and login
- Membership type selection (Silver, Gold, Platinum)
- Profile picture upload
- Token-based authentication (Laravel Sanctum)
- Responsive dashboard
- API-first architecture (frontend communicates via AJAX/fetch)

---

## Getting Started

### 1. Backend (Laravel API)

**Setup:**
```bash
cd club-backend
composer install
cp .env.example .env
# Edit .env to set your database credentials
php artisan key:generate
php artisan migrate
php artisan db:seed --class=MembershipSeeder
php artisan storage:link
```

**Run the backend:**
```bash
php artisan serve
```
The API will be available at `http://localhost:8000/api`.

---

### 2. Frontend (HTML/CSS/JS)

**Setup:**
No build step required. Just serve the files statically.

**Run the frontend (choose one):**
```bash
cd club-frontend
# Using Python 3
python -m http.server 3000
# Or using Node.js
npx http-server -p 3000
```
Then open [http://localhost:3000](http://localhost:3000) in your browser.

---

## API Endpoints
- `POST /api/register` — Register a new user
- `POST /api/login` — Login
- `POST /api/logout` — Logout
- `GET /api/memberships` — List membership types
- `GET /api/profile` — Get user profile
- `PUT /api/profile` — Update user profile

---

## Contributing
1. Fork the repo
2. Create a feature branch
3. Commit your changes
4. Open a pull request

---

## License
This project is open source and available under the [MIT License](LICENSE). 