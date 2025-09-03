<?php
require '../../vendor/autoload.php'; // Autoload composer packages

session_start();
include('../../config/config.php');
include('../../login/encryptor.php');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Dotenv\Dotenv;

// Load .env file
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$showSweetAlert = false; // Flag to trigger SweetAlert display

if (isset($_GET['id'])) {
    $encrypted_id = $_GET['id'];
    $application_id = encryptor('decrypt', $encrypted_id);
}

if (isset($_POST['submit'])) {
    // Display SweetAlert immediately
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        Swal.fire({
            title: 'Processing...',
            text: 'Submitting your response.',
            icon: 'info',
            showConfirmButton: false,
            timer: 2000
        });
    </script>";

    $encrypted_id = encryptor('encrypt', $application_id);
    $responder_id = $_SESSION['user_id'];
    $message = htmlspecialchars($_POST['message']);
    $application_type = 'adoption';
    $status = 'Declined';

    $stmt = $con->prepare("INSERT INTO responses (application_id, application_type, responder_id, message, status) 
                            VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isiss", $application_id, $application_type, $responder_id, $message, $status);

    if ($stmt->execute()) {
        $update_query = $con->prepare("UPDATE adoptionapplication SET status = 'Declined' WHERE id = ?");
        $update_query->bind_param("i", $application_id);

        if ($update_query->execute()) {
            $user_email_query = $con->prepare("SELECT email FROM signup WHERE user_id = (SELECT user_id FROM adoptionapplication WHERE id = ?)");
            $user_email_query->bind_param("i", $application_id);
            $user_email_query->execute();
            $user_email_query->bind_result($user_email);
            $user_email_query->fetch();
            $user_email_query->close();

            $responder_name_query = $con->prepare("SELECT full_name FROM user_profile WHERE user_id = ?");
            $responder_name_query->bind_param("i", $responder_id);
            $responder_name_query->execute();
            $responder_name_query->bind_result($responder_name);
            $responder_name_query->fetch();
            $responder_name_query->close();

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username   = 'queeniecanoy0258@gmail.com'; // Your Gmail address
                $mail->Password   = "ndmk fiyh wzyt sjei"; // Your Gmail password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->setFrom($_SESSION['email'], 'Adoption Request');
                $mail->addAddress($user_email);
                $mail->Subject = "Adoption Application Declined";
                $mail->Body = "Hello,\n\nYour adoption application has been declined by $responder_name.\n\nFeedback: $message\n\nRegards,\nTeam";

                $mail->send();
            } catch (Exception $e) {
                echo "Error sending email: {$mail->ErrorInfo}";
            }

            $showSweetAlert = true; // Set flag to show success alert after successful submission
        } else {
            echo "<script>
                Swal.fire({
                    title: 'Error!',
                    text: 'Failed to update application status.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            </script>";
        }

        $update_query->close();
    } else {
        echo "<script>
            Swal.fire({
                title: 'Error!',
                text: 'Failed to submit response.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        </script>";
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
    <title>Adoption Application Declined</title>
    <link rel="stylesheet" href="x.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .adoption-schedule {
            background-color: #f9f9f9;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 15px;
            margin: 15px 0;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .adoption-schedule h3 {
            color: #ff1d1d;
            margin-bottom: 10px;
            font-size: 1.5em;
            text-align: center;
        }

        .form-group {
            margin-bottom: 10px;
        }

        .form-group label {
            display: block;
            margin-bottom: 3px;
            color: #494949;
            font-size: 1em;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 15px;
            border: 1px solid #bdbdbd;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 1em;
            margin-bottom: -20px;
        }

        .button-container {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        .backbtn,
        .nextbtn {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 45px;
            max-width: 150px;
            width: 100%;
            background-color: gray;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 5px;
            border: none;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 600;
        }

        .nextbtn {
            background-color: #0085dd;
        }

        .nextbtn:hover {
            background-color: #007ddd;
        }

        .backbtn {
            background-color: #ff1d1d;
        }

        .backbtn:hover {
            background-color: #ff0000;
        }

        .button-container button:hover {
            opacity: 0.8;
        }
    </style>
</head>

<body>
    <div class="adoption-schedule">
        <h3>Application Decline</h3>
        <form action="" id="schedule-form" method="POST">
            <input type="hidden" name="application_id" value="<?php echo $_GET['id']; ?>">
            <input type="hidden" name="application_type" value="adoption">
            <input type="hidden" name="responder_id" value="<?php echo $_SESSION['user_id']; ?>">
            <input type="hidden" name="status" value="Declined">
            <div class="form-group">
                <label for="feedback">Please provide feedback on declining the applicant's application:</label>
                <textarea id="feedback" name="message" rows="3" required></textarea>
            </div>
            <div class="button-container">
                <button type="submit" class="nextbtn" name="submit">Send Feedback</button>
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
            text: 'Response submitted successfully!',
            confirmButtonText: 'OK'
        }).then(() => {
            const isAdmin = "<?php echo $_SESSION['user_id']; ?>" === '1';
            if (isAdmin) {
                window.location.href = '../../adash/requests.php';
            } else {
                window.location.href = '../../udash/requests.php';
            }
        });
    </script>
    <?php endif; ?>
</body>
</html>
