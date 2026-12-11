<?php
// Implemented by: CHOUDER ACHREF ABDELDJALIL (worked alone, could not find partners)
// Home page of the Student role
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "student") {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Student page</h1>
    <p>Welcome, <?= htmlspecialchars($_SESSION["username"]) ?></p>
    <p><a href="logout.php">Log out</a></p>
</body>
</html>
