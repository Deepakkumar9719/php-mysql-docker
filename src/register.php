<?php

require_once __DIR__ . "/db.php";

$conn = getConnection();


$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($name === "" || $email === "") {
        $message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } else {
        try {
            $sql = "INSERT INTO users (name, email) VALUES (:name, :email)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ":name" => $name,
                ":email" => $email
            ]);

            // Redirect to users listing after successful registration
            header("Location: users.php");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === "23000") {
                $message = "This email address already exists.";
            } else {
                error_log($e->getMessage());
                $message = "Something went wrong while registering the user.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
</head>

<body>

    <h1>User Registration</h1>

    <?php if ($message !== "") : ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">

        <div>
            <label>Name:</label>
            <input type="text" name="name" required>
        </div>

        <br>

        <div>
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>

        <br>

        <button type="submit">Register User</button>

    </form>

    <p>
        <a href="users.php">View Users</a>
    </p>

</body>

</html>
