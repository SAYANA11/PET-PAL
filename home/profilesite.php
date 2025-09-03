<?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'user') {
    header("Location: ../../login/login.php");  // Redirect to login page
    exit();
}

if (isset($_GET['post_id'])) {
    $encrypted_post_id = $_GET['post_id'];
    $post_id = encryptor('decrypt', $encrypted_post_id); // Decrypt the user_id
}

if ($post_id) {
    $post_id = mysqli_real_escape_string($con, $post_id);

    $select_query = "SELECT pet_request.*, 
    user_profile.address, 
    user_profile.picture, 
    user_profile.age, 
    user_profile.gender, 
    user_profile.phone, 
    user_profile.email, 
    user_profile.full_name, 
    user_profile.occupation, 
    user_profile.bio, 
    user_profile.social_media,
    signup.user_type
FROM pet_request 
JOIN user_profile ON pet_request.user_id = user_profile.user_id 
JOIN signup ON user_profile.user_id = signup.user_id
WHERE pet_request.post_id = '$post_id'";


    $result_query = mysqli_query($con, $select_query);

    if ($result_query) {
        if (mysqli_num_rows($result_query) > 0) {
            $row = mysqli_fetch_assoc($result_query);
            $post_id = $row["post_id"];
            $picture = "../udash/profile_pic/" . $row["picture"];
            $age = $row["age"];
            $gender = $row["gender"];
            $phone = $row["phone"];
            $email = $row["email"];
            $full_name = $row["full_name"];
            $occupation = $row["occupation"];
            $bio = $row["bio"];
            $social_media = $row["social_media"];
            $address = $row["address"];
            $user_type = $row["user_type"];




            if (!file_exists($picture)) {
                echo "<p>Error: Image not found at $picture</p>";
            }


        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | Petpal</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600&display=swap"
        rel="stylesheet">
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
            margin-left: -20px;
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
            background: #fff;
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
            height: 450px;
            border-radius: 6px;
            padding: 30px;
            margin: 30px auto;
            background-color: #ffffff;
            box-shadow: 0 5px 10px rgb(116, 131, 231);
            display: flex;
            flex-direction: column;
        }

        .button-container {
            display: flex;
            justify-content: flex-end;
        }

        .container form button {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 45px;
            max-width: 200px;
            width: 100%;
            border: none;
            outline: none;
            color: #ccc;
            border-radius: 5px;
            margin: 10px 0;
            background-color: #2a3153;
            transition: all 0.3s linear;
            cursor: pointer;
            margin-bottom: -10px;
        }

        header {
            font-size: 20px;
            font-weight: 600;
            color: #0085dd;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        form {
            position: relative;
            margin-top: 20px;
            min-height: 320px;
            background-color: #ffffff;
        }

        .details {
            margin-top: 20px;
        }

        .title {
            font-size: 16px;
            font-weight: 500;
            margin: 6px 0;
            color: #0085dd;
        }

        .fields {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .input-field {
            flex-basis: calc(50% - 10px);
            margin-bottom: 10px;
        }

        .input-field.full-width {
            flex-basis: 100%;
        }

        .input-field label {
            font-size: 17px;
            color: #0085dd;
            margin-bottom: 6px;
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
            border-bottom: 1px solid #ccc;
            outline: none;
            height: 30px;
            padding: 5px 0;
            font-size: 16px;
            width: 100%;
        }

        .input-field input[type="text"]::placeholder,
        .input-field input[type="email"]::placeholder,
        .input-field input[type="url"]::placeholder,
        .input-field input[type="number"]::placeholder,
        .input-field input[type="date"]::placeholder {
            color: #aaa;
        }

        .input-field .paragraph {
            font-size: 11px;
            color: #0085dd;
            margin-top: -10px;
            margin-bottom: 0px;
        }

        .input-field .radio-group {
            display: flex;
            align-items: center;
        }

        .input-field .radio-group input[type="radio"] {
            margin-right: 5px;
        }

        .input-field .radio-group label {
            margin-right: 20px;
        }

        .input-field a {
            text-decoration: none;
            color: #0085dd;
        }

        .input-field a:hover {
            text-decoration: underline;
        }

        .profile-picture {
            float: left;
            margin-right: 20px;
            margin-top: -40px;
        }

        .profile-picture img {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            display: block;
            margin: 0 auto;
        }

        .bio-box {
            margin-top: 5px;
            display: flex;
            justify-content: center;

        }

        .box1 {
    background-color: #ffffff;
    border: 1px solid #d2d1d3;
    border-radius: 10px;
    box-shadow: 0 4px 4px rgba(0, 0, 0, 0.05);
    padding: 15px;
    width: 80%;
    max-width: 900px;
    text-align: center;
    margin: 5px auto; 
    overflow: auto; 
    min-height: 100px; 
    max-height: none; 
}
.box header {
    font-size: 15px;
    font-weight: bold;
    color: #0085dd;
    margin-bottom: 10px;
        }

.bio-content {
    color: #0085dd;
    font-size: 16px;
    line-height: 1.6;
    margin-top: -30px;
    word-wrap: break-word; 
    white-space: normal;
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
    </style>
</head>

<body>
    <?php include('nav.php'); ?>

    <div class="container">
        <header><strong>PROFILE</strong></header>
        <form action="ff_p2.html" method="GET">
            <div class="form first">
                <div class="details personal">
                    <div class="profile-picture">
                        <img src="<?php echo $picture; ?>" class="rounded-circle mb-3" alt="User Picture" width="200"
                            height="200">
                        <input type="file" id="fileInput" style="display:none;">
                    </div>
                    <div class="fields">
                        <div class="input-field">
                            <label><i class="fas fa-user"></i><strong> Name:</strong> <?php echo $full_name; ?></label>
                        </div>
                        <div class="input-field">
                            <label><i class="fas fa-birthday-cake"></i><strong> Age:</strong>
                                <?php echo $age; ?></label>
                        </div>
                        <div class="input-field">
                            <label><strong>
                                    <?php
                                    echo ($user_type === 'admin')
                                        ? '<i class="fa fa-map-marker" aria-hidden="true"></i> Address:'
                                        : '<i class="fas fa-venus-mars"></i> Gender:';
                                    ?>
                                </strong>
                                <?php
                                if ($user_type === 'admin') {
                                    echo $address; // Show address for admin
                                } else {
                                    echo $gender; // Show gender for users
                                }
                                ?>
                            </label>

                        </div>
                        <div class="input-field">
                            <label><i class="fas fa-phone"></i><strong> Phone Number:</strong>
                                <?php echo $phone; ?></label>
                        </div>
                        <div class="input-field">
                            <label><i class="fab fa-facebook"></i><strong> Social Media:</strong> <a
                                    href="<?php echo $social_media; ?>"
                                    target="_blank"><?php echo $full_name; ?></a></label>
                        </div>
                        <div class="input-field">
                            <label><i class="fas fa-envelope"></i><strong> Email:</strong> <?php echo $email; ?></label>
                        </div>
                        <div class="input-field">
                            <label><i class="fas fa-briefcase"></i><strong> Occupation:</strong>
                                <?php echo $occupation; ?></label>
                        </div>
                        <div class="bio-box">
                            <div class="box1">
                                <header><i class="fas fa-info-circle"></i> Bio:</header>
                                <div class="bio-content">
                                    <p><?php echo $bio; ?>.</p>
                                </div>
                            </div>
                        </div>
                    </div>
        </form>
    </div>

</body>

</html>