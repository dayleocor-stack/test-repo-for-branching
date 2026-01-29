# VCMS - Vehicle Clamping Management System
## Complete Web + Mobile Solution

Welcome! This is a comprehensive Vehicle Clamping Management System that combines:
- **Laravel API Backend** (vcms-api)
- **Flutter Mobile App** (vcms_flutter_app)
- **Shared Database** (MySQL)

---

## 🏗️ Architecture Overview

```
┌─────────────────────────────────────────────────────────────┐
│                  VCMS Application                           │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  ┌────────────────────────┐      ┌──────────────────────┐  │
│  │   Flutter Mobile App   │      │   Web Dashboard      │  │
│  │  (vcms_flutter_app)    │      │  (Blade Templates)   │  │
│  └────────────┬───────────┘      └──────────┬───────────┘  │
│               │                             │               │
│               └─────────────┬───────────────┘               │
│                             │                               │
│                    ┌────────▼────────┐                     │
│                    │  Laravel API    │                     │
│                    │  (vcms-api)     │                     │
│                    └────────┬────────┘                     │
│                             │                               │
│                    ┌────────▼────────┐                     │
│                    │   MySQL DB      │                     │
│                    │  (vcms_db)      │                     │
│                    └─────────────────┘                     │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

---

## 📁 Project Structure

```
VCMS-application/
├── vcms-api/                 # Laravel API Backend
│   ├── app/
│   │   ├── Http/Controllers/Api/   # API Controllers
│   │   │   ├── AuthController.php
│   │   │   ├── ClampingController.php
│   │   │   ├── PaymentController.php
│   │   │   └── GpsController.php
│   │   ├── Models/           # Eloquent Models
│   │   │   ├── User.php
│   │   │   ├── Team.php
│   │   │   ├── ClampingRecord.php
│   │   │   ├── Payment.php
│   │   │   ├── GpsTrack.php
│   │   │   └── ActivityLog.php
│   ├── database/migrations/  # Database Schemas
│   ├── routes/api.php        # API Routes
│   ├── .env                  # Environment Configuration
│   └── artisan              # CLI Tool
│
├── vcms_flutter_app/        # Flutter Mobile App
│   ├── lib/
│   │   ├── main.dart        # App Entry Point
│   │   ├── models/          # Data Models
│   │   ├── services/        # API & Business Logic
│   │   └── features/        # UI Screens
│   ├── android/             # Android Configuration
│   ├── ios/                 # iOS Configuration
│   └── pubspec.yaml        # Dependencies
│
└── [Other Web Files]
```

---

## 🚀 Quick Start

### Prerequisites
- PHP 8.1+ with XAMPP
- MySQL Server
- Flutter SDK (for mobile)
- Dart SDK (includes with Flutter)

### Step 1: Setup Laravel API

```bash
cd vcms-api

# Install dependencies
composer install

# Generate application key
php artisan key:generate

# Update .env file with your database credentials
nano .env

# Run migrations
php artisan migrate

# Start API server
php artisan serve --host=localhost --port=8000
```

### Step 2: Setup Flutter App

```bash
cd ../vcms_flutter_app

# Get dependencies
flutter pub get

# Run app on emulator/device
flutter run
```

---

## 🔐 API Authentication

All API endpoints (except registration and login) require authentication using **Laravel Sanctum**.

### Login Example:
```bash
POST http://localhost:8000/api/auth/login
Content-Type: application/json

{
  "email": "enforcer@example.com",
  "password": "password123"
}

Response:
{
  "message": "Login successful",
  "user": {...},
  "token": "1|abc123xyz..."
}
```

Use the token in subsequent requests:
```
Authorization: Bearer 1|abc123xyz...
```

---

## 📚 API Endpoints

### Authentication
- `POST /api/auth/register` - Register new user
- `POST /api/auth/login` - Login user
- `POST /api/auth/logout` - Logout user
- `GET /api/auth/profile` - Get current user profile
- `PUT /api/auth/profile` - Update user profile

### Clamping Records
- `GET /api/clampings` - List all clamping records
- `POST /api/clampings` - Create new clamping record
- `GET /api/clampings/{id}` - Get single record
- `PUT /api/clampings/{id}` - Update record
- `POST /api/clampings/{id}/release` - Release clamped vehicle

### Payments
- `GET /api/payments` - List payments
- `POST /api/payments` - Create payment
- `GET /api/payments/{id}` - Get payment details
- `POST /api/payments/{id}/confirm` - Confirm payment

### GPS Tracking
- `POST /api/gps/track` - Log location
- `GET /api/gps/history` - Get location history
- `GET /api/gps/latest` - Get latest location
- `GET /api/gps/team-locations` - Get team member locations

---

## 📱 Flutter App Features

### Implemented
- ✅ User Authentication (Login/Register)
- ✅ Clamping Record Management
- ✅ GPS Tracking Integration
- ✅ Payment Processing
- ✅ Real-time Location Updates
- ✅ Team Management
- ✅ Activity Logging

### In Development
- 🔄 Camera Integration
- 🔄 QR Code Scanner
- 🔄 Map Display
- 🔄 Push Notifications

---

## 🗄️ Database Schema

### Key Tables
- **users** - User accounts (admin, enforcer, front_desk)
- **teams** - Enforcement teams
- **team_members** - Team membership
- **parking_zones** - Parking areas
- **clamping_records** - Violation records
- **payments** - Payment transactions
- **gps_tracks** - Location tracking
- **activity_logs** - Audit trail
- **device_managers** - Device management

---

## 🔧 Configuration

### Laravel .env
```bash
APP_NAME="VCMS-API"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vcms_db
DB_USERNAME=root
DB_PASSWORD=

JWT_SECRET=your-secret-key
PAYMONGO_SECRET_KEY=your-paymongo-key
```

### Flutter Configuration
In `lib/main.dart`, update the API base URL:
```dart
const baseUrl = 'http://localhost:8000/api';  // Update to your API URL
```

---

## 🧪 Testing

### Laravel API Test
```bash
php artisan test
```

### Flutter Test
```bash
flutter test
```

---

## 📦 Key Dependencies

### Laravel
- Laravel Sanctum (API Authentication)
- Laravel Tinker (REPL)
- Guzzle HTTP Client

### Flutter
- Provider (State Management)
- Dio (HTTP Client)
- Shared Preferences (Local Storage)
- Geolocator (GPS)
- Image Picker (Camera)
- Google Maps (Mapping)

---

## 🛣️ Common Tasks

### Create a New User (Admin)
```bash
php artisan tinker
> App\Models\User::create(['name' => 'Admin', 'email' => 'admin@test.com', 'password' => Hash::make('password'), 'role' => 'admin', 'status' => 'approved'])
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
```

### View Database
```bash
# Using MySQL CLI
mysql -u root -p vcms_db
```

---

## 🚨 Troubleshooting

### "Database 'vcms_db' does not exist"
```bash
# Laravel will ask to create it during migration
php artisan migrate

# Or manually create:
mysql -u root -p -e "CREATE DATABASE vcms_db;"
```

### Flutter Connection Error
- Ensure Laravel API is running: `php artisan serve`
- Check firewall settings
- Verify API URL in `main.dart`

### Permission Errors
```bash
# Windows (PowerShell as Admin)
# Linux/Mac
sudo chmod -R 777 storage bootstrap/cache
```

---

## 📝 Development Notes

### Code Standards
- Follow PSR-12 for PHP (use `php artisan pint`)
- Follow Dart style guide for Flutter
- Use meaningful commit messages

### Adding New Endpoints
1. Create controller method
2. Update routes in `routes/api.php`
3. Add corresponding Flutter service
4. Update models/migrations if needed

### Testing Workflow
```bash
# Backend
cd vcms-api
php artisan migrate:refresh --seed
php artisan serve

# Frontend
cd vcms_flutter_app
flutter run
```

---

## 🌐 Deployment

### Laravel (Production)
```bash
# Set env to production
APP_ENV=production
APP_DEBUG=false

# Generate app key
php artisan key:generate

# Optimize
php artisan optimize

# Run migrations
php artisan migrate --force
```

### Flutter Build
```bash
# Android
flutter build apk --release

# iOS
flutter build ios --release
```

---

## 📞 Support & Documentation

- Laravel Docs: https://laravel.com/docs
- Flutter Docs: https://flutter.dev/docs
- Sanctum Auth: https://laravel.com/docs/sanctum
- PayMongo API: https://docs.paymongo.com

---

## 📄 License

VCMS is open-source software. All rights reserved.

---

**Happy Coding! 🎉**

Last Updated: January 13, 2026
