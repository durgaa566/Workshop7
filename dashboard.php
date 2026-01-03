<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$theme = $_COOKIE['theme'] ?? 'light';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-color: <?= $theme === 'dark' ? '#000' : '#fff' ?>;
            color: <?= $theme === 'dark' ? '#fff' : '#000' ?>;
        }
    </style>
</head>
<body>

<h2>Welcome, <?= $_SESSION['student_name']; ?></h2>

<a href="dashboard.php">Dashboard</a>
<a href="preference.php">Theme</a>
<a href="logout.php">Logout</a>

<p>This is your dashboard.</p>

</body>
</html>
