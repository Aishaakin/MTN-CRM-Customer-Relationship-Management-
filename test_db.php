<?php
echo "<h3>Testing Database Connection</h3>";

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mtn_crm";

// Try to connect without selecting database first
$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected to MySQL server successfully!<br>";

// Now try to select the database
if ($conn->select_db($dbname)) {
    echo "Database '$dbname' selected successfully!<br>";
    
    // Show list of databases
    $result = $conn->query("SHOW DATABASES");
    echo "<br>Available databases:<br>";
    while ($row = $result->fetch_array()) {
        echo "- " . $row[0] . "<br>";
    }
} else {
    echo "ERROR: Database '$dbname' does not exist!<br>";
    
    // Show what databases are available
    $result = $conn->query("SHOW DATABASES");
    echo "<br>Available databases:<br>";
    while ($row = $result->fetch_array()) {
        echo "- " . $row[0] . "<br>";
    }
}

$conn->close();
?>