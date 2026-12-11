<?php
// Implemented by: CHOUDER ACHREF ABDELDJALIL
session_start();
$_SESSION = [];
session_destroy();
header("Location: login.php");
exit;
