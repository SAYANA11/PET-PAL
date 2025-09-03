<?php
session_start();
include('../config/config.php');
$searchTerm = isset($_POST['search']) ? $_POST['search'] : '';

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'user') {
    header("Location: ../login/login.php");  // Redirect to login page
    exit();
}
// Fetch adoption requests
$current_user_id = $_SESSION['user_id'];
$current_user_email = $_SESSION['email'];

// for pages
if (isset($_GET['page']) && $_GET['page'] !== "") {
    $page = $_GET['page'];
  } else {
    $page = 1;
  }
  
// total rows to display 
$total_post_display = 12;
$offset = ($page - 1) * $total_post_display;

// next and previous page button 
$previous_page = $page - 1;
$next_page = $page + 1;

$result_count = mysqli_query($con, "SELECT COUNT(*) as total_post FROM pet_request WHERE status = 'post' AND user_id = 'user_id'") or die(mysqli_error($con));
if (!$result_count) {
  die("SQL Error: " . mysqli_error($con));
}

$posts = mysqli_fetch_array($result_count);
$total_post = $posts['total_post'];

// get total pages 
$total_no_pages = ceil($total_post / $total_post_display);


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
    <!-- for alert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

        .pindot-danger {
            display: inline-block;
            outline: 0;
            border: 0;
            cursor: pointer;
            background: #ff1d1d;
            color: #FFFFFF;
            border-radius: 8px;
            padding: 12px 22px 14px;
            font-size: 14px;
            font-weight: 700;
            line-height: 1;
            transition: transform 200ms, background 200ms;
            border-radius: 5px;
            justify-content: center;
        }

        .pindot-danger:hover {
            transform: translateY(-2px);
            color: white;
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
            z-index: 100;
        }

        /* Style for the menu options (Edit, Delete buttons) */
        .menu-options {
            position: absolute;
            top: 30px;
            right: 10px;
            background-color: #fff;
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: none;
            /* Initially hidden */
        }

        .menu-options a,
        .menu-options button {
            display: block;
            padding: 8px;
            color: #333;
            text-decoration: none;
            margin-bottom: 5px;
            cursor: pointer;
        }

        .menu-options a:hover,
        .menu-options button:hover {
            background-color: #0085dd;
        }

        .menu-options button {
            border: none;
            background-color: transparent;
        }

        .menu-options a {
            font-size: 14px;
        }


        .back-arrow {
            display: inline-block;
            padding: 10px 20px;
            font-size: 14px;
            background-color: #0085dd;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            border-radius: 5%;
        }

        .back-arrow:hover {
            background-color: #0085dd;
            transform: translateY(-2px);
            color: white;
        }

        /* Dropdown Styles */
        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 160px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            z-index: 1;
            border-radius: 5px;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }

        .dropdown-content a:hover {
            background-color: #aaacaf;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        .btn {
            border-radius: 5px;
        }

        .card-img-top {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 10px;
            overflow: hidden;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <?php include('sidebar.php'); ?>

            <div class="col-10 content">
                <div class="row mt-3 mb-3 align-items-center">
                    <div class="col">
                        <div class="search-container">
                            <i class="fas fa-search search-icon"></i>
                            <form method="POST" action="">
                                <input type="text" name="search" placeholder="Search for pets..."
                                    class="search-bar form-control"
                                    value="<?php echo htmlspecialchars($searchTerm); ?>">
                            </form>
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
                    <a href="pet.php" class="back-arrow">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                    <h4>My Posts</h4>
                    <div id="petProfiles" class="row">
                        <!-- insert the post here -->
                        <?php  mypost($con, $total_post_display, $offset, $searchTerm) ?>
                        <script>
                            function confirmUnpost(post_id) {
                                Swal.fire({
                                    title: "Are you sure you want to unpost this pet?",
                                    text: "You can post it again later if needed.",
                                    icon: "warning",
                                    showCancelButton: true,
                                    confirmButtonText: "Yes",
                                    cancelButtonText: "Cancel",
                                    confirmButtonColor: "#d33",
                                    cancelButtonColor: "#3085d6"
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        // Submit the form to unpost the pet
                                        document.getElementById('unpost-form-' + post_id).submit();
                                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                                        Swal.fire("Action canceled", "Your post remains active", "info");
                                    }
                                });
                            }
                        </script>
                    </div>
                    <ul class="pagination">
                <li class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
                  <a class="page-link" <?= ($page > 1) ? 'href="?page=' . $previous_page . '"' : ''; ?>>
                    Previous
                  </a>
                </li>

                <?php for ($i = 1; $i <= $total_no_pages; $i++): ?>
                  <li class="page-item <?= ($page == $i) ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a>
                  </li>
                <?php endfor; ?>

                <li class="page-item <?= ($page >= $total_no_pages) ? 'disabled' : ''; ?>">
                  <a class="page-link" <?= ($page < $total_no_pages) ? 'href="?page=' . $next_page . '"' : ''; ?>>
                    Next
                  </a>
                </li>
              </ul>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
<!-- script for menu options -->
<script> function toggleMenu($post_id) {
        // Get the menu options element by ID
        var menu = document.getElementById('menu-options-' + post_id);

        // Toggle the display of the menu (show/hide)
        if (menu.style.display === 'none' || menu.style.display === '') {
            menu.style.display = 'block'; // Show menu
        } else {
            menu.style.display = 'none'; // Hide menu
        }
    }

    // Function to confirm deletion of the post
    function confirmDelete(post_id) {
        var confirmation = confirm("Are you sure you want to delete this post?");
        if (confirmation) {
            // Create a form to submit the delete request
            var form = document.createElement("form");
            form.method = "POST";
            form.action = "delete_post.php"; // Adjust to your delete handler URL

            var input = document.createElement("input");
            input.type = "hidden";
            input.name = "post_id";
            input.value = post_id;
            form.appendChild(input);

            document.body.appendChild(form);
            form.submit();
        }
    }</script>
<?php
function mypost($con, $total_post_display, $offset, $searchTerm)
{
    $alertMessage = '';

    // Handle "unpost" request
    if (isset($_POST['post_id'])) {
        $post_id = $_POST['post_id'];
        $query_update = "UPDATE pet_request SET status = 'unpost' WHERE post_id = '$post_id'";
        $run_update = mysqli_query($con, $query_update);

        if ($run_update) {
            $alertMessage = "Unpost successful!";
        } else {
            $alertMessage = "Failed to unpost.";
        }
    }

    // Fetch and display pets with "posted" status
    $user_id = $_SESSION['user_id'];
    $query = "SELECT * FROM pet_request WHERE status = 'post' AND user_id = '$user_id'";

    // Add search functionality
    if (!empty($searchTerm)) {
        $searchTerm = mysqli_real_escape_string($con, $searchTerm);
        $query .= " AND (petName LIKE '%$searchTerm%' OR pet_breed LIKE '%$searchTerm%')";
    }

    $query .= " LIMIT $total_post_display OFFSET $offset"; // Add pagination
    $run_query = mysqli_query($con, $query);

    if ($run_query && mysqli_num_rows($run_query) > 0) {
        while ($row = mysqli_fetch_assoc($run_query)) {
            $post_id = $row["post_id"];
            $pet_breed = $row["pet_breed"];
            $petName = $row["petName"];
            $pet_action = $row["pet_action"];
            $pet_image_string = $row["pet_image"];
            $pet_images = explode(',', $pet_image_string);
            $first_pet_image = '../udash/pet_images/' . trim($pet_images[0]);

            echo "
            <div class='col-md-4 mb-4'>
                <div class='card'>
                    <img src='$first_pet_image' class='card-img-top' alt='Pet'>
                    <div class='card-body'>
                        <h5 class='card-title d-flex justify-content-between align-items-center'>
                            $petName
                            <span class='badge bg-success fw-light'>Posted for $pet_action</span>
                        </h5>
                        <p class='card-text'>$pet_breed</p>
                        <div class='pindot'>
                            <form method='POST' action='' id='unpost-form-$post_id' style='display:inline;'>
                                <input type='hidden' name='post_id' value='$post_id'>
                                <button type='button' onclick='confirmUnpost($post_id)' class='pindot-danger'>Unpost</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <script>
                function confirmUnpost(postId) {
                    Swal.fire({
                        title: 'Are you sure?',
                        text: 'Do you want to unpost this pet?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, unpost it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('unpost-form-' + postId).submit();
                        }
                    });
                }
            </script>";
        }
    } else {
        echo "<p>No posts available</p>";
    }

    // Display alert message
    if ($alertMessage) {
        echo "<script>
            Swal.fire({
                title: '$alertMessage',
                text: 'Action completed.',
                icon: 'success'
            });
        </script>";
    }
}
?>
