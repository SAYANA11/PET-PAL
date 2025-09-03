<?php
session_start();
include('../config/config.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader
require('../vendor/autoload.php');


function sendmail_verify($first_name, $email, $verify_token)
{
    $mail = new PHPMailer(true);
    try {
        $mail->SMTPDebug = 2; // Enable verbose debug output
        $mail->isSMTP(); // Send using SMTP
        $mail->Host       = 'smtp.gmail.com'; // SMTP server address
        $mail->SMTPAuth   = true; // Enable SMTP authentication
        $mail->Username   = 'queeniecanoy0258@gmail.com'; // Your Gmail address
        $mail->Password   = "ndmk fiyh wzyt sjei"; // Your Gmail password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Use STARTTLS encryption
        $mail->Port       = 587; // TCP port to connect to

        $mail->setFrom('queeniecanoy0258@gmail.com', $first_name);
        $mail->addAddress($email); // Add a recipient

        $mail->isHTML(true); // Set email format to HTML
        $mail->Subject = 'Email Verification from PETPAL website';

        $email_template = "
            <h2>You have Registered with PETPAL Website</h2>
            <h5>Verify your email address to login with the below given link</h5>
            <br/><br/>
          <a href='https://ttechmart.online/login/verify-email.php?token=$verify_token'> Click To Verify Account </a>

        ";

        $mail->Body = $email_template;
        $mail->send();
        echo 'Message has been sent';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetPal - Sign Up</title>
    <link rel="stylesheet" href="signup.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <!-- sweetalert -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.6.10/dist/sweetalert2.min.css">
    <style>
.login {
  font-size: 16px;
  color: #ffffff; 
  font-family: 'Poppins', sans-serif;
}

.login-link {
    font-weight: 500;
    text-decoration: underline;
    color: #ffffff;
}

.login-link:hover {
    color: lightblue;
}
.label {
    position: absolute;
    top: 15px;
    left: 20px;
    transition: .2s;
}

.input-field:focus ~ .label,
.input-field:valid ~ .label {
    position: absolute;
    top: -10px;
    left: 20px;
    font-size: 14px;
    background-color: #ffffff;
    border-radius: 30px;
    color: #0085dd;
    padding: 0 10px;
}
.input-submit:hover{
    background: lightblue;

}
.logo {
    position: absolute;
    top: 2%; 
    left: -2%; 
    width: 145px; 
    height: auto; 
}
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="signup_box">
            <form class="row g-3" method="post">

                <div class="signup_header">
                   
                    <span>Sign Up</span>
                </div>
                <img src="img/f.logo.png" alt="Logo" class="logo">
                <div class="word">
                    <!-- <span>Continue with:</span> -->
                </div>
                <div class="input_group">
                    <div class="social_buttons">
                        <!-- <button class="social_button facebook">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </button>
                        <button class="social_button google">
                            <span class="google-icon">
                                <svg width="20" height="20" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                                    <path fill="#4285F4"
                                        d="M47.5 24.5c0-1.7-.1-3.3-.4-4.9H24v9.2h13.1c-.6 3.3-2.4 6.1-5.1 8.1v6.7h8.3c4.8-4.4 7.6-10.9 7.6-19.1z" />
                                    <path fill="#34A853"
                                        d="M24 48c6.4 0 11.8-2.1 15.7-5.7l-8.3-6.7c-2.2 1.5-5 2.4-7.4 2.4-5.7 0-10.6-3.8-12.4-9l-8.4 6.5C9.5 43.7 16.2 48 24 48z" />
                                    <path fill="#FBBC05"
                                        d="M11.6 29.3C10.7 27 10.2 24.4 10.2 21.7s.5-5.3 1.4-7.6L3.2 7.6C1.1 11.4 0 15.9 0 21.7s1.1 10.3 3.2 14.1l8.4-6.5z" />
                                    <path fill="#EA4335"
                                        d="M24 9.5c3.5 0 6.6 1.2 9 3.5l6.8-6.8C35.8 2.6 30.4 0 24 0 16.2 0 9.5 4.3 5.7 11.1l8.4 6.5c1.7-5.1 6.6-9 12.4-9z" />
                                </svg>
                                Google
                        </button> -->
                    </div>
                    <div class="input_box">
                        <input type="text" id="first_name" class="input-field" name="first_name" required
                            autocomplete="off">
                        <label for="first_name" class="label">First Name</label>
                        <i class="bx bx-user icon"></i>
                    </div>
                    <div class="input_box">
                        <input type="email" id="email" class="input-field" name="email" required autocomplete="off">
                        <label for="email" class="label">Email</label>
                        <i class="bx bx-envelope icon"></i>
                    </div>
                </div>
                <div class="input_group">
                    <div class="input_box">
                        <input type="text" id="middle_name" class="input-field" name="middle_name" required
                            autocomplete="off">
                        <label for="middle_name" class="label">Middle Name</label>
                        <i class="bx bx-user icon"></i>
                    </div>
                    <div class="input_box">
                        <input type="password" id="pass" class="input-field" required minlength="8" name="password"
                            required autocomplete="off">
                        <label for="pass" class="label">Password</label>
                        <i class="bx bx-lock-alt icon"></i>
                    </div>
                </div>
                <div class="input_group">
                    <div class="input_box">
                        <input type="text" id="last_name" class="input-field" name="last_name" required
                            autocomplete="off">
                        <label for="last_name" class="label">Last Name</label>
                        <i class="bx bx-user icon"></i>
                    </div>
                    <div class="input_box">
                        <input type="password" id="confirm_password" class="input-field" required minlength="8"
                            name="confirm_password" required autocomplete="off">
                        <label for="confirm_password" class="label">Confirm Password</label>
                        <i class="bx bx-lock-alt icon"></i>
                    </div>
                </div>
                <div class="action_group">
                    <div class="input_box">

                        <button type="submit" class="input-submit" value="submit" name="submit">Sign Up</button>
                    </div>
                    <div class="login">
                        <span>Already have an account? <a href="login.php" class="login-link">Login</a></span>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <?php
if (isset($_POST['submit'])) {
    $first_name = mysqli_real_escape_string($con, $_POST['first_name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $middle_name = mysqli_real_escape_string($con, $_POST['middle_name']);
    $last_name = mysqli_real_escape_string($con, $_POST['last_name']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $verify_token = md5(rand());

    // Check if passwords match
    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match!')</script>";
    } else {
        // Check if email already exists in the database
        $check_email_query = "SELECT * FROM signup WHERE email = '$email'";
        $check_email_result = mysqli_query($con, $check_email_query);

        if (mysqli_num_rows($check_email_result) > 0) {
            // Display SweetAlert when the email already exists
            echo "
             <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11.6.10/dist/sweetalert2.all.min.js'></script>
            <script>
                Swal.fire({
                    title: 'Email already exists!',
                    text: 'Please use a different email address.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                }).then(function() {
                    window.location = 'signup.php'; // Redirect back to signup page
                });
            </script>";
        } else {
            $password_hashed = password_hash($password, PASSWORD_DEFAULT); // Hash the password

            // Insert new user into the signup table
            $insert_query = "INSERT INTO signup (first_name, email, middle_name, last_name, password, verify_token) 
                             VALUES ('$first_name', '$email', '$middle_name', '$last_name', '$password_hashed', '$verify_token')";
            $sql_execute = mysqli_query($con, $insert_query);

            if ($sql_execute) {
                // Fetch the user_id of the inserted user
                $user_id = mysqli_insert_id($con);  // This gives the ID of the newly inserted user

                // Insert a corresponding record into the user_profile table
                $insert_profile_query = "INSERT INTO user_profile (user_id, email, profile_id) VALUES ('$user_id', '$email', NULL)";
                $insert_profile_result = mysqli_query($con, $insert_profile_query);

                if ($insert_profile_result) {
                    // Send verification email
                    sendmail_verify($first_name, $email, $verify_token);

                    // Success with SweetAlert
                    echo "
                     <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11.6.10/dist/sweetalert2.all.min.js'></script>
                    <script>
                        Swal.fire({
                            title: 'Registration Successful!',
                            text: 'Please verify your email to proceed to login.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(function() {
                            window.location = 'login.php'; // Redirect to login after closing the alert
                        });
                    </script>";
                } else {
                    echo "Error inserting into user_profile: " . mysqli_error($con);
                }
            } else {
                $_SESSION['status'] = "Registration Failed";
                echo "Error: " . mysqli_error($con);
            }
        }
    }
}
?>


</body>

</html>