<?php

// Establish connection to the MySQL database
$con = mysqli_connect('localhost', 'root', '', 'petpal');

// Check if the connection was successful
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit(); // Exit the script if connection fails
}

// Set the MySQL server time zone
mysqli_query($con, "SET time_zone = '+08:00';"); // Setting to GMT+8 (e.g., Asia/Manila)

// Set the PHP script's default time zone
date_default_timezone_set('Asia/Manila'); // Ensures PHP date/time functions align with the desired time zone

?>
