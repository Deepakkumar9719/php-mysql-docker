<?php

// $host = getenv("DB_HOST") ?: "localhost";
// $dbname = "php_mysql_docker_db";
// $username = "root";
// $password = "";
// $host = getenv("DB_HOST") ?: "localhost";
// $dbname = getenv("DB_NAME") ?: "php_mysql_docker_db";
// $username = getenv("DB_USER") ?: "root";
// $password = getenv("DB_PASSWORD") ?: "";

// try {
//     $conn = new PDO(
//         "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
//         $username,
//         $password
//     );

//     $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// } catch (PDOException $e) {
//     error_log($e->getMessage());

//     die("Database connection failed.");
// }

function getConnection(): PDO
{
    static $conn = null;

    if ($conn instanceof PDO) {
        return $conn;
    }

    $host = getenv("DB_HOST") ?: "localhost";
    $dbname = getenv("DB_NAME") ?: "php_mysql_docker_db";
    $username = getenv("DB_USER") ?: "root";
    $password = getenv("DB_PASSWORD") ?: "";

    try {
        $conn = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $username,
            $password
        );

        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $conn;
    } catch (PDOException $e) {
        error_log($e->getMessage());

        die("Database connection failed.");
    }
}

