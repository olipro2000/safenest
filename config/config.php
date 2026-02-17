<?php
// Production Configuration
return [
    'app' => [
        'name' => 'Safe Nest Family',
        'env' => 'production', // development, production
        'debug' => false,
        'url' => 'https://safenestfamily.rw',
    ],
    
    'security' => [
        'encryption_key' => 'CHANGE-THIS-TO-RANDOM-32-CHAR-KEY',
        'session_lifetime' => 120, // minutes
        'max_login_attempts' => 5,
    ],
    
    'database' => [
        'host' => 'localhost',
        'dbname' => 'safe_nest_db',
        'username' => 'your_db_user',
        'password' => 'your_db_password',
        'charset' => 'utf8mb4',
    ],
    
    'mail' => [
        'from_email' => 'noreply@safenestfamily.rw',
        'from_name' => 'Safe Nest Family',
        'admin_email' => 'admin@safenestfamily.rw',
    ],
];
