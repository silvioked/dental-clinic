-- Fix: Add password_hash column if your users table was created without it.
-- Run in phpMyAdmin: select database dental_clinic, open SQL tab, paste and run.

USE dental_clinic;

-- Add column (ignore error if it already exists)
ALTER TABLE users ADD COLUMN password_hash VARCHAR(255) NULL;

-- If your table has a column named "password" instead, copy it then drop it:
-- UPDATE users SET password_hash = `password` WHERE password_hash IS NULL;
-- ALTER TABLE users DROP COLUMN `password`;

-- After running this, go to http://localhost/dental-clinic/setup.php to create the admin user.
-- If setup says "Admin already exists", delete the row in phpMyAdmin: DELETE FROM users WHERE email = 'admin@clinic.com'; then run setup again.
