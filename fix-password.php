<?php
require_once __DIR__ . '/core/Database.php';

$db = Database::getInstance()->getConnection();

// Update admin password
$newHash = password_hash('Admin@123', PASSWORD_DEFAULT);
$stmt = $db->prepare("UPDATE users SET password = ?, failed_login_attempts = 0, is_active = 1 WHERE username = ?");
$stmt->execute([$newHash, 'admin']);

echo "✓ Admin password reset successfully\n\n";
echo "Login at: http://localhost/cd/public/login\n";
echo "Username: admin\n";
echo "Password: Admin@123\n";
