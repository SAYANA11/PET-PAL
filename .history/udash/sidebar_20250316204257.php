<?php
// Database query to count unread responses
$unread_responses_query = "
  SELECT COUNT(*) AS unread_count
  FROM responses r
  LEFT JOIN adoptionapplication a ON r.application_id = a.id
  LEFT JOIN boardingapplicants b ON r.application_id = b.id
  LEFT JOIN fosterapplication f ON r.application_id = f.id
  WHERE (a.email = ? OR b.email_request = ? OR f.email = ?)
    AND r.is_read = 0";
    
$stmt = $con->prepare($unread_responses_query);
$stmt->bind_param("sss", $current_user_email, $current_user_email, $current_user_email);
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

// Total unread notifications
$total_unread = $unread_responses_count + $unread_adoptions_count + $unread_foster_count;




// Check if the user is logged in
if (isset($_SESSION['user_id'])) {
    // Assuming session variables like user_id are set when the user logs in
    $user_id = $_SESSION['user_id'];

    // Query to check how many active pets are assigned to the current user and have update_board = 1
    $unread_foster_query = "
        SELECT COUNT(*) AS update_board
        FROM boardingapplicants
        WHERE user_id = ? AND status = 'Active' AND update_board = 1";

    // Prepare the query
    $stmt = $con->prepare($unread_foster_query);
    
    // Bind the user_id to the query
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    // Get the result
    $update_board_count_result = $stmt->get_result();
    $update_board_count = $update_board_count_result->fetch_assoc()['update_board'];

    // Optionally, display the result (you can use this in the sidebar)
    if ($update_board_count > 0) {
        // Display the notification in the sidebar
        echo "<div class='notification'>You have $update_board_count active pets with updates.</div>";
    } else {
        // If there are no active pets with updates, you can handle this accordingly
        echo "<div class='notification'>No active pets with updates.</div>";
    }
} else {
    // If the user is not logged in, redirect them to the login page
    header("Location: login.php");
    exit();
}
?>
?>

<style>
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

    .sidebar {
        background-color: #f8f9fa;
        padding: 15px;
        height: 100vh;
    }

    .sidebar-logo {
        width: 80px;
        height: auto;
        margin-bottom: 15px;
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
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index1.php') ? 'active' : ''; ?>"
                id="dashboardBtn" href="../home/index1.php">
                <i class="fas fa-tachometer-alt"></i> Home
            </a>
        </li>
        <!-- Profile Link -->
        <li class="nav-item mb-3">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'profile.php') ? 'active' : ''; ?>"
                id="profileBtn" href="profile.php">
                <i class="fas fa-user"></i> Profile
            </a>
        </li>
        <!-- Pets Sidebar Link with Unread Count -->
        <li class="nav-item mb-3">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'pet.php' || basename($_SERVER['PHP_SELF']) == 'mypet.php' || basename($_SERVER['PHP_SELF']) == 'mypost.php')  ? 'active' : ''; ?>"
                id="myPetBtn" href="pet.php">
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
        <?php if ($update_board_count > 0): ?>
            <span class="badge"><?php echo $update_board_count; ?></span> <!-- Display the update count if greater than 0 -->
        <?php endif; ?>
    </a>
</li>

        <!-- Favorites Sidebar Link -->
        <li class="nav-item mb-3">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'favorites.php') ? 'active' : ''; ?>"
                id="settingsBtn" href="favorites.php">
                <i class="fas fa-heart"></i> Favorites
            </a>
        </li>
    </ul>
</div>