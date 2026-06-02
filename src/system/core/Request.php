<?php

class Core_Request
{
    public static function method()
    {
        return strtoupper(isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET');
    }

    public static function uri()
    {
        if (!empty($_GET['route'])) {
            return '/' . trim((string)$_GET['route'], '/');
        }

        $uri = parse_url(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/', PHP_URL_PATH);
        if (!$uri) $uri = '/';

        if ($uri === '' || $uri === '/index.php') return '/';

        return '/' . trim($uri, '/');
    }

    public static function input($key, $default = null)
    {
        if (isset($_POST[$key])) return $_POST[$key];
        if (isset($_GET[$key])) return $_GET[$key];
        return $default;
    }

    public static function only($keys)
    {
        $out = array();
        foreach ($keys as $key) $out[$key] = self::input($key);
        return $out;
    }
}
