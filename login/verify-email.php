<?php
session_start();
include('../config/config.php');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    $verify_query = "SELECT verify_token, verify_status FROM signup WHERE verify_token = ? LIMIT 1";
    $stmt = $con->prepare($verify_query);
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($row['verify_status'] == "0") {
            // Token is valid and not used
            $update_query = "UPDATE signup SET verify_status = '1' WHERE verify_token = ? LIMIT 1";
            $update_stmt = $con->prepare($update_query);
            $update_stmt->bind_param("s", $token);
            if ($update_stmt->execute()) {
                $_SESSION['status'] = "Verification is successful!";
                $message = 'Email has been successfully verified. You can now log in.';
                $icon = 'success';
            } else {
                $_SESSION['status'] = "Verification failed. Please try again.";
                $message = 'Something went wrong. Please try again.';
                $icon = 'error';
            }
        } else {
            $_SESSION['status'] = "This token has already been used or is invalid.";
            $message = 'This token has already been used or is invalid.';
            $icon = 'warning';
        }
    } else {
        $_SESSION['status'] = "Invalid token.";
        $message = 'Invalid token.';
        $icon = 'error';
    }
} else {
    $_SESSION['status'] = "No token provided.";
    $message = 'No token provided.';
    $icon = 'error';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.6.10/dist/sweetalert2.all.min.js"></script>
</head>

<body>
    <script>
        Swal.fire({
            title: "<?php echo $message; ?>",
            icon: "<?php echo $icon; ?>",
            confirmButtonText: "OK"
        }).then(function() {
            window.location = 'login.php'; // Redirect after the alert
        });
    </script>
</body>

</html>
