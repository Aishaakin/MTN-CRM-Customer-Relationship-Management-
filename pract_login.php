<?php
session_start();
if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
include 'db_connection.php';
$login_error = "";

if ($_SERVER["REQUEST_METHOD"] == POST) {
    $input_username = $_POST['username'];
    $input_password = $_POST['password'];

$sql = "SELECT user_id, username, password, full_name FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $input_username);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 1) {
    $user = $result->fetch_assoc();
    $stored_hashed_password = $user['password'];

  if (password_verify($input_password, $stored_hashed_password)) {
            // Password is correct! Log the user in.
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['full_name'] = $user['full_name'];
            header("Location: dashboard.php");
            exit();
        } else {
            $login_error = "Invalid username or password";
        }
    }
    $stmt->close();
}
$conn->close();
?>