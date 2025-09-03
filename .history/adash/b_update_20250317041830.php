<?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');

// Check if user is an admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    echo "Unauthorized access.";
    exit();
}

if (isset($_POST['id'], $_POST['action'])) {
    $boardingId = intval($_POST['id']);
    $action = $_POST['action'];

    if ($action === 'Complete' || $action === 'Cancel' || $action === 'Start' || $action === 'Extend') {
        $status = '';
        $total_price = null;
        $updateEndDate = false;

        if ($action === 'Complete') {
            $status = 'Complete';
            $total_price = 0;  // Set total_price to 0 when marking as complete
        } elseif ($action === 'Cancel') {
            // When canceling, delete the boarding application
            $query = "DELETE FROM boardingapplicants WHERE id = ?";

            if ($stmt = mysqli_prepare($con, $query)) {
                mysqli_stmt_bind_param($stmt, "i", $boardingId);
                if (mysqli_stmt_execute($stmt)) {
                    echo "Success: Application has been deleted.";
                } else {
                    echo "Error deleting application: " . mysqli_error($con);
                }
                mysqli_stmt_close($stmt);
            } else {
                echo "Error preparing query.";
            }
            exit; // Exit here to prevent further code execution if cancelled
        } elseif ($action === 'Start') {
            $status = 'Active'; // Set to Active when starting the boarding process
            $total_price = 0;    // Reset total_price to 0
        } elseif ($action === 'Extend') {
            $status = 'Active';
            $updateEndDate = true; // Flag to update end_date and total_price

            // Get price_per_day from rooms table based on room_id
            $roomQuery = "SELECT price_per_day FROM rooms WHERE room_id = (SELECT room_id FROM boardingapplicants WHERE id = ?)";
            if ($roomStmt = mysqli_prepare($con, $roomQuery)) {
                mysqli_stmt_bind_param($roomStmt, "i", $boardingId);
                mysqli_stmt_execute($roomStmt);
                mysqli_stmt_bind_result($roomStmt, $price_per_day);
                mysqli_stmt_fetch($roomStmt);
                mysqli_stmt_close($roomStmt);
            }

            // Calculate total_price based on price_per_day and the extended period
            $total_price = $price_per_day;  // You can extend this calculation to account for multiple days if necessary
        }

        // Prepare the SQL query to update the status
        $query = "UPDATE boardingapplicants SET status = ?, total_price = ?";

        // If the status is Extend, extend the end date and set the time to 10:00 AM
        if ($updateEndDate) {
            $query .= ", end_date = DATE_ADD(DATE_FORMAT(end_date, '%Y-%m-%d 10:00:00'), INTERVAL 1 DAY)";
        }

        $query .= " WHERE id = ?";

        // Prepare and execute the query
        if ($stmt = mysqli_prepare($con, $query)) {
            mysqli_stmt_bind_param($stmt, "sii", $status, $total_price, $boardingId);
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
