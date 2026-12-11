<?php
// Implemented by: CHOUDER ACHREF ABDELDJALIL (worked alone, could not find partners)
// TD3 - Exercise 7: server side of the AJAX request
session_start();
header("Content-Type: application/json");

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "prof") {
    http_response_code(403);
    echo json_encode(["success" => false, "message" => "Access denied."]);
    exit;
}

$records = $_POST["records"] ?? [];
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !is_array($records) || count($records) === 0) {
    echo json_encode(["success" => false, "message" => "No data received."]);
    exit;
}

require "db.php";
$today = date("Y-m-d");
$stmt = $conn->prepare("REPLACE INTO attendance_record (student_id, session_date, present, participated) VALUES (?, ?, ?, ?)");

foreach ($records as $r) {
    $id = (int)($r["id"] ?? 0);
    $present = !empty($r["present"]) ? 1 : 0;
    $participated = ($present && !empty($r["participated"])) ? 1 : 0;
    $stmt->bind_param("isii", $id, $today, $present, $participated);
    if (!$stmt->execute()) {
        echo json_encode(["success" => false, "message" => "Database error."]);
        exit;
    }
}

echo json_encode(["success" => true, "message" => "Attendance saved."]);
