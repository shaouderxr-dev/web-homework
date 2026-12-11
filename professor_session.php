<?php
// Implemented by: CHOUDER ACHREF ABDELDJALIL (worked alone, could not find partners)
// TD4 - Exercise 5: only authenticated professors can access this page
session_start();

// Not authenticated: go to the login page
if (!isset($_SESSION["user_id"], $_SESSION["username"], $_SESSION["role"])) {
    header("Location: login.php");
    exit;
}

// Authenticated but not a professor: access denied
if ($_SESSION["role"] !== "prof") {
    header("Location: " . ($_SESSION["role"] === "admin" ? "admin.php" : "student.php"));
    exit;
}

// Load the students with the attendance already saved for today
require "db.php";
$today = date("Y-m-d");
$stmt = $conn->prepare("SELECT s.student_id, s.last_name, s.first_name, a.present, a.participated
    FROM student s
    LEFT JOIN attendance_record a ON a.student_id = s.student_id AND a.session_date = ?
    ORDER BY s.student_id");
$stmt->bind_param("s", $today);
$stmt->execute();
$students = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Session management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Session of <?= $today ?></h1>
    <p>Professor: <?= htmlspecialchars($_SESSION["username"]) ?> | <a href="logout.php">Log out</a></p>

    <table id="attendanceTable">
        <thead>
            <tr><th>Last name</th><th>First name</th><th>Present</th><th>Participated</th></tr>
        </thead>
        <tbody>
        <?php foreach ($students as $s): ?>
            <tr data-id="<?= (int)$s["student_id"] ?>">
                <td><?= htmlspecialchars($s["last_name"]) ?></td>
                <td><?= htmlspecialchars($s["first_name"]) ?></td>
                <td><input type="checkbox" class="present" <?= $s["present"] ? "checked" : "" ?>></td>
                <td><input type="checkbox" class="participated" <?= $s["participated"] ? "checked" : "" ?>></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <button type="button" id="saveBtn">Save attendance</button>
    <p id="saveMessage"></p>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="attendance.js"></script>
</body>
</html>
