# Security Checklist — Sanatan Jeevan Laravel Backend

1. **JWT Token Authentication**: Use `JwtService` (HS256 + `hash_equals` constant-time check + expiry validation) with `JWT_SECRET` set to a 64-byte random string in `.env`.
2. **Role-Based Admin Protection**:
   - Public `/api/v1/auth/register` always assigns `role = 'user'`.
   - Admin routes require **both** `JwtAuthMiddleware` and `AdminMiddleware` (`role === 'admin'`).
3. **SQL Injection Prevention**:
   - All database queries use parameterized Query Builder / Eloquent bindings (`where('email', $email)`). Never interpolate user input into `DB::raw()`.
4. **Password & Brute-Force Security**:
   - Passwords hashed with `Hash::make()` (bcrypt/argon2).
   - Login endpoints protected with `RateLimiter` (5 attempts/min per email + IP) and route-level `throttle:10,1`.
5. **File Upload Safety**:
   - Images validated strictly with `image|mimes:jpg,jpeg,png,webp|max:4096`.
   - Audio validated with `file|mimes:mp3,wav,m4a,aac|max:20480`.
   - Stored on Laravel's `public` disk with generated random filenames (never user-supplied filenames).
6. **Multi-User Isolation**:
   - `user_bookmarks`, `jap_sessions`, and `puja_bookings` all scope rows by `user_id` derived strictly from the verified JWT token — never from a request body field.
