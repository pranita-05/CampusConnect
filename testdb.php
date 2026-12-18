<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>CampusConnect Database Test</h2>";

$host = "localhost";
$username = "root";
$password = "";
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
    die("<h3 style='color:red;'>DATABASE CONNECTION FAILED!</h3>" .
        $conn->connect_error);
}

$conn->set_charset("utf8mb4");

echo "<h3 style='color:green;'>DATABASE CONNECTED SUCCESSFULLY!</h3>";

$result = $conn->query("SHOW TABLES");

echo "<h3>Available Tables:</h3>";

while ($row = $result->fetch_array()) {
    echo $row[0] . "<br>";
}

$conn->close();

?>
