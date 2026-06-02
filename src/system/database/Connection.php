<?php

class Database_Connection
{
    private static $conn = null;

    public static function init($config)
    {
        if (self::$conn instanceof mysqli) return;

        self::$conn = mysqli_connect($config['host'], $config['username'], $config['password'], $config['database'], (int)$config['port']);
        if (!self::$conn) throw new RuntimeException('DB connection failed: ' . mysqli_connect_error());

        mysqli_set_charset(self::$conn, isset($config['charset']) ? $config['charset'] : 'utf8mb4');
    }

    public static function get()
    {
        if (!(self::$conn instanceof mysqli)) throw new RuntimeException('Database not initialized.');
        return self::$conn;
    }

    public static function prepareAndExecute($sql, $params = array(), $types = '')
    {
        $stmt = mysqli_prepare(self::get(), $sql);
        if (!$stmt) throw new RuntimeException('Prepare failed: ' . mysqli_error(self::get()));

        if (!empty($params)) {
            if ($types === '') $types = str_repeat('s', count($params));
            $bind = array($types);
            foreach ($params as $i => $v) $bind[] = &$params[$i];
            call_user_func_array(array($stmt, 'bind_param'), $bind);
        }

        if (!mysqli_stmt_execute($stmt)) throw new RuntimeException('Execute failed: ' . mysqli_stmt_error($stmt));
        return $stmt;
    }
}
