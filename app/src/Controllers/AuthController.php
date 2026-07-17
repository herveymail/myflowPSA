<?php
class AuthController {
    public static function login() {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (Auth::attempt($_POST['email'] ?? '', $_POST['password'] ?? '')) {
                header('Location: /'); return;
            }
            $error = 'Invalid email or password.';
        }
        include __DIR__ . '/../Views/login.php';
    }
    public static function logout() { Auth::logout(); header('Location: /login'); }
}
