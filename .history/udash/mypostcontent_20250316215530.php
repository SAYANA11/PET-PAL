<?php
session_start();
include('../config/config.php');
include('user_function.php');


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
    <title>User Pet Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<style>
    /* Style for sidebar */
    .sidebar {
        height: 100vh;
        display: flex;
        flex-direction: column;
        background-color: #fafcfd;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        position: fixed;
        top: 0;
        left: 0;
        width: 250px;
        padding-top: 20px;
        z-index: 1000;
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


    .search-bar {
        margin: 10px 0;
        margin-left: 40%;
    }

    .search-bar input {
        width: 50%;
        padding: 10px;
        border-radius: 4px;
        border: 1px solid #ccc;
    }


    .main-content {
        margin-left: 250px;
        padding: 20px;
        background-color: #e9ecef;
    }


    #petProfileContainer {
        margin-top: 10px;
    }


    .info-row {
        display: flex;
        flex-wrap: wrap;
        margin-bottom: 15px;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 10px;
        background-color: #fff;
    }

    .info-column {
        flex: 1;
        min-width: 200px;
        padding-right: 15px;
        box-sizing: border-box;
        position: relative;
    }

    .info-column:last-child {
        padding-right: 0;
    }


    .separator {
        width: 1px;
        background-color: #090909;
        height: 100%;
        position: absolute;
        right: 0;
        top: 0;
    }

    .back-icon {
        margin-right: 10px;
        font-size: 24px;
        cursor: pointer;
    }

    .header h2 {
        margin-left: 20%;
    }
</style>

<body>
    <!-- Sidebar -->
    <?php include('sidebar.php'); ?>
    <!-- Search Bar -->
    <div class="search-bar">
        <input type="text" class="form-control" placeholder="Search...">
    </div>
    <?php
    if (isset($_GET['post_id'])) {
        $encrypted_post_id = $_GET['post_id'];

        // Decrypt the post_id
        $post_id = encryptor('decrypt', $encrypted_post_id);

        // Check if decryption was successful
        if ($post_id) {
            $query = "SELECT * FROM  pet_request WHERE post_id = '$post_id' ";
            $result_query = mysqli_query($con, $query);

            if ($result_query && mysqli_num_rows($result_query) > 0) {
                // Fetch the result as an associative array
                $row = mysqli_fetch_assoc($result_query);


                $post_id = $row['post_id'];
                $petName = $row['petName'];
                $pet_breed = $row['pet_breed'];
                $pet_image = '../udash/pet_images/' . $row["pet_image"];
                $pet_images = explode(',', $pet_image);
                $first_pet_image = '../pet_images/' . trim($pet_images[0]);
                $pet_age = $row['pet_age'];
                $pet_weight = $row['pet_weight'];
                $pet_gender = $row['pet_gender'];
                $pet_health = $row['pet_health'];
                $pet_purpose = $row['pet_action'];
                $pet_characteristics = $row['pet_characteristics'];
                $good_with = $row['good_with'];
                $pet_description = $row['pet_description'];
            } else {
                // Handle no pet found case
                echo "No pet found with this ID.";
            }
        } else {
            // Handle invalid post_id or decryption failure
            echo "Invalid post ID.";
        }
    } else {
        // Handle missing post_id parameter
        echo "No post ID provided.";
    }
    ?>
    <!-- Main Content -->
    <div class="main-content">
        <div class="container mt-5">
            <div id="petProfileContainer">

                <button type="button" onclick="window.history.back()" class="btn btn-secondary mb-3">Back</button>

                <div class="d-flex align-items-start mt-3">
                    <img id="petProfileImage" src="<?php echo $first_pet_image ?>" alt="Pet Profile Image"
                        class="img-thumbnail me-3" style="width: 200px; height: 200px;">
                    <div class="profile-details">
                        <h5 id="petProfileName" class="mb-3"> <?php echo $petName ?></h5>
                        <div class="info-row">
                            <div class="info-column">
                                <p><strong>Breed:</strong> <?php echo $pet_breed ?><span id="petProfileBreed"></span>
                                </p>
                            </div>
                            <div class="separator"></div>
                            <!-- <div class="info-column">
                                <p><strong>Location:</strong> <?php echo $pet_location ?><span
                                        id="petProfileLocation"></span></p>
                            </div> -->
                        </div>
                        <div class="info-row">
                            <div class="info-column">
                                <p><strong>Age:</strong> <?php echo $pet_age ?><span id="petProfileAge"></span></p>
                            </div>
                            <div class="separator"></div>
                            <div class="info-column">
                                <p><strong>Weight:</strong> <?php echo $pet_weight ?><span id="petProfileWeight"></span>
                                </p>
                            </div>
                            <div class="separator"></div>
                            <div class="info-column">
                                <p><strong>Purpose</strong> <?php echo $pet_purpose ?><span id="petProfileSize"></span>
                                </p>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-column">
                                <p><strong>Gender:</strong> <?php echo $pet_gender ?><span id="petProfileGender"></span>
                                </p>
                            </div>
                            <div class="separator"></div>
                            <div class="info-column">
                                <p><strong>Health:</strong> <?php echo $pet_health ?><span id="petProfileHealth"></span>
                                </p>
                            </div>
                        </div>
                        <div class="info-column">
                            <p><strong>Characteristics:</strong>
                                <?php
                                // Capitalize the first letter of each element in the array
                                $capitalized_characteristics = array_map('ucfirst', $pet_characteristics);
                                echo implode(', ', $capitalized_characteristics); // Join array elements with a comma
                                ?>
                            </p>
                        </div>
                        <div class="separator"></div>
                        <div class="info-column">
                            <p><strong>Good in a Home With:</strong>
                                <?php
                                // Capitalize the first letter of each element in the array
                                $capitalized_good_with = array_map('ucfirst', $good_with);
                                echo implode(', ', $capitalized_good_with); // Join array elements with a comma
                                ?>
                            </p>
                        </div>

                        <div class="info-row">
                            <div class="info-column">
                                <p><strong>Description:</strong> <?php echo $pet_description ?><span
                                        id="petProfileDescription"></span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php ?>
        </div>
    </div>
</body>

</html>