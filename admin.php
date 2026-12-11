<?php
// Implemented by: CHOUDER ACHREF ABDELDJALIL (worked alone, could not find partners)
// Home page of the Administrator role
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Administrator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Administrator page</h1>
    <p>Welcome, <?= htmlspecialchars($_SESSION["username"]) ?></p>
    <p><a href="logout.php">Log out</a></p>
</body>
</html>
