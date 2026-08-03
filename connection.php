<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "simple_auth";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

echo "Connection Successful";
?>