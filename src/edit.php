<?php
require_once __DIR__ . "/db.php";

$conn = getConnection();

$message = "";
$user = null;

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Invalid user ID.");
}

// Fetch existing user
$stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute([":id" => $id]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found.");
}

// Update user
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($name === "" || $email === "") {
        $message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } else {
        try {
            $sql = "UPDATE users
                    SET name = :name, email = :email
                    WHERE id = :id";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ":name" => $name,
                ":email" => $email,
                ":id" => $id
            ]);

            header("Location: users.php");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === "23000") {
                $message = "This email address already exists.";
            } else {
                $message = "Unable to update user.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
</head>
<body>

    <h1>Edit User</h1>

    <?php if ($message !== "") : ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">

        <div>
            <label>Name:</label>
            <input
                type="text"
                name="name"
                value="<?php echo htmlspecialchars($user["name"]); ?>"
                required
            >
        </div>

        <br>

        <div>
            <label>Email:</label>
            <input
                type="email"
                name="email"
                value="<?php echo htmlspecialchars($user["email"]); ?>"
                required
            >
        </div>

        <br>

        <button type="submit">Update User</button>

    </form>

</body>
</html>
