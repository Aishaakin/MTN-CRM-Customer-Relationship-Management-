<?php
// File: generate_password.php
// Use this to generate password hashes

$password = 'password123'; // The password you want to hash
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

echo "<h2>Password Hash Generator</h2>";
echo "Plain text password: <strong>" . $password . "</strong><br>";
echo "Hashed password: <strong>" . $hashed_password . "</strong><br><br>";

echo "Copy this hash and update it in your database:<br>";
echo "<textarea style='width: 500px; height: 60px;'>" . $hashed_password . "</textarea>";

// Also show the SQL command to update it
echo "<br><br>SQL command to update password:<br>";
echo "<textarea style='width: 500px; height: 80px;'>";
echo "UPDATE users SET password = '" . $hashed_password . "' WHERE username = 'admin';";
echo "</textarea>";
?>