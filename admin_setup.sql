-- Admin Users Table
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Default Admin (Password: InformedLensAdmin)
-- We will use PHP's password_hash() default (BCRYPT) for the hash in the application, 
-- but for this setup script, we'll insert a known hash or handle it via a PHP script to be safe.
-- For simplicity in this raw SQL, I'll use a placeholder and we can update it via a PHP setup script 
-- OR I will generate a hash for "InformedLensAdmin" now.
-- Hash for "InformedLensAdmin" (generated via `php -r "echo password_hash('InformedLensAdmin', PASSWORD_DEFAULT);"`)
-- $2y$10$Something... let's actually do this via a PHP runner to be accurate, 
-- or just insert a known hash. 
-- Let's use a PHP script to insert the admin to ensure the hash matches the server's algo.
