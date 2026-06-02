<?php

class Model_Category
{
    public static function allByUser($userId)
    {
        $stmt = Database_Connection::prepareAndExecute(
            'SELECT id, name, created_at FROM categories WHERE user_id = ? ORDER BY name ASC',
            array((int)$userId),
            'i'
        );

        $result = mysqli_stmt_get_result($stmt);
        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
        mysqli_stmt_close($stmt);

        return $rows;
    }

    public static function findById($id, $userId)
    {
        $stmt = Database_Connection::prepareAndExecute(
            'SELECT id, name FROM categories WHERE id = ? AND user_id = ? LIMIT 1',
            array((int)$id, (int)$userId),
            'ii'
        );

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        return $row ? $row : null;
    }

    public static function create($userId, $name)
    {
        $stmt = Database_Connection::prepareAndExecute(
            'INSERT INTO categories (user_id, name) VALUES (?, ?)',
            array((int)$userId, $name),
            'is'
        );

        $id = mysqli_insert_id(Database_Connection::get());
        mysqli_stmt_close($stmt);

        return array(
            'id' => $id,
            'name' => $name,
        );
    }

    public static function delete($id, $userId)
    {
        $stmt = Database_Connection::prepareAndExecute(
            'DELETE FROM categories WHERE id = ? AND user_id = ?',
            array((int)$id, (int)$userId),
            'ii'
        );

        $deleted = mysqli_stmt_affected_rows($stmt) > 0;
        mysqli_stmt_close($stmt);

        return $deleted;
    }

    public static function countByUser($userId)
    {
        $stmt = Database_Connection::prepareAndExecute(
            'SELECT COUNT(*) AS total FROM categories WHERE user_id = ?',
            array((int)$userId),
            'i'
        );

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        return (int)($row['total'] ?? 0);
    }
}