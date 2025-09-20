<?php
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_id = $_POST['customer_id'];
    $type = $_POST['interaction_type'];
    $description = $_POST['description'];
    $resolved = isset($_POST['resolved']) ? 1 : 0;
    $current_date = date('Y-m-d H:i:s'); // Gets the current date and time

    $sql = "INSERT INTO interactions (customer_id, interaction_date, interaction_type, description, resolved)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssi", $customer_id, $current_date, $type, $description, $resolved);

    if ($stmt->execute()) {
        // Success! Redirect back to the customer's details page.
        header("Location: view_customer.php?id=" . $customer_id . "&msg=added");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>