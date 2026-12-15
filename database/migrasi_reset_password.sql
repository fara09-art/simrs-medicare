-- Kolom token lupa password SIMRS MediCare
ALTER TABLE users ADD COLUMN reset_token VARCHAR(255) NULL;
ALTER TABLE users ADD COLUMN reset_expired DATETIME NULL;
