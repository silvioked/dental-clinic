# Deploy Dental Clinic to Railway

This guide walks you through deploying the Dental Clinic Laravel app with MySQL on [Railway](https://railway.com).

## Prerequisites

- A [Railway](https://railway.com) account (GitHub login)
- This project pushed to a **GitHub** repository

---

## 1. Create a project and add MySQL

1. Go to [railway.com/new](https://railway.com/new) and create a **New Project**.
2. Click **Add Service** → **Database** → **MySQL**.
3. Wait for MySQL to deploy. Note the service name (e.g. `MySQL`). You’ll use it when setting variables.

---

## 2. Deploy the app from GitHub

1. Click **Add Service** → **GitHub Repo**.
2. Select the repo that contains this Dental Clinic project.
3. Railway will detect Laravel and build it (Nixpacks). The first deploy may fail until variables are set; that’s expected.

---

## 3. Configure the app service

### 3.1 Variables

Open your **app service** (the one from GitHub), go to **Variables**, and add the following.  
Replace `MySQL` with your actual MySQL service name if it’s different.

**Required – app**

| Variable        | Value |
|----------------|-------|
| `APP_NAME`     | `Dental Clinic` |
| `APP_ENV`      | `production` |
| `APP_DEBUG`    | `false` |
| `APP_KEY`      | Generate with `php artisan key:generate --show` locally and paste here. |
| `APP_URL`      | Leave empty for now; set after you generate a domain (e.g. `https://your-app.up.railway.app`). |
| `APP_TIMEZONE` | `UTC` |
| `APP_LOCALE`   | `en` |

**Required – database (reference your MySQL service)**

| Variable       | Value |
|---------------|-------|
| `DB_CONNECTION` | `mysql` |
| `DB_HOST`     | `${{MySQL.MYSQLHOST}}` |
| `DB_PORT`     | `${{MySQL.MYSQLPORT}}` |
| `DB_DATABASE` | `${{MySQL.MYSQLDATABASE}}` |
| `DB_USERNAME` | `${{MySQL.MYSQLUSER}}` |
| `DB_PASSWORD` | `${{MySQL.MYSQLPASSWORD}}` |

**Required – logging (so logs show in Railway)**

| Variable | Value |
|----------|--------|
| `LOG_CHANNEL` | `stderr` |

**Optional – app**

| Variable | Value |
|----------|--------|
| `SESSION_DRIVER` | `file` |
| `CACHE_STORE` | `file` |
| `SLOT_DURATION_MINUTES` | `30` |

Use the **Raw Editor** in Variables to paste multiple lines at once if you prefer.

### 3.2 Pre-deploy command (migrations + seed + cache)

1. Open your app service → **Settings**.
2. Under **Deploy**, find **Custom Build Command** (leave empty).
3. Set **Pre-Deploy Command** to:

   ```bash
   chmod +x ./railway/init-app.sh && sh ./railway/init-app.sh
   ```

4. Save. This runs migrations, seeds the database (admin user, dentists, services, clinic hours), and caches config/routes/views on each deploy.

---

## 4. Public URL and APP_URL

1. In your app service, open **Settings** → **Networking**.
2. Click **Generate Domain**. You’ll get a URL like `https://your-app.up.railway.app`.
3. In **Variables**, set:
   - `APP_URL` = `https://your-app.up.railway.app` (use your actual generated URL, no trailing slash).

4. Redeploy so the new `APP_URL` is used (e.g. **Deploy** → **Redeploy**).

---

## 5. Redeploy

Trigger a new deploy (e.g. **Deploy** → **Redeploy** or push a commit). After the Pre-Deploy command runs, the app should be live at your generated domain.

**Default admin login** (from seeder):

- **Email:** `admin@clinic.com`
- **Password:** `admin123`  

Change this in production (e.g. via profile or a one-off command).

---

## 6. Optional: Trust proxies (if redirects or URLs are wrong)

If you get redirect loops or wrong `APP_URL`/links, Laravel may need to trust Railway’s proxy. In `bootstrap/app.php`, inside the `Application::configure(...)` chain, add:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->trustProxies(at: '*');
    // ... rest of your middleware
})
```

Then redeploy.

---

## Summary checklist

- [ ] New Railway project with **MySQL** service added
- [ ] App service from **GitHub** repo
- [ ] Variables set (APP_KEY, APP_URL, DB_*, LOG_CHANNEL=stderr, etc.)
- [ ] **Pre-Deploy Command:** `chmod +x ./railway/init-app.sh && sh ./railway/init-app.sh`
- [ ] **Generate Domain** and set `APP_URL` to that URL
- [ ] Redeploy and test login at `https://your-app.up.railway.app`

For more detail, see [Railway’s Laravel guide](https://docs.railway.com/guides/laravel).
