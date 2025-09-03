<?php
session_start();
include('../config/config.php');


if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login/login.php");  // Redirect to login page
    exit();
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
    <!-- swift alert -->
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


    .search-input {
      padding-left: 40px;
      width: 100%;
      padding: 8px 15px;
      border-radius: 4px;
      border: 1px solid #ced4da;
    }

    .search-btn {
      position: absolute;
      left: 10px;
      top: 50%;
      transform: translateY(-50%);
      border: none;
      background-color: transparent;
      color: #007bda;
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

        .pindot-danger {
            
            display: inline-block;
                outline: 0;
                border: 0;
                cursor: pointer;
                background: #ff1d1d;
                color: #FFFFFF;
                border-radius: 8px;
                padding: 14px 24px 16px;
                font-size: 18px;
                font-weight: 700;
                line-height: 1;
                transition: transform 200ms,background 200ms;
                 
        }
        .pindot-danger:hover{
                transform: translateY(-2px);
                }


        .pindot-view {
            display: inline-block;
            padding: 10px 10px;
            font-size: 14px;
            border-radius: 3px;
            text-decoration: none;
            color: #fff;
            border: none;
            cursor: pointer;
            margin-bottom: 20px;
            background-color: #194e86;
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
        }

        .menu-icon i {
            color: #fff;
        }

        .menu-options {
            display: none; /* Hidden by default */
            position: absolute;
            top: 35px;
            right: 0;
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            z-index: 10;
        }

        .menu-options a {
            display: block;
            padding: 10px 15px;
            color: #000;
            text-decoration: none;
        }

        .menu-options a:hover {
            background-color: #f0f0f0;
        }

        /* Show menu when .menu-icon is focused or a child within the container is focused */
        .menu-container:focus-within .menu-options {
            display: block;
        }

        /* Optional: Add hover support if desired */
        .menu-container:hover .menu-options {
            display: block;
        }

        .show {
            display: block;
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
</head>

<body>
    <div class="container-fluid">
        <div class="row">
        <?php include ('admin_sidebar.php'); ?>



            <div class="col-10 content">
                <div class="row mt-3 mb-3 align-items-center">
                    <div class="col">
                        <div class="search-container">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" placeholder="Search..." class="search-bar form-control">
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
                        <?php admin_mypost($con) ?>
                        <div class="menu-container">
                            <div class="menu-icon" tabindex="0">
                                <i class="fas fa-ellipsis-v"></i>
                            </div>
                            <div class="menu-options">
                                <a href="#">Edit</a>
                                <a href="#">Delete</a>
                            </div>
                        </div>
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

                </div>
            </div>
        </div>
    </div>
</body>

</html>

<?php function admin_mypost($con)
{
$alertMessage = '';
    // code for updating the status to unpost
    if (isset($_POST['post_id'])) {
        $post_id = $_POST['post_id'];
        $query_update = "UPDATE pet_request SET status = 'unpost' WHERE post_id = '$post_id'";
        $run_update = mysqli_query($con, $query_update);

        if ($run_update) {
            $alertMessage = "Unpost Successful!";
        } else {
            $alertMessage = "Failed to update status.";
        }
    }
    // displaying the post 
    $user_id = $_SESSION['user_id'];

    $query = "SELECT * FROM pet_request WHERE status = 'post' AND user_id = '$user_id'";
    $run_query = mysqli_query($con, $query);

    if ($run_query && mysqli_num_rows($run_query) > 0) {
        // Loop through all rows with status 'post'
        while ($row = mysqli_fetch_assoc($run_query)) {
            $post_id = $row["post_id"];
            $pet_breed = $row["pet_breed"];
            $petName = $row["petName"];	
            $pet_action = $row["pet_action"];
            $pet_image = '../udash/pet_images/' . $row["pet_image"];

            // This block should be inside the loop
            echo "
            <div class='col-md-4 mb-4'>
                <div class='card'>
                    <a href='postview.html?post_id=$post_id'>
                        <img src='$pet_image' class='card-img-top' alt='Pet 1'>
                    </a>
                    <div class='menu-icon'>
                        <i class='fas fa-ellipsis-v'></i>
                    </div>
                    <div class='menu-options'>
                        <a href='#'>Edit</a>
                        <a href='#'>Delete</a>
                    </div>
                    <div class='card-body'>
                        <h5 class='card-title d-flex justify-content-between align-items-center'>
                            $petName
                            <span class='badge bg-success fw-dark'>Posted for $pet_action</span>
                        </h5>
                        <p class='card-text'>$pet_breed</p>
                        <div class='pindot'>
                            <form method='POST' action='' id='unpost-form-$post_id'>
                                <input type='hidden' name='post_id' value='$post_id'>
                                <button type='button' onclick='confirmUnpost($post_id)' class='pindot-danger'>Unpost</button>
                            </form>
                    
                        </div>
                    </div>
                </div>
            </div>
            ";
        }
    } else {
        // No posts found with status 'post'
        echo "<p>No posts available</p>";
    }
    if ($alertMessage) {
        echo "<script>
            Swal.fire({
                title: '$alertMessage',
                text: 'You can post it again later if needed.',
                icon: 'success'
            });
        </script>";
    }
}?>