<?php

return array(
    'app' => array(
        'name' => 'Expense Management System',
        'debug' => filter_var(getenv('APP_DEBUG') ?: 'true', FILTER_VALIDATE_BOOLEAN),
        'timezone' => 'UTC',
    ),
    'database' => array(
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => (int)(getenv('DB_PORT') ?: 3306),
        'username' => getenv('DB_USER') ?: 'root',
        'password' => getenv('DB_PASS') ?: '',
        'database' => getenv('DB_NAME') ?: 'expense_db',
        'charset' => getenv('DB_CHARSET') ?: 'utf8mb4',
    ),
);