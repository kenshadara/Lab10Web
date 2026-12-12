
<?php

class Auth
{
    // MEMERIKSA STATUS LOGIN
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    // MENGAMBIL DATA USER
    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    // MEMBATASI AKSES PENGGUNA
    public static function requireLogin()
    {
        if (!self::check()) {
            header("Location: /lab10_php_oop/auth/login");
            exit;
        }
    }

    // MEMERIKSA HAK AKSES ROLE
    public static function requireRole($role)
    {
        self::requireLogin();

        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}

?>
