<?php
session_start();
include('../config/config.php');

// Check if the user is an admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
  header("Location: ../login/login.php");
  exit();
}

// Check if user_id is passed in the POST request
if (isset($_POST['user_id'])) {
    $userId = $_POST['user_id'];
    // Toggle the verify_status
    $query = "UPDATE signup SET verify_status = IF(verify_status = 1, 0, 1) WHERE user_id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param('i', $userId);

    if ($stmt->execute()) {
        echo "Success";
    } else {
        echo "Error: " . $con->error;
    }
}
?>
