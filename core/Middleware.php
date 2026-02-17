<?php
class Middleware {
    public static function auth() {
        if (!Auth::check()) {
            setFlash('error', 'Please login to continue');
            redirect('/login');
        }
    }

    public static function guest() {
        if (Auth::check()) {
            redirect('/admin');
        }
    }

    public static function role($roles) {
        self::auth();
        
        if (!Auth::hasRole($roles)) {
            http_response_code(403);
            die('Access Denied');
        }
    }
}
