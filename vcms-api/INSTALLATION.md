# VCMS API - Installation & Setup Guide

Complete step-by-step guide to set up the VCMS Laravel API on Windows with XAMPP.

## Prerequisites

- XAMPP (PHP 8.1+, MySQL 8.0+) - Download from [https://www.apachefriends.org/](https://www.apachefriends.org/)
- Composer - Download from [https://getcomposer.org/](https://getcomposer.org/)
- Git (optional, for version control)
- VS Code or your preferred code editor

## Installation Steps

### Step 1: Start XAMPP Services

1. Open XAMPP Control Panel
2. Click "Start" for:
   - Apache
   - MySQL
3. Verify both are running (should show "Running" in green)

### Step 2: Create Database

1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Click on "SQL" tab
3. Run the following SQL command:

```sql
CREATE DATABASE vcms_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

4. Click "Go" to create the database

### Step 3: Install Composer Dependencies

Open Command Prompt or PowerShell:

```bash
cd c:\xampp\htdocs\VCMS-application\vcms-api
composer install
```

This will install all required Laravel packages (may take 2-3 minutes).

### Step 4: Set Up Environment Variables

1. Copy the .env.example file to .env:

```bash
copy .env.example .env
```

2. Open `.env` file and ensure these settings:

```env
APP_NAME=VCMS-API
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost/vcms-api/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vcms_db
DB_USERNAME=root
DB_PASSWORD=
```

**Note**: XAMPP's MySQL default username is `root` with no password.

### Step 5: Generate Application Key

```bash
php artisan key:generate
```

This creates the APP_KEY in your .env file (required for encryption).

### Step 6: Run Database Migrations

```bash
php artisan migrate
```

This creates all database tables:
- users
- clampings
- payments
- parking_zones
- activity_logs
- personal_access_tokens (for Sanctum)

### Step 7: Seed Test Data (Optional)

```bash
php artisan db:seed
```

This populates the database with sample data for testing.

### Step 8: Configure Virtual Host (Recommended)

Edit `C:\xampp\apache\conf\extra\httpd-vhosts.conf` and add:

```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/VCMS-application/vcms-api/public"
    ServerName vcms-api.local
    <Directory "C:/xampp/htdocs/VCMS-application/vcms-api">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Edit `C:\Windows\System32\drivers\etc\hosts` and add:

```
127.0.0.1 vcms-api.local
```

Restart Apache. API will be available at: http://vcms-api.local/api/

### Step 9: Verify Installation

Test the health endpoint:

```bash
curl http://localhost/vcms-api/public/api/health
```

Or open in browser:
```
http://localhost/vcms-api/public/api/health
```

Expected response:
```json
{
    "status": "ok",
    "timestamp": "2024-01-15T10:30:45.123456Z"
}
```

## Access Points

### API Endpoints
- Base URL: `http://localhost/vcms-api/public/api`
- Health Check: `http://localhost/vcms-api/public/api/health`
- Test Auth: `http://localhost/vcms-api/public/api/auth/user` (requires token)

### Database Management
- phpMyAdmin: `http://localhost/phpmyadmin`
- Username: `root`
- Password: (leave empty)
- Database: `vcms_db`

### API Testing Tools
- Postman: [https://www.postman.com/](https://www.postman.com/)
- Insomnia: [https://insomnia.rest/](https://insomnia.rest/)
- VS Code REST Client extension

## Common Artisan Commands

```bash
# Create a new controller
php artisan make:controller Api/PaymentController --api

# Create a new model
php artisan make:model Product

# Create a migration
php artisan make:migration create_products_table

# Run all pending migrations
php artisan migrate

# Rollback last migration
php artisan migrate:rollback

# Rollback all migrations
php artisan migrate:reset

# Create seeder
php artisan make:seeder ProductSeeder

# Run seeders
php artisan db:seed

# Clear application cache
php artisan cache:clear

# Clear all cache
php artisan cache:clear && php artisan config:clear

# List all routes
php artisan route:list

# Tinker (interactive shell)
php artisan tinker

# Create request validation class
php artisan make:request StoreProductRequest
```

## Troubleshooting

### Issue: "Class 'PDO' not found"

**Solution**: Enable PDO extensions in `php.ini`:
1. Open `C:\xampp\php\php.ini`
2. Find and uncomment:
   ```
   extension=pdo_mysql
   ```
3. Restart Apache

### Issue: "CORS Error" when calling from Flutter

**Solution**: The API should auto-handle CORS. If issues persist:

1. Edit `config/cors.php` (create if doesn't exist)
2. Add to allowed origins:
   ```php
   'allowed_origins' => ['*'],
   ```
3. Run: `php artisan config:cache`

### Issue: "Base path not found" or 404 errors

**Solution**: 
1. Ensure `.htaccess` file exists in `public/` folder
2. Check Apache has `mod_rewrite` enabled
3. Verify `DocumentRoot` points to `public` folder, not root

### Issue: "Database connection refused"

**Solution**:
1. Verify MySQL is running in XAMPP
2. Check DB credentials in `.env` file
3. Ensure database `vcms_db` exists in phpMyAdmin
4. Test MySQL connection:
   ```bash
   mysql -u root -p
   ```

### Issue: "Access denied for user" when running migrations

**Solution**:
1. Ensure DB_USERNAME=root and DB_PASSWORD= (empty) in .env
2. Run: `php artisan config:cache`
3. Try migration again: `php artisan migrate`

## Flutter Integration

### Get API Token

```dart
// Login request
final response = await http.post(
  Uri.parse('http://localhost/vcms-api/public/api/auth/login'),
  headers: {'Content-Type': 'application/json'},
  body: jsonEncode({
    'email': 'admin@vcms.com',
    'password': 'password',
  }),
);

final data = jsonDecode(response.body);
final token = data['token'];
```

### Use Token in Requests

```dart
final response = await http.get(
  Uri.parse('http://localhost/vcms-api/public/api/user'),
  headers: {
    'Authorization': 'Bearer $token',
    'Accept': 'application/json',
  },
);
```

## Test Data

After running seeders, use these credentials to test:

| Email | Password | Role |
|-------|----------|------|
| admin@vcms.com | password | Admin |
| desk@vcms.com | password | Front Desk |
| enforcer@vcms.com | password | Enforcer |
| user@vcms.com | password | User |

## Project Structure

```
vcms-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── ClampingController.php
│   │   │   ├── PaymentController.php
│   │   │   ├── UserController.php
│   │   │   ├── ZoneController.php
│   │   │   └── AnalyticsController.php
│   │   └── Requests/
│   └── Models/
│       ├── User.php
│       ├── Clamping.php
│       ├── Payment.php
│       ├── ParkingZone.php
│       └── ActivityLog.php
├── database/
│   ├── migrations/
│   └── seeders/
├── routes/
│   ├── api.php
│   └── web.php
├── config/
├── .env
├── composer.json
└── README.md
```

## Next Steps

1. **Create API Controllers**: Implement remaining CRUD controllers
2. **Database Seeders**: Add sample data for testing
3. **API Documentation**: Use Swagger/OpenAPI
4. **Testing**: Write unit and feature tests
5. **Admin Panel**: Create Vue.js dashboard
6. **Frontend Integration**: Connect Flutter app to API

## Support

For issues or questions:
- Check Laravel documentation: https://laravel.com/docs
- Review error logs: `storage/logs/laravel.log`
- Test API with Postman for debugging

---

**Last Updated**: January 2024
**Version**: 1.0.0
