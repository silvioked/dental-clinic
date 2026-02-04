# Dental Clinic Appointment Reservation System

A role-based appointment system for dental clinics. **User (Patient)** can register, book, view, reschedule, and cancel appointments. **Admin** can manage appointments, dentists, services, clinic hours, and view summaries.

## Requirements

- XAMPP (Apache + MySQL + PHP 7.4+)
- Browser

## Setup

1. **Start XAMPP**  
   Start Apache and MySQL from the XAMPP Control Panel.

2. **Create the database**  
   - Open phpMyAdmin: http://localhost/phpmyadmin  
   - Create a new database named `dental_clinic`, or  
   - Import `sql/schema.sql` (File → Import, choose `dental-clinic/sql/schema.sql`).

   Or from command line (MySQL in PATH):
   ```bash
   mysql -u root < sql/schema.sql
   ```

3. **Create admin user**  
   In a browser, go to:
   ```
   http://localhost/dental-clinic/setup.php
   ```
   This creates the admin account **admin@clinic.com** / **admin123**.  
   Delete or rename `setup.php` after the first run.

4. **Configure base URL (optional)**  
   If the app is not at `http://localhost/dental-clinic`, edit `config/config.php` and set:
   ```php
   define('APP_URL', 'http://your-domain/your-path');
   ```

## Usage

- **Patients:** Register from the login page, then log in. Use **Book** to make an appointment (service → dentist → date → time). Use **My Appointments** to view, reschedule, or cancel.
- **Admin:** Log in with admin@clinic.com / admin123. Use the admin menu to manage appointments (approve/reschedule/cancel), dentists, services, clinic hours, and view users.

## Default data

After importing the schema you get:

- **Admin:** admin@clinic.com / admin123 (created by `setup.php`)
- **Dentists:** Dr. Sarah Chen, Dr. James Wilson, Dr. Maria Garcia
- **Services:** Check-up & Cleaning, Filling, Root Canal, Teeth Whitening, Emergency Visit
- **Clinic hours:** Mon–Fri 9:00–17:00, Sat 9:00–13:00

## Structure

- `config/` — Database and app config
- `sql/schema.sql` — Database schema and sample data
- `includes/` — Auth helpers, header/footer, availability logic
- `auth/` — Login, register, logout
- `user/` — Patient dashboard, book, my appointments, cancel
- `admin/` — Admin dashboard, appointments, dentists, services, schedule, users
- `assets/css/` — Styles

## Security notes

- Change the admin password after first login (e.g. add a “Change password” page).
- In production use HTTPS, strong DB credentials, and restrict access to `setup.php`.
