<?php

class Model_User
{
    public static function findByEmail($email)
    {
        $stmt = Database_Connection::prepareAndExecute(
            'SELECT id, full_name AS name, email, password FROM users WHERE email = ? LIMIT 1',
            array($email),
            's'
        );

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        return $row ? $row : null;
    }
    public static function create($fullName, $email, $password)
{
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = Database_Connection::prepareAndExecute(
        'INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)',
        array($fullName, $email, $hash),
        'sss'
    );

    $id = mysqli_insert_id(Database_Connection::get());
    mysqli_stmt_close($stmt);

    return array(
        'id' => $id,
        'name' => $fullName,
        'email' => $email,
    );
}
}
