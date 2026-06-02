<?php

require_once SYSTEM_PATH . '/core/Config.php';
require_once SYSTEM_PATH . '/core/Session.php';

function config($key, $default = null)
{
    return Core_Config::get($key, $default);
}

function url($path = '')
{
    return '/' . trim($path, '/');
}

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function auth_user()
{
    return Core_Session::user();
}

function csrf_token()
{
    return Core_Session::csrfToken();
}

function csrf_field()
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}