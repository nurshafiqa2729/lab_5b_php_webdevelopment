<?php
session_start();
if (!isset($_SESSION["matric"])) {
    header("Location: login.php");
    exit;
}

require_once "Database.php";

$sql = "SELECT matric, name, role AS accessLevel FROM users";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users List</title>
    <style>
        table, th, td {
            border: 1px solid gray;
            padding: 3px 5px;
        }
        table {
            border: 3px double gray;
            border-spacing: 2px;
            border-collapse: collapse;
        }
    </style>
</head>
<body>
    <p>Logged in as: <strong><?php echo htmlspecialchars($_SESSION["name"]); ?></strong>

    <table>
        <thead>
            <tr>
                <th>Matric</th>
                <th>Name</th>
                <th>Level</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["matric"]); ?></td>
                    <td><?php echo htmlspecialchars($row["name"]); ?></td>
                    <td><?php echo htmlspecialchars($row["accessLevel"]); ?></td>
                    <td>
                        <a href="update.php?matric=<?php echo urlencode($row["matric"]); ?>">Update</a>
                        <a href="delete.php?matric=<?php echo urlencode($row["matric"]); ?>" onclick="return confirm('Delete this user?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>