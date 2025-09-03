<?php
session_start();
include('../config/config.php');
include('user_function.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit;
}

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

// Fetch user profile details
$sql = "SELECT * FROM user_profile WHERE user_id = $user_id";
$result = mysqli_query($con, $sql);

if ($result && $row = mysqli_fetch_assoc($result)) {
    $full_name = htmlspecialchars($row['full_name']);
    $age = htmlspecialchars($row['age']);
    $gender = htmlspecialchars($row['gender']);
    $phone = htmlspecialchars($row['phone']);
    $social_media = htmlspecialchars($row['social_media']);
    $occupation = htmlspecialchars($row['occupation']);
    $bio = htmlspecialchars($row['bio']);
    $picture = htmlspecialchars($row['picture']);
    $region_text = htmlspecialchars($row['region_text']);
    $province_text = htmlspecialchars($row['province_text']);
    $city_text = htmlspecialchars($row['city_text']);
    $barangay_text = htmlspecialchars($row['barangay_text']);
    $street = htmlspecialchars($row['street']);
} else {
    echo "No user found with that ID.";
    exit;
}

// Handle form submission
$alertMessage = '';
if (isset($_POST['submit'])) {
    $full_name = mysqli_real_escape_string($con, $_POST['full_name']);
    $age = mysqli_real_escape_string($con, $_POST['age']);
    $gender = mysqli_real_escape_string($con, $_POST['gender']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $social_media = mysqli_real_escape_string($con, $_POST['social_media']);
    $occupation = mysqli_real_escape_string($con, $_POST['occupation']);
    $bio = mysqli_real_escape_string($con, $_POST['bio']);
    $region_text = mysqli_real_escape_string($con, $_POST['region_text']);
    $province_text = mysqli_real_escape_string($con, $_POST['province_text']);
    $city_text = mysqli_real_escape_string($con, $_POST['city_text']);
    $barangay_text = mysqli_real_escape_string($con, $_POST['barangay_text']);
    $street = mysqli_real_escape_string($con, $_POST['street']);
    $current_user_email = mysqli_real_escape_string($con, $_SESSION['email']);

    // Handle file upload only if a new picture is uploaded
    if (!empty($_FILES['picture']['name'])) {
        $picture = $_FILES['picture']['name'];
        $temp_picture = $_FILES['picture']['tmp_name'];
        $upload_dir = 'profile_pic/';

        // Create directory if not exists
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Ensure unique file name to prevent overwriting
        $upload_path = $upload_dir . uniqid() . '-' . basename($picture);

        // Move uploaded file to the directory
        if (move_uploaded_file($temp_picture, $upload_path)) {
            // Successfully uploaded file, use the new file path
            $picture = basename($upload_path);
        } else {
            $alertMessage = "Failed to upload picture.";
        }
    }

    // Update user profile in the database
    $sql = "UPDATE user_profile 
            SET full_name = '$full_name', 
                age = '$age', 
                gender = '$gender', 
                phone = '$phone', 
                social_media = '$social_media', 
                occupation = '$occupation', 
                bio = '$bio', 
                picture = '$picture',
                region_text = '$region_text',
                province_text = '$province_text',
                city_text = '$city_text',
                barangay_text = '$barangay_text',
                street = '$street'
            WHERE user_id = $user_id";

    $run_update = mysqli_query($con, $sql);

    if ($run_update) {
        $alertMessage = "Profile Updated Successfully!";
    } else {
        $alertMessage = "Failed to update profile.";
    }
}

if ($alertMessage) {
    echo "<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            title: '" . addslashes($alertMessage) . "',
            text: 'You can make further changes if needed.',
            icon: '" . ($run_update ? 'success' : 'error') . "',
            showCancelButton: true,
            cancelButtonText: 'Browse PetPal', // Text for the 'Browse PetPal' button
            confirmButtonText: 'OK', // Text for the 'OK' button
            reverseButtons: true, // Make the 'Browse Petpal' button on the left side
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'profile.php'; // Redirect to profile page
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                window.location.href = '../home/index1.php'; // Redirect to the PetPal homepage
            }
        });
    });
</script>";
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - PETPAL</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <!-- swift alert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
        integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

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
            background-color: #0085dd;
            color: rgb(255, 255, 255);
            border-radius: 12px;
        }

        .sidebar .nav-link i {
            margin-right: 8px;
        }

        /* Style for search bar */
        .search-bar {
            margin: 20px 0;
            margin-left: 40%;
            /* Adjust based on sidebar width */
        }

        .search-bar input {
            width: 50%;
            padding: 10px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        /* Style for main content */
        .main-content {
            margin-left: 250px;
            /* Space for sidebar */
            padding: 20px;
            background-color: #e9ecef;
        }

        /* Style for profile section */
        #profileSection {
            margin-top: 20px;
        }

        .card {
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
        }

        .edit-profile-pic {
            position: absolute;
            bottom: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 50%;
            padding: 10px;
            cursor: pointer;
        }

        .edit-profile-pic i {
            font-size: 24px;
            color: #0085dd;
        }

        .info-box {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        .resizable {
            resize: vertical;
            overflow: auto;
        }

        .back-icon {
            margin-right: 10px;
            font-size: 24px;
            cursor: pointer;
        }

        .header h2 {
            margin-left: 0px;
        }
    </style>
</head>


<body>
    <!-- Sidebar -->
    <?php include('sidebar.php'); ?>

    <!-- Search Bar -->
    <div class="search-bar">
        <input type="text" class="form-control" placeholder="Search...">
    </div>

    <!-- Main Content -->
    <div class='main-content'>
        <div id='profileSection' class='section'>
            <h4>Account Information</h4>
            <div class='card'>
                <div class='card-body'>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class='row'>
                            <!-- Profile Picture -->
                            <div class='col-md-4 text-center'>
                                <div class='position-relative'>
                                    <img src='profile.png' class='rounded-circle mb-3' alt='User Picture' width='200'
                                        height='200'>
                                    <label for='fileInput' class='edit-profile-pic'>
                                        <i class='fas fa-edit'></i>
                                        <input type='file' id='fileInput' style='display:none;' name="picture">
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <p class="card-text"><i class="fas fa-user"></i> Full Name:</p>
                                        <input type="text" name="full_name" class="form-control"
                                            value="<?php echo isset($full_name) ? $full_name : ''; ?>"
                                            placeholder="Enter your full name">
                                    </div>
                                    <div class="col-md-6">
                                        <p class="card-text"><i class="fas fa-birthday-cake"></i> Age:</p>
                                        <input type="number" name="age" class="form-control"
                                            value="<?php echo isset($age) ? $age : ''; ?>" placeholder="Enter your age">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <p class="card-text"><i class="fas fa-venus-mars"></i> Gender:</p>
                                        <select name="gender" class="form-control" value="<?php echo $gender ?>"
                                            placeholder="Select Gender">
                                            <option value="" disabled>Select Gender</option>
                                            <option value="Male" <?php echo (isset($gender) && $gender === 'Male') ? 'selected' : ''; ?>>Male</option>
                                            <option value="Female" <?php echo (isset($gender) && $gender === 'Female') ? 'selected' : ''; ?>>Female</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="card-text"><i class="fas fa-phone"></i> Phone Number:</p>
                                        <input type="tel" name="phone" class="form-control"
                                            value="<?php echo isset($phone) ? $phone : ''; ?>"
                                            placeholder="Enter your phone number">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <p class="card-text"><i class="fab fa-facebook"></i> Social Media:</p>
                                        <input type="url" name="social_media" class="form-control"
                                            value="<?php echo isset($social_media) ? $social_media : ''; ?>"
                                            placeholder="Enter your social media link">
                                    </div>
                                    <div class="col-md-6">
                                        <p class="card-text"><i class="fas fa-briefcase"></i> Occupation:</p>
                                        <input type="text" name="occupation" class="form-control"
                                            value="<?php echo isset($occupation) ? $occupation : ''; ?>"
                                            placeholder="Enter your occupation">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <form>
                                        <p style="font-weight: 400; font-size: 18px;">
                                            <i class="fas fa-map-marker-alt"></i>
                                            Address:
                                        </p>
                                        <div class="col-sm-6 mb-3">
                                            <label class="form-label">Region *</label>
                                            <select name="region_text" class="form-control form-control-md" id="region">
                                                <option value="" disabled>Select Region</option>
                                                <option value="Region 1" <?php echo ($region_text === 'Region 1') ? 'selected' : ''; ?>>Region 1</option>
                                                <option value="Region 2" <?php echo ($region_text === 'Region 2') ? 'selected' : ''; ?>>Region 2</option>
                                                <option value="Region 3" <?php echo ($region_text === 'Region 3') ? 'selected' : ''; ?>>Region 3</option>
                                                <!-- Add more regions as needed -->
                                            </select>
                                        </div>

                                        <div class="col-sm-6 mb-3">
                                            <label class="form-label">Province *</label>
                                            <select name="province_text" class="form-control form-control-md"
                                                id="province">
                                                <option value="" disabled>Select Province</option>
                                                <option value="Pampanga" <?php echo ($province_text === 'Pampanga') ? 'selected' : ''; ?>>Pampanga</option>
                                                <option value="Bulacan" <?php echo ($province_text === 'Bulacan') ? 'selected' : ''; ?>>Bulacan</option>
                                                <option value="Tarlac" <?php echo ($province_text === 'Tarlac') ? 'selected' : ''; ?>>Tarlac</option>
                                                <!-- Add more provinces as needed -->
                                            </select>
                                        </div>

                                        <div class="col-sm-6 mb-3">
                                            <label class="form-label">City / Municipality *</label>
                                            <select name="city_text" class="form-control form-control-md" id="city">
                                                <option value="" disabled>Select City/Municipality</option>
                                                <option value="Angeles City" <?php echo ($city_text === 'Angeles City') ? 'selected' : ''; ?>>Angeles City</option>
                                                <option value="San Fernando" <?php echo ($city_text === 'San Fernando') ? 'selected' : ''; ?>>San Fernando</option>
                                                <option value="Mabalacat" <?php echo ($city_text === 'Mabalacat') ? 'selected' : ''; ?>>Mabalacat</option>
                                                <!-- Add more cities as needed -->
                                            </select>
                                        </div>

                                        <div class="col-sm-6 mb-3">
                                            <label class="form-label">Barangay *</label>
                                            <select name="barangay_text" class="form-control form-control-md"
                                                id="barangay">
                                                <option value="" disabled>Select Barangay</option>
                                                <option value="Balibago" <?php echo ($barangay_text === 'Balibago') ? 'selected' : ''; ?>>Balibago</option>
                                                <option value="Malabanias" <?php echo ($barangay_text === 'Malabanias') ? 'selected' : ''; ?>>Malabanias</option>
                                                <option value="Pulung Maragul" <?php echo ($barangay_text === 'Pulung Maragul') ? 'selected' : ''; ?>>Pulung Maragul</option>
                                                <!-- Add more barangays as needed -->
                                            </select>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="street-text" class="form-label">Street (Optional)</label>
                                            <input type="text" class="form-control form-control-md" name="street"
                                                id="street-text">
                                        </div>
                                        <script src="add.js"></script>
                                    </form>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <p class="card-text"><i class="fas fa-info-circle"></i> Bio:</p>
                                        <textarea name="bio" class="form-control resizable" rows="3"
                                            placeholder="Enter your bio here"><?php echo isset($bio) ? $bio : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="text-center mt-3">
                                    <a href="profile.php"> <button type="button"
                                            class="btn btn-primary">Cancel</button></a>
                                    <button type="submit" name="submit" class="btn btn-primary">Save Changes</button>
                                </div>
                            </div>

                        </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>