# 🗳️ Advanced Voting System

A secure, transparent online voting system built with Laravel, MySQL, and Vue.js 3.

## Features

- 🔐 **Secure Authentication** - User registration with optional National ID verification
- 🗳️ **Multiple Elections** - Create and manage multiple elections
- 📊 **Real-time Results** - Live vote counting with percentage display
- ✅ **One Vote Per Person** - Prevents duplicate voting with IP and device tracking
- 👥 **Multiple Positions** - Support for elections with multiple positions
- 📱 **Responsive Design** - Works on desktop and mobile devices

## Tech Stack

- **Backend:** Laravel 10 (PHP 8.1+)
- **Database:** MySQL
- **Frontend:** Vue.js 3 + Vue Router
- **Authentication:** Laravel Sanctum (API Tokens)

## Installation

### 1. Install Dependencies

```bash
cd voting-system
composer install
npm install
```

### 2. Configure Environment

```bash
cp .env.example .env
```

Edit `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=voting_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3. Setup Database

```bash
php artisan key:generate
php artisan migrate
php artisan serve
```

### 4. Build Frontend

```bash
npm run dev
```

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | /api/register | Register new voter |
| POST | /api/login | User login |
| GET | /api/elections | List active elections |
| GET | /api/elections/{id} | Get election details |
| POST | /api/elections/{id}/register | Register to vote |
| POST | /api/elections/{id}/vote | Submit vote |
| GET | /api/elections/{id}/results | Get election results |

## Project Structure

```
voting-system/
├── app/
│   ├── Http/Controllers/    # API Controllers
│   └── Models/             # Eloquent Models
├── database/migrations/     # Database Migrations
├── resources/js/
│   ├── views/              # Page Views
│   └── router/             # Vue Router
└── routes/api.php           # API Routes
```

## Screenshots

- Home page with feature highlights
- Election listing
- Voting interface
- Real-time results with progress bars
- Admin dashboard

## License

MIT License

## Author

**Charles Kasuba**  
Electrical & Electronics Engineering Student @ Copperbelt University
