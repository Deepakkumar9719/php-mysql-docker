<?php

require_once __DIR__ . "/db.php";

$conn = getConnection();

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Invalid user ID.");
}

try {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");

    $stmt->execute([
        ":id" => $id
    ]);

    if ($stmt->rowCount() > 0) {
        header("Location: users.php");
        exit;
    }

    die("User not found.");
} catch (PDOException $e) {
    error_log($e->getMessage());

    die("Unable to delete user.");
}
