<?php
session_start();
include('../config/config.php');
include('admin_functions.php');
include('../login/encryptor.php');
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
  header("Location: ../login/login.php");  // Redirect to login page
  exit();
}
// end

$requestType = isset($_GET['type']) ? mysqli_real_escape_string($con, $_GET['type']) : 'all';

$query = "SELECT * FROM adoptionapplication";
if ($requestType !== 'all') {
  $query .= " WHERE pet_action = '$requestType'";
}

$result = mysqli_query($con, $query);


// Fetch adoption requests
$current_user_id = $_SESSION['user_id'];

// Prepare the notification query
$notification_query = "SELECT a.*, p.petName, CONCAT(u.first_name, ' ', u.last_name) AS from_username
FROM adoptionapplication a
JOIN pet_request p ON a.post_id = p.post_id
JOIN signup u ON a.email = u.email
WHERE p.user_id = ? AND a.status = 'Under Review'";

// Prepare and execute the statement
$stmt = $con->prepare($notification_query);
$stmt->bind_param("i", $current_user_id); // Bind the current user ID
$stmt->execute();
$adoption_result = $stmt->get_result();

// Check for errors
if (!$adoption_result) {
  die("Database query failed: " . mysqli_error($con));
}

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
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600&display=swap');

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
    background-color: ##0085dd;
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

  .notification {
    background-color: #e9ecef;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    display: none;
  }

  .notification_script {}

  .notification p {
    margin: 0;
    font-family: 'Poppins', sans-serif;
  }

  .btn-view-profile {
    font-family: 'Poppins', sans-serif;
    background-color: #0085dd;
    color: #ffffff;
  }

  .btn-view-profile:hover {
    color: #ffffff;
  }

  #profileContainer {
    border: 1px solid #ddd;
    padding: 15px;
    border-radius: px;
    background-color: #f9f9f9;
  }

  .profile-details {
    flex: 1;
  }

  .info-box {
    background-color: #fff;
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 10px;
    margin-bottom: 10px;
    display: flex;
    justify-content: space-between;
  }

  .info-box p {
    margin: 0;
  }

  .separator {
    width: 1px;
    background-color: #ddd;
    margin: 0 10px;
  }

  .clickable-words {
    margin-bottom: 10px;
    cursor: pointer;
  }

  .clickable-word {
    cursor: pointer;
    margin-right: 15px;
    font-weight: 300;
    position: relative;
  }

  .clickable-word::after {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    display: block;
    margin-top: 2px;
    right: 0;
    background: black;
    transition: width 0.3s ease;
    -webkit-transition: width 0.3s ease;
  }

  .clickable-word:hover::after {
    width: 100%;
    left: 0;
    background: black;
  }

  .active {
    display: block;
  }

  .pet-card {
    border: 1px solid #ccc;
    padding: 10px;
    margin-bottom: 10px;
    text-align: center;
  }

  .pet-image {
    width: 100px;
    height: 100px;
  }

  .pet-info input {
    display: block;
    margin-bottom: 10px;
  }

  .view-request-button {
    display: inline-block;
    outline: 0;
    border: 0;
    cursor: pointer;
    background: #0085dd;
    color: #FFFFFF;
    border-radius: 5px;
    padding: 14px 22px 14px;
    font-size: 14px;
    font-weight: bold;
    line-height: 1;
    transition: transform 200ms,background 200ms;
  }

  .view-request-button:hover {
    transform: translateY(-2px);
    background-color: #0085dd;
    color:white;
  }

  .my-requests-section {
    margin-top: 20px;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    background-color: #f9f9f9;
  }

  .request-item {
    display: flex;
    justify-content: space-between;
    padding: 10px;
    border-bottom: 1px solid #ddd;
  }

  .request-status {
    font-weight: bold;
  }
</style>

<body>
  <div class="container-fluid">
    <div class="row">
      <?php include ('admin_nav.php'); ?>

      <main class="col-10 content">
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
        <div class="container">
          <div id="requestsSection" class="section position-relative">
            <!-- Tooltip for info circle icon -->
            <div class="tooltip-container" style="position: absolute; top: 10px; right: 10px;">
              <i class="fas fa-info-circle" data-bs-toggle="tooltip" title="This section displays notifications for adoption, foster, and boarding requests."></i>
            </div>
            <div class="clickable-words">
              <span class="clickable-word" data-content="allContent">All</span>
              <span class="clickable-word" data-content="adoptionContent">Adoption</span>
              <span class="clickable-word" data-content="boardingContent">Boarding</span>
              <span class="clickable-word" data-content="fosterContent">Foster</span>
            </div>
            <div id="contentContainer">
              <h4>Notifications</h4>
              <!-- Display Adoption Requests -->
              <?php while ($row = mysqli_fetch_assoc($adoption_result)) {
                $id = $row['id'];  // Get the current request ID
                $encrypted_id = encryptor('encrypt', $id); // Encrypt the ID
                ?>
                <div id="adoptionContent" class="notification">
                  <p><strong><?php echo htmlspecialchars($row['from_username']); ?></strong> wants to adopt your pet
                    <strong><?php echo htmlspecialchars($row['petName']); ?></strong>!
                  </p>
                  <a href='../home/form_request/adoption_app.php?id=<?php echo $encrypted_id; ?>' class='view-request-button'>View Request</a>
                </div>
              <?php } ?>
              <div id="boardingContent" class="notification">
                <p><strong>Paulen Adam</strong> wants to board your pet!</p>
                <a href='form_request/boarding_app.php' class='view-request-button'>View Request</a>
              </div>
              <div id="fosterContent" class="notification">
                <p><strong>Queenie Canoy</strong> wants to foster your pet!</p>
                <a href='form_request/foster_app.php' class='view-request-button'>View Request</a>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"></script>
  <script>
    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function () {
      var tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
      tooltipTriggerList.forEach(function (tooltipTriggerEl) {
        new bootstrap.Tooltip(tooltipTriggerEl);
      });
    });

    // Add event listeners to toggle content visibility
    document.querySelectorAll('.clickable-word').forEach(function (element) {
      element.addEventListener('click', function () {
        var contentId = this.getAttribute('data-content');
        document.querySelectorAll('.notification').forEach(function (notification) {
          notification.style.display = 'none';
        });
        document.getElementById(contentId).style.display = 'block';
      });
    });

    // Function to handle showing content based on data-content attribute
    document.querySelectorAll('.clickable-word').forEach(function (span) {
          span.addEventListener('click', function () {
            var contentToShow = this.getAttribute('data-content');

            // If 'All' is clicked, show all divs
            if (contentToShow === 'allContent') {
              document.querySelectorAll('.notification').forEach(function (div) {
                div.style.display = 'block';
              });
            } else {
              // Hide all divs first
              document.querySelectorAll('.notification').forEach(function (div) {
                div.style.display = 'none';
              });

              // Show the specific div based on the clicked span
              document.querySelectorAll(`#${contentToShow}`).forEach(function (div) {
                div.style.display = 'block';
              });
            }
          });
        });

  </script>
</body>

</html>


