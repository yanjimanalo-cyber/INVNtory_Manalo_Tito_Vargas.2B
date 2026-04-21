<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// DB CONFIG
$host = "sql100.infinityfree.com";
$user = "if0_41716120";
$password = "pasamadawako29";
$dbname = "if0_41716120_db_inventory";

// CONNECT
$conn = new mysqli($host, $user, $password, $dbname);

// CHECK CONNECTION
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// OPTIONAL: better encoding (recommended)
$conn->set_charset("utf8mb4");

?>