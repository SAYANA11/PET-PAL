<?php
session_start();
include('../config/config.php');
include('/../login/encryptor.php');

// Check if user is an admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    echo "Unauthorized access.";
    exit();
}

if (isset($_POST['id'], $_POST['action'])) {
    $boardingId = intval($_POST['id']);
    $action = $_POST['action'];

    if ($action === 'Complete' || $action === 'Cancel' || $action === 'Start') {
        $status = '';
        if ($action === 'Complete') {
            $status = 'Complete';
        } elseif ($action === 'Cancel') {
            $status = 'Canceled';
        } elseif ($action === 'Start') {
            $status = 'Active'; // Set to Active when starting the boarding process
        }

        $query = "UPDATE fosterapplication SET status = ? WHERE id = ?";

        if ($stmt = mysqli_prepare($con, $query)) {
            mysqli_stmt_bind_param($stmt, "si", $status, $boardingId);
            if (mysqli_stmt_execute($stmt)) {
                echo "Success";
            } else {
                echo "Error executing query: " . mysqli_error($con);
            }
            mysqli_stmt_close($stmt);
        } else {
            echo "Error preparing query.";
        }
    } else {
        echo "Invalid action.";
    }
} else {
    echo "Invalid request.";
}
?>
