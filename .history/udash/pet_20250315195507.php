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
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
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

    .round-image {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 20px;
    }

    .search-container {
      position: relative;
      width: 30px;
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

    .pinbtn {
      display: inline-block;
      outline: 0;
      border: 0;
      cursor: pointer;
      background: #0085dd;
      color: #FFFFFF;
      border-radius: 5px;
      padding: 14px 24px 16px;
      font-size: 18px;
      font-weight: bold;
      line-height: 1;
      transition: transform 200ms, background 200ms;
    }

    .pinbtn:hover {
      transform: translateY(-2px);
      color: #fff;
    }

    .form-label {
      font-weight: bold;
    }

    .form-control {
      border-radius: 4px;
      border: 1px solid #ced4da;
    }

    .form-control:focus {
      border-color: #0085dd;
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
      color: #0085dd;
      text-decoration: none;
      font-weight: bold;
    }

    .add-new-pet:hover {
      text-decoration: underline;
    }

    .add-new-pet i {
      margin-left: 5px;
    }
  </style>
</head>

<body>
  <div class="container-fluid">
    <div class="row">
      <?php include('sidebar.php') ?>
      <div class="col-10 content">
        <div class="row mt-3 mb-3 align-items-center">
          <div class="col">
            <div class="col">
              <div class="search-container">
                <i class="fas fa-search search-icon"></i>
                <input type="text" placeholder="Search..." class="search-bar form-control">
              </div>
            </div>
          </div>
          <div class="col-auto d-flex align-items-center">

            <form action="../login/logout.php" method="POST" class="d-inline">
              <button type="submit" class="btn btn-link ms-3">
                <i class="fas fa-sign-out-alt"></i> Logout
              </button>
            </form>

          </div>
        </div>
        <div id="myPetSection" class="section">
          <div class="d-flex justify-content-between mb-3">
            <div></div> <!-- Empty div for spacing -->
            <a href="addnewpet.php" class="add-new-pet" id="showPetFormButton" data-bs-toggle="tooltip"
              data-bs-placement="top" title="Profiling of Pets that you want to post">
              Add New Pet <i class="fas fa-plus"></i>
            </a>
          </div>
          <div id="petsContainer">
            <div class="mb-3">
              <button type="button" class="pinbtn" id="myPetButton" onclick="location.href='mypet.php'"
                data-bs-toggle="tooltip" data-bs-placement="top" title="View your pets that you created profile">
                My Pet
              </button>
              <button type="button" class="pinbtn" id="myPostsButton" onclick="location.href='mypost.php'"
                data-bs-toggle="tooltip" data-bs-placement="top" title="View your pets that has been posted">
                My Posts
              </button>
            </div>
          </div>
        </div>

      </div>

    </div>
  </div>
  <!-- Bootstrap Tooltip and Popover Initialization -->
  <script>
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize popovers
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    const popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
      return new bootstrap.Popover(popoverTriggerEl);
    });
  </script>
</body>

</html>