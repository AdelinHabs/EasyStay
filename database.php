<?php
$host = "sql108.infinityfree.com";
$user = "if0_40243594";
$password = "";
$database = "if0_40243594_easystaydb";

// Create connection
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
