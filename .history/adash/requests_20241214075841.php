<?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
  header("Location: ../login/login.php");
  exit();
}

// $requestType = isset($_GET['type']) ? mysqli_real_escape_string($con, $_GET['type']) : 'all';
// $query = "SELECT * FROM adoptionapplication ";
// if ($requestType !== 'all') {
//   $query .= " WHERE pet_action = '$requestType'";
// }

// $result = mysqli_query($con, $query);

// Fetch adoption requests
$current_user_id = $_SESSION['user_id'];
$current_user_email = $_SESSION['email'];

// Fetch adoption requests
$adoption_query = "
  SELECT a.*, p.petName, CONCAT(u.first_name, ' ', u.last_name) AS from_username
  FROM adoptionapplication a
  JOIN pet_request p ON a.post_id = p.post_id
  JOIN signup u ON a.email = u.email
  WHERE p.user_id = ?  ORDER BY a.is_read ASC, a.created_at DESC";  // for in order display

$stmt = $con->prepare($adoption_query);
$stmt->bind_param("i", $current_user_id);  // Bind the current user's ID dynamically
$stmt->execute();
$adoption_requests_result = $stmt->get_result(); // Store this in a separate variable

// Fetch responses
$responses_query = "
  -- Adoption responses
  SELECT responses.respond_id AS notification_id, 
         pet_request.petName AS pet_name,
         responses.is_read,
         u.full_name AS from_user,
         'adoption' AS application_type,  -- Indicate this is an adoption application
         adoptionapplication.email AS application_email,
         response_date,
         responses.created_at AS created_at  -- Include created_at from responses table
  FROM responses
  JOIN adoptionapplication ON responses.application_id = adoptionapplication.id
  JOIN pet_request ON adoptionapplication.post_id = pet_request.post_id
  JOIN user_profile u ON responses.responder_id = u.user_id
  WHERE adoptionapplication.email = ? 

  UNION ALL  -- Combine the results with the foster applications
  
  -- Foster responses
  SELECT responses.respond_id AS notification_id, 
         pet_request.petName AS pet_name,
         responses.is_read,
         u.full_name AS from_user,
         'foster' AS application_type,  -- Indicate this is a foster application
         fosterapplication.email AS application_email,
         response_date,
         responses.created_at AS created_at  -- Include created_at from responses table
  FROM responses
  JOIN fosterapplication ON responses.application_id = fosterapplication.id
  JOIN pet_request ON fosterapplication.post_id = pet_request.post_id
  JOIN user_profile u ON responses.responder_id = u.user_id
  WHERE fosterapplication.email = ? 

  UNION ALL  -- Combine the results with the boarding applicants
  
-- Boarding responses
SELECT responses.respond_id AS notification_id, 
       NULL AS pet_name,  -- No pet name for boarding requests
       responses.is_read,
       u.full_name AS from_user,
       'boarding' AS application_type,  -- Indicate this is a boarding application
       boardingapplicants.email_request AS application_email,
       response_date,
       responses.created_at AS created_at  -- Include created_at from responses table
FROM responses
JOIN boardingapplicants ON responses.application_id = boardingapplicants.id  -- Corrected to match primary key
JOIN user_profile u ON responses.responder_id = u.user_id
WHERE boardingapplicants.email_request = ? 
  ORDER BY is_read ASC, created_at DESC";  // Apply ORDER BY after UNION ALL

// Prepare and execute the query
$stmt = $con->prepare($responses_query);
$stmt->bind_param("sss", $current_user_email, $current_user_email, $current_user_email);  // Bind email for both adoption and foster
$stmt->execute();
$response_notifications_result = $stmt->get_result();



// fetch foster
$foster_query = "
  SELECT a.*, p.petName, CONCAT(u.first_name, ' ', u.last_name) AS from_username
  FROM fosterapplication a
  JOIN pet_request p ON a.post_id = p.post_id
  JOIN signup u ON a.email = u.email
  WHERE p.user_id = ?  ORDER BY a.is_read ASC, a.created_at DESC";
$stmt = $con->prepare($foster_query);
$stmt->bind_param("i", $current_user_id);
$stmt->execute();
$foster_requests_result = $stmt->get_result(); // Store this in a separate variable


// Fetch boarding requests for admin
$boarding_request = "
  SELECT id, user_id, email_request, first_name, last_name, status, created_at, is_read
  FROM boardingapplicants
  ORDER BY is_read ASC, created_at DESC";  // Ordered by unread first, then newest

$stmt = $con->prepare($boarding_request);
$stmt->execute();
$boarding_requests_result = $stmt->get_result(); // Fetch the result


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
    display: block;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 15px;
    align-items: center;
    justify-content: space-between;
  }

  .unread {
    border: 2px solid grey !important;
    padding: 10px;
    border-radius: 5px;
    background-color: lightgrey !important;
    color: black !important;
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
    background-color: #007bda;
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
    background: ;
    ;
    transition: width 0.3s ease;
    -webkit-transition: width 0.3s ease;
  }

  .clickable-word:hover::after {
    width: 100%;
    left: 0;
    background: ;
    ;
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
    border-radius: 8px;
    padding: 12px 22px 14px;
    font-size: 14px;
    font-weight: 700;
    line-height: 1;
    transition: transform 200ms, background 200ms;
    border-radius: 5px;
  }

  .view-request-button:hover {
    transform: translateY(-2px);
    background-color: #0085dd;
    color: white;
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


  /* for the notif red icon */



  /* span.badge.nav.notification-count {
    margin-left: 4px;
    padding: 5px 7px;
    border-radius: 20%;
    background: red;
    color: white;
  } */
</style>

<body>
  <div class="container-fluid">
    <div class="row">
      <?php include('admin_sidebar.php'); ?>
      <main class="col-10 content">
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
            <img src="img/logoo.png" alt="User Image" class="round-image">
            <button class="btn btn-link ms-3">
              <i class="fas fa-sign-out-alt"></i>
            </button>
          </div>
        </div>
        <div class="container">
          <div id="requestsSection" class="section position-relative">
            <!-- Tooltip for info circle icon -->
            <div class="tooltip-container" style="position: absolute; top: 10px; right: 10px;">
              <i class="fas fa-info-circle" data-bs-toggle="tooltip"
                title="This section displays notifications for adoption, foster, and boarding requests."></i>
            </div>
            <div class="clickable-words">
              <span class="clickable-word" data-content="allContent">All</span>
              <span class="clickable-word" data-content="adoptionContent">Adoption</span>
              <span class="clickable-word" data-content="boardingContent">Boarding</span>
              <span class="clickable-word" data-content="fosterContent">Foster</span>
              <span class="clickable-word" data-content="respondContent">Respond</span>
            </div>

            <div id="contentContainer">
              <h4>Notifications</h4>


              <!-- Display Adoption Requests -->
              <div id="allContent" style="display: block;">
                <!-- All notifications (Adoption, Foster, Response) -->

                <div id="adoptionContent" style="display: none;">
                  <?php
                  // Ensure the query fetches all adoption notifications
                  while ($row = mysqli_fetch_assoc($adoption_requests_result)) {
                    $id = $row['id'];
                    $encrypted_id = encryptor('encrypt', $id);
                    $is_read = $row['is_read']; // Fetch the is_read value
                  
                    ?>
                    <div class="notification <?php echo $is_read == 0 ? 'unread' : ''; ?>"
                      id="adoption_<?php echo $id; ?>">
                      <p><strong><?php echo htmlspecialchars($row['from_username']); ?></strong> wants to adopt your pet
                        <strong><?php echo htmlspecialchars($row['petName']); ?></strong>!
                      </p>
                      <div class="request-footer">
                      <a href='../home/form_request/adoption_app.php?id=<?php echo $encrypted_id; ?>&mark_read=1'
                        class='view-request-button'>View Request</a>
                        </div>
                    </div>
                  <?php } ?>
                </div>

                <!-- fostering -->
                <div id="fosterContent" style="display: none;">
                  <?php while ($row = mysqli_fetch_assoc($foster_requests_result)) {
                    $id = $row['id'];
                    $encrypted_id = encryptor('encrypt', $id);
                    $is_read = $row['is_read']; // Fetch the is_read value
                    $tnd = $row['created_at'];
                    $formatted_date = date("g:i A, M j, Y", strtotime($tnd));  // 12-hour format, e.g., "2:45 PM, Nov 24, 2024"
                    ?>
                    <div class="notification <?php echo $is_read == 0 ? 'unread' : ''; ?>" id="foster_<?php echo $id; ?>">
                      <p><strong><?php echo htmlspecialchars($row['from_username']); ?></strong> wants to Foster your pet
                        <strong><?php echo htmlspecialchars($row['petName']); ?></strong>!
                      </p>

                      <!-- Wrap the button and date together in a container -->
                      <div class="request-footer">
                        <a href='../home/form_request/foster_app.php?id=<?php echo $encrypted_id; ?>&mark_read=1'
                          class='view-request-button'>View Request</a>
                          <p style='font-size: 12px'><?php echo $formatted_date ?></p>
                      </div>
                    </div>
                  <?php } ?>
                </div>


                <!-- for boarding request -->
                <div id="boardingContent" style="display: none;">
                  <?php
                  // Ensure the query fetches all boarding requests
                  while ($row = mysqli_fetch_assoc($boarding_requests_result)) {
                    $id = $row['id'];
                    $encrypted_id = encryptor('encrypt', $id);
                    $is_read = $row['is_read']; // Fetch the is_read value
                    $date = $row['created_at'];
                    $formatted_date = date("g:i A, M j, Y", strtotime($date));  // 12-hour format, e.g., "2:45 PM, Nov 24, 2024"

                    ?>
                    <div class="notification <?php echo $is_read == 0 ? 'unread' : ''; ?>"
                      id="boarding_<?php echo $id; ?>">
                      <p><strong><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></strong>
                        has requested to board a pet
                        <strong><?php echo htmlspecialchars($row['user_id']); ?></strong>!
                      </p>
                      <div class="request-footer">
                      <a href='../home/form_request/boarding_app.php?id=<?php echo $encrypted_id; ?>&mark_read=1'
                        class='view-request-button'>View Request</a>
                        <p style='font-size: 12px'><?php echo $formatted_date ?></p>
                        </div>
                    </div>
                  <?php } ?>
                </div>



                <!-- for respond content -->
                <div id="respondContent" style="display: none;">
                  <?php while ($row = mysqli_fetch_assoc($response_notifications_result)) {
                    $id = $row['notification_id'];
                    $encrypted_id = encryptor('encrypt', $id);
                    $is_read = $row['is_read']; // Fetch the is_read value
                    $pet_name = htmlspecialchars($row['pet_name']);
                    $type = $row['application_type'];
                    $date = $row['response_date'];
                    $formatted_date = date("g:i A, M j, Y", strtotime($date));  // 12-hour format, e.g., "2:45 PM, Nov 24, 2024"
                    ?>
                    <div class="notification <?php echo $is_read == 0 ? 'unread' : ''; ?>" id="<?php echo $id; ?>">
                      <p>
                        <strong><?php echo htmlspecialchars($row['first_name']); ?><?php echo htmlspecialchars($row['last_name']); ?></strong>
                        Has requested for Boarding
                        <strong>
                      </p>
                      <div class="request-footer">
                      <a href='../home/form_request/pickupview.php?respond_id=<?php echo urlencode($encrypted_id); ?>&mark_read=1'
                        class='view-request-button'>View Request</a>
                      <p style='font-size: 12px'><?php echo $formatted_date ?></p>
                      </div>
                    </div>
                  <?php } ?>
                </div>

              </div>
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
  </script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // Default to showing all content
      document.querySelectorAll('#allContent > div').forEach(function (section) {
        section.style.display = 'block';
      });

      // Add event listeners for clickable words
      document.querySelectorAll('.clickable-word').forEach(function (span) {
        span.addEventListener('click', function () {
          var contentToShow = this.getAttribute('data-content');

          // Hide all sections
          document.querySelectorAll('#allContent > div').forEach(function (section) {
            section.style.display = 'none';
          });

          // Show the selected section
          if (contentToShow === 'allContent') {
            document.querySelectorAll('#allContent > div').forEach(function (section) {
              section.style.display = 'block';
            });
          } else {
            var targetDiv = document.querySelector(`#${contentToShow}`);
            if (targetDiv) {
              targetDiv.style.display = 'block';
            }
          }
        });
      });
    });

  </script>



</body>

</html>