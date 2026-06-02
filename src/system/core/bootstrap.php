<?php


define('ROOT_PATH', dirname(dirname(__DIR__)));
define('SYSTEM_PATH', ROOT_PATH . '/system');
define('APP_PATH', ROOT_PATH . '/app');
define('VIEW_PATH', APP_PATH . '/views');


require_once SYSTEM_PATH . '/helpers/env.php';
define('BASE_PATH', dirname(dirname(dirname(__DIR__))));
load_env_file(BASE_PATH . '/.env');


spl_autoload_register(function ($class) {
    $map = array(
        'Core_' => SYSTEM_PATH . '/core/',
        'Router_' => SYSTEM_PATH . '/router/',
        'Database_' => SYSTEM_PATH . '/database/',
        'Functions_' => SYSTEM_PATH . '/functions/',
        'Validations_' => SYSTEM_PATH . '/validations/',
        'Middleware_' => SYSTEM_PATH . '/middleware/',
        'Dynamic_' => SYSTEM_PATH . '/dynamic/',
        'Helpers_' => SYSTEM_PATH . '/helpers/',
        'Controller_' => APP_PATH . '/controllers/',
        'Model_' => APP_PATH . '/models/',
    );

    foreach ($map as $prefix => $dir) {
        if (strpos($class, $prefix) !== 0) {
            continue;
        }

        $relative = substr($class, strlen($prefix));
        $file = $dir . $relative . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

require_once SYSTEM_PATH . '/helpers/common.php';

set_exception_handler(function ($e) {
    http_response_code(500);

    $debug = filter_var(getenv('APP_DEBUG') ?: 'true', FILTER_VALIDATE_BOOLEAN);

    if ($debug) {
        echo '<h1>Application Error</h1>';
        echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
        echo '<pre>' . htmlspecialchars($e->getFile() . ':' . $e->getLine()) . '</pre>';
    } else {
        error_log($e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
        echo '<h1>Something went wrong</h1>';
        echo '<p>Please try again later.</p>';
    }
});
