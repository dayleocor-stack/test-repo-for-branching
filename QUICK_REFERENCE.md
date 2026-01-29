# VCMS - Quick Reference Guide

## 🚀 Quick Start (5 Minutes)

### 1. Start Laravel API
```bash
cd c:\xampp\htdocs\VCMS-application\vcms-api
php artisan serve
# Runs on http://localhost:8000
```

### 2. Test API
```bash
# Register
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{"name":"Test","email":"test@test.com","password":"password123","password_confirmation":"password123"}'

# Login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@test.com","password":"password123"}'
```

### 3. Start Flutter App
```bash
cd c:\xampp\htdocs\VCMS-application\vcms_flutter_app
flutter pub get
flutter run
```

---

## 📂 Important Files & Locations

| Purpose | Location |
|---------|----------|
| API Routes | `vcms-api/routes/api.php` |
| Auth Controller | `vcms-api/app/Http/Controllers/Api/AuthController.php` |
| User Model | `vcms-api/app/Models/User.php` |
| Database Config | `vcms-api/.env` |
| Flutter Main | `vcms_flutter_app/lib/main.dart` |
| API Service | `vcms_flutter_app/lib/services/api_client.dart` |
| Dependencies | `vcms_flutter_app/pubspec.yaml` |

---

## 🔌 API Endpoints Cheat Sheet

```
Authentication:
  POST   /api/auth/register
  POST   /api/auth/login
  POST   /api/auth/logout
  GET    /api/auth/profile
  PUT    /api/auth/profile

Clamping Records:
  GET    /api/clampings
  POST   /api/clampings
  GET    /api/clampings/{id}
  PUT    /api/clampings/{id}
  POST   /api/clampings/{id}/release

Payments:
  GET    /api/payments
  POST   /api/payments
  GET    /api/payments/{id}
  POST   /api/payments/{id}/confirm

GPS:
  POST   /api/gps/track
  GET    /api/gps/history
  GET    /api/gps/latest
  GET    /api/gps/team-locations
```

---

## 💾 Database

```sql
-- Connect to database
mysql -u root -p

-- Use database
USE vcms_db;

-- View tables
SHOW TABLES;

-- Check users
SELECT * FROM users;

-- Check clamping records
SELECT * FROM clamping_records;
```

---

## 🔑 Default Test Credentials

After running `php artisan migrate`, you can create test users:

```bash
php artisan tinker

# Create admin user
User::create([
    'name' => 'Admin User',
    'email' => 'admin@test.com',
    'password' => Hash::make('password123'),
    'role' => 'admin',
    'status' => 'approved',
])

# Create enforcer
User::create([
    'name' => 'Enforcer User',
    'email' => 'enforcer@test.com',
    'password' => Hash::make('password123'),
    'role' => 'enforcer',
    'status' => 'approved',
])
```

---

## 🐛 Common Issues & Fixes

| Issue | Solution |
|-------|----------|
| "Database does not exist" | Run `php artisan migrate` |
| "artisan not found" | Ensure you're in `vcms-api` directory |
| "port 8000 already in use" | Use `php artisan serve --port=8001` |
| "Flutter connection error" | Check API URL in `main.dart` |
| "Permission denied" (Linux) | Run `chmod -R 777 storage bootstrap/cache` |

---

## 📝 Common Commands

```bash
# Laravel
php artisan migrate              # Run migrations
php artisan migrate:refresh      # Reset database
php artisan tinker              # Interactive shell
php artisan serve               # Start server
php artisan cache:clear         # Clear cache

# Flutter
flutter pub get                 # Install dependencies
flutter run                     # Run app
flutter build apk               # Build Android
flutter build ios               # Build iOS
flutter doctor                  # Check environment
```

---

## 🔐 How Authentication Works

1. User registers → status = "pending"
2. Admin approves → status = "approved"
3. User logs in → receives Sanctum token
4. Token sent in header: `Authorization: Bearer <token>`
5. API validates token and processes request

---

## 📊 Database Relationships

```
users
  ├── teams (many-to-many via team_members)
  ├── clamping_records (enforcer_id)
  ├── payments (user_id)
  ├── gps_tracks (enforcer_id)
  ├── activity_logs (user_id)
  └── device_managers (user_id)

teams
  ├── members (users via team_members)
  ├── team_lead (user)
  └── parking_zones (team_id)

parking_zones
  ├── team (team_id)
  └── clamping_records (zone_id)

clamping_records
  ├── enforcer (user)
  ├── zone (parking_zone)
  ├── payments (clamping_record_id)
  └── released_by (user)

payments
  ├── clamping_record
  ├── user
  └── processed_by (user)
```

---

## 🎨 Flutter App Architecture

```
lib/
├── main.dart              # App entry point
├── models/                # Data models
│   ├── user.dart
│   ├── clamping_record.dart
│   ├── payment.dart
│   └── gps_track.dart
├── services/              # Business logic
│   ├── api_client.dart
│   ├── storage_service.dart
│   ├── auth_service.dart
│   ├── clamping_service.dart
│   └── gps_service.dart
├── features/              # UI Screens (To be created)
│   ├── auth/
│   ├── home/
│   ├── clamping/
│   ├── payments/
│   └── tracking/
└── core/                  # Utilities (To be created)
    ├── themes/
    ├── constants/
    └── widgets/
```

---

## 💡 Pro Tips

1. **Use Postman/Insomnia** to test API endpoints
2. **Keep `PAYMONGO_SECRET_KEY` safe** in production
3. **Enable HTTPS** for production deployments
4. **Use environment variables** for sensitive data
5. **Test on real devices** before publishing
6. **Monitor `storage/logs/laravel.log`** for errors
7. **Use Flutter DevTools** for debugging: `flutter pub global run devtools`

---

## 📞 Getting Help

1. Check `VCMS_SETUP_GUIDE.md` for detailed setup
2. Review `IMPLEMENTATION_COMPLETE.md` for feature list
3. Consult Laravel docs: https://laravel.com/docs
4. Check Flutter docs: https://flutter.dev/docs
5. See API responses for error messages

---

## ✅ Checklist for First Run

- [ ] Navigate to `vcms-api`
- [ ] Run `php artisan migrate`
- [ ] Run `php artisan serve`
- [ ] Test `/api/auth/login` endpoint
- [ ] Navigate to `vcms_flutter_app`
- [ ] Run `flutter pub get`
- [ ] Update API URL in `main.dart`
- [ ] Run `flutter run`
- [ ] See app connect to API

---

**Everything is ready! Start building! 🚀**

Last Updated: January 13, 2026
