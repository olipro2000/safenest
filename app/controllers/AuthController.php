<?php
class AuthController extends Controller {
    public function showLogin() {
        Middleware::guest();
        $this->view('auth.login', ['layout' => 'auth']);
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/login');
        }

        if (!CSRF::verify($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Invalid request');
            redirect('/login');
        }

        $username = Security::sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            setFlash('error', 'Username and password are required');
            redirect('/login');
        }

        if (Auth::attempt($username, $password)) {
            redirect('/admin');
        }

        setFlash('error', 'Invalid credentials or account locked');
        redirect('/login');
    }

    public function logout() {
        Auth::logout();
        setFlash('success', 'Logged out successfully');
        redirect('/login');
    }
}
