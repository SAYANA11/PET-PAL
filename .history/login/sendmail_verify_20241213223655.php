<?php
session_start();
include('../config/config.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader
require('../vendor/autoload.php');

function sendmail_verify($first_name, $email, $verify_token)
{
    $mail = new PHPMailer(exceptions: true);
    // $mail->SMTPDebug = 2;
    $mail->isSMTP();
    $mail->SMTPAuth = true;

    $mail->Host = "smtp.gmail.com";
    $mail->Username = "saynaiyub16@gmail.com";
    $mail->Password = "exmn ofzk aofm vily";

    $mail->SMTPSecure = "tls";
    $mail->Port = 587;

    $mail->setFrom("saynaiyub16@gmail.com", $first_name);
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = "Email Verification from Funda of Web IT";

    $email_template = "
        <h2>You have Registered with Funda of Web IT</h2>
        <h5>Verify your email address to Login with the below given link</h5>
        <br/><br/>
         <a href='https://petpal.infinityfreeapp.com/login/verify-email.php?token=$verify_token'> Click To Verify Account </a>
    ";

    $mail->Body = $email_template;
    $mail->send();
    // echo 'Message has been sent';

}
?>
