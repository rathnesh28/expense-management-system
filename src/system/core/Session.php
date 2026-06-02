<?php

class Core_Session
{
    public static function start()
    {
        if (session_status() === PHP_SESSION_NONE) {
            $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    
            session_set_cookie_params(array(
                'lifetime' => 0,
                'path' => '/',
                'domain' => '',
                'secure' => $secure,
                'httponly' => true,
                'samesite' => 'Lax',
            ));
    
            session_start();
        }
    }
    
    public static function set($key, $value) { $_SESSION[$key] = $value; }
    public static function get($key, $default = null) { return isset($_SESSION[$key]) ? $_SESSION[$key] : $default; }
    public static function forget($key) { unset($_SESSION[$key]); }

    public static function login($user)
    {
        self::set('auth_user', array('id' => $user['id'], 'name' => $user['name'], 'email' => $user['email']));
    }

    public static function user()
    {
        $u = self::get('auth_user');
        return is_array($u) ? $u : null;
    }

    public static function check() { return self::user() !== null; }
    public static function flash($key, $value) { $_SESSION['_flash'][$key] = $value; }
    public static function pull($key, $default = null)
    {
        $value = isset($_SESSION['_flash'][$key]) ? $_SESSION['_flash'][$key] : $default;
        unset($_SESSION['_flash'][$key]);
        return $value;
    }
    public static function csrfToken()
{
    if (!self::get('_csrf_token')) {
        self::set('_csrf_token', bin2hex(random_bytes(32)));
    }
    return self::get('_csrf_token');
}

public static function verifyCsrf($token)
{
    $stored = self::get('_csrf_token');
    if (!is_string($stored) || !is_string($token)) {
        return false;
    }
    return hash_equals($stored, $token);
}
}
