# QuickMarket 180

A Swiggy-like multi-vendor starter (Food, Grocery, Kitchen Essentials, Home Decor, Pet Care) with **Admin / Vendor / Customer / Delivery** panels.

## How to run

1. Create DB & tables:
   ```sql
   SOURCE sql/schema.sql;
   ```

2. Update `config/db.php` with your MySQL credentials.

3. Point your PHP server (Apache/Nginx or PHP's built-in) to the project root and make `/api/index.php` available at `/api/*`.

   For a quick start with PHP built-in server:
   ```bash
   php -S 0.0.0.0:8080 -t public
   ```
   Then add a simple router in `public/.htaccess` or run from root with a router script.

4. Create an admin:
   ```bash
   curl -X POST http://localhost:8080/api/auth/register -H "Content-Type: application/json" -d '{"name":"Admin","email":"admin@example.com","password":"admin123","role":"admin"}'
   ```

5. Sign in to get a JWT:
   ```bash
   curl -X POST http://localhost:8080/api/auth/login -H "Content-Type: application/json" -d '{"email":"admin@example.com","password":"admin123"}'
   ```

6. Use the token in `Authorization: Bearer <token>` header for protected endpoints.

## Note
- This is a starter. Add validation, rate-limits, file uploads, payments, etc., as needed.
- Change `JWT_SECRET` in `api/lib/jwt.php` before production.
