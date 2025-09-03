<?php
session_start();
include('../config/config.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login/login.php"); // Redirect to login page
    exit();
}

// Query to count total pets
$totalPetsQuery = "SELECT COUNT(*) AS total_pets FROM pet_request WHERE user_id ='1'";
$totalPetsResult = mysqli_query($con, $totalPetsQuery);
$totalPets = ($totalPetsResult && mysqli_num_rows($totalPetsResult) > 0) ? mysqli_fetch_assoc($totalPetsResult)['total_pets'] : 0;

// Query to count pet adoption records
$adoptionQuery = "SELECT COUNT(*) AS pet_adopt FROM adoptionapplication WHERE status = 'Complete'";
$adoptionResult = mysqli_query($con, $adoptionQuery);
$petAdopt = ($adoptionResult && mysqli_num_rows($adoptionResult) > 0) ? mysqli_fetch_assoc($adoptionResult)['pet_adopt'] : 0;

// Query to count pet boarding records
$boardingQuery = "SELECT COUNT(*) AS pet_boarding FROM boardingapplicants WHERE status = 'Complete'";
$boardingResult = mysqli_query($con, $boardingQuery);
$petBoarding = ($boardingResult && mysqli_num_rows($boardingResult) > 0) ? mysqli_fetch_assoc($boardingResult)['pet_boarding'] : 0;

// Query to count pet foster records
$fosterQuery = "SELECT COUNT(*) AS pet_foster FROM fosterapplication WHERE status = 'Complete'";
$fosterResult = mysqli_query($con, $fosterQuery);
$petFoster = ($fosterResult && mysqli_num_rows($fosterResult) > 0) ? mysqli_fetch_assoc($fosterResult)['pet_foster'] : 0;


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PETPAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        .chart-container {
            width: 100%;
            max-width: 800px;
            margin: 20px auto;
            position: relative;
            height: 300px;
            background: #f8f9fa;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .line {
            fill: none;
            stroke-width: 2;
        }

        .adoption-line {
            stroke: blue;
        }

        .boarding-line {
            stroke: red;
        }

        .dot {
            fill: white;
            stroke: blue;
            stroke-width: 2;
        }

        .boarding-dot {
            fill: white;
            stroke: red;
            stroke-width: 2;
        }

        .y-axis {
            position: absolute;
            left: 40px;
            top: 0;
            bottom: 0;
            width: 20px;
            background: transparent;
            color: #333;
        }

        .x-axis {
            position: absolute;
            bottom: 0;
            left: 40px;
            right: 0;
            height: 20px;
            background: transparent;
            color: #333;
            display: flex;
            justify-content: space-between;
        }

        .label {
            text-align: center;
            font-size: 12px;
        }

        .grid {
            position: absolute;
            top: 0;
            left: 40px;
            right: 0;
            bottom: 20px;
            background: transparent;
            pointer-events: none;
        }

        .grid-line {
            stroke: rgba(0, 0, 0, 0.1);
            stroke-dasharray: 5, 5;
        }

        .legend {
            display: flex;
            justify-content: flex-start;
            margin-bottom: 10px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            margin-right: 20px;
        }

        .color-box {
            width: 20px;
            height: 20px;
            margin-right: 8px;
        }

        .legend-item span {
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <?php include('admin_sidebar.php'); ?>

            <div class="col-10 content">
                <div class="row mt-3 mb-3 align-items-center">
                    <div class="col">
                        <div class="search-container">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" placeholder="Search..." class="search-bar">
                        </div>
                    </div>
                    <div class="col-auto d-flex align-items-center">
                        <a href="../login/logout.php" class="btn btn-link ms-3">
                            <i class="fas fa-sign-out-alt"></i>
                        </a>
                    </div>

                </div>

                <div id="dashboardSection" class="section active">
                    <div class="dashboard-container">
                        <div class="dashboard-row">
                            <div class="dashboard-box">
                                <h3><i class="fas fa-paw"></i> TOTAL PETS</h3>
                                <span class="sizeable-span"><?php echo $totalPets; ?></span>
                            </div>
                            <div class="dashboard-box">
                                <h3><i class="fas fa-envelope-open"></i> RECORDS</h3>
                                <a href="record_button.php" class="view-button">VIEW</a>
                            </div>
                            <div class="dashboard-box">
                                <h3><i class="fas fa-cash"></i> ACTIVE USERS</h3>
                                <span class="sizeable-span"></span>
                                <a href="activeusers.php" class="view-button">VIEW</a>
                            </div>
                        </div>
                        <hr>
                        <div class="dashboard-row">
                            <div class="dashboard-box">
                                <h3><i class="fas fa-paw"></i> Pet Adopt</h3>
                                <span class="sizeable-span"><?php echo $petAdopt; ?></span>
                            </div>
                            <div class="dashboard-box">
                                <h3><i class="fas fa-warehouse"></i> Pet Boarding</h3>
                                <span class="sizeable-span"><?php echo $petBoarding; ?></span>
                            </div>
                            <div class="dashboard-box">
                                <h3><i class="fas fa-hand-holding-heart"></i> Pet Foster</h3>
                                <span class="sizeable-span"><?php echo $petFoster; ?></span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</body>

</html>