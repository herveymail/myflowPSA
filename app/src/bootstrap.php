<?php
// Auto-create the first admin from env if no staff exist yet.
function forge_bootstrap(): void {
    try {
        $count = Database::one("SELECT COUNT(*) c FROM staff")['c'] ?? 0;
        if ((int)$count === 0) {
            $email = getenv('ADMIN_EMAIL') ?: 'admin@example.com';
            $pass  = getenv('ADMIN_PASSWORD') ?: 'changeme';
            $name  = getenv('ADMIN_NAME') ?: 'Administrator';
            $parts = explode(' ', $name, 2);
            Database::exec(
              "INSERT INTO staff (role_id,first_name,last_name,email,password_hash,is_admin,active)
               VALUES (1,?,?,?,?,1,1)",
              [$parts[0], $parts[1] ?? '', $email, password_hash($pass, PASSWORD_DEFAULT)]);
        }
    } catch (Throwable $e) { /* tables not migrated yet */ }
}
