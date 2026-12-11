<?php
// Implemented by: CHOUDER ACHREF ABDELDJALIL (worked alone, could not find partners)
session_start();
$_SESSION = [];
session_destroy();
header("Location: login.php");
exit;
