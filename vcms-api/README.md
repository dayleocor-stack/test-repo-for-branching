# VCMS API - Laravel Backend

Vehicle/Parking Violation & Clamping Management System API built with Laravel, MySQL, and Laravel Sanctum for authentication.

## Overview

This is the RESTful API backend for the VCMS Flutter mobile/web application. It provides authentication, clamping management, payment processing, user management, and parking zone administration.

## Tech Stack

- **Framework**: Laravel 10
- **Database**: MySQL 8.0+
- **Authentication**: Laravel Sanctum (API Token Authentication)
- **Server**: PHP 8.1+
- **Web Server**: Apache/Nginx (XAMPP compatible)

## Features

- User Authentication (Login/Register/Logout)
- Role-Based Access Control (Admin, Front Desk, Enforcer, User)
- Clamping Management (CRUD operations)
- Payment Processing (Gateway integration ready)
- User Management (Admin only)
- Parking Zone Management
- Activity Logging
- Comprehensive API Error Handling
- CORS Support for Flutter/Web integration
- Rate Limiting (API requests)

## Installation & Setup

### Prerequisites

- PHP 8.1 or higher
- Composer
- MySQL 8.0 or higher
- XAMPP (included PHP, MySQL, Apache)

### Step 1: Install Dependencies

```bash
cd vcms-api
composer install
```

### Step 2: Environment Configuration

```bash
# Copy example environment file
copy .env.example .env

# Generate application key
php artisan key:generate

# Generate Sanctum key
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

### Step 3: Database Setup

Edit `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vcms_db
DB_USERNAME=root
DB_PASSWORD=
```

Create database and run migrations:

```bash
# Create database in MySQL
mysql -u root -e "CREATE DATABASE vcms_db"

# Run migrations
php artisan migrate

# Seed test data (optional)
php artisan db:seed
```

### Step 4: Start Development Server

```bash
# Using Laravel built-in server
php artisan serve

# Or using XAMPP
# 1. Copy project to C:\xampp\htdocs\vcms-api
# 2. Access at http://localhost/vcms-api/public/
```

## API Endpoints

### Authentication Routes (`/api/auth`)

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/register` | Register new user |
| POST | `/login` | Login user (returns token) |
| POST | `/logout` | Logout user |
| GET | `/user` | Get authenticated user |
| POST | `/refresh` | Refresh authentication token |

**Register Request:**
```json
{
    "name": "John Doe",
    "email": "john@vcms.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Login Request:**
```json
{
    "email": "john@vcms.com",
    "password": "password123"
}
```

**Login Response:**
```json
{
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@vcms.com",
        "role": "user",
        "status": "active"
    },
    "token": "1|abcdef123456..."
}
```

### Clamping Routes (`/api/clampings`)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/` | List all clampings |
| POST | `/` | Create new clamping |
| GET | `/{id}` | Get clamping details |
| PUT | `/{id}` | Update clamping |
| DELETE | `/{id}` | Delete clamping |
| PUT | `/{id}/status` | Update clamping status |

**Clamping Status Values**: `pending`, `approved`, `released`, `paid`

### Payment Routes (`/api/payments`)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/` | List all payments |
| POST | `/` | Create new payment |
| GET | `/{id}` | Get payment details |
| PUT | `/{id}` | Update payment |
| GET | `/stats/revenue` | Get revenue statistics |

### User Management Routes (`/api/users`) - Admin Only

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/` | List all users |
| POST | `/` | Create new user |
| GET | `/{id}` | Get user details |
| PUT | `/{id}` | Update user |
| DELETE | `/{id}` | Delete user |
| PUT | `/{id}/role` | Update user role |
| PUT | `/{id}/status` | Update user status |

**Role Values**: `admin`, `desk`, `enforcer`, `user`
**Status Values**: `active`, `inactive`, `deactivated`

### Parking Zone Routes (`/api/zones`)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/` | List all zones |
| POST | `/` | Create new zone |
| GET | `/{id}` | Get zone details |
| PUT | `/{id}` | Update zone |
| DELETE | `/{id}` | Delete zone |

### Analytics Routes (`/api/analytics`)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/dashboard` | Dashboard statistics |
| GET | `/trends` | Clamping trends data |
| GET | `/distribution` | Status distribution |
| GET | `/revenue` | Revenue analytics |

## Authentication

All protected endpoints require the Sanctum token in the header:

```
Authorization: Bearer {token}
```

Example using `curl`:

```bash
curl -X GET http://localhost:8000/api/user \
  -H "Authorization: Bearer 1|abcdef123456..."
```

Example using Flutter `http` package:

```dart
final response = await http.get(
  Uri.parse('http://localhost:8000/api/user'),
  headers: {
    'Authorization': 'Bearer $token',
    'Accept': 'application/json',
  },
);
```

## Database Schema

### Users Table
- id (Primary Key)
- name (string)
- email (unique string)
- password (hashed string)
- role (enum: admin, desk, enforcer, user)
- status (enum: active, inactive, deactivated)
- assigned_zones (JSON array)
- phone (nullable string)
- created_at, updated_at

### Clampings Table
- id (Primary Key)
- user_id (Foreign Key)
- zone_id (Foreign Key)
- plate_number (string)
- violation_type (string)
- status (enum: pending, approved, released, paid)
- amount_due (decimal)
- clamped_date (timestamp)
- released_date (nullable timestamp)
- released_by (nullable string)
- notes (text)
- created_at, updated_at

### Payments Table
- id (Primary Key)
- clamping_id (Foreign Key)
- user_id (Foreign Key)
- amount (decimal)
- payment_method (string: card, cash, bank_transfer)
- status (enum: pending, completed, failed)
- transaction_id (nullable string)
- payment_date (timestamp)
- created_at, updated_at

### Parking Zones Table
- id (Primary Key)
- name (string)
- address (string)
- latitude (decimal)
- longitude (decimal)
- radius (integer - meters)
- capacity (integer)
- hourly_rate (decimal)
- created_at, updated_at

### Activity Logs Table
- id (Primary Key)
- user_id (Foreign Key)
- action (string)
- description (text)
- ip_address (string)
- user_agent (text)
- created_at

## CORS Configuration

The API is configured to accept requests from Flutter web and mobile applications. Update `config/cors.php` to specify allowed origins:

```php
'allowed_origins' => [
    'http://localhost:3000',
    'http://localhost:8000',
    'http://localhost:54637', // Flutter web dev server
],
```

## File Structure

```
vcms-api/
├── app/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Clamping.php
│   │   ├── Payment.php
│   │   ├── ParkingZone.php
│   │   └── ActivityLog.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── ClampingController.php
│   │   │   ├── PaymentController.php
│   │   │   ├── UserController.php
│   │   │   ├── ZoneController.php
│   │   │   └── AnalyticsController.php
│   │   └── Requests/
│   ├── Policies/
│   └── Traits/
├── database/
│   ├── migrations/
│   │   └── [migration files]
│   └── seeders/
│       └── DatabaseSeeder.php
├── routes/
│   ├── api.php
│   └── web.php
├── config/
│   ├── app.php
│   ├── database.php
│   ├── cors.php
│   └── sanctum.php
├── .env.example
├── composer.json
└── artisan
```

## Common Commands

```bash
# Create a new controller
php artisan make:controller Api/UserController --api

# Create a new model with migration
php artisan make:model User -m

# Create a request class
php artisan make:request StoreUserRequest

# Run migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# Seed database
php artisan db:seed

# Clear cache
php artisan cache:clear

# Generate API documentation (optional)
php artisan l5-swagger:generate
```

## Error Handling

All API responses follow a consistent format:

**Success Response (200):**
```json
{
    "success": true,
    "data": { ... },
    "message": "Operation successful"
}
```

**Error Response (400+):**
```json
{
    "success": false,
    "message": "Error message",
    "errors": { ... }
}
```

## Testing

```bash
# Run tests
php artisan test

# Run specific test file
php artisan test tests/Feature/AuthTest.php
```

## Deployment

For production deployment:

1. Set `APP_DEBUG=false` in `.env`
2. Set `APP_ENV=production` in `.env`
3. Run `php artisan config:cache`
4. Run `php artisan route:cache`
5. Set proper file permissions (storage/logs writable)
6. Configure environment-specific database
7. Use a proper web server (Nginx recommended)
8. Set up SSL/TLS certificate

## Support & Documentation

- [Laravel Documentation](https://laravel.com/docs)
- [Sanctum Documentation](https://laravel.com/docs/sanctum)
- [MySQL Documentation](https://dev.mysql.com/doc/)

## License

MIT License - open source for educational and commercial use.

## Project Architecture

This API is designed to serve:
- **Flutter Mobile App** (iOS, Android, Web) - Main client
- **Admin Panel** (Vue.js/React) - Optional separate dashboard
- **Third-party Integrations** - Payment gateways, SMS services, etc.

All three client types use the same API endpoints with role-based access control.
