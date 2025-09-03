<?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';  // Include PHPMailer

// Create a new PHPMailer instance
$mail = new PHPMailer(true);

try {
    // Get the current date and calculate 30 days ago
    $currentDate = date('Y-m-d');
    $thirtyDaysAgo = date('Y-m-d', strtotime('-30 days'));

    // Updated query to select from the adoptionapplication table
    $sql = "
        SELECT email_request, pick_up_date
        FROM adoptionapplication
        WHERE status = 'Complete' 
          AND pick_up_date = '$thirtyDaysAgo'";  // Match pick_up_date to exactly 30 days ago

    // Run the query
    $result = $mysqli->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $userEmail = $row['email_request'];
            $pickUpDate = $row['pick_up_date'];

            // Set up the email
            $mail->setFrom('no-reply@petpal.com', 'Pet Pal');
            $mail->addAddress($userEmail); // Add a recipient
            $mail->Subject = 'Pet Adoption Completion - Thank You!';
            $mail->Body    = "Dear user,\n\nThank you for completing your adoption process 30 days ago. We hope you're enjoying your new pet! Feel free to reach out if you have any further questions.\n\nBest regards, \nPet Pal Team";

            // Send the email
            if ($mail->send()) {
                echo "Email sent to: $userEmail\n";
            } else {
                echo "Failed to send email to: $userEmail\n";
            }
        }
    } else {
        echo "No adoption completions found exactly 30 days ago.";
    }
} catch (Exception $e) {
    echo "Error: {$mail->ErrorInfo}";
}

?>
