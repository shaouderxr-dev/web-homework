<?php
// Implemented by: CHOUDER ACHREF ABDELDJALIL (worked alone, could not find partners)
// Creates the database, the tables and some test data. Safe to run several times.
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli("localhost", "root", "");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function run($conn, $sql) {
    if (!$conn->query($sql)) {
        die("Error: " . $conn->error);
    }
}

run($conn, "CREATE DATABASE IF NOT EXISTS attendance");
$conn->select_db("attendance");

run($conn, "CREATE TABLE IF NOT EXISTS user_account (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    role ENUM('student','prof','admin') NOT NULL
)");

run($conn, "CREATE TABLE IF NOT EXISTS student (
    student_id INT PRIMARY KEY,
    last_name VARCHAR(50) NOT NULL,
    first_name VARCHAR(50) NOT NULL
)");

run($conn, "CREATE TABLE IF NOT EXISTS attendance_record (
    student_id INT NOT NULL,
    session_date DATE NOT NULL,
    present TINYINT(1) NOT NULL,
    participated TINYINT(1) NOT NULL,
    PRIMARY KEY (student_id, session_date)
)");

// Test accounts, password: test1234
$hash = password_hash("test1234", PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT IGNORE INTO user_account (username, password, email, role) VALUES (?, ?, ?, ?)");
foreach ([["prof1", "prof"], ["student1", "student"], ["admin1", "admin"]] as $u) {
    $email = $u[0] . "@example.com";
    $stmt->bind_param("ssss", $u[0], $hash, $email, $u[1]);
    $stmt->execute();
}

run($conn, "INSERT IGNORE INTO student VALUES
    (1, 'Benali', 'Sara'), (2, 'Haddad', 'Yacine'), (3, 'Mansouri', 'Lina')");

echo "Database, tables and test accounts are ready. <a href='login.php'>Go to login</a>";
