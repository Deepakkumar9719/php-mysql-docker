<?php

require_once __DIR__ . "/db.php";

$conn = getConnection();


// Fetch all users
$sql = "SELECT id, name, email, created_at FROM users ORDER BY id DESC";

$stmt = $conn->query($sql);

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Users</title>
</head>

<body>

    <h1>Registered Users dk</h1>

    <p>
        <a href="register.php">Register New User</a>
    </p>

    <?php if (count($users) > 0) : ?>
        <table border="1" cellpadding="10" cellspacing="0">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($users as $user) : ?>
                    <tr>

                        <td>
                            <?php echo htmlspecialchars((string) $user["id"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($user["name"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($user["email"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($user["created_at"]); ?>
                        </td>

                        <td>
                            <a href="edit.php?id=<?php echo (int) $user["id"]; ?>">
                                Edit
                            </a>

                            |

                            <a
                                href="delete.php?id=<?php echo (int) $user["id"]; ?>"
                                onclick="return confirm('Are you sure you want to delete this user?');"
                            >
                                Delete
                            </a>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php else : ?>
        <p>No users found.</p>

    <?php endif; ?>

</body>

</html>
