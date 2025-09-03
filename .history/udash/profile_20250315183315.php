<?php
session_start();
include('../config/config.php');
include('user_function.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'user') {
    header("Location: ../login/login.php");  // Redirect to login page
    exit();
}
// Fetch adoption requests
$current_user_id = $_SESSION['user_id'];
$current_user_email = $_SESSION['email'];

$user_profile_data = user_profile($con);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - PETPAL</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-self;
        }

        .sidebar {
            height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: #fafcfd;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            padding-top: 20px;
            z-index: 1000;
        }

        .sidebar .nav-link {
            color: black;
            padding: 10px;
        }

        .sidebar .nav-link.active {
            background-color: #0085dd;
            color: white;
            border-radius: 12px;
        }

        .sidebar .nav-link:hover {
            background-color: #007bda;
            color: rgb(255, 255, 255);
            border-radius: 12px;
        }

        .sidebar .nav-link i {
            margin-right: 8px;
        }

        /* Style for search bar */
        .search-bar {
            margin: 20px 0;
            margin-left: 40%;
            /* Adjust based on sidebar width */
        }

        .search-bar input {
            width: 50%;
            padding: 10px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        /* Style for main content */
        .main-content {
            margin-left: 250px;
            /* Space for sidebar */
            padding: 20px;
            background-color: #e9ecef;
        }

        /* Style for profile section */
        #profileSection {
            margin-top: 20px;
        }

        .card {
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
        }

        .edit-profile-pic {
            position: absolute;
            bottom: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 50%;
            padding: 10px;
            cursor: pointer;
        }

        .edit-profile-pic i {
            font-size: 24px;
            color: #0085dd;
        }

        .info-box {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        .resizable {
            resize: vertical;
            overflow: auto;
        }

        .back-icon {
            display: inline-block;
            outline: 0;
            border: 0;
            cursor: pointer;
            background: #0085dd;
            color: #FFFFFF;
            border-radius: 8px;
            padding: 12px 22px 14px;
            font-size: 14px;
            font-weight: 700;
            line-height: 1;
            transition: transform 200ms, background 200ms;
            border-radius: 5px;
        }

        .header h2 {
            margin-left: 0px;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <?php include('sidebar.php'); ?>

    <!-- Main Content -->
    <div class='main-content'>
        <div id='profileSection' class='section'>
            <h4>Account Information</h4>
            <div class='card'>
                <div class='card-body'>
                    <div class='row'>
                        <!-- Profile Picture -->
                        <div class='col-md-4 text-center'>
                            <div class='position-relative'>
                                <img src='<?php echo !empty($user_profile_data['picture']) ? "profile_pic/" . $user_profile_data['picture'] : "profile.png"; ?>'
                                    class='rounded-circle mb-3' alt='User Picture' width='200' height='200'>

                                <!-- Clickable profile picture edit icon -->
                                <label for='fileInput' class='edit-profile-pic'>
                                    <!-- <i class='fas fa-edit'></i> -->
                                    <input type='file' id='fileInput' style='display:none;'>
                                </label>
                            </div>
                        </div>
                        <!-- Profile Picture and other layout remains unchanged -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <p class="card-text"><i class="fas fa-user"></i> Full Name:</p>
                                <div class="info-box full-name-box"> <!-- Added the .full-name-box class here -->
                                    <?php
                                    $first_name = !empty($user_profile_data['first_name']) ? htmlspecialchars($user_profile_data['first_name']) : 'Not Provided';
                                    $middle_name = !empty($user_profile_data['middle_name']) ? htmlspecialchars($user_profile_data['middle_name']) : 'Not Provided';
                                    $last_name = !empty($user_profile_data['last_name']) ? htmlspecialchars($user_profile_data['last_name']) : 'Not Provided';

                                    echo $first_name . ' ' . $middle_name . ' ' . $last_name;
                                    ?>
                                </div>
                            </div>
                        </div>

                        <style>
                            .info-box.full-name-box {
                                max-width: 150px;
                                /* Adjust width as needed */
                                display: inline-block;
                                /* Prevents full-width stretching */
                                padding: 8px 12px;
                                /* Adds proper spacing */
                                text-align: center;
                                /* Centers the text for better appearance */
                                border: 1px solid #ddd;
                                /* Matches the other info boxes */
                                border-radius: 4px;
                                /* Smooth corners */
                                background-color: #f8f9fa;
                                /* Consistent background */
                            }
                        </style>

                        <div class="col-md-8">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <p class="card-text"><i class="fas fa-user"></i> Username:</p>
                                    <div class="info-box"><?php echo $user_profile_data['full_name']; ?></div>
                                </div>
                                <div class="col-md-6">
                                    <p class="card-text"><i class="fas fa-birthday-cake"></i> Age:</p>
                                    <div class="info-box"><?php echo $user_profile_data['age']; ?></div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <p class="card-text"><i class="fas fa-venus-mars"></i> Gender:</p>
                                    <div class="info-box"><?php echo $user_profile_data['gender']; ?></div>
                                </div>
                                <div class="col-md-6">
                                    <p class="card-text"><i class="fas fa-phone"></i> Phone Number:</p>
                                    <div class="info-box"><?php echo $user_profile_data['phone']; ?></div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <p class="card-text"><i class="fab fa-facebook"></i> Social Media:</p>
                                    <div class="info-box"><a href="<?php echo $user_profile_data['social_media']; ?>"
                                            target="_blank"><?php echo $user_profile_data['social_media']; ?></a></div>
                                </div>
                                <div class="col-md-6">
                                    <p class="card-text"><i class="fas fa-envelope"></i> Email:</p>
                                    <div class="info-box"><?php echo $user_profile_data['email']; ?></div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <p class="card-text"><i class="fas fa-briefcase"></i> Occupation:</p>
                                    <div class="info-box"><?php echo $user_profile_data['occupation']; ?></div>
                                </div>
                                <div class="col-md-6">
                                    <p class="card-text"><i class="fas fa-map-marker"></i> Address:</p>
                                    <div class="info-box">
                                        <?php
                                        $city = !empty($user_profile_data['city_text']) ? htmlspecialchars($user_profile_data['city_text']) : 'Not Provided';
                                        $barangay = !empty($user_profile_data['barangay_text']) ? htmlspecialchars($user_profile_data['barangay_text']) : 'Not Provided';
                                        echo $city . ', ' . $barangay;
                                        ?>
                                    </div>
                                </div>

                            </div>
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <p class="card-text"><i class="fas fa-info-circle"></i> Bio:</p>
                                    <div class="info-box resizable"><?php echo $user_profile_data['bio']; ?></div>
                                </div>
                            </div>
                            <?php
                            echo '<div class="text-center mt-3">' . $user_profile_data['edit_link'] . '</div>';
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>