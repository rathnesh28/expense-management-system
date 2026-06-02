<?php

class Dynamic_Fetch
{
    public static function all($table)
    {
        $allowed = array('expenses', 'users');
        if (!in_array($table, $allowed, true)) {
            throw new RuntimeException('Table not allowed.');
        }

        $sql = "SELECT * FROM {$table} ORDER BY id DESC";
        $result = mysqli_query(Database_Connection::get(), $sql);
        return $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : array();
    }
}
