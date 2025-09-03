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


<?php
// Database query to count unread responses
$unread_responses_query = "
  SELECT COUNT(*) AS unread_count
  FROM responses r
  JOIN adoptionapplication a ON r.application_id = a.id
  WHERE a.email = ? AND r.is_read = 0";
$stmt = $con->prepare($unread_responses_query);
$stmt->bind_param("s", $current_user_email);
$stmt->execute();
$unread_responses_count_result = $stmt->get_result();
$unread_responses_count = $unread_responses_count_result->fetch_assoc()['unread_count'];

// Database query to count unread adoption applications
$unread_adoptions_query = "
  SELECT COUNT(*) AS unread_count
  FROM adoptionapplication a
  JOIN pet_request p ON a.post_id = p.post_id
  WHERE p.user_id = ? AND a.is_read = 0";
$stmt = $con->prepare($unread_adoptions_query);
$stmt->bind_param("i", $current_user_id);
$stmt->execute();
$unread_adoptions_count_result = $stmt->get_result();
$unread_adoptions_count = $unread_adoptions_count_result->fetch_assoc()['unread_count'];

// Database query to count unread foster applications
$unread_foster_query = "
  SELECT COUNT(*) AS unread_count
  FROM fosterapplication a
  JOIN pet_request p ON a.post_id = p.post_id
  WHERE p.user_id = ? AND a.is_read = 0";
$stmt = $con->prepare($unread_foster_query);
$stmt->bind_param("i", $current_user_id);
$stmt->execute();
$unread_foster_count_result = $stmt->get_result();
$unread_foster_count = $unread_foster_count_result->fetch_assoc()['unread_count'];

// Read for boarding requests
$unread_boarding_query = "
  SELECT COUNT(*) AS unread_count
  FROM boardingapplicants a
  WHERE a.is_read = 0"; // No need for JOIN since all needed data is in the same table

$stmt = $con->prepare($unread_boarding_query);
$stmt->execute();
$unread_boarding_count_result = $stmt->get_result();
$unread_boarding_count = $unread_boarding_count_result->fetch_assoc()['unread_count'];





// Unread Foster Applications Count where status = 'Active' and update_foster = 1
$unread_foster_query = "
  SELECT COUNT(*) AS update_foster
  FROM fosterapplication
  WHERE status = 'Active' AND update_foster = 1"; // Only fetch where status is 'Active' and update_foster == 1
$stmt = $con->prepare($unread_foster_query);
$stmt->execute();
$unread_foster_update_result = $stmt->get_result();
$unread_foster_update = $unread_foster_update_result->fetch_assoc()['update_foster']; // Use 'update_foster' for the count

// Total unread notifications
$total_unread = $unread_responses_count + $unread_adoptions_count + $unread_foster_count + $unread_boarding_count;
?>

<style>


.sidebar-logo {
    width: 50%;
}
    /* Style for the sidebar badge indicating unread count */
    .nav-link .badge {
        background-color: red;
        /* Change background color to make it stand out */
        color: white;
        /* Text color inside the badge */
        font-size: 10px;
        /* Adjust font size for the badge */
        padding: 4px 5px;
        /* Padding for the badge */
        border-radius: 5px;
        /* Make the badge round */
        position: absolute;
        /* Position the badge over the link */
        z-index: 10;
        /* Ensure the badge appears above other elements */
        margin-top: 4px;
        margin-left: 5px;
    }

    /* Optional: You can style the unread notifications inside the request section as well */
    .notification.unread {
        background-color: #f8d7da;
        /* Light red background for unread notifications */
        color: #721c24;
        /* Dark red text */
        border-left: 5px solid red;
        /* Add a red border to indicate unread */
        font-weight: bold;
        /* Make the text bold */
        margin-bottom: 10px;
        padding: 10px;
    }


    .nav-link {
        font-size: 1rem;
        color: white;
        text-decoration: none;
    }

    .nav-link.active {
        color: #007bff;
    }

    .badge {
        font-size: 0.8rem;
    }
</style>

<div class="col-2 sidebar">
    <div class="text-center py-3">
        <img src="blue.png" class="sidebar-logo">
    </div>
    <ul class="nav flex-column">
        <!-- Home Link -->
        <li class="nav-item mb-3">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php' ||
                basename($_SERVER['PHP_SELF']) == 'activeusers.php'
            ) ? 'active' : ''; ?>" id="dashboardBtn" href="dashboard.php">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        <!-- Profile Link -->
        <li class="nav-item mb-3">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'aprofile.php') ? 'active' : ''; ?>"
                id="profileBtn" href="aprofile.php">
                <i class="fas fa-user"></i> Profile
            </a>
        </li>
        <!-- Pets Sidebar Link with Unread Count -->
        <li class="nav-item mb-3">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'pet.php' ||
                basename($_SERVER['PHP_SELF']) == 'mypet.php' ||
                basename($_SERVER['PHP_SELF']) == 'mypostview.php' ||
                basename($_SERVER['PHP_SELF']) == 'mypost.php'
            ) ? 'active' : ''; ?>" id="myPetBtn" href="pet.php">
                <i class="fas fa-paw"></i> Pets
            </a>
        </li>
        <!-- Requests Sidebar Link with Unread Count -->
        <li class="nav-item mb-3">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'requests.php') ? 'active' : ''; ?>"
                id="requestsBtn" href="requests.php">
                <i class="fas fa-envelope-open"></i> Requests
                <?php if ($total_unread > 0): ?>
                    <span class="badge"><?php echo $total_unread; ?></span> <!-- Display the unread count -->
                <?php endif; ?>
            </a>
        </li>
        <!-- Tracking Sidebar Link -->
        <li class="nav-item mb-3">
            <a class="nav-link 
        <?php echo (
            basename($_SERVER['PHP_SELF']) == 'trackside.php' ||
            basename($_SERVER['PHP_SELF']) == 'trackboarddetails.php' ||
            basename($_SERVER['PHP_SELF']) == 'trackfoster.php' ||
            basename($_SERVER['PHP_SELF']) == 'trackboard.php' ||
            basename($_SERVER['PHP_SELF']) == 'track.php' ||
            basename($_SERVER['PHP_SELF']) == 'trackfosterdetails.php'
        ) ? 'active' : ''; ?>" id="trackingBtn" href="trackside.php">
                <i class="fas fa-search"></i> Tracking
                <?php if ($unread_foster_update > 0): ?>
                    <span class="badge"><?php echo $unread_foster_update; ?></span>
                    <!-- Display the unread count if greater than 0 -->
                <?php endif; ?>
            </a>
        </li>


        <li class="nav-item mb-3">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'schedule.php' ||
                basename($_SERVER['PHP_SELF']) == 'b.php' ||
                basename($_SERVER['PHP_SELF']) == 'a.php' ||
                basename($_SERVER['PHP_SELF']) == 'f.php'

            ) ? 'active' : ''; ?>" id="scheduleBtn" href="schedule.php">
                <i class="fas fa-calendar"></i> Schedule
            </a>
        </li>
        <!-- Favorites Sidebar Link -->
        <!-- add rooms sidebar -->
        <li class="nav-item mb-3">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'addboardingroom.php' ||
                basename($_SERVER['PHP_SELF']) == 'activeusers.php'
            ) ? 'active' : ''; ?>" id="dashboardBtn" href="addboardingroom.php">
                <i class="fas fa-home"></i> Boarding Room
            </a>
        </li>
    </ul>

</div>