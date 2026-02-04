# Dental Clinic – Laravel Setup

This project has been converted to **Laravel 11** for stronger security (CSRF, validation, authentication, authorization) and maintainability.

## Security improvements

- **CSRF protection** on all POST requests
- **Form request validation** with clear error messages
- **Laravel authentication** (session-based, secure cookies)
- **Role-based access** (Admin vs Patient) via middleware
- **Prepared statements** via Eloquent (no raw SQL injection risk)
- **Password hashing** with bcrypt

## Requirements

- PHP 8.2+
- Composer
- MySQL 5.7+ or MariaDB
- Apache with `mod_rewrite` (XAMPP) or use `php artisan serve`

## Installation

### 1. Install dependencies

```bash
cd c:\xampp\htdocs\dental-clinic
composer install
```

### 2. Environment

```bash
copy .env.example .env
php artisan key:generate
```

Edit `.env` and set:

- `APP_URL` – e.g. `http://localhost/dental-clinic/public` (see step 4)
- `DB_DATABASE=dental_clinic`
- `DB_USERNAME=root`
- `DB_PASSWORD=` (or your MySQL password)

### 3. Database

**Option A – You already have the database (existing data)**

1. In **phpMyAdmin**, select the `dental_clinic` database and open the **SQL** tab.
2. **Paste this SQL** into the query box (do **not** type the file path—phpMyAdmin needs the actual SQL). Click **Go**.
   - Or use the **Import** tab, choose file `database/existing_db_baseline.sql`, then click **Go**.

```sql
CREATE TABLE IF NOT EXISTS migrations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    migration VARCHAR(255) NOT NULL,
    batch INT NOT NULL
);
INSERT INTO migrations (migration, batch)
SELECT '0001_01_01_000000_create_users_table', 1 WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '0001_01_01_000000_create_users_table');
INSERT INTO migrations (migration, batch)
SELECT '0001_01_01_000001_create_dentists_table', 1 WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '0001_01_01_000001_create_dentists_table');
INSERT INTO migrations (migration, batch)
SELECT '0001_01_01_000002_create_services_table', 1 WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '0001_01_01_000002_create_services_table');
INSERT INTO migrations (migration, batch)
SELECT '0001_01_01_000003_create_clinic_hours_table', 1 WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '0001_01_01_000003_create_clinic_hours_table');
INSERT INTO migrations (migration, batch)
SELECT '0001_01_01_000004_create_appointments_table', 1 WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '0001_01_01_000004_create_appointments_table');
```

   This creates Laravel’s `migrations` table and marks all migrations as run so Laravel won’t try to create tables again.
3. Then in your project folder run:

   ```bash
   php artisan db:seed
   ```

   The seeder will create the admin user if it doesn’t exist and add sample dentists/services/clinic hours only if those tables are empty. Your existing appointments and users are left as-is.

**Option B – New database (fresh install)**

```bash
php artisan migrate
php artisan db:seed
```

### 4. Web server

**Option A – Point document root to `public` (XAMPP)**

- In XAMPP, set the vhost or htdocs path so the document root is:  
  `c:\xampp\htdocs\dental-clinic\public`
- Then use: `http://localhost/` (or your vhost URL).

**Option B – Development server**

```bash
php artisan serve
```

Then open: `http://127.0.0.1:8000`

### 5. Storage (optional)

```bash
php artisan storage:link
```

Only needed if you add file uploads later.

## Default login

- **Admin:** `admin@clinic.com` / `admin123`  
  Change this password in production.

If you used an **existing database**, the admin row may have an old password hash and login will fail. Reset it with:

```bash
php artisan dental:reset-admin-password
```

Then log in with `admin@clinic.com` / `admin123`. (Use `--password=yourpassword` to set a different password.)

## Old PHP files

The previous structure (`admin/`, `user/`, `auth/`, `includes/`, etc.) is still in the project. After you confirm the Laravel app works:

1. Point your web server only at `public/` (Laravel).
2. When you no longer need the old app, you can remove:  
   `admin/`, `auth/`, `config/` (old PHP config), `includes/`, `user/`, `index.php` (root), `setup.php`, and keep `sql/` only as reference if needed.

## Laravel routes (summary)

| Role   | Area   | Main routes                          |
|--------|--------|--------------------------------------|
| Guest  | Auth   | `/login`, `/register`, `/logout`     |
| Patient| User   | `/user/dashboard`, `/user/book`, `/user/appointments` |
| Admin  | Admin  | `/admin/dashboard`, `/admin/appointments`, `/admin/dentists`, `/admin/services`, `/admin/schedule`, `/admin/users` |

All state-changing actions use **POST** with CSRF tokens.
