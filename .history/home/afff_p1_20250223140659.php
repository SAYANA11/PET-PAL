<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
// echo '<pre>';
// print_r($_POST);
// echo '</pre>';
include('../config/config.php');
include('../login/encryptor.php');

// Check if user is logged in
if (!isset($_SESSION['user_type']) || !isset($_SESSION['email'])) {
    header("Location: ../login/login.php");  // Redirect to login page
    exit;
}
$current_user = $_SESSION['user_id'];
$current_email = $_SESSION['email'];
// Inserting query code
if (isset($_GET['room_id'])) {
    $encrypted_room_id = $_GET['room_id'];

    // Get the email and user_id from the session
    $email = $_SESSION['email'];
    $user_id = $_SESSION['user_id'];

    // Decrypt the room_id
    $room_id = encryptor('decrypt', $encrypted_room_id);

    // Fetch room price from the database
    $room_price = 0; // Default price
    $stmt = $con->prepare("SELECT price_per_day FROM rooms WHERE room_id = ?");
    $stmt->bind_param("i", $room_id);
    $stmt->execute();
    $stmt->bind_result($room_price);
    $stmt->fetch();
    $stmt->close();

    // Now you can proceed with the rest of your logic, such as inserting the data into the database
    // You can use $room_price here as the fetched price for the room
}



// select user info from profile 
$sql = "
    SELECT 
        user_profile.phone, 
        user_profile.social_media,signup.first_name, signup.middle_name,user_profile.gender,user_profile.occupation,
        signup.last_name 
    FROM user_profile
    INNER JOIN signup ON user_profile.user_id = signup.user_id
    WHERE user_profile.user_id = $current_user
";

// Execute the query
$result = $con->query($sql);

if ($result->num_rows > 0) {
    // Fetch the data
    $row = $result->fetch_assoc();
    $first_name = $row['first_name'];
    $middle_name = $row['middle_name'];
    $last_name = $row['last_name'];
    $phone = $row['phone'];
    $social_media = $row['social_media'];
    $gender = $row['gender'];
    $occupation = $row['occupation'];
} else {
    $first_name = 'Profile not Updated';
    $middle_name = 'Profile not Updated';
    echo "";
}

// Close connection
$con->close();


?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADOPTION APPLICATION FORM | PetPal</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600&display=swap"
        rel="stylesheet">
    <!-- this is for the sweet alert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }


        .topnav-right {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
        }

        .user-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }

        .user-name {
            font-size: 16px;
            color: #fffcfc;
        }

        .nav-item ul {
            font-size: 14px;
            align-items: center;

        }



        .nav-link {
            display: block;
            color: #ffffff;
            text-decoration: none;
            padding: 20px;
        }


        .dropdown {

            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #c0d5eb;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            border-radius: 15px;
            width: 100%;
        }

        .dropdown a:hover {
            text-decoration: underline;
        }

        .dropdown ul li a {
            display: block;
            padding: 10px;
            text-decoration: none;
            color: #0085dd;
            text-align: justify;

        }

        .search-container {
            text-align: center;
            margin-top: 40px;

        }

        .search-container i {
            background-color: #f2f4f5;
            ;
            width: 55px;
            padding: 21px;
            border: 1px solid #fcfcfc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .search-container i:hover {
            border-color: #045f9c;
            border-width: 2px;
        }


        .search-box {
            width: 700px;
            padding: 20px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;

        }

        .box-container {
            display: flex;
            justify-content: center;
            margin-top: 10%;
            gap: 10px;

        }

        .box-container .icon-label {
            color: #045f9c;
        }

        .box-container i {
            color: #0085dd;
        }

        .box {
            align-items: center;
            background: #f9f9f9;
            border: 1px solid #d2d1d3;
            border-radius: 10px;
            box-shadow: 0 4px 4px rgba(0, 0, 0, .05);
            box-sizing: border-box;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            font-size: 24px;
            gap: 16px;
            height: 200px;
            justify-content: center;
            padding: 10px;
            text-decoration: none;
            width: 200px;
        }

        .box:hover {
            border-color: #045f9c;
            border-width: 4px;
            transform: translateY(-10px);
        }

        .box i {
            size: 25px;
        }

        .icon-large {
            font-size: 70px;
        }

        .box span {
            font-size: large;
        }

        .topnav {
            background-color: #0085dd;
            color: #fff;
            overflow: hidden;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }


        .topnav-left {
            flex: 1;
        }

        .topnav-right {
            flex: 1;
            align-items: flex-start;
        }

        .topnav-right a {
            color: #050505;
            text-decoration: none;
            margin-left: 20px;
        }

        .icon-label {
            display: block;
            margin-top: 10px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .button {
            background-color: #f7fcf7;
            color: rgb(5, 5, 5);
            border: none;
            padding: 10px 15px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 3px 2px;
            cursor: pointer;
            border-radius: 4px;
        }

        .button:hover {
            background-color: #65b1dd;
        }

        .container {
            flex: 1;
            position: relative;
            max-width: 900px;
            width: 100%;
            border-radius: 6px;
            padding: 30px;
            margin: 20px auto;
            background-color: #f9f9f9;
            box-shadow: 0 5px 10px rgb(27, 33, 74);
            display: flex;
            flex-direction: column;
        }

        .button-container {
            display: flex;
            justify-content: flex-end;

        }

        header {
            font-size: 20px;
            font-weight: 600;
            color: #292929;
            margin-bottom: 40px;
            position: relative;
            padding-bottom: 10px;
            text-align: center;
        }

        form {
            position: relative;
            margin-top: -35px;
            min-height: 430px;
            background-color: #f9f9f9;
        }

        .details {
            margin-top: 10px;
        }

        .title {
            font-size: 16px;
            font-weight: 700;
            color: #292929;
            display: block;
            margin-bottom: -30px;
        }



        .fields {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-top: 20px;
            margin-bottom: -20px;
            color: #f9f9f9;
        }

        .input-field {
            flex-basis: calc(50% - 10px);
            margin-bottom: -20px;
            color: #f9f9f9;

        }

        .input-field.full-width {
            flex-basis: 100%;
        }

        .input-field label {
            font-size: 14px;
            color: #292929;
            margin-bottom: 1px;
            display: block;
        }

        .input-field input[type="text"],
        .input-field input[type="date"],
        .input-field input[type="number"],
        .input-field input[type="email"],
        .input-field input[type="url"],
        .input-field input[type="text"]:focus,
        .input-field input[type="url"]:focus,
        .input-field input[type="number"]:focus,
        .input-field input[type="email"]:focus,
        .input-field input[type="date"]:focus {
            border: none;
            border-bottom: 1px solid #292929;
            background-color: #f9f9f9;
            outline: none;
            height: 30px;
            padding: 5px 0;
            font-size: 16px;
            width: 100%;
            margin-bottom: -5px;
            margin-top: -90px;
            color: #292929;
        }

        .input-field input[type="url"]::placeholder {
            font-size: 14px;
            color: #888;
        }

        .input-field input[type="text"]::placeholder,
        .input-field input[type="email"]::placeholder,
        .input-field input[type="url"]::placeholder,
        .input-field input[type="number"]::placeholder,
        .input-field input[type="date"]::placeholder {
            color: #494949;
            margin-bottom: -5px;
            margin-top: -1000px;
        }

        .input-field .paragraph {
            font-size: 11px;
            color: #494949;
            margin-top: -10px;
            margin-bottom: -5px;
        }


        .footer {
            background-color: #0085dd;
            color: #ffffff;
            padding: 40px 20px;
            width: 100%;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .footer-left,
        .footer-right {
            width: 45%;
        }

        .footer-left h3,
        .footer-right h3 {
            color: #ffffff;
            font-size: 1.2rem;
            margin-bottom: 10px;
        }

        .footer-left p,
        .footer-right p {
            color: #ffffff;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .footer-right .social-icons {
            margin-top: 10px;
        }

        .social-icon {
            color: #ffffff;
            font-size: 1.2rem;
            margin-right: 10px;
            transition: color 0.3s ease;
        }

        .social-icon:hover {
            color: #398be2;
        }

        .footer-bottom {
            margin-top: 20px;
            text-align: center;
            color: #ffffff;
            font-size: 0.8rem;
        }

        .footer-additional {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .resources,
        .adopt,
        .about-dogs,
        .about-cats {
            width: calc(25% - 20px);
            margin-right: 20px;
            margin-bottom: 20px;
        }

        .resources h3,
        .adopt h3,
        .about-dogs h3,
        .about-cats h3 {
            color: #ffffff;
            font-size: 1.1rem;
            margin-bottom: 10px;
        }

        .resources ul,
        .adopt ul,
        .about-dogs ul,
        .about-cats ul {
            list-style-type: none;
            padding: 0;
        }

        .resources ul li,
        .adopt ul li,
        .about-dogs ul li,
        .about-cats ul li {
            margin-bottom: 5px;
        }

        .resources ul li a,
        .adopt ul li a,
        .about-dogs ul li a,
        .about-cats ul li a {
            color: #ffffff;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .resources ul li a:hover,
        .adopt ul li a:hover,
        .about-dogs ul li a:hover,
        .about-cats ul li a:hover {
            color: #ffffff;
        }

        .background-container {
            height: 100%;
            background: url(img/cover1.jpg);
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            padding: 20px;
            margin: 0 auto;
            max-width: 1500px;
        }

        .navigation {
            background-color: #0085dd;
            color: #fff;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;

        }

        .logo {
            display: flex;
            align-items: center;
            border-radius: 5px
        }

        .logo-img {
            width: 130px;
            height: 130px;
            border-radius: 50px;
        }

        .navigation ul {
            list-style-type: none;
            text-align: center;
            margin-right: 70px;
            align-items: center;
            margin-left: 35px;

        }

        .nav-item {
            display: inline-block;
            position: relative;
            align-items: center;
            margin-right: 85px;

        }

        .nav-item ul {
            font-size: 14px;
            align-items: center;
            text-align: center;

        }

        .topnav-center {
            list-style-type: none;
            display: flex;
            margin: 0;
            padding: 0;
        }

        .nav-item {
            position: relative;
            margin: 0 15px;
        }

        .nav-link {
            text-decoration: none;
            color: #fff;
            padding: 10px 0;
            margin-left: 35px;
        }

        .dropdown {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #ffffff;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            z-index: 1;
        }

        .dropdown ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
        }

        .dropdown ul li {
            padding: 8px 16px;
        }

        .nav-item:hover .dropdown {
            display: block;
        }

        .topnav-right {
            display: flex;
            align-items: center;
        }

        .input-field {
            margin: 20px 0;
            color: #f9f9f9;
        }

        label {
            display: block;
            margin-bottom: -5px;
            font-weight: bold;
        }

        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #494949;
            border-radius: 4px;
            font-size: 16px;
            appearance: none;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="black"><path d="M7 10l5 5 5-5H7z"/></svg>') no-repeat right 10px center;
            background-size: 12px;
        }

        select:focus {
            border-color: #0085dd;
            outline: none;
        }

        .upload-container {
            border: 2px dashed #ccc;
            border-radius: 10px;
            width: 100%;
            max-width: 400px;
            height: 200px;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f9f9f9;
            position: relative;
            text-align: center;
            flex-direction: column;
            margin: 40px auto;
        }

        .upload-container img {
            width: 60px;
            margin-bottom: 15px;
            opacity: 1.6;
            margin-top: -30px;
        }

        .upload-container p {
            font-size: 16px;
            color: #292929;
            margin: 5px 0;
            margin-top: -5px;
            margin-bottom: 10px;
        }

        .upload-container p1 {
            font-size: 12px;
            color: #292929;
            margin: 5px 0;
            margin-bottom: -30px;
            margin-top: 15px;
        }

        .upload-container input[type="file"] {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .upload-container label {
            background-color: #0085dd;
            color: #fff;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: -5px;
            display: inline-block;
            margin-bottom: -5px;
        }

        .upload-container label:hover {
            background-color: #0099ffe1;
        }

        .input-field {
            margin-bottom: 1px;
        }

        .input-field label {
            display: block;
            font-size: 14px;
            color: #292929;
            margin-bottom: 5px;
        }

        .input-field select {
            width: 100%;
            padding: 8px 10px;
            font-size: 14px;
            border: 1px solid #292929;
            border-radius: 4px;
            color: #292929;
        }

        .upload {
            text-align: center;
            margin-top: 30px;
            color: #292929;

        }

        .upload label {
            display: block;
            margin-bottom: -30px;
        }

        .button-container {
            display: flex;
            justify-content: space-between;
            margin-top: -20px;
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
            background-color: #0087ee;
        }

        .backbtn {
            background-color: #676767;
        }

        .backbtn:hover {
            background-color: #696969;
        }

        .button-container button:hover {
            opacity: 0.8;
        }
    </style>
</head>

<body>
    <?php include('../home/nav.php'); ?>

    <style>
        /* Hide forms that are not active */
        .form-step {
            display: none;
        }

        .form-step.active {
            display: block;
        }

        .container {
            padding: 20px;
        }

        header {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .button-container {
            margin-top: 20px;
        }

        .total-price-label {
            display: block;
            text-align: right;
            margin-right: -1000px;
            font-size: 12px;
            margin-top: 5px;
        }

        .room-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;

            .room-selection-container {
                background-color: #f9f9f9;
                padding: 20px;
                max-width: 1300px;
                margin: 0 auto;
                margin-top: -30px;
            }
        }

        .room-selection-container label {
            font-size: 16px;
            color: #292929;
            margin-bottom: 5px;
        }

        .room-options {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .room-card {
            flex: 1 1 calc(33.333% - 20px);
            box-sizing: border-box;
            max-width: calc(33.333% - 20px);
            background-color: #f9f9f9;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            height: 317px;
            overflow: hidden;
            transition: transform 0.3s;
        }

        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 10px #005b9a;
        }

        .room-label {
            display: #292929;
            text-align: center;
            padding: 10px;
        }

        .room-title {
            font-size: 14px;
            font-weight: bold;
            color: #292929;
            margin: 10px 0 5px;
            margin-top: -5px;
        }

        .room-price {
            font-size: 13px;
            color: #292929;
            margin-bottom: 10px;
            margin-top: -5px;
        }

        .room-info {
            padding: 0 10px 10px;
            font-size: 12px;
            color: #292929;
            margin-top: -20px;
            margin-bottom: -5px;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .select-button {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            background-color: #0085dd;
            color: white;
            border: none;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 600;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            transition: background-color 0.3s;
            width: 100%;
        }

        .select-button:hover {
            background-color: #0095ff;
        }

        .room-selection-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-start;
            /* Align items to the left */
            gap: 20px;
            /* Add space between room cards */
        }

        .room-card {
            width: calc(33.333% - 20px);
            /* Each card takes up 1/3 of the container, subtracting the gap space */
            margin-bottom: 20px;
            /* Space between rows */
            box-sizing: border-box;
            /* Ensure padding/margin doesn't overflow the container */
        }
    </style>

    <div class="container">
        <header style="color: #2c3e50;">BOARDING APPLICATION FORM</header><b>
            <form id="adoptionForm" action="" method="POST" enctype="multipart/form-data">
                <!-- first step -->
                <div class="form-step active">
                    <div class="details personal">
                        <span class="title">Applicant's Information</span>
                        <div class="fields">
                            <div class="input-field">
                                <label>First Name</label>
                                <input type="text" name="first_name" placeholder="" value="<?php echo $first_name ?>"
                                    required>
                            </div>
                            <div class="input-field">
                                <label>Middle Name</label>
                                <input type="text" name="middle_name" placeholder="" value="<?php echo $middle_name ?>"
                                    required>
                            </div>
                            <div class="input-field">
                                <label>Last Name</label>
                                <input type="text" name="last_name" placeholder="" value="<?php echo $last_name ?>"
                                    required>
                            </div>
                            <div class="input-field">
                                <label>Birth Date</label>
                                <input type="date" name="birth_date" placeholder="" required>
                            </div>
                            <div class="input-field">
                                <label>Gender</label>
                                <select name="gender" value="<?php echo $gender ?>" required>
                                    <option value="Female">Female</option>
                                    <option value="Male">Male</option>
                                </select>
                            </div>
                            <div class="input-field">
                                <label>Address</label>
                                <select name="address" required>
                                    <option value="Philippines">Philippines</option>
                                </select>
                            </div>
                            <div class="input-field">
                                <label>Email</label>
                                <input type="email" name="email_request" value="<?php echo $current_email ?>" required>
                            </div>
                            <div class="input-field">
                                <label>Phone Number</label>
                                <input type="text" name="phone_no" value="<?php echo $phone ?>" required>
                            </div>
                            <div class="input-field">
                                <label>Occupation</label>
                                <input type="text" name="occupation" value="<?php echo $occupation ?>" required>
                            </div>
                            <div class="input-field">
                                <label>Social Media Profile Link</label>
                                <input type="url" name="social_media_link" value="<?php echo $social_media ?>" required>
                            </div>
                        </div>
                        <div class="upload">
                            <label>Upload your Valid ID</label>
                        </div>
                        <div class="upload-container">
                            <img src="upload.png" alt="Upload Icon">
                            <p>Drop your image here, or</p>
                            <label for="file-upload">Browse</label>
                            <input id="file-upload" type="file" name="id_pic" accept="image/*" required>
                            <p1>Supports: JPG, JPEG2000, PNG</p1>
                        </div>
                        <div class="button-container">
                            <a href="" class="backbtn">
                                <span class="btnText">Cancel</span>
                            </a>
                            <button type="button" class="nextbtn" onclick="nextStep(1)">Next</button>

                        </div>
                    </div>
                </div>
                <!-- Step 2: Pet's Information -->
                <div class="form-step">
                    <div class="details personal">
                        <span class="title">Pet's Information</span>
                        <div class="fields">
                            <div class="input-field">
                                <label for="pet_name">Name</label>
                                <input type="text" id="pet_name" name="pet_name" placeholder="" required>
                            </div>
                            <div class="input-field">
                                <label for="weight">Weight (Kg)</label>
                                <input type="number" id="weight" name="weight" placeholder="Enter weight in Kg"
                                    required>
                            </div>
                            <div class="input-field">
                                <label for="age">Age</label>
                                <select id="age" name="age" required>
                                    <option value="" disabled selected hidden>Select</option>
                                    <option value="8-10 weeks">8-10 weeks</option>
                                    <option value="11-14 weeks">11-14 weeks</option>
                                    <option value="15-18 weeks">15-18 weeks</option>
                                    <option value="19-24 weeks">19-24 weeks</option>
                                    <option value="6-8 months">6-8 months</option>
                                    <option value="1-2 years">1-2 years</option>
                                    <option value="3-4 years">3-4 years</option>
                                    <option value="5-6 years">5-6 years</option>
                                    <option value="7 years or more">7 years or more</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="input-field" style="margin-top: 20px; position: relative;">
                                <label for="species">Species</label>
                                <select id="species" name="species" required onchange="handleSpeciesChange()">
                                    <option value="" disabled selected hidden>Select</option>
                                    <option value="Cat">Cat</option>
                                    <option value="Dog">Dog</option>
                                    <option value="Other">Other</option>
                                </select>
                                <input type="text" id="speciesInput" name="speciesInput" placeholder="Enter species"
                                    style="display:none; margin-top: 10px; position: relative;">
                            </div>

                            <div class="input-field" style="margin-top: 20px; position: relative;">
                                <label for="breed">Breed</label>
                                <select id="breed" name="breed" required onchange="handleBreedChange()">
                                    <option value="" disabled selected hidden>Select</option>
                                    <!-- Default cat breeds -->
                                    <option class="cat-breed" value="Bengal">Bengal</option>
                                    <option class="cat-breed" value="British Shorthair">British Shorthair</option>
                                    <option class="cat-breed" value="Domestic Shorthair">Domestic Shorthair</option>
                                    <option class="cat-breed" value="Maine Coon">Maine Coon</option>
                                    <option class="cat-breed" value="Norwegian Forest Cat">Norwegian Forest Cat</option>
                                    <option class="cat-breed" value="Persian">Persian</option>
                                    <option class="cat-breed" value="Ragdoll">Ragdoll</option>
                                    <option class="cat-breed" value="Russian Blue">Russian Blue</option>
                                    <option class="cat-breed" value="Scottish Fold">Scottish Fold</option>
                                    <option class="cat-breed" value="Sphynx">Sphynx</option>
                                    <!-- Default dog breeds -->
                                    <option class="dog-breed" value="Beagle">Beagle</option>
                                    <option class="dog-breed" value="Bulldog">Bulldog</option>
                                    <option class="dog-breed" value="Golden Retriever">Golden Retriever</option>
                                    <option class="dog-breed" value="Labrador">Labrador</option>
                                    <option class="dog-breed" value="Poodle">Poodle</option>
                                    <option class="dog-breed" value="Pug">Pug</option>
                                    <option class="dog-breed" value="Shih Tzu">Shih Tzu</option>
                                    <option class="dog-breed" value="Siberian Husky">Siberian Husky</option>
                                    <!-- For "Other" species -->
                                    <option class="other-breed" value="I don't know">I don't know</option>
                                    <option class="other-breed" value="Other">Other</option>
                                </select>
                                <input type="text" id="breedInput" name="breedInput" placeholder="Enter breed"
                                    style="display:none; margin-top: 10px; position: relative;">
                            </div>

                            <style>
                                .input-field {
                                    margin-bottom: 10px;
                                }

                                #speciesInput,
                                #breedInput {
                                    display: none;
                                    margin-top: 10px;
                                }
                            </style>

                            <script>
                                function handleSpeciesChange() {
                                    const speciesSelect = document.getElementById('species');
                                    const speciesInput = document.getElementById('speciesInput');
                                    const breedDropdown = document.getElementById('breed');
                                    const breedInput = document.getElementById('breedInput');

                                    // Reset breed selection and input fields
                                    breedDropdown.innerHTML = "";
                                    breedInput.style.display = "none";
                                    breedInput.value = "";

                                    // Show species input if "Other" is selected
                                    if (speciesSelect.value === "Other") {
                                        speciesInput.style.display = "block";
                                        addBreedOptions(breedDropdown, true); // Add only "I don't know" & "Other"
                                    } else {
                                        speciesInput.style.display = "none";
                                        if (speciesSelect.value === "Cat") {
                                            addBreedOptions(breedDropdown, false, ["Bengal", "Persian", "Maine Coon", "British Shorthair"]);
                                        } else if (speciesSelect.value === "Dog") {
                                            addBreedOptions(breedDropdown, false, ["Labrador", "Beagle", "Golden Retriever", "Bulldog"]);
                                        }
                                    }
                                }

                                function addBreedOptions(select, isOtherSpecies, breedList = []) {
                                    select.innerHTML = "";
                                    if (!isOtherSpecies) {
                                        breedList.forEach(breed => addOption(select, breed, breed));
                                    }
                                    addOption(select, "I don't know", "I don't know");
                                    addOption(select, "Other", "Other");
                                }

                                function handleBreedChange() {
                                    const breedSelect = document.getElementById('breed');
                                    const breedInput = document.getElementById('breedInput');

                                    // Show breed input if "Other" is selected
                                    if (breedSelect.value === "Other") {
                                        breedInput.style.display = "block";
                                    } else {
                                        breedInput.style.display = "none";
                                    }
                                }

                                function addOption(select, text, value) {
                                    const option = document.createElement("option");
                                    option.text = text;
                                    option.value = value;
                                    select.appendChild(option);
                                }

                                // Add event listener for breed dropdown change
                                document.getElementById('breed').addEventListener('change', handleBreedChange);

                            </script>


                            <div class="input-field">
                                <label for="pet_gender">Gender</label>
                                <select id="pet_gender" name="pet_gender" required>
                                    <option value="" disabled selected hidden>Select</option>
                                    <option value="Female">Female</option>
                                    <option value="Male">Male</option>
                                </select>
                            </div>
                        </div>
                        <div class="upload">
                            <label for="pet_photo">Upload a Clear Photo of Your Pet</label>
                        </div>
                        <div class="upload-container">
                            <img src="upload.png" alt="Upload Icon">
                            <p>Drop pet image here, or</p>
                            <label for="file-upload">Browse</label>
                            <input id="file-upload" type="file" name="pet_photo" accept="image/*" required>
                            <p>Supports: JPG, JPEG2000, PNG</p>
                        </div>
                    </div>
                    <div class="button-container">
                        <button type="button" class="backbtn" onclick="nextStep(-1)">
                            <span class="btnText">Back</span>
                        </button>
                        <button type="button" class="nextbtn" onclick="nextStep(1)">
                            <span class="btnText">Next</span>
                        </button>
                    </div>
                </div>
                <!-- step 3 -->
                <div class="form-step">
                    <div class="details personal">
                        <span class="title">Assessment</span>
                        <div class="fields">
                            <div class="input-field">
                                <label>Is your pet compatible with other pets? </label>
                                <div class="radio-group" style="display: flex; gap: 1rem; align-items: center;">
                                    <label>
                                        <input type="radio" name="compatible_with_pets" value="Yes"> Yes
                                    </label>
                                    <label>
                                        <input type="radio" name="compatible_with_pets" value="No" required> No
                                    </label>
                                </div>
                            </div>
                            <div class="input-field">
                                <label>Spayed/Neutered</label>
                                <div class="radio-group" style="display: flex; gap: 1rem; align-items: center;">
                                    <label>
                                        <input type="radio" name="spayed_neutered" value="Yes"> Yes
                                    </label>
                                    <label>
                                        <input type="radio" name="spayed_neutered" value="No" required> No
                                    </label>
                                </div>
                            </div>
                            <div class="input-field">
                                <label for="issue">How would you describe your pet's temperament?</label>
                                <select id="issue" name="temperament" required onchange="toggleOtherTemperament()">
                                    <option value="" disabled selected hidden>Select</option>
                                    <option value="affectionate">Affectionate</option>
                                    <option value="aggressive">Aggressive</option>
                                    <option value="calm">Calm</option>
                                    <option value="energetic">Energetic</option>
                                    <option value="friendly">Friendly</option>
                                    <option value="nervous">Nervous</option>
                                    <option value="playful">Playful</option>
                                    <option value="shy">Shy</option>
                                    <option value="other">Other</option>
                                </select>

                                <!-- Input field for custom temperament -->
                                <input type="text" id="other_temperament" name="other_temperament"
                                    placeholder="Please specify" style="display: none;">
                            </div>

                            <script>
                                function toggleOtherTemperament() {
                                    const temperamentSelect = document.getElementById('issue');
                                    const otherTemperamentInput = document.getElementById('other_temperament');

                                    if (temperamentSelect.value === 'other') {
                                        otherTemperamentInput.style.display = 'block';
                                        otherTemperamentInput.removeAttribute('disabled');
                                    } else {
                                        otherTemperamentInput.style.display = 'none';
                                        otherTemperamentInput.setAttribute('disabled', 'disabled');
                                        otherTemperamentInput.value = ''; // Clear value
                                    }
                                }
                            </script>


                            <div class="input-field">
                                <label for="pet-allergies">Does your pet have any known allergies?</label>
                                <select id="pet-allergies" name="known_allergies" required
                                    onchange="toggleOtherAllergy()">
                                    <option value="" disabled selected hidden>Select</option>
                                    <option value="none">No known allergies</option>
                                    <option value="food">Food allergies</option>
                                    <option value="chicken">Chicken</option>
                                    <option value="beef">Beef</option>
                                    <option value="dairy">Dairy</option>
                                    <option value="grains">Grains</option>
                                    <option value="fish">Fish</option>
                                    <option value="pollen">Pollen allergies</option>
                                    <option value="dust">Dust allergies</option>
                                    <option value="mold">Mold allergies</option>
                                    <option value="fleas">Flea allergies</option>
                                    <option value="other">Other</option>
                                </select>

                                <!-- Input field for custom allergy -->
                                <input type="text" id="other_allergy" name="other_allergy" placeholder="Please specify"
                                    style="display: none;">
                            </div>

                            <script>
                                function toggleOtherAllergy() {
                                    const allergySelect = document.getElementById('pet-allergies');
                                    const otherAllergyInput = document.getElementById('other_allergy');

                                    if (allergySelect.value === 'other') {
                                        otherAllergyInput.style.display = 'block';
                                        otherAllergyInput.removeAttribute('disabled');
                                    } else {
                                        otherAllergyInput.style.display = 'none';
                                        otherAllergyInput.setAttribute('disabled', 'disabled');
                                        otherAllergyInput.value = '';
                                    }
                                }
                            </script>

                            <div class="input-field">
                                <label for="behavior-types">Select known behavioral issue(s):</label>
                                <select id="behavior-types" name="behavioral_issues" required
                                    onchange="toggleOtherBehavior()">
                                    <option value="">Select</option>
                                    <option value="aggression">Aggression</option>
                                    <option value="anxiety">Anxiety</option>
                                    <option value="destructive_behavior">Destructive Behavior</option>
                                    <option value="fear">Fear of Loud Noises</option>
                                    <option value="separation_anxiety">Separation Anxiety</option>
                                    <option value="hyperactivity">Hyperactivity</option>
                                    <option value="inappropriate_elimination">Inappropriate Elimination</option>
                                    <option value="jumping_up">Jumping Up on People</option>
                                    <option value="nervousness">Nervousness or Shyness</option>
                                    <option value="pacing">Pacing or Restlessness</option>
                                    <option value="other">Other</option>
                                </select>

                                <!-- Input field for custom behavioral issue -->
                                <input type="text" id="other_behavior" name="other_behavior"
                                    placeholder="Please specify" style="display: none;">
                            </div>

                            <script>
                                function toggleOtherBehavior() {
                                    const behaviorSelect = document.getElementById('behavior-types');
                                    const otherBehaviorInput = document.getElementById('other_behavior');

                                    if (behaviorSelect.value === 'other') {
                                        otherBehaviorInput.style.display = 'block';
                                        otherBehaviorInput.removeAttribute('disabled');
                                    } else {
                                        otherBehaviorInput.style.display = 'none';
                                        otherBehaviorInput.setAttribute('disabled', 'disabled');
                                        otherBehaviorInput.value = '';
                                    }
                                }
                            </script>

                            <div class="input-field">
                                <label>Does your pet have any known medical conditions?</label>
                                <div class="radio-group" style="display: flex; gap: 1rem; align-items: center;">

                                    <label style="display: flex; align-items: center; gap: 0.5rem;">
                                        <input type="radio" name="medical_issues" value="yes"
                                            onclick="toggleField('medical-details', true)">
                                        Yes
                                    </label>
                                    <label style="display: flex; align-items: center; gap: 0.5rem;">
                                        <input type="radio" name="medical_issues" value="no"
                                            onclick="toggleField('medical-details', false)" required>
                                        No
                                    </label>
                                </div>
                                <div id="medical-details" style="display:none;">
                                    <input type="text" name="medical_details" id="medical-input"
                                        placeholder="Provide details (condition, symptoms)">
                                </div>
                            </div>
                            <div class="input-field">
                                <label>Is your pet currently taking any medication?</label>
                                <div class="radio-group" style="display: flex; gap: 1rem; align-items: center;">
                                    <label style="display: flex; align-items: center; gap: 0.5rem;">
                                        <input type="radio" name="medications" value="yes"
                                            onclick="toggleField('medication-details', true)">
                                        Yes
                                    </label>
                                    <label style="display: flex; align-items: center; gap: 0.5rem;">
                                        <input type="radio" name="medications" value="no"
                                            onclick="toggleField('medication-details', false)" required>
                                        No
                                    </label>
                                </div>
                                <div id="medication-details" style="display:none;">
                                    <input type="text" name="medication_details" id="medication-input"
                                        placeholder="Provide details (medication, dosage, frequency)">
                                </div>
                            </div>
                            <div class="input-field" style="font-color: black;">
                                <label>Pet Vaccination Record (date, type of vaccination, image)</label>
                                <label><input type="radio" id="vaccination_yes" name="has_vaccination_record"
                                        value="yes" style="display: flex; align-items: center; gap: 0.5rem;"
                                        onchange="toggleField('vaccination-details', true)">Yes</label>
                                <label><input type="radio" id="vaccination_no" name="has_vaccination_record" value="no"
                                        style="display: flex; align-items: center; gap: 0.5rem;"
                                        onchange="toggleField('vaccination-details', false)">No</label>

                                <!-- Vaccination Details -->
                                <div class="accordion-content" id="vaccination-details" style="display:none;">
                                    <!-- Vaccination Type -->
                                    <label for="vaccination_type">Type of Vaccination:</label>
                                    <input type="text" id="vaccination_type" name="vaccination[type]"
                                        placeholder="e.g., Rabies">

                                    <!-- Vaccination Date -->
                                    <label for="vaccination_date">Date of Vaccination:</label>
                                    <input type="date" id="vaccination_date" name="vaccination[date]">

                                    <!-- Vaccination Image -->
                                    <label for="vaccination_image">Upload Vaccination Image:</label>
                                    <input type="file" id="vaccination_image" name="vaccination[image]"
                                        accept="image/*">
                                </div>
                            </div>
                            <div class="input-field">
                                <label>Has your pet recently undergone surgery?</label>
                                <div class="radio-group" style="display: flex; gap: 1rem; align-items: center;">

                                    <label style="display: flex; align-items: center; gap: 0.5rem;">
                                        <input type="radio" name="surgery" value="yes"
                                            onclick="toggleField('surgery-details', true)">
                                        Yes
                                    </label>
                                    <label style="display: flex; align-items: center; gap: 0.5rem;">
                                        <input type="radio" name="surgery" value="no"
                                            onclick="toggleField('surgery-details', false)">
                                        No
                                    </label>
                                </div>
                                <div id="surgery-details" style="display:none;">
                                    <input type="text" name="surgery_details" id="surgery-input"
                                        placeholder="Provide details (type of surgery, date)">
                                </div>
                            </div>
                            <script>
                                // Function to toggle fields based on Yes/No selection
                                function toggleField(fieldId, show) {
                                    const field = document.getElementById(fieldId);
                                    if (show) {
                                        field.style.display = 'block';
                                        field.querySelectorAll('input').forEach(input => input.removeAttribute('disabled'));
                                    } else {
                                        field.style.display = 'none';
                                        field.querySelectorAll('input').forEach(input => {
                                            input.setAttribute('disabled', 'disabled'); // Disable instead of removing "required"
                                            input.value = ''; // Clear input value
                                        });
                                    }
                                }

                            </script>
                            <script>    document.querySelector('form').addEventListener('submit', function () {
                                    document.querySelectorAll('input, select').forEach(field => {
                                        if (field.style.display === 'none') {
                                            field.disabled = false; // Ensure hidden fields are sent
                                        }
                                    });
                                });</script>
                        </div>
                    </div>
                    <div class="button-container">
                        <button type="button" class="backbtn" onclick="nextStep(-1)">
                            <span class="btnText">Back</span>
                        </button>
                        <button type="button" class="nextbtn" onclick="nextStep(1)">
                            <span class="btnText">Next</span>
                        </button>
                    </div>
                </div>


                <!-- step 4  void-->
                <div class="form-step">
                    <div class="details personal">
                        <span class="title">Step 4 Emergency Contact</span>
                        <div class="fields">
                            <!-- Step 4 fields here -->
                            <div class="input-field">
                                <label>Full Name:</label>
                                <input type="text" name="emergency_name" placeholder="" required>
                            </div>
                            <div class="input-field">
                                <label>Email:</label>
                                <input type="email" name="emergency_email" placeholder="" required>
                            </div>


                            <div class="input-field">
                                <label>Phone Number:</label>
                                <input type="number" name="emergency_number" placeholder="" required>
                            </div>
                            <div class="input-field">
                                <label for="relationship">Relationship</label>
                                <select id="relationship" name="emergency_relationship" required>
                                    <option value="" disabled selected hidden>Select</option>
                                    <option value="Male">Friend</option>
                                    <option value="Female">Grandparent</option>
                                    <option value="Female">Neighbor</option>
                                    <option value="Female">Partner/Spouse</option>
                                    <option value="Male">Relative</option>
                                    <option value="Female">Sibling</option>
                                    <option value="Female">Other</option>

                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="button-container">
                        <button type="button" class="backbtn" onclick="nextStep(-1)">
                            <span class="btnText">Back</span>
                        </button>
                        <button type="button" class="nextbtn" onclick="nextStep(1)">
                            <span class="btnText">Next</span>
                        </button>
                    </div>
                </div>
                <!-- fianl step with submit -->

                <div class="form-step">
                    <div class="details personal">
                        <h4>Pet Accommodation</h4>
                        <div id="total_price">Total Price: ₱0</div>
                        <input type="hidden" name="total_price" id="total_price_input" value="0">
                        <input type="hidden" id="room_price" value="<?php echo $room_price; ?>">
                        <!-- Fetch room price dynamically -->



                        <div class="input-field">
                            <label>Number of Days</label>
                            <div class="number-of-days-container">
                                <div class="button-group">
                                    <button type="button" class="btn btn-outline-secondary" id="decrement">-</button>
                                    <button type="button" class="btn btn-outline-secondary" id="increment">+</button>
                                </div>
                                <input type="number" id="days" name="days" class="form-control mx-2 text-center"
                                    value="1" min="1" readonly>
                            </div>
                        </div>
                        <style>
                            .number-of-days-container {
                                display: flex;
                                flex-direction: column;
                                /* Stack buttons and input field */
                                align-items: center;
                                /* Center align the buttons */
                                gap: 10px;
                                /* Add space between buttons and input */
                            }

                            .button-group {
                                display: flex;
                                gap: 10px;
                                /* Add space between increment and decrement buttons */
                            }

                            .button-group .btn {
                                padding: 5px 15px;
                                /* Adjust button size */
                                font-size: 16px;
                                /* Ensure button text is readable */
                            }

                            #days {
                                width: 100px;
                                /* Adjust width of the input field */
                                text-align: center;
                                /* Center align the value */
                            }
                        </style>
                        <!-- Start Date -->
                        <div class="input-field">
                            <label for="start_date">Start Date</label>
                            <input type="date" id="start_date" name="start_date" required>
                        </div>

                        <!-- End Date -->
                        <div class="input-field">
                            <label for="end_date">End Date</label>
                            <input type="date" id="end_date" name="end_date" readonly>
                        </div>


                        <div class="input-field">
                            <label>Reason for Boarding</label>
                            <input type="text" id="reason" name="reason" placeholder="Enter reason" required>
                        </div>

                        <div class="button-container">
                            <button type="button" class="backbtn" onclick="nextStep(-1)">
                                <span class="btnText">Back</span>
                            </button>
                            <button type="submit" name="submit" class="nextbtn">
                                <span class="btnText">Submit</span>
                            </button>
                        </div>
                    </div>

                    <?php
                    // Handle form submission for booking
                    if (isset($_POST['submit'])) {
                        // Get the form data
                        $first_name = $_POST['first_name'];
                        $middle_name = $_POST['middle_name'];
                        $last_name = $_POST['last_name'];
                        $birth_date = $_POST['birth_date'];
                        $gender = $_POST['gender'];
                        $address = $_POST['address'];
                        $email_request = $_POST['email_request'];
                        $phone_no = $_POST['phone_no'];
                        $occupation = $_POST['occupation'];
                        $social_media_link = $_POST['social_media_link'];
                        $id_pic = $_FILES['id_pic']['name']; // File upload
                        $pet_name = $_POST['pet_name'];
                        $weight = $_POST['weight'];
                        $species = mysqli_real_escape_string($con, ($_POST['species'] === 'Other' && !empty($_POST['speciesInput'])) ? $_POST['speciesInput'] : $_POST['species']);

                        $breed = mysqli_real_escape_string($con, ($_POST['breed'] === 'Other' && !empty($_POST['breedInput'])) ? $_POST['breedInput'] : $_POST['breed']);
                        $age = $_POST['age'];
                        $days = $_POST['days'];
                        $pet_gender = $_POST['pet_gender'];
                        $pet_photo = $_FILES['pet_photo']['name']; // File upload
                        $compatible_with_pets = $_POST['compatible_with_pets'];
                        $spayed_neutered = $_POST['spayed_neutered'];

                        $temperament = mysqli_real_escape_string($con, $_POST['temperament']);
                        // Handle custom relationship input
                        if ($temperament === 'other' && !empty($_POST['other_temperament'])) {
                            $temperament = mysqli_real_escape_string($con, $_POST['other_temperament']);
                        }

                        $known_allergies = mysqli_real_escape_string($con, $_POST['known_allergies']);

                        // Handle custom allergy input
                        if ($known_allergies === 'other' && !empty($_POST['other_allergy'])) {
                            $known_allergies = mysqli_real_escape_string($con, $_POST['other_allergy']);
                        }

                        $behavioral_issues = mysqli_real_escape_string($con, $_POST['behavioral_issues']);

                        // Handle custom behavioral issue input
                        if ($behavioral_issues === 'other' && !empty($_POST['other_behavior'])) {
                            $behavioral_issues = mysqli_real_escape_string($con, $_POST['other_behavior']);
                        }
                        $medical_issues = $_POST['medical_issues'];
                        $medical_details = $_POST['medical_details'];
                        $medications = $_POST['medications'];
                        $medication_details = $_POST['medication_details'];
                        $surgery = $_POST['surgery'];
                        $surgery_details = $_POST['surgery_details'];
                        $start_date = $_POST['start_date'];
                        $end_date = $_POST['end_date'];
                        $total_price = $_POST['total_price'];
                        $reason = $_POST['reason'];
                        $status = 'pending'; // Default status (initial status before confirmation)
                        $emergency_name = $_POST['emergency_name'];
                        $emergency_email = $_POST['emergency_email'];
                        $emergency_number = $_POST['emergency_number'];
                        $emergency_relationship = $_POST['emergency_relationship'];
                        $has_vaccination_record = $_POST['has_vaccination_record'];
                        $vaccination_type = !empty($_POST['vaccination']['type']) ? $_POST['vaccination']['type'] : null;
                        $vaccination_date = !empty($_POST['vaccination']['date']) ? $_POST['vaccination']['date'] : null;
                        // Handle vaccination image upload (optional)
                        $vaccination_image = null;
                        if (!empty($_FILES['vaccination']['name']['image']) && $_FILES['vaccination']['error']['image'] == 0) {
                            $target_dir = "appform/";
                            $vaccination_image = $target_dir . basename($_FILES['vaccination']['name']['image']);
                            move_uploaded_file($_FILES['vaccination']['tmp_name']['image'], $vaccination_image);

                            // Handle file upload for pictures
                            $target_dir = "appform/";
                            $target_id_pic = $target_dir . basename($_FILES['id_pic']['name']);
                            $target_pet_photo = $target_dir . basename($_FILES['pet_photo']['name']);

                            // Move uploaded files to the target directory
                            move_uploaded_file($_FILES['id_pic']['tmp_name'], $target_id_pic);
                            move_uploaded_file($_FILES['pet_photo']['tmp_name'], $target_pet_photo);

                            // Prepare SQL query to insert data into boardingapplicants
                            $sql = "INSERT INTO boardingapplicants (
            first_name, middle_name, last_name, birth_date, gender, address, email_request, phone_no, 
            occupation, social_media_link, id_pic, pet_name, weight, species, age, breed, pet_gender, pet_photo, 
            compatible_with_pets, spayed_neutered, temperament, known_allergies, behavioral_issues, 
            medical_issues, medical_details, medications, medication_details, surgery, surgery_details, 
            user_id, start_date, end_date, total_price, reason, status, has_vaccination_record, 
            vaccination_type, vaccination_date, vaccination_image, room_id,days
        ) VALUES (
            '$first_name', '$middle_name', '$last_name', '$birth_date', '$gender', '$address', '$email_request', 
            '$phone_no', '$occupation', '$social_media_link', '$id_pic', '$pet_name', '$weight', '$species', 
            '$age', '$breed', '$pet_gender', '$pet_photo', '$compatible_with_pets', '$spayed_neutered', '$temperament', 
            '$known_allergies', '$behavioral_issues', '$medical_issues', '$medical_details', '$medications', 
            '$medication_details', '$surgery', '$surgery_details', '$current_user', '$start_date', 
            '$end_date', '$total_price', '$reason', '$status', '$has_vaccination_record', '$vaccination_type', 
            '$vaccination_date', '$vaccination_image', '$room_id','$days'
        )";

                            // Execute the query
                            if ($con->query($sql)) {
                                // Successful booking
                                echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
                                echo "<script>
Swal.fire({
title: 'Booking Successful!',
text: 'Your booking has been recorded successfully.',
icon: 'success',
confirmButtonText: 'OK'
}).then((result) => {
if (result.isConfirmed) {
    window.location.href = 'index1.php';
}
});
</script>";
                            } else {
                                // Log the error
                                error_log("SQL Error: " . $con->error); // Log the error to the error log
                                echo "<script>
    Swal.fire({
        title: 'Error!',
        text: 'There was an issue with your booking: " . $con->error . "',
        icon: 'error',
        confirmButtonText: 'OK'
    }).then((result) => {
        if (result.isConfirmed) {
            window.history.back();
        }
    });
    </script>";
                            }
                        }
                    }


                    ?>
                    <script>
                        // Get references to the start and end date fields
                        const startDateInput = document.getElementById("start_date");
                        const endDateInput = document.getElementById("end_date");
                        const daysInput = document.getElementById("days");
                        const roomPrice = parseFloat(document.getElementById("room_price").value); // Room price from hidden input
                        const totalPriceDiv = document.getElementById("total_price");
                        const totalPriceInput = document.getElementById("total_price_input");

                        // Set the default start date to today
                        const today = new Date();
                        const formattedDate = today.toISOString().split('T')[0]; // Format the date as YYYY-MM-DD
                        startDateInput.value = formattedDate;

                        // Automatically update the end date based on the number of days
                        startDateInput.addEventListener("change", () => {
                            adjustDays(0); // Recalculate end date and price when start date changes
                        });

                        // Increment and Decrement buttons to adjust the number of days
                        document.getElementById("increment").addEventListener("click", () => adjustDays(1));
                        document.getElementById("decrement").addEventListener("click", () => adjustDays(-1));

                        // Adjust the end date and total price based on the number of days selected
                        function adjustDays(amount) {
                            let currentDays = parseInt(daysInput.value, 10);
                            let newDays = Math.max(1, currentDays + amount); // Ensure days is at least 1
                            daysInput.value = newDays;

                            // Update the end date based on the start date and number of days
                            if (startDateInput.value) {
                                const startDate = new Date(startDateInput.value);
                                const endDate = new Date(startDate);
                                endDate.setDate(startDate.getDate() + newDays - 1); // Calculate end date
                                endDateInput.value = endDate.toISOString().split("T")[0]; // Set the end date in YYYY-MM-DD format
                            }

                            updateTotalPrice(newDays); // Update the total price based on the new number of days
                        }

                        // Function to update the total price based on the number of days
                        function updateTotalPrice(days) {
                            const totalPrice = roomPrice * days;
                            totalPriceDiv.textContent = `Total Price: ₱${totalPrice.toFixed(2)}`;
                            totalPriceInput.value = totalPrice.toFixed(2);
                        }

                        // Initialize with the current number of days and total price
                        adjustDays(0);

                    </script>
            </form>
    </div>

    <script>
        let currentStep = 0;

        // Function to show the current step
        function showStep(step) {
            const steps = document.querySelectorAll('.form-step');
            steps.forEach((form, index) => {
                form.classList.toggle('active', index === step);
            });
        }

        // Function to check if all required fields are filled
        function areFieldsFilled(step) {
            const currentStepElement = document.querySelectorAll('.form-step')[step];
            const requiredFields = currentStepElement.querySelectorAll('input[required], select[required], textarea[required]');

            // Check each required field
            for (let field of requiredFields) {
                if (!field.value.trim()) {
                    return false; // If any required field is empty, return false
                }
            }
            return true; // All required fields are filled
        }

        // Function to go to the next or previous step
        function nextStep(direction) {
            const steps = document.querySelectorAll('.form-step');

            // // If user clicks "Next", check if the current step is valid (all required fields are filled)
            // if (direction === 1 && !areFieldsFilled(currentStep)) {
            //     alert("Please fill in all required fields before proceeding.");
            //     return; // Prevent going to the next step if required fields are not filled
            // }

            currentStep += direction;

            // Ensure we don't go out of bounds
            if (currentStep < 0) currentStep = 0;
            if (currentStep >= steps.length) currentStep = steps.length - 1;

            showStep(currentStep);
        }

        // Initialize the first step
        showStep(currentStep);
    </script>

</body>

</html>