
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
</head>
<style>
  body {
    font-family: 'Poppins', sans-serif;
  }

  .sidebar {
    height: 100vh;
    display: flex;
    flex-direction: column;
    background-color: #fafcfd;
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
    /* Makes the logo responsive */
    max-width: 150px;
    /* Set a maximum width for the logo */
    height: auto;
    /* Maintain aspect ratio */
    margin-bottom: 20px;
    /* Space below the logo */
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

  .card-body {
    padding: 30px;
  }

  .form-label {
    font-weight: 500;
  }

  .btn-secondary,
  .btn-primary {
    margin-top: 10px;
  }
  .btn-primary{
    display: inline-block;
    outline: 0;
    border: 0;
    cursor: pointer;
    background: #0085dd;
    color: #FFFFFF;
    border-radius: 5px;
    padding: 12px 12px 10px;
    font-size: 20px;
    font-weight: 700;
    line-height: 1;
    margin-right: 8px;
    margin-left:8px;
    transition: transform 200ms,background 200ms;
  }

  .row .col-md-6 {
    padding-left: 20px;
    padding-right: 20px;
  }


  .equal-height {
    display: flex;
  }

  .column {
    flex: 1;
  }

  .back-arrow {
    display: inline-block;
    padding: 10px 20px;
    font-size: 14px;
    background-color: #0085dd;
    color: #fff;
    text-decoration: none;
    border-radius: 5%;
    font-weight: 700;
    }

    .back-arrow:hover {
      transform: translateY(-2px);
      background-color: #0085dd;
      color: white;
      }
</style>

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
            <img src="img/logoo.png" alt="Girl Image" class="round-image">
            <button class="btn btn-link ms-3">
              <i class="fas fa-sign-out-alt"></i>
            </button>
          </div>
        </div>

        <div id="editBoardingContainer" class="d-none mt-4"></div>
        <div class="card">
          <div class="card-body">
            <a href="tracking.php" class="back-arrow">
              <i class="fas fa-arrow-left"></i> Back
            </a>
            <h3 class="mt-3">Edit Pet Information</h3>

            <div class="row equal-height">
              <!-- Left Column -->
              <div class="column">
                <form id="editBoardingForm">
                  <div class="mb-3">
                    <label for="editBoardingName" class="form-label">Pet Name</label>
                    <input type="text" id="editBoardingName" class="form-control" value="">
                  </div>
                  <div class="mb-3">
                    <label for="editBoardingAge" class="form-label">Age</label>
                    <input type="text" id="editBoardingAge" class="form-control" value="">
                  </div>
                  <div class="mb-3">
                    <label for="editBoardingBreed" class="form-label">Breed</label>
                    <input type="text" id="editBoardingBreed" class="form-control" value="">
                  </div>
                  <div class="mb-3">
                    <label for="editBoardingGender" class="form-label">Gender</label>
                    <input type="text" id="editBoardingGender" class="form-control" value="">
                  </div>
                  <div class="mb-3">
                    <label for="editBoardingSize" class="form-label">Size</label>
                    <input type="text" id="editBoardingSize" class="form-control" value="">
                  </div>
                  <div class="mb-3">
                    <label for="editBoardingWeight" class="form-label">Weight</label>
                    <input type="text" id="editBoardingWeight" class="form-control" value="">
                  </div>
                </form>
              </div>

              <!-- Right Column -->
              <div class="column">
                <div class="mb-3">
                  <label for="editBoardingImage" class="form-label">Upload Image</label>
                  <input type="file" id="editBoardingImage" class="form-control">
                </div>
                <div class="mb-3">
                  <label for="editBoardingProgress" class="form-label">Progress</label>
                  <textarea id="editBoardingProgress" class="form-control" rows="5"></textarea>
                </div>
                <div class="mb-3">
                  <label for="editBoardingMedicalCondition" class="form-label">Medical Condition</label>
                  <input type="text" id="editBoardingMedicalCondition" class="form-control" value="">
                </div>
                <div class="mb-3">
                  <label for="editBoardingBehavior" class="form-label">Behavior</label>
                  <input type="text" id="editBoardingBehavior" class="form-control" value="">
                </div>
                <button class="btn btn-primary">Save Changes</button>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</body>

</html>