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
    .sidebar {
      height: 100vh;
      background-color: #f8f9fa;
      padding: 15px;
      position: fixed;
    }


    .nav-link {
      font-size: 16px;
      color: #333;
    }


    .sidebar ul {
      max-height: calc(100vh - 150px);
      overflow-y: auto;
    }

    .sidebar img {
      width: 80px;
      height: auto;
    }

    .sidebar-logo {
      width: 100%;
      /* Makes the logo responsive */
      max-width: 150px;
      /* Set a maximum width for the logo */
      height: auto;
      /* Maintain aspect ratio */
      margin-bottom: 20px;
      /* Space below the logo */
    }

    .content {
      margin-left: 220px;
      padding: 20px;
    }


    .my-post {
      max-height: calc(100vh - 200px);
      overflow-y: auto;
    }

    .back-arrow {
      display: inline-block;
      padding: 10px 20px;
      font-size: 14px;
      background-color: #74b3c3;
      /* Same color as the other buttons */
      color: #fff;
      text-decoration: none;
      border-radius: 4px;
    }

    .back-arrow:hover {
      background-color: white;
      /* Hover color to match other buttons */
      color: #000;
      /* Make sure the text is visible on hover */
      border: 1px solid #000;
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
              <input type="text" placeholder="Search..." class="search-bar">
            </div>
          </div>
          <div class="col-auto d-flex align-items-center">
            <img src="img/logoo.png" alt="User Image" class="round-image">
            <button class="btn btn-link ms-3">
              <i class="fas fa-sign-out-alt"></i>
            </button>
          </div>
        </div>

        <!-- Pet Profile Container -->
        <div id="petProfileContainer">
          <a href="mypost.html" class="back-arrow">
            <i class="fas fa-arrow-left"></i> Back
          </a>
          <div class="d-flex align-items-start mt-3">
            <img id="petProfileImage" src="img/pet_placeholder.jpg" alt="Pet Profile Image" class="img-thumbnail me-3"
              style="width: 150px; height: auto;">
            <div class="profile-details">
              <h5 id="petProfileName" class="mb-3">Pet Name</h5>
              <div class="info-box d-flex">
                <div class="flex-fill">
                  <p><strong>Breed:</strong> Labrador</p>
                </div>
                <div class="separator"></div>
                <div class="flex-fill">
                  <p><strong>Location:</strong> New York</p>
                </div>
              </div>


              <div class="info-box d-flex">
                <div class="flex-fill">
                  <p><strong>Age:</strong> 3 years</p>
                </div>
                <div class="separator"></div>
                <div class="flex-fill">
                  <p><strong>Weight:</strong> 25 kg</p>
                </div>
                <div class="flex-fill">
                  <p><strong>Size:</strong> Medium</p>
                </div>
              </div>


              <div class="info-box d-flex">
                <div class="flex-fill">
                  <p><strong>Gender:</strong> Male</p>
                </div>
                <div class="separator"></div>
                <div class="flex-fill">
                  <p><strong>Health:</strong> Healthy</p>
                </div>
              </div>


              <div class="info-box d-flex">
                <div class="flex-fill">
                  <p><strong>Characteristics:</strong> Friendly, Active</p>
                </div>
                <div class="separator"></div>
                <div class="flex-fill">
                  <p><strong>Good in a Home With:</strong> Other dogs, children</p>
                </div>
              </div>


              <div class="info-box d-flex">
                <div class="flex-fill">
                  <p><strong>Description:</strong> This pet is very friendly and loves playing outdoors.</p>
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