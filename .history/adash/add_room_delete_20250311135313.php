<?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');
if (!isset($_SESSION['user_type'])) {
  header("Location: ../login/login.php");  // Redirect to login page
  exit;
}


if (isset($_GET['room_id'])) {
    $room_id = intval($_GET['room_id']); // Ensures the ID is an integer for security
  
    // Delete query
    $query = "DELETE FROM rooms WHERE room_id = '$room_id'";
    if (mysqli_query($con, $query)) {
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: 'The room has been deleted successfully.',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = 'addboardingroom.php'; // Redirect back to room list
            });
        </script>";
    } else {
        echo "
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to delete the room.',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = 'addboardingroom.php';
            });
        </script>";
    }
  } else {
    echo "
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Invalid Room ID.',
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = 'addboardingroom.php';
        });
    </script>";
  }?>