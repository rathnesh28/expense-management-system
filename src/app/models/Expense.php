<?php

class Model_Expense
{
    public static function allByUser($userId)
    {
        $stmt = Database_Connection::prepareAndExecute(
            'SELECT e.id, e.title, e.amount, e.expense_date, e.category_id, c.name AS category_name
             FROM expenses e
             LEFT JOIN categories c ON c.id = e.category_id
             WHERE e.user_id = ?
             ORDER BY e.expense_date DESC',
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
            'SELECT id, title, amount, expense_date, category_id
             FROM expenses WHERE id = ? AND user_id = ? LIMIT 1',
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
            'INSERT INTO expenses (user_id, category_id, title, amount, expense_date)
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
            'UPDATE expenses
             SET title = ?, amount = ?, expense_date = ?, category_id = ?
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
            'DELETE FROM expenses WHERE id = ? AND user_id = ?',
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
        'SELECT COALESCE(SUM(amount), 0) AS total FROM expenses WHERE user_id = ?',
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
         FROM expenses
         WHERE user_id = ?
           AND YEAR(expense_date) = YEAR(CURDATE())
           AND MONTH(expense_date) = MONTH(CURDATE())',
        array((int)$userId),
        'i'
    );

    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    return (float)($row['total'] ?? 0);
}

public static function totalsByCategory($userId)
{
    $stmt = Database_Connection::prepareAndExecute(
        'SELECT c.name AS label, COALESCE(SUM(e.amount), 0) AS total
         FROM categories c
         LEFT JOIN expenses e ON e.category_id = c.id AND e.user_id = c.user_id
         WHERE c.user_id = ?
         GROUP BY c.id, c.name
         HAVING total > 0
         ORDER BY total DESC',
        array((int)$userId),
        'i'
    );

    $result = mysqli_stmt_get_result($stmt);
    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    return $rows;
}

public static function monthlyTotals($userId, $months = 6)
{
    $stmt = Database_Connection::prepareAndExecute(
        "SELECT DATE_FORMAT(expense_date, '%Y-%m') AS month_key,
                DATE_FORMAT(expense_date, '%b %Y') AS label,
                COALESCE(SUM(amount), 0) AS total
         FROM expenses
         WHERE user_id = ?
           AND expense_date >= DATE_SUB(CURDATE(), INTERVAL ? MONTH)
         GROUP BY month_key, label
         ORDER BY month_key ASC",
        array((int)$userId, (int)$months),
        'ii'
    );

    $result = mysqli_stmt_get_result($stmt);
    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    return $rows;
}
}
