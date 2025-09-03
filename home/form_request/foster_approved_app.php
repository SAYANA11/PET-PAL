<?php
require '../../vendor/autoload.php'; // Autoload composer packages
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Dotenv\Dotenv;

// Load .env file
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

session_start();
include('../../config/config.php');
include('../../login/encryptor.php');

// Code to get the application ID from the URL
if (isset($_GET['id'])) {
    $encrypted_id = $_GET['id'];
    $application_id = encryptor('decrypt', $encrypted_id);
}
$from_email = $_SESSION['email'];
$user_id = $_SESSION['user_id'];
$showSweetAlert = false; // Flag for SweetAlert display

if (isset($_POST['submit'])) {
    // Define variables
    $encrypted_id = encryptor('encrypt', filter_var($application_id, FILTER_SANITIZE_NUMBER_INT));
    $responder_id = $_SESSION['user_id']; // Assuming the user ID is stored in the session
    $message = htmlspecialchars(strip_tags($_POST['message']), ENT_QUOTES, 'UTF-8');
    $application_type = 'foster';
    $status = 'Approve';

    // Sanitize the pick-up date and time
    $pick_up_date = filter_var($_POST['pick-up-date'], FILTER_SANITIZE_STRING);
    $pick_up_time = filter_var($_POST['pick-up-time'], FILTER_SANITIZE_STRING);


    // Use a prepared statement to securely insert data into the database
    $stmt = $con->prepare("INSERT INTO responses (application_id, application_type, responder_id, message, pick_up_date, pick_up_time, status) 
    VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isissss", $application_id, $application_type, $responder_id, $message, $pick_up_date, $pick_up_time, $status);


    if ($stmt->execute()) {
        // Update pick-up details and status in the fosterapplication table
        $update_foster_query = $con->prepare("UPDATE fosterapplication SET pick_up_time = ?, status = 'Approve' WHERE id = ?");
        $update_foster_query->bind_param("si", $pick_up_time, $application_id);


        if ($update_foster_query->execute()) {
            // Update pet request status to 'unpost' after accepting foster application
            $update_pet_request_query = $con->prepare("UPDATE pet_request SET status = 'unpost' WHERE post_id = (SELECT post_id FROM fosterapplication WHERE id = ?)");
            $update_pet_request_query->bind_param("i", $application_id);
            if ($update_pet_request_query->execute()) {
                $showSweetAlert = true; // Set flag to show success alert

                // Fetch user email from database
                $user_email_query = $con->prepare("SELECT email FROM signup WHERE user_id = (SELECT user_id FROM fosterapplication WHERE id = ?)");
                $user_email_query->bind_param("i", $application_id);
                $user_email_query->execute();
                $user_email_query->bind_result($user_email);
                $user_email_query->fetch();
                $user_email_query->close();

                // Fetch the responder's name (or username)
                $responder_name_query = $con->prepare("SELECT full_name FROM user_profile WHERE user_id = ?");
                $responder_name_query->bind_param("i", $responder_id);
                $responder_name_query->execute();
                $responder_name_query->bind_result($responder_name);
                $responder_name_query->fetch();
                $responder_name_query->close();

                // Fetch logged-in user's email
                $from_email = $_SESSION['email'];
                if (!filter_var($from_email, FILTER_VALIDATE_EMAIL)) {
                    $from_email = 'your-default-email@gmail.com'; // Fallback in case of invalid email
                }

                // Send confirmation email using PHPMailer
                $mail = new PHPMailer(true);

                try {
                    // SMTP configuration from .env file
                    $mail->isSMTP(); // Send using SMTP
                    $mail->Host = 'smtp.gmail.com'; // SMTP server address
                    $mail->SMTPAuth = true; // Enable SMTP authentication
                    $mail->Username = 'queeniecanoy0258@gmail.com'; // Your Gmail address
                    $mail->Password = "ndmk fiyh wzyt sjei"; // Your Gmail password
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Use STARTTLS encryption
                    $mail->Port = 587; // TCP port to connect to

                    // Email headers and body
                    $mail->setFrom($from_email, ' PETPAL Foster Request'); // Dynamic From address
                    $mail->addAddress($user_email); // Recipient email
                    $mail->Subject = "Foster Request Accepted";
                    $mail->Body = "Hello,\n\nYour foster request from $responder_name has been accepted. Please find the details below:\n\n" .
                        "Pick-Up Date: $pick_up_date\nPick-Up Time: $pic k_up_time\n\nMessage from the responder:\n$message\n\n" .
                        "Thank you!";

                    // Send email
                    $mail->send();
                } catch (Exception $e) {
                    echo "Email could not be sent. Error: {$mail->ErrorInfo}";
                }
            } else {
                echo "Error updating pet request status: " . $update_pet_request_query->error;
            }
        } else {
            echo "Error updating pick-up details: " . $update_foster_query->error;
        }

        $update_foster_query->close();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $con->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foster Application Approved</title>
    <link rel="stylesheet" href="x.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .adoption-schedule {
            background-color: #f9f9f9;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 15px;
            margin: 15px auto;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
            max-width: 500px;
        }

        .adoption-schedule h3 {
            color: #0085dd;
            margin-bottom: 10px;
            font-size: 1.5em;
            text-align: center;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #494949;
            font-size: 1em;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #bdbdbd;
            border-radius: 5px;
            font-size: 1em;
        }

        .button-container {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        .backbtn,
        .nextbtn {
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            color: white;
            text-align: center;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .backbtn {
            background-color: #ff1d1d;
        }

        .backbtn:hover {
            background-color: #ff0000;
        }

        .nextbtn {
            background-color: #0085dd;
        }

        .nextbtn:hover {
            background-color: #007ddd;
        }
    </style>
</head>

<body>
    <div class="adoption-schedule">
        <h3>Schedule Foster Pet Pick-Up</h3>
        <form action="" method="POST" id="schedule-form">
            <input type="hidden" name="application_id" value="<?php echo $_GET['id']; ?>">
            <input type="hidden" name="application_type" value="foster">
            <input type="hidden" name="responder_id" value="<?php echo $_SESSION['user_id']; ?>">
            <input type="hidden" name="status" value="Approve">

            <div class="form-group">
                <label for="pick-up-date">Pick-Up Date:</label>
                <input type="date" id="pick-up-date" name="pick-up-date" required>
            </div>
            <div class="form-group">
                <label for="pick-up-time">Pick-Up Time:</label>
                <input type="time" id="pick-up-time" name="pick-up-time" required>
            </div>
            <div class="form-group">
                <label for="message">Provide feedback:</label>
                <textarea id="message" name="message" rows="3" required></textarea>
            </div>

            <div class="button-container">
                <button type="submit" name="submit" class="nextbtn">Submit</button>
                <button type="button" class="backbtn" onclick="history.back()">Cancel</button>
            </div>
        </form>

    </div>

    <!-- Conditionally Render SweetAlert -->
    <?php if ($showSweetAlert): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: 'Pick-up date and time inserted successfully!',
                showConfirmButton: true
            }).then((result) => {
                if (result.isConfirmed) {
                    if ("<?php echo $user_id; ?>" === '1') {
                        window.location.href = '../../adash/requests.php';
                    } else {
                        window.location.href = '../../udash/requests.php';
                    }
                }
            });
        </script>
    <?php endif; ?>
</body>

</html>