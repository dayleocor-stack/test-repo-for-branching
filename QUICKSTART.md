# VCMS Project - Quick Start Guide

Complete guide to run both the Flutter frontend and Laravel API.

## Project Structure

```
VCMS-application/
├── vcms_application/          # Flutter Frontend (web, mobile)
│   ├── lib/
│   ├── pubspec.yaml
│   └── README.md
│
└── vcms-api/                  # Laravel API Backend
    ├── app/
    ├── database/
    ├── routes/
    ├── .env
    ├── composer.json
    └── README.md
```

## Prerequisites

- XAMPP (with PHP 8.1+ and MySQL 8.0+)
- Composer (PHP package manager)
- Flutter SDK
- Dart SDK
- VS Code

## Quick Setup (5 minutes)

### 1. Start XAMPP Services

```bash
# Open XAMPP Control Panel and click Start for:
# - Apache (port 80)
# - MySQL (port 3306)
```

### 2. Setup Laravel API

```bash
# Navigate to API directory
cd c:\xampp\htdocs\VCMS-application\vcms-api

# Install dependencies
composer install

# Copy environment file
copy .env.example .env

# Generate app key
php artisan key:generate

# Create database
# Open http://localhost/phpmyadmin and run:
# CREATE DATABASE vcms_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Run migrations
php artisan migrate

# Seed test data (optional)
php artisan db:seed
```

### 3. Run Laravel API Server

```bash
# In vcms-api directory
php artisan serve --port=8000
```

API will be available at: http://localhost:8000/api/

### 4. Run Flutter Frontend

```bash
# In vcms_application directory
cd c:\xampp\htdocs\VCMS-application\vcms_application

# Get dependencies
flutter pub get

# Run web app
flutter run -d chrome

# Or run on specific device
flutter run -d windows
flutter run -d linux
flutter run -d macos
# For iOS/Android, you need Xcode/Android Studio installed
```

Flutter web app will open at: http://localhost:54637 (or similar)

## API Testing

### Health Check

```bash
curl http://localhost:8000/api/health
```

### Login Test

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@vcms.com",
    "password": "password"
  }'
```

### Get User (requires token)

```bash
curl -X GET http://localhost:8000/api/user \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

## Flutter App Configuration

Update the API URL in your Flutter app to connect to backend:

**File**: `lib/main.dart`

```dart
// Add this to your API service
const String API_URL = 'http://localhost:8000/api';
```

## Test Accounts

Use these to login to Flutter app (they'll be created via API seeders):

| Email | Password | Role |
|-------|----------|------|
| admin@vcms.com | password | Admin |
| desk@vcms.com | password | Front Desk |
| enforcer@vcms.com | password | Enforcer |
| user@vcms.com | password | User |

## Common Commands

### Flutter Commands

```bash
# Get packages
flutter pub get

# Run app
flutter run

# Build for web
flutter build web

# Clean project
flutter clean

# Check device connectivity
flutter devices

# Run with logs
flutter run -v
```

### Laravel Commands

```bash
# Start server
php artisan serve

# Check routes
php artisan route:list

# Clear cache
php artisan cache:clear

# Run migrations
php artisan migrate

# Run tests
php artisan test

# Interactive shell
php artisan tinker
```

## Port Configuration

- **Flutter Web**: http://localhost:54637
- **Laravel API**: http://localhost:8000
- **MySQL**: 127.0.0.1:3306
- **Apache**: http://localhost
- **phpMyAdmin**: http://localhost/phpmyadmin

## Troubleshooting

### "Port already in use"

```bash
# For Laravel port 8000
php artisan serve --port=9000

# For Flutter, it auto-selects next available port
```

### "MySQL connection refused"

1. Ensure MySQL is running in XAMPP
2. Check `.env` file has correct DB credentials
3. Verify database exists in phpMyAdmin

### "Flutter web blank page"

1. Check browser console for errors (F12)
2. Verify API is running and accessible
3. Clear browser cache

### "CORS errors from Flutter to API"

Ensure API has CORS middleware configured (should be automatic with Laravel 10+).

## Development Workflow

1. **Make API changes** → Test with Postman/curl
2. **Make Flutter changes** → Run `flutter run -d chrome`
3. **Push to both** → Verify in Flutter app
4. **Test with test accounts** → Admin/Desk/Enforcer flows

## File Locations

| Component | Location |
|-----------|----------|
| Flutter App | `c:\xampp\htdocs\VCMS-application\vcms_application\` |
| Laravel API | `c:\xampp\htdocs\VCMS-application\vcms-api\` |
| Flutter Code | `vcms_application\lib\main.dart` |
| API Routes | `vcms-api\routes\api.php` |
| API Models | `vcms-api\app\Models\` |
| Database | `vcms_db` (MySQL) |

## Next Steps

1. ✅ Flutter Frontend - Ready to use
2. ✅ Laravel API - Ready to install
3. ⏳ Connect Frontend to Backend - Update API URLs in Flutter
4. ⏳ Add More Controllers - Implement remaining API endpoints
5. ⏳ Admin Panel - Create Vue/React dashboard
6. ⏳ Mobile Optimization - iOS/Android specific features
7. ⏳ Production Deployment - Host on server

## Resources

- [Flutter Documentation](https://flutter.dev/docs)
- [Laravel Documentation](https://laravel.com/docs)
- [Laravel Sanctum](https://laravel.com/docs/sanctum)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [XAMPP Documentation](https://www.apachefriends.org/)

---

**Status**: Both Flutter and Laravel projects ready for development
**Last Updated**: January 2024
