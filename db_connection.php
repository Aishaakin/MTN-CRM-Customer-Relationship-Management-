<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mtn_crm";

// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check if the connection failed
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>