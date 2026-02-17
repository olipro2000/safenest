-- Reset admin account
UPDATE users SET failed_login_attempts = 0, is_active = 1 WHERE username = 'admin';

-- If admin doesn't exist, create it
INSERT IGNORE INTO users (username, email, password, full_name, role, is_active) 
VALUES ('admin', 'admin@safenest.rw', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'super_admin', 1);

-- Verify
SELECT username, email, role, is_active, failed_login_attempts FROM users WHERE username = 'admin';
