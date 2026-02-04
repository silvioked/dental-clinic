-- Run this ONCE in phpMyAdmin (select database: dental_clinic) if you
-- already have the database from the old PHP app. This tells Laravel
-- the migrations have run so it won't try to create tables again.

-- Create Laravel's migrations table
CREATE TABLE IF NOT EXISTS migrations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    migration VARCHAR(255) NOT NULL,
    batch INT NOT NULL
);

-- Mark all Laravel migrations as already run (batch 1). Safe to run more than once.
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
