<?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit;
}
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Check if user_id is provided and decrypt it
if (isset($_GET['user_id'])) {
    $encrypted_user_id = $_GET['user_id'];
    $user_id = encryptor('decrypt', $encrypted_user_id);
} else {
    header("Location: ../login/index.php");
    exit;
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
    <title>Admin Dashboard - PETPAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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



    h4 {
        font-family: 'Poppins', sans-serif;
        margin-top: 15px;
    }

    h2 {
        font-family: 'Times New Roman', Times, serif;
    }

    .card {
        background-color: #fff;
        border: 1px solid #dee2e6;
        border-radius: 2rem;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        margin-top: 20px;
    }

    .card-title {
        font-family: 'Poppins', sans-serif;
    }

    .card-text i {
        margin-right: 8px;
    }

    .info-box {
        width: 90%px;
        min-height: 20px;
        border: 1px solid #ccc;
        padding: 8px;
        overflow: auto;
        border-radius: 15px;

    }

    .text-center.btn-primary {
        margin-top: 10px;
    }

    .custom-button {
        background-color: #0085dd;
        color: white;
        border: none;
        border-radius: 5px;
    }

    .custom-button:hover {
        background-color: #007bda;
        color: white;
    }
</style>

<body>
    <div class="container-fluid">
        <div class="row">
            <?php include('admin_sidebar.php'); ?>


            <div class="col-10 content">
                <div class="row mt-3 mb-3 align-items-center">
                    <div class="col">
                        <div class="search-container">

                        </div>
                    </div>
                    <div class="col-auto d-flex align-items-center">
                        <div class="col-auto d-flex align-items-center">
                            <a href="../login/logout.php" class="btn btn-link ms-3">
                                <i class="fas fa-sign-out-alt"></i>
                            </a>
                        </div>

                        <?php
                        if (isset($_GET['user_id'])) {
                            $encrypted_user_id = $_GET['user_id'];
                            $user_id = encryptor('decrypt', $encrypted_user_id); // Decrypt the user_id
                        }
                        $sql = "SELECT * FROM user_profile WHERE user_id = $user_id";
                        $result = mysqli_query($con, $sql);

                        if ($result) {
                            $row = mysqli_fetch_assoc($result);
                            if ($row) {
                                $full_name = $row['full_name'];
                                $age = $row['age'];
                                $gender = $row['gender'];
                                $phone = $row['phone'];
                                $social_media = $row['social_media'];
                                $occupation = $row['occupation'];
                                $bio = $row['bio'];
                                $address = $row['address'];
                                $picture = $row['picture']; // Get current picture
                            } else {
                                echo "No user found with that ID.";
                            }
                        } else {
                            echo "Query failed: " . mysqli_error($con);
                        }

                        // Handle form submission
                        if (isset($_POST['submit'])) {
                            // Sanitize user input
                            $full_name = mysqli_real_escape_string($con, $_POST['full_name']);
                            $age = mysqli_real_escape_string($con, $_POST['age']);
                            $gender = mysqli_real_escape_string($con, $_POST['gender']);
                            $phone = mysqli_real_escape_string($con, $_POST['phone']);
                            $social_media = mysqli_real_escape_string($con, $_POST['social_media']);
                            $occupation = mysqli_real_escape_string($con, $_POST['occupation']);
                            $bio = mysqli_real_escape_string($con, $_POST['bio']);
                            $address = mysqli_real_escape_string($con, $_POST['address']);

                            // Handle file upload if a new picture is uploaded
                            if (!empty($_FILES['picture']['name'])) {
                                $picture = $_FILES['picture']['name'];
                                $temp_picture = $_FILES['picture']['tmp_name'];
                                $upload_dir = '../udash/profile_pic/'; // Directory to store the uploaded picture
                        
                                // Ensure the directory exists
                                if (!is_dir($upload_dir)) {
                                    mkdir($upload_dir, 0777, true);
                                }

                                // Set upload path
                                $upload_path = $upload_dir . basename($picture);

                                // Move the uploaded file
                                if (move_uploaded_file($temp_picture, $upload_path)) {
                                    // If picture was successfully uploaded, update the database with the new picture name
                                } else {
                                    echo "Failed to upload picture.";
                                }
                            }

                            // Update user profile information in the database
                            $sql = "UPDATE user_profile 
                    SET full_name = '$full_name', 
                        age = '$age', 
                        gender = '$gender', 
                        phone = '$phone', 
                        social_media = '$social_media', 
                        occupation = '$occupation', 
                        bio = '$bio', 
                        address = '$address', 
                        picture = '$picture'
                    WHERE user_id = $user_id";

                            $result = mysqli_query($con, $sql);
                            if ($result) {
                                echo "<script>Swal.fire({
                                icon: 'success',
                                title: 'Profile Updated',
                                text: 'Your profile has been successfully updated!',
                            }).then(() => {
                                window.location.href = 'aprofile.php';
                            });</script>";
                            } else {
                                echo "<script>Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to update profile!',
                            });</script>";
                            }
                        }
                        ?>


                        <div id="profileSection" class="section">
                            <h4>Account Information</h4>
                            <div class="card">
                                <form action="" method="POST" enctype="multipart/form-data">

                                    <div class="card-body text-center">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="position-relative">
                                                    <img src="<?php echo !empty($picture) ? "../udash/profile_pic/" . $picture : "profile.png"; ?>"
                                                        class="rounded-circle mb-3" alt="User Picture" width="150"
                                                        height="150">
                                                    <label for="fileInput" class="edit-profile-pic">
                                                        <i class="fas fa-edit"></i>
                                                        <input type="file" id="fileInput" name="picture"
                                                            style="display:none;">
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-9">
                                                <div class="profile-info">
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <p class="card-text"><i class="fas fa-user"></i> Full Name:
                                                            </p>
                                                            <div class="info-box">
                                                                <input type="text" name="full_name" class="form-control"
                                                                    value="<?php echo isset($full_name) ? $full_name : ''; ?>"
                                                                    placeholder="Enter your full name">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <p class="card-text"><i class="fas fa-birthday-cake"></i>
                                                                Year:</p>
                                                            <div class="info-box">
                                                                <input type="text" name="age" class="form-control"
                                                                    value="<?php echo isset($age) ? $age : ''; ?>"
                                                                    placeholder="Enter your year of birth">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <p class="card-text"><i class="fas fa-location"></i>
                                                                Address:</p>
                                                            <div class="info-box">
                                                                <input type="text" name="address" class="form-control"
                                                                    value="<?php echo isset($address) ? $address : ''; ?>"
                                                                    placeholder="Enter your Address">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <p class="card-text"><i class="fas fa-phone"></i> Phone
                                                                Number:</p>
                                                            <div class="info-box">
                                                                <input type="text" name="phone" class="form-control"
                                                                    value="<?php echo isset($phone) ? $phone : ''; ?>"
                                                                    placeholder="Enter your phone number">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="gender" value="Company">
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <p class="card-text"><i class="fab fa-facebook"></i> Social
                                                                Media:
                                                            </p>
                                                            <div class="info-box">
                                                                <input type="text" name="social_media"
                                                                    class="form-control"
                                                                    value="<?php echo isset($social_media) ? $social_media : ''; ?>"
                                                                    placeholder="Enter your social media">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <p class="card-text"><i class="fas fa-briefcase"></i>
                                                                Occupation:
                                                            </p>
                                                            <div class="info-box">
                                                                <input type="text" name="occupation"
                                                                    class="form-control"
                                                                    value="<?php echo isset($occupation) ? $occupation : ''; ?>"
                                                                    placeholder="Enter your occupation">
                                                            </div>
                                                        </div>
                                                    </div>



                                                    <div class="row mb-3">
                                                        <div class="col-md-12">
                                                            <p class="card-text"><i class="fas fa-info-circle"></i> Bio:
                                                            </p>
                                                            <textarea name="bio" class="form-control resizable" rows="3"
                                                                placeholder="Enter your bio here"><?php echo isset($bio) ? $bio : ''; ?></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="text-center mt-3">
                                                <a href="aprofile.php"> <button type="button"
                                                        class="btn btn-primary">Cancel</button></a>
                                                <button type="submit" name="submit" class="btn btn-primary">Save
                                                    Changes</button>
                                            </div>

                                        </div>
                                    </div>
                            </div>
                        </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</body>

</html>