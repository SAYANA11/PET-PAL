<?php
session_start();
include('../config/config.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'user') {
    header("Location: ../login/login.php");  // Redirect to login page
    exit();
  }
  // Fetch adoption requests
  $current_user_id = $_SESSION['user_id'];
  $current_user_email = $_SESSION['email'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - PETPAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .sidebar {
            height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: #fafcfd;
            box-shadow: black;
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
            color: rgb(0, 0, 0);
            border-radius: 12px;
        }

        .sidebar .nav-link i {
            margin-right: 8px;
        }

        .sidebar-logo {
            width: 100%;
            max-width: 150px;
            height: auto;
            margin-bottom: 20px;
        }

        .round-image {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
        }

        .search-container {
            position: relative;
            width: 75%;
        }

        .search-bar {
            padding-left: 70px;
        }

        .search-icon {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
        }

        .content {
            padding: 20px;
            background-color: #e9ecef;
            min-height: 70vh;
        }

        #myPetSection {
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        #petsContainer {
            margin-top: 15px;
        }

        .mb-3 {
            margin-bottom: 15px;
        }

        .form-label {
            font-weight: bold;
        }

        .form-control {
            border-radius: 4px;
            border: 1px solid #ced4da;
        }

        .form-control:focus {
            border-color: #194e86;
            box-shadow: 0 0 5px rgba(30, 105, 185, 0.25);
        }

        .row {
            margin-bottom: 15px;
        }

        #resultContainer {
            margin-top: 20px;
            padding: 15px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        #resultImage {
            max-width: 100%;
            height: auto;
        }

        .add-new-pet {
            display: flex;
            align-items: center;
            color: #89CFF0;
            text-decoration: none;
            font-weight: bold;
        }

        .add-new-pet:hover {
            text-decoration: underline;
        }

        .add-new-pet i {
            margin-left: 5px;
        }

        .pindot-view {
            display: inline-block;
            outline: 0;
            border: 0;
            cursor: pointer;
            background: #0085dd;
            color: #FFFFFF;
            border-radius: 8px;
            padding: 12px 20px 14px;
            font-size: 14px;
            font-weight: 700;
            line-height: 1;
            transition: transform 200ms,background 200ms;
        }

        .pindot-remove {
            display: inline-block;
            outline: 0;
            border: 0;
            cursor: pointer;
            background: #ff1d1d;
            color: #FFFFFF;
            border-radius: 8px;
            padding: 12px 20px 14px;
            font-size: 14px;
            font-weight: 700;
            line-height: 1;
            transition: transform 200ms,background 200ms;
        }

        .pindot {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }

        .menu-icon {
            position: absolute;
            top: 10px;
            right: 10px;
            cursor: pointer;
        }

        .menu-options {
            display: none;
            position: absolute;
            top: 35px;
            right: 10px;
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .menu-options a {
            display: block;
            padding: 5px 10px;
            color: #000;
            text-decoration: none;
        }

        .menu-options a:hover {
            background-color: #f0f0f0;
        }

        .pindot-remove:hover,
        .pindot-view:hover {
            transform: translateY(-2px);
            color:white;
        }

        .back-arrow {
            display: inline-block;
            padding: 10px 20px;
            font-size: 14px;
            background-color: #74b3ce;
            /* Same color as the other buttons */
            color: #fff;
            text-decoration: none;
            border-radius: 5%;
        }

        .back-arrow:hover {
            background-color: #89CFF0;
            /* Hover color to match other buttons */
            color: #000;
            /* Make sure the text is visible on hover */
            border: 1px #000;
            /* Optional: add a border for contrast */
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
        <?php include ('sidebar.php'); ?>

            <div class="col-10 content">
                <div class="row mt-3 mb-3 align-items-center">
                    <div class="col">
                        <div class="search-container">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" placeholder="Search..." class="search-bar form-control">
                        </div>
                    </div>
                    <div class="col-auto d-flex align-items-center">
                        <img src="img/logoo.png" alt="User Image" class="round-image">
                        <button class="btn btn-link ms-3" title="Logout">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </div>
                </div>

                <div id="postsSection" class="section mt-4">
                    <h4>My Favorites</h4>

                    <div id="petProfiles" class="row">

                        <div class="col-md-4 mb-4">
                            <div class="card">
                                <img src="dog2.jpg" class="card-img-top" alt="Pet 3">
                                <div class="card-body">
                                    <h5 class="card-title">Ishi</h5>
                                    <p class="card-text">Domestic Shorthair</p>
                                    <div class="pindot">
                                        <button type="button" class="pindot-view">View</button>
                                        <button type="button" class="pindot-remove">Remove</button>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>