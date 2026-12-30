<?php

use PHPUnit\Framework\TestCase;

class DatabaseConnectionTest extends TestCase
{
    public function testDatabaseConnection(): void
    {
        $host = getenv('DB_HOST') ?: 'db';
        $dbname = getenv('DB_NAME') ?: 'php_mysql_test_db';
        $username = getenv('DB_USER') ?: 'php_app_user';
        $password = getenv('DB_PASSWORD') ?: '';

        $pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $username,
            $password
        );

        $this->assertInstanceOf(PDO::class, $pdo);

        $this->assertEquals(
            $dbname,
            $pdo->query('SELECT DATABASE()')->fetchColumn()
        );
    }
}
