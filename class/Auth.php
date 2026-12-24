
<?php

class Auth
{
    public static function startSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function login($id_user)
    {
        self::startSession();

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id_user' => $id_user
        ];
    }

    public static function check()
    {
        self::startSession();

        return isset($_SESSION['user']);
    }

    public static function userId()
    {
        self::startSession();

        return $_SESSION['user']['id_user'] ?? null;
    }

    public static function logout()
    {
        self::startSession();

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }
}
