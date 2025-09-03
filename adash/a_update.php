<?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    echo "Unauthorized access.";
    exit();
}

if (isset($_POST['adoption_id'], $_POST['action'])) {
    $adoption_id = intval($_POST['adoption_id']);
    $action = $_POST['action'];

    if ($action === 'Complete' || $action === 'Cancel') {
        $status = ($action === 'Complete') ? 'Complete' : 'Canceled';
        $query = "UPDATE adoptionapplication SET status = ? WHERE id = ?";
        if ($stmt = mysqli_prepare($con, $query)) {
            mysqli_stmt_bind_param($stmt, "si", $status, $adoption_id);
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
