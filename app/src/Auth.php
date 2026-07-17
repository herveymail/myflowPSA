<?php
class Auth {
    public static function start(): void { if (session_status() === PHP_SESSION_NONE) session_start(); }
    public static function attempt(string $email, string $password): bool {
        $u = Database::one("SELECT * FROM staff WHERE email=? AND active=1", [$email]);
        if ($u && password_verify($password, $u['password_hash'])) {
            self::start(); $_SESSION['staff'] = ['id'=>$u['id'],'name'=>trim($u['first_name'].' '.$u['last_name']),'admin'=>$u['is_admin']];
            return true;
        }
        return false;
    }
    public static function user(): ?array { self::start(); return $_SESSION['staff'] ?? null; }
    public static function check(): bool { return self::user() !== null; }
    public static function logout(): void { self::start(); session_destroy(); }
}
