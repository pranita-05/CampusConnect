<?php

$host = "localhost";
$username = "root";
$password = ""; // Enter your MySQL password here
$database = "campusconnect";
$port = 3306;

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database,
    $port
);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>
