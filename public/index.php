<?php
// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Strict');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Autoloader
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../core/' . $class . '.php',
        __DIR__ . '/../app/controllers/' . $class . '.php',
        __DIR__ . '/../app/models/' . $class . '.php',
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// Load helpers
require_once __DIR__ . '/../core/Helpers.php';

// Initialize router
$router = new Router();

// Load routes
require_once __DIR__ . '/../routes.php';

// Dispatch
try {
    $router->dispatch();
} catch (Exception $e) {
    logError($e->getMessage(), ['trace' => $e->getTraceAsString()]);
    http_response_code(500);
    echo "An error occurred. Please try again later.";
}
