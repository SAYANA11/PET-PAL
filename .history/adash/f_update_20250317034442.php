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

    // Handle actions: Complete, Cancel, Start, Extend (Active + extend end_date)
    if ($action === 'Complete' || $action === 'Cancel' || $action === 'Start' || $action === 'Extend') {
        $status = '';
        $updateEndDate = false;

        if ($action === 'Complete') {
            $status = 'Complete';
        } elseif ($action === 'Cancel') {
            $status = 'Canceled';
        } elseif ($action === 'Start') {
            $status = 'Active'; // Set to Active when starting the boarding process
        } elseif ($action === 'Extend') {
            // If the user clicks "Extend", change status to Active and extend end_date by one day
            $status = 'Active';
            $updateEndDate = true; // Set flag to update end_date
        }

        // Prepare the SQL query to update the status
        $query = "UPDATE fosterapplication SET status = ?";

        // If the status is Extend (Active), extend the end date by one day and set time to 10:00 AM
        if ($updateEndDate) {
            $query .= ", end_date = DATE_ADD(CURDATE(), INTERVAL 1 DAY), time(end_date) = '10:00:00'";
        }

        $query .= " WHERE id = ?";

        // Prepare and execute the query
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
