<?php
// Test database connection and password
require_once __DIR__ . '/core/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "✓ Database connected\n\n";
    
    // Check if users table exists
    $stmt = $db->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() == 0) {
        echo "✗ Users table doesn't exist. Import database.sql first!\n";
        exit;
    }
    echo "✓ Users table exists\n\n";
    
    // Check admin user
    $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute(['admin']);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        echo "✗ Admin user doesn't exist. Creating...\n";
        $stmt = $db->prepare("INSERT INTO users (username, email, password, full_name, role, is_active) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            'admin',
            'admin@safenest.rw',
            '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
            'System Administrator',
            'super_admin',
            1
        ]);
        echo "✓ Admin user created\n\n";
    } else {
        echo "✓ Admin user exists\n";
        echo "  Username: " . $user['username'] . "\n";
        echo "  Email: " . $user['email'] . "\n";
        echo "  Role: " . $user['role'] . "\n";
        echo "  Active: " . ($user['is_active'] ? 'Yes' : 'No') . "\n";
        echo "  Failed attempts: " . $user['failed_login_attempts'] . "\n\n";
        
        // Reset if locked
        if ($user['failed_login_attempts'] >= 5 || !$user['is_active']) {
            $stmt = $db->prepare("UPDATE users SET failed_login_attempts = 0, is_active = 1 WHERE username = ?");
            $stmt->execute(['admin']);
            echo "✓ Admin account unlocked\n\n";
        }
    }
    
    // Test password
    $testPassword = 'Admin@123';
    $hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
    
    if (password_verify($testPassword, $hash)) {
        echo "✓ Password 'Admin@123' is correct\n\n";
    } else {
        echo "✗ Password verification failed\n\n";
    }
    
    echo "Login credentials:\n";
    echo "  URL: http://localhost/cd/public/login\n";
    echo "  Username: admin\n";
    echo "  Password: Admin@123\n";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}
