<?php
// Implemented by: CHOUDER ACHREF ABDELDJALIL (worked alone, could not find partners)
// Home page of the Professor role
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "prof") {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Professor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Professor page</h1>
    <p>Welcome, <?= htmlspecialchars($_SESSION["username"]) ?></p>
    <p><a href="professor_session.php">Manage the session</a></p>
    <p><a href="logout.php">Log out</a></p>
</body>
</html>
