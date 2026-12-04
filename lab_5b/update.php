<?php
session_start();
if (!isset($_SESSION["matric"])) 
{
    header("Location: login.php");
    exit;
}

require_once "Database.php";

$matricParam = $_GET["matric"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") 
{
    $matric = trim($_POST["matric"] ?? "");
    $name = trim($_POST["name"] ?? "");
    $role = trim($_POST["role"] ?? "");

    $stmt = $conn->prepare("UPDATE users SET name = ?, role = ? WHERE matric = ?");
    $stmt->bind_param("sss", $name, $role, $matric);
    $stmt->execute();
    $stmt->close();

    header("Location: users.php");
    exit;
}

$stmt = $conn->prepare("SELECT matric, name, role FROM users WHERE matric = ?");
$stmt->bind_param("s", $matricParam);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) 
{
    header("Location: users.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User</title>
</head>
<body>
    <h1>Update User</h1>

    <form method="POST" action="">
        <table>
            <tr>
                <td><label for="matric">Matric</label></td>
                <td><input type="text" id="matric" name="matric" value="<?php echo htmlspecialchars($user["matric"]); ?>" readonly></td>
            </tr>
            <tr>
                <td><label for="name">Name</label></td>
                <td><input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user["name"]); ?>" required></td>
            </tr>
            <tr>
                <td><label for="role">Access Level</label></td>
                <td><input type="text" id="role" name="role" value="<?php echo htmlspecialchars($user["role"]); ?>" required></td>
            </tr>
            <tr>
                <td><button type="submit">Update</button></td>
                <td><a href="users.php">Cancel</a></td>
            </tr>
        </table>
    </form>
</body>
</html>