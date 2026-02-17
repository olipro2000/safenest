<?php
class Auth {
    private static $user = null;

    public static function attempt($username, $password) {
        $userModel = new User();
        $user = $userModel->first('username', $username);

        if (!$user) {
            return false;
        }

        if (!$user['is_active']) {
            return false;
        }

        if ($user['failed_login_attempts'] >= 5) {
            return false;
        }

        if (password_verify($password, $user['password'])) {
            $userModel->update($user['id'], [
                'failed_login_attempts' => 0,
                'last_login' => date('Y-m-d H:i:s')
            ]);

            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_name'] = $user['full_name'];

            logActivity($user['id'], 'login', 'User logged in');
            return true;
        }

        $userModel->update($user['id'], [
            'failed_login_attempts' => $user['failed_login_attempts'] + 1
        ]);

        logActivity($user['id'], 'failed_login', 'Failed login attempt');
        return false;
    }

    public static function check() {
        return isset($_SESSION['user_id']);
    }

    public static function user() {
        if (self::$user === null && self::check()) {
            $userModel = new User();
            self::$user = $userModel->find($_SESSION['user_id']);
        }
        return self::$user;
    }

    public static function id() {
        return $_SESSION['user_id'] ?? null;
    }

    public static function role() {
        return $_SESSION['user_role'] ?? null;
    }

    public static function hasRole($roles) {
        if (!is_array($roles)) {
            $roles = [$roles];
        }
        return in_array(self::role(), $roles);
    }

    public static function logout() {
        if (self::check()) {
            logActivity(self::id(), 'logout', 'User logged out');
        }
        
        $_SESSION = [];
        session_destroy();
        session_start();
    }
}
