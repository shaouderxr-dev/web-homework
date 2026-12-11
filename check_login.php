<?php
// Implemented by: CHOUDER ACHREF ABDELDJALIL (worked alone, could not find partners)
// TD4 - Exercise 4: authentication with PHP sessions
require "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

// Extract the submitted data
$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";

// Search for the user (prepared statement against SQL injection)
$stmt = $conn->prepare("SELECT user_id, username, password, role FROM user_account WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Verify the password against the stored hash
if ($user && password_verify($password, $user["password"])) {
    session_start();
    session_regenerate_id(true);

    $_SESSION["user_id"]  = $user["user_id"];
    $_SESSION["username"] = $user["username"];
    $_SESSION["role"]     = $user["role"];

    // Redirect according to the role
    $pages = ["student" => "student.php", "prof" => "professor.php", "admin" => "admin.php"];
    header("Location: " . $pages[$user["role"]]);
    exit;
}

header("Location: login.php?error=1");
exit;
