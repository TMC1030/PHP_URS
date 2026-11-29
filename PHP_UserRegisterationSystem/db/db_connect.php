<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "users";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

//For understanding unique symbol
$conn->set_charset("utf8mb4");

?>