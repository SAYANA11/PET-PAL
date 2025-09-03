<?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');

if (!isset($_SESSION['user_type']) || !isset($_SESSION['email'])) {
    header("Location: ../login/login.php");  // Redirect to login page
    exit;
}

// Inserting query code
if (isset($_GET['post_id'])) {
    $encrypted_post_id = $_GET['post_id'];

    // Get the email from session
    $email = $_SESSION['email'];
    $user_id = $_SESSION['user_id'];
    // Decrypt the post_id
    $post_id = encryptor('decrypt', $encrypted_post_id);

}

// Select user info from profile 
$sql = "
    SELECT 
        user_profile.phone, 
        user_profile.social_media, 
        signup.first_name, 
        signup.middle_name, 
        user_profile.gender, 
        user_profile.occupation, user_profile.street,user_profile.barangay_text,user_profile.city_text,
        signup.last_name 
    FROM user_profile
    INNER JOIN signup ON user_profile.user_id = signup.user_id
    WHERE user_profile.user_id = $user_id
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
    $street = $row['street'];
    $barangay_text = $row['barangay_text'];
    $city_text = $row['city_text'];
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
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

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
            color: #194e86;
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
            color: #194e86;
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
            background-color: #194e86;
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
            background-color: #194e86;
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
            background-color: #194e86;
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

    <div class="container">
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
                margin-bottom: 17px;
            }

            .button-container {
                margin-top: 20px;
            }
        </style>

        <header style="color: #2c3e50;">ADOPTION APPLICATION FORM</header>
        <form id="adoptionForm" action="" method="POST" enctype="multipart/form-data">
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
                            <label for="gender">Gender</label>
                            <select id="gender" name="gender" required>
                                <option value="<?php echo $gender ?>" disabled selected hidden><?php echo $gender ?>
                                </option>
                                <option value="Female">Female</option>
                                <option value="Male">Male</option>
                            </select>
                        </div>
                        <div class="input-field">
                                <label for="address">Address</label>
                                <input type="text" id="address" name="address" value="<?php echo $barangay_text?>,<?php echo $street?>,<?php echo $city_text?>" placeholder="Enter your address"
                                    required />
                            </div>
                        <div class="input-field">
                            <label>Email</label>
                            <input type="email" name="email_request" placeholder="" value="<?php echo $email ?>"
                                required>
                        </div>
                        <div class="input-field">
                            <label>Phone Number</label>
                            <input type="number" name="phone_no" placeholder="" value="<?php echo $phone ?>" required>
                        </div>
                        <div class="input-field">
                            <label>Occupation</label>
                            <input type="text" name="occupation" placeholder="" value="<?php echo $occupation ?>"
                                required>
                        </div>
                        <div class="input-field">
                            <label>Social Media Profile Link</label>
                            <input type="url" name="social_media_link" placeholder="Enter Facebook or other Social Link"
                                value="<?php echo $social_media ?>" required>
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
                        <a href="javascript:history.back()" class="backbtn">
                            <span class="btnText">Cancel</span>
                        </a>
                        <button type="button" class="nextbtn" onclick="nextStep(1)">Next</button>

                    </div>
                </div>
            </div>
            <!-- step 2 -->
            <div class="form-step">
                <div class="details personal">
                    <span class="title">Questionnaire</span>

                    <div class="fields">
                    <div class="input-field">
                            <label for="building_type">What type of building do you live in?</label>
                            <select id="building_type" name="building_type" required>
                                <option value="" disabled selected hidden>Select</option>
                                <option value="Apartment">Apartment</option>
                                <option value="Condominium">Condominium</option>
                                <option value="House">House</option>
                                <option value="other">Other</option>
                            </select>
                            <input type="text" id="other_building_type" name="other_building_type"
                                placeholder="Please specify" style="display: none;">
                        </div>

                        <script>
                            document.getElementById('building_type').addEventListener('change', function () {
                                var otherInput = document.getElementById('other_building_type');
                                if (this.value === 'other') {
                                    otherInput.style.display = 'block';
                                } else {
                                    otherInput.style.display = 'none';c
                                }
                            });
                        </script>       

                        <div class="input-field">
                            <label>How many people are do you live with?</label>
                            <input type="number" name="number_people" placeholder="" required>
                        </div>
                        <div class="input-field">
                            <label for="gender">Aside from you,who will be responsible for taking care of your
                                pet?</label>
                            <select id="care_responsible" name="care_responsible" required>
                                <option value="" disabled selected hidden>Select</option>
                                <option value="Male">Friend</option>
                                <option value="Female">Grandparent</option>
                                <option value="Female">Neighbor</option>
                                <option value="Female">Partner/Spouse</option>
                                <option value="Male">Relative</option>
                                <option value="Female">Roommate/Housemate</option>
                                <option value="Female">Sibling</option>
                                <option value="Female">None (I will be solely responsible)</option>
                            </select>
                        </div>
                        <div class="input-field">
                            <label>Do you currently have any pets?</label>
                            <div class="radio-group">
                                <label>
                                    <input type="radio" name="pet_question" value="yes" required> Yes
                                </label>
                                <label>
                                    <input type="radio" name="pet_question" value="no"> No
                                </label>
                            </div>

                        </div>

                        <div class="input-field">
                            <label>Are any members of your household allergic to animals?</label>
                            <div class="radio-group">
                                <label>
                                    <input type="radio" name="allergic" value="yes" required> Yes
                                </label>
                                <label>
                                    <input type="radio" name="allergic" value="no"> No
                                </label>
                            </div>
                        </div>

                        <div class="input-field">
                            <label>Have you had pets in the past?</label>
                            <div class="radio-group">
                                <label>
                                    <input type="radio" name="pet_past" value="yes" required> Yes
                                </label>
                                <label>
                                    <input type="radio" name="pet_past" value="no"> No
                                </label>
                            </div>
                        </div>
                        <div class="input-field">
                            <label>Are you willing to provide veterinary care for your pet, including routine
                                vaccinations?
                            </label>
                            <div class="radio-group">
                                <label>
                                    <input type="radio" name="veterinary" value="yes" required> Yes
                                </label>
                                <label>
                                    <input type="radio" name="veterinary" value="no"> No
                                </label>
                            </div>
                        </div>

                        <div class="input-field">
                            <label>Are you willing to provide preventive treatments for your pet, such as flea and
                                tick control?</label>
                            <div class="radio-group">
                                <label>
                                    <input type="radio" name="preventive_treatments" value="yes" required> Yes
                                </label>
                                <label>
                                    <input type="radio" name="preventive_treatments" value="no"> No
                                </label>
                            </div>
                        </div>
                        <div class="input-field">
                            <label>Are you willing to invest time and money in training if needed?</label>
                            <div class="radio-group">
                                <label>
                                    <input type="radio" name="invest" value="yes" required> Yes
                                </label>
                                <label>
                                    <input type="radio" name="invest" value="no"> No
                                </label>
                            </div>
                        </div>
                        <div class="input-field">
                            <label>Why do you want to adopt this pet?
                            </label>
                            <input type="text" name="why_adopt" placeholder="" required>
                        </div>
                    </div>
                </div>
                <div class="button-container">
                    <button type="button" class="backbtn" onclick="nextStep(-1)">
                        <span class="btnText">Back</span>
                    </button>
                    <button type="button" class="nextbtn" onclick="nextStep(1)">Next</button>
                </div>
            </div>
            <!-- step 3 -->
            <div class="form-step">
                <div class="details personal">
                    <span class="title">Emergency Contact</span>
                    <div class="fields">
                        <div class="input-field">
                            <label>First Name</label>
                            <input type="text" name="emergency_name" placeholder="" required>
                        </div>
                        <div class="input-field">
                            <label>Middle Name</label>
                            <input type="text" name="emergency_middlename" placeholder="" required>
                        </div>
                        <div class="input-field">
                            <label>Last Name</label>
                            <input type="text" name="emergency_lastname" placeholder="" required>
                        </div>
                        <div class="input-field">
                            <label for="gender">Gender</label>
                            <select id="gender" name="emergency_gender" required>
                                <option value="" disabled selected hidden>Select</option>
                                <option value="Female">Female</option>
                                <option value="Male">Male</option>
                            </select>
                        </div>
                        <div class="input-field">
                            <label for="relationship">Relationship</label>
                            <select id="relationship" name="emergency_relationship" required
                                onchange="toggleOtherRelationship()">
                                <option value="" disabled selected hidden>Select</option>
                                <option value="Friend">Friend</option>
                                <option value="Grandparent">Grandparent</option>
                                <option value="Neighbor">Neighbor</option>
                                <option value="Partner/Spouse">Partner/Spouse</option>
                                <option value="Relative">Relative</option>
                                <option value="Sibling">Sibling</option>
                                <option value="other">Other</option>
                            </select>

                            <!-- Input field for custom relationship -->
                            <input type="text" id="other_relationship" name="other_relationship"
                                placeholder="Please specify" style="display: none;" required>
                        </div>

                        <script>
                            function toggleOtherRelationship() {
                                const relationshipSelect = document.getElementById('relationship');
                                const otherRelationshipInput = document.getElementById('other_relationship');

                                if (relationshipSelect.value === 'other') {
                                    otherRelationshipInput.style.display = 'block';
                                    otherRelationshipInput.required = true;
                                } else {
                                    otherRelationshipInput.style.display = 'none';
                                    otherRelationshipInput.required = false;
                                }
                            }
                        </script>


                        <div class="input-field">
                            <label>Phone Number</label>
                            <input type="number" name="emergency_number" placeholder="" required>
                        </div>

                    </div>
                    <div class="button-container" style="margin-top: 100px;">
                        <button type="button" class="backbtn" onclick="nextStep(-1)">
                            <span class="btnText">Back</span>
                        </button>
                        <button type="submit" name="submit" class="nextbtn">
                            <span class="btnText">Submit</span>
                        </button>
                    </div>
                </div>
        </form>
    </div>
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

            // If user clicks "Next", check if the current step is valid (all required fields are filled)
            if (direction === 1 && !areFieldsFilled(currentStep)) {
                alert("Please fill in all required fields before proceeding.");
                return; // Prevent going to the next step if required fields are not filled
            }

            currentStep += direction;

            // Ensure we don't go out of bounds
            if (currentStep < 0) currentStep = 0;
            if (currentStep >= steps.length) currentStep = steps.length - 1;

            showStep(currentStep);
        }

        // Initialize the first step
        showStep(currentStep);
    </script>
    <?php
    if (isset($_POST['submit'])) {
        // Collecting form data
        $email_request = $_POST['email_request'];
        $first_name = $_POST['first_name'];
        $middle_name = $_POST['middle_name'];
        $last_name = $_POST['last_name'];
        $birth_date = $_POST['birth_date'];
        $gender = $_POST['gender'];
        $occupation = $_POST['occupation'];
        $phone_no = $_POST['phone_no'];
        $address = $_POST['address'];
        $social_media_link = $_POST['social_media_link'];
        $building_type = mysqli_real_escape_string($con, $_POST['building_type']);
        // Check if the 'Other' option was selected
        if ($building_type === 'other' && !empty($_POST['other_building_type'])) {
            $building_type = mysqli_real_escape_string($con, $_POST['other_building_type']);
        }
        $allergic = $_POST['allergic'];
        $care_responsible = $_POST['care_responsible'];
        $number_people = $_POST['number_people'];
        $preventive_treatments = $_POST['preventive_treatments'];
        $pet_question = $_POST['pet_question'];
        $pet_past = $_POST['pet_past'];
        $invest = $_POST['invest'];
        $veterinary = $_POST['veterinary'];
        $why_adopt = $_POST['why_adopt'];
        $emergency_name = $_POST['emergency_name'];
        $emergency_middle_name = $_POST['emergency_middlename'];
        $emergency_last_name = $_POST['emergency_lastname'];
        $emergency_number = $_POST['emergency_number'];
        $emergency_relationship = mysqli_real_escape_string($con, $_POST['emergency_relationship']);
        // Handle custom relationship input
        if ($emergency_relationship === 'other' && !empty($_POST['other_relationship'])) {
            $emergency_relationship = mysqli_real_escape_string($con, $_POST['other_relationship']);
        }

        $status = 'Pending';
        $id_pic = $_FILES['id_pic']['name'];
        $temp_image = $_FILES['id_pic']['tmp_name'];

        if (move_uploaded_file($temp_image, "appform/$id_pic")) {
            // Insert query
            $query = "INSERT INTO adoptionapplication
    (post_id, email_request, email, first_name, middle_name, last_name, birth_date, gender, occupation, phone_no,
    address, social_media_link, id_pic, building_type, allergic, care_responsible, number_people, preventive_treatments,
    pet_question, pet_past, invest, veterinary, why_adopt, emergency_name, emergency_middlename, emergency_lastname,
    emergency_number, emergency_relationship, user_id)
    VALUES ('$post_id', '$email_request','$email', '$first_name', '$middle_name', '$last_name', '$birth_date',
    '$gender', '$occupation', '$phone_no', '$address', '$social_media_link', '$id_pic', '$building_type', '$allergic',
    '$care_responsible', '$number_people', '$preventive_treatments', '$pet_question', '$pet_past', '$invest',
    '$veterinary', '$why_adopt', '$emergency_name', '$emergency_middle_name', '$emergency_last_name',
    '$emergency_number', '$emergency_relationship', '$user_id')";

            // Execute query
            if (mysqli_query($con, $query)) {
                echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        Swal.fire({
            title: 'Success!',
            text: 'Request form sent successfully!',
            icon: 'success',
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'index1.php';
            }
        });
    </script>";
            } else {
                echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        Swal.fire({
            title: 'Error!',
            text: '" . mysqli_error($con) . "',
            icon: 'error',
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'index1.php';
            }
        });
    </script>";
            }
        }
    }
    ?>
</body>

</html>