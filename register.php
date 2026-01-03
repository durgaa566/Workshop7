<?php
require_once "db.php";

if (isset($_POST['register'])) {
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $pdo->prepare(
        "INSERT INTO students (student_id, name, password_hash)
         VALUES (?, ?, ?)"
    );
    if ($stmt->execute([$student_id, $name, $password])) {
        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Register</h2>
<form method="post">
    Student ID:
    <input type="text" name="student_id" required>

    Name:
    <input type="text" name="name" required>

    Password:
    <input type="password" name="password" required>

    <button name="register">Register</button>
</form>
</body>
</html>
