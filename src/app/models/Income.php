<?php

class Model_Income
{
    public static function allByUser($userId)
    {
        $stmt = Database_Connection::prepareAndExecute(
            'SELECT i.id, i.title, i.amount, i.income_date, i.category_id, c.name AS category_name
             FROM incomes i
             LEFT JOIN categories c ON c.id = i.category_id
             WHERE i.user_id = ?
             ORDER BY i.income_date DESC',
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
            'SELECT id, title, amount, income_date, category_id
             FROM incomes WHERE id = ? AND user_id = ? LIMIT 1',
            array((int)$id, (int)$userId),
            'ii'
        );

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        return $row ? $row : null;
    }

    public static function create($userId, $title, $amount, $date, $categoryId)
    {
        $stmt = Database_Connection::prepareAndExecute(
            'INSERT INTO incomes (user_id, category_id, title, amount, income_date)
             VALUES (?, ?, ?, ?, ?)',
            array((int)$userId, (int)$categoryId, $title, $amount, $date),
            'iisds'
        );

        $id = mysqli_insert_id(Database_Connection::get());
        mysqli_stmt_close($stmt);

        return $id;
    }

    public static function update($id, $userId, $title, $amount, $date, $categoryId)
    {
        $stmt = Database_Connection::prepareAndExecute(
            'UPDATE incomes
             SET title = ?, amount = ?, income_date = ?, category_id = ?
             WHERE id = ? AND user_id = ?',
            array($title, $amount, $date, (int)$categoryId, (int)$id, (int)$userId),
            'sdsiii'
        );

        $updated = mysqli_stmt_affected_rows($stmt) > 0;
        mysqli_stmt_close($stmt);

        return $updated;
    }

    public static function delete($id, $userId)
    {
        $stmt = Database_Connection::prepareAndExecute(
            'DELETE FROM incomes WHERE id = ? AND user_id = ?',
            array((int)$id, (int)$userId),
            'ii'
        );

        $deleted = mysqli_stmt_affected_rows($stmt) > 0;
        mysqli_stmt_close($stmt);

        return $deleted;
    }

    public static function totalByUser($userId)
    {
        $stmt = Database_Connection::prepareAndExecute(
            'SELECT COALESCE(SUM(amount), 0) AS total FROM incomes WHERE user_id = ?',
            array((int)$userId),
            'i'
        );

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        return (float)($row['total'] ?? 0);
    }

    public static function totalThisMonthByUser($userId)
    {
        $stmt = Database_Connection::prepareAndExecute(
            'SELECT COALESCE(SUM(amount), 0) AS total
             FROM incomes
             WHERE user_id = ?
               AND YEAR(income_date) = YEAR(CURDATE())
               AND MONTH(income_date) = MONTH(CURDATE())',
            array((int)$userId),
            'i'
        );

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        return (float)($row['total'] ?? 0);
    }
}