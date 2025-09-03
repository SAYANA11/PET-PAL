<?php
session_start();
include('../config/config.php');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Admin session check

// search 
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';


if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
  header("Location: ../login/login.php");
  exit();
}



// User data query (admin accounts will not be filtered here)
$query = "
  SELECT 
      s.user_id AS user_id,
      s.first_name,
      s.email,
      COALESCE(SUM(b.total_price), 0) AS balance,
      up.phone,
      s.verify_status  -- Fetch verify_status for Ban/Unban functionality
  FROM signup s
  LEFT JOIN boardingapplicants b ON s.user_id = b.user_id
  LEFT JOIN user_profile up ON s.user_id = up.user_id
  WHERE s.user_type = 'user'
";
if (!empty($searchTerm)) {
  $query .= " WHERE s.email LIKE '%$searchTerm%' OR s.first_name LIKE '%$searchTerm%'";
}

// If there is a search term, append it
if (!empty($searchTerm)) {
  $query .= " AND (s.email LIKE '%$searchTerm%' OR s.first_name LIKE '%$searchTerm%')";
}

$query .= "
    GROUP BY s.user_id, s.first_name, s.email, up.phone, s.verify_status
    ORDER BY balance DESC
";

$result = $con->query($query);
if (!$result) {
  die("Query Failed: " . $con->error);
}

$users = $result->fetch_all(MYSQLI_ASSOC);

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

    #myPetSection .btn {
      padding: 20px;
      margin-left: 10px;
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

    .container {
      width: 90%;
      max-width: 1000px;
      background-color: white;
      padding: 20px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      border-radius: 8px;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #007bda;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      /* Ensures borders are merged */
    }

    th,
    td {
      padding: 12px;
      text-align: left;
      border: 1px solid #000000;
      /* Ensure a strong black border */
      color: #000000;
      /* Text color for visibility */
    }

    th {
      background-color: #007bda;
      color: white;
    }

    td {
      background-color: #f8f9fa;
    }

    .ban-btn {
      background-color: #f44336;
      color: white;
      padding: 8px 16px;
      border: none;
      cursor: pointer;
      border-radius: 5px;
    }

    .ban-btn:hover {
      background-color: #d32f2f;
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
            
          </div>
          <div class="col-auto d-flex align-items-center">
            <img src="img/logoo.png" alt="Girl Image" class="round-image">
            <button class="btn btn-link ms-3">
              <i class="fas fa-sign-out-alt"></i>
            </button>
          </div>
        </div>
        <div id="myPetSection" class="section">
          <h2>Balance of Boarding</h2>
          <form method="GET" action="">
              <input type="text" name="search" placeholder="Search..." class="search-input"
                value="<?php echo htmlspecialchars($searchTerm); ?>">
              <button class="search-btn">
                <i class="fas fa-search"></i>
              </button>
            </form>
          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>Username</th>
                <th>Email</th>
                <th>Phone Number</th> <!-- New column for phone number -->
                <th>Balance</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($users)) {
                foreach ($users as $index => $user) {
                  $isBanned = $user['verify_status'] == 0;
                  ?>
                  <tr>
                    <td><?php echo $index + 1; ?></td>
                    <td><?php echo htmlspecialchars($user['first_name']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['phone']); ?></td> <!-- Display phone number -->
                    <td><?php echo $user['balance'] !== null ? htmlspecialchars($user['balance']) : 'None'; ?></td>
                    <td>
                      <!-- Display Ban/Unban Button -->
                      <button class="ban-btn <?php echo $isBanned ? 'btn-success' : 'btn-danger'; ?>"
                        onclick="toggleBan(<?php echo $user['user_id']; ?>)">
                        <?php echo $isBanned ? 'Unban' : 'Ban'; ?>
                      </button>
                    </td>
                  </tr>
                <?php }
              } else { ?>
                <tr>
                  <td colspan="6">No data found</td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Toggle Ban/Unban status using AJAX
    function toggleBan(userId) {
      // Perform AJAX request to update the user's verify_status
      var xhr = new XMLHttpRequest();
      xhr.open('POST', 'ban_unban_action.php', true);
      xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
      xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
          // Reload the page after action
          location.reload();
        }
      };
      // Send user ID to toggle the ban status
      xhr.send('user_id=' + userId);
    }
  </script>
</body>

</html>