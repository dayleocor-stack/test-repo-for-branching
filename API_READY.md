# VCMS API - Setup Complete ✅

## API Server Status
- **Status**: Running on `http://127.0.0.1:8000`
- **Framework**: Laravel 10.50.0
- **Database**: MySQL (vcms_db)
- **Authentication**: Laravel Sanctum (Token-based)

## Test Credentials
```
Email: admin@vcms.test
Password: password
```

## Working Endpoints

### Public Endpoints (No Auth Required)
- `POST /api/auth/login` - Login and get authentication token
- `POST /api/auth/register` - Register new user
- `GET /api/health` - Health check

### Protected Endpoints (Require Auth Token)

#### Authentication
- `POST /api/auth/logout` - Logout
- `GET /api/auth/profile` - Get user profile
- `PUT /api/auth/profile` - Update user profile

#### Clamping Records
- `GET /api/clampings` - List all clamping records
- `POST /api/clampings` - Create new clamping record
- `GET /api/clampings/{id}` - Get specific record
- `PUT /api/clampings/{id}` - Update record
- `POST /api/clampings/{id}/release` - Release clamped vehicle

#### Payments
- `GET /api/payments` - List payments
- `POST /api/payments` - Create payment
- `GET /api/payments/{id}` - Get payment details
- `POST /api/payments/{id}/confirm` - Confirm payment

#### GPS Tracking
- `POST /api/gps/track` - Record GPS location
- `GET /api/gps/history` - Get tracking history
- `GET /api/gps/latest` - Get latest location
- `GET /api/gps/team-locations` - Get team locations

## Usage Example

### Login
```bash
curl -X POST http://127.0.0.1:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@vcms.test","password":"password"}'
```

Response:
```json
{
  "message": "Login successful",
  "user": { ... },
  "token": "1|NwjTJDD2IOle6cK9i81asOXZn2qSxl7rHoHyi2Opa91504cd"
}
```

### Use Token for Protected Endpoints
```bash
curl -X GET http://127.0.0.1:8000/api/auth/profile \
  -H "Authorization: Bearer 1|NwjTJDD2IOle6cK9i81asOXZn2qSxl7rHoHyi2Opa91504cd"
```

## Database Schema

### Users Table
- id, name, email, password, role, status, phone, address, license_number, license_expiry, profile_image, is_active

### Clamping Records
- id, enforcer_id, vehicle_plate, violation_type, location, latitude, longitude, status, clamping_time, release_time

### Payments
- id, clamping_record_id, user_id, amount, status, payment_method, transaction_id, created_at

### GPS Tracks
- id, enforcer_id, latitude, longitude, accuracy, timestamp, created_at

### Teams
- id, name, team_lead_id, description, is_active, created_at

## Test Users Created
1. **Admin**: admin@vcms.test (role: admin)
2. **Enforcer**: enforcer@vcms.test (role: enforcer)
3. **Front Desk**: frontdesk@vcms.test (role: front_desk)

All use password: `password`

## Next Steps
- [ ] Update Flutter app to point to API URL
- [ ] Test API endpoints from Flutter app
- [ ] Create UI screens for mobile app
- [ ] Set up PayMongo integration
- [ ] Configure Firebase notifications
