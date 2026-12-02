<?php

$host = "localhost";
$user = "root";
$password = "kangangi";
$database = "inyah_db";
$port = 3307;

$conn = new mysqli(
    $host,
    $user,
    $password,
    $database,
    $port
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>