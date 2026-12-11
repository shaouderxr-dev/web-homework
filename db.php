<?php
// Implemented by: CHOUDER ACHREF ABDELDJALIL (worked alone, could not find partners)
// Shared database connection (WAMP/XAMPP default settings)
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli("localhost", "root", "", "attendance");
if ($conn->connect_error) {
    die("Connection failed. Run init.php first.");
}
