<?php
function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

function old($key, $default = '') {
    return $_SESSION['old'][$key] ?? $default;
}

function flash($key, $default = null) {
    if (isset($_SESSION['flash'][$key])) {
        $value = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $value;
    }
    return $default;
}

function setFlash($key, $value) {
    $_SESSION['flash'][$key] = $value;
}

function redirect($path) {
    $basePath = str_replace('/public', '', dirname($_SERVER['SCRIPT_NAME']));
    $basePath = ($basePath === '/' || $basePath === '\\') ? '' : $basePath;
    header("Location: {$basePath}{$path}");
    exit;
}

function url($path = '') {
    $basePath = str_replace('/public', '', dirname($_SERVER['SCRIPT_NAME']));
    $basePath = ($basePath === '/' || $basePath === '\\') ? '' : $basePath;
    return $basePath . $path;
}

function asset($path) {
    return url('/assets/' . ltrim($path, '/'));
}

function dd($var) {
    echo '<pre>';
    var_dump($var);
    echo '</pre>';
    die();
}

function logError($message, $context = []) {
    $logFile = __DIR__ . '/../storage/logs/error.log';
    $timestamp = date('Y-m-d H:i:s');
    $contextStr = !empty($context) ? json_encode($context) : '';
    $logMessage = "[{$timestamp}] {$message} {$contextStr}" . PHP_EOL;
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}

function logActivity($userId, $action, $details = '') {
    try {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("INSERT INTO audit_logs (user_id, action, details, ip_address, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$userId, $action, $details, $_SERVER['REMOTE_ADDR'] ?? 'unknown']);
    } catch (Exception $e) {
        logError("Failed to log activity: " . $e->getMessage());
    }
}
