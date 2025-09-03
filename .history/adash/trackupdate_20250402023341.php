<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
var_dump($_POST);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php_error.log');
include('../config/config.php');
include('../login/encryptor.php');

// Check if user is logged in
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login/login.php");  // Redirect to login page
    exit();
}

// Decrypt the pet ID
$encrypted_id = $_GET['id'];
$pet_id = encryptor('decrypt', $encrypted_id);

// Fetch pet details from the boardingapplicants table
$query_pet = "SELECT id, pet_name, weight, message, update_image FROM boardingapplicants WHERE id = ?";
$stmt = $con->prepare($query_pet);
$stmt->bind_param("i", $pet_id);
$stmt->execute();
$result_pet = $stmt->get_result();
$pet = $result_pet->fetch_assoc();

if (!$pet) {
    echo "<script>
        alert('Invalid pet ID.');
        window.location.href = 'requests.php';
    </script>";
    exit();
}
// Check if the form is submitted
// Check if the form is submitted
if (isset($_POST['save'])) {
    // Fetch the old pet details before updating
    $query_old_data = "SELECT message, weight, update_image FROM boardingapplicants WHERE id = ?";
    $stmt_old_data = $con->prepare($query_old_data);
    $stmt_old_data->bind_param("i", $pet_id);
    $stmt_old_data->execute();
    $result_old_data = $stmt_old_data->get_result();
    $old_data = $result_old_data->fetch_assoc();

    if (!$old_data) {
        echo "<script>
            alert('Error fetching pet data.');
            window.location.href = 'trackboard.php';
        </script>";
        exit();
    }

    $old_description = $old_data['message'];
    $old_weight = $old_data['weight'];
    $old_image = $old_data['update_image'];

    // Get new values from form
    $description = $_POST['message'];
    $weight = $_POST['weight'];
    $update_board = $_POST['update_board']; // This is set to 1

    // Handle image upload
    $uploaded_image = $old_image; // Default to existing image
    if (isset($_FILES['update_image']) && $_FILES['update_image']['error'] == 0) {
        $image_tmp = $_FILES['update_image']['tmp_name'];
        $image_name = $_FILES['update_image']['name'];
        $image_ext = pathinfo($image_name, PATHINFO_EXTENSION);
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array(strtolower($image_ext), $allowed_extensions)) {
            $upload_dir = 'update_img/';
            $upload_path = $upload_dir . $image_name;

            if (move_uploaded_file($image_tmp, $upload_path)) {
                $uploaded_image = $image_name;
            } else {
                echo "<script>alert('Error uploading the image.');</script>";
            }
        } else {
            echo "<script>alert('Invalid image format.');</script>";
        }
    }

    // Start transaction
    mysqli_begin_transaction($con);

    try {
        // Insert into pet_update_logs before updating
        $query_log = "INSERT INTO pet_update_logs (pet_id, old_description, old_weight, old_image)
                      VALUES (?, ?, ?, ?)";
        $stmt_log = $con->prepare($query_log);
        $stmt_log->bind_param("isss", $pet_id, $old_description, $old_weight, $old_image);
        $stmt_log->execute();

        // Update the boardingapplicants table
        $query_update = "UPDATE boardingapplicants SET 
                         update_board = ?, 
                         message = ?, 
                         weight = ?, 
                         update_image = ? 
                         WHERE id = ?";
        $stmt_update = $con->prepare($query_update);
        $stmt_update->bind_param("ssisi", $update_board, $description, $weight, $uploaded_image, $pet_id);
        $stmt_update->execute();

        // Commit transaction
        mysqli_commit($con);

        // Success message
        echo "
        <script>
            Swal.fire({
                title: 'Success!',
                text: 'Pet details have been updated and logged.',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = 'trackboard.php';
            });
        </script>";
    } catch (Exception $e) {
        // Rollback transaction if an error occurs
        mysqli_rollback($con);

        // Error message
        echo "
        <script>
            Swal.fire({
                title: 'Error!',
                text: 'An error occurred while updating pet details. Please try again.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        </script>";
    }
}

if (move_uploaded_file($image_tmp, $upload_path)) {
    echo "<script>alert('Image uploaded successfully: $upload_path');</script>";
    $uploaded_image = $image_name;
} else {
    echo "<script>alert('Error uploading the image to $upload_path');</script>";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pet Details - PETPAL</title>
    <link rel="stylesheet" href="admin.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: rgb(199, 204, 206);
            margin: 0;
            padding: 0;
            display: flex;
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
            margin-left: 10px;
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

        .main-content {
            flex-grow: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            padding: 20px;
        }

        .container {
            background-color: #f5f5f5;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            max-width: 300px;
            width: 80% !important;
        }

        h2 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            text-align: center;
            margin-bottom: 20px;
            color: ;
        }

        label {
            font-weight: 500;
        }

        .form-control {
            font-size: 14px;
        }

        .btn {
            font-size: 14px;
            font-weight: 600;
        }

        /* Image preview styles */
        .image-preview {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
        }

        .image-preview img {
            max-width: 100%;
            height: auto;
            max-height: 300px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .image-preview label {
            cursor: pointer;
            background-color: #007bff;
            color: #fff;
            padding: 10px 20px;
            border-radius: 5px;
            text-align: center;
            display: inline-block;
            font-size: 14px;
            font-weight: 600;
        }

        .image-preview label:hover {
            background-color: #0056b3;
        }

        .image-preview input {
            display: none;
        }
    </style>
</head>

<body>
    <?php include('admin_sidebar.php'); ?>
    <div class=" col-10 content">
        <div class="row mt-3 mb-3 align-items-center">
            <div class="col">
                <div class="search-container">
                </div>
            </div>
            <div class="col-auto d-flex align-items-center">
                <a href="../login/logout.php" class="btn btn-link ms-3">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
        <div class="container">
            <h2>Edit Pet Details</h2>
            <form id="updateForm" action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="pet_id" value="<?= htmlspecialchars($pet['id']); ?>">
                <input type="hidden" name="update_board" value="1">

                <!-- Update Description -->
                <div class="mb-3">
                    <label for="update_description" class="form-label">Update Description</label>
                    <textarea class="form-control" id="update_description" name="message"
                        required><?= htmlspecialchars($pet['message']); ?></textarea>
                </div>

                <!-- Pet Weight -->
                <div class="mb-3">
                    <label for="pet_weight" class="form-label">Pet Weight</label>
                    <input type="number" class="form-control" id="pet_weight" name="weight"
                        value="<?= htmlspecialchars($pet['weight']); ?>" required step="0.01" min="0">
                </div>

                <div class="col-md-6">
                    <label for="uploadImage" class="form-label">Upload Image</label>
                    <input type="file" class="form-control" id="uploadImage" name="pet_image[]" multiple
                        accept="image/*" required onchange="previewImages(event)">
                </div>

                <div class="row mt-3">
                    <div class="col-md-12">
                        <h6>Image Preview:</h6>
                        <div id="imagePreview" style="display: flex; gap: 10px; flex-wrap: wrap;">
                            <!-- Images will be displayed here -->
                        </div>
                    </div>
                </div>

                <script>
                    function previewImages(event) {
                        const imagePreview = document.getElementById('imagePreview');
                        imagePreview.innerHTML = ''; // Clear previous previews

                        const files = event.target.files;

                        for (let i = 0; i < files.length; i++) {
                            const file = files[i];

                            if (file && file.type.startsWith('image/')) {
                                const reader = new FileReader();

                                reader.onload = function (e) {
                                    const imgElement = document.createElement('img');
                                    imgElement.src = e.target.result;
                                    imgElement.style.width = '200px'; // Set image size
                                    imgElement.style.height = '200px';
                                    imgElement.style.objectFit = 'cover';
                                    imgElement.style.marginRight = '10px';

                                    imagePreview.appendChild(imgElement);
                                };

                                reader.readAsDataURL(file);
                            } else {
                                alert('Please select valid image files.');
                            }
                        }
                    }
                </script>
                <div class="d-flex justify-content-end">
                    <button type="submit" name="save" class="btn btn-primary btn-sm me-3 mb-3">Save Changes</button>
                    <button type="button" onclick="history.back()" class="btn btn-sm mb-3"
                        id="cancelBtn">Cancel</button>
                </div>

                <style>
                    #cancelBtn {
                        background-color: #dc3545;
                        color: white;
                        border: 1px solid #dc3545;
                    }

                    #cancelBtn:hover {
                        background-color: #c82333;
                        border-color: #bd2130;
                    }
                </style>
            </form>
        </div>
    </div>

</body>

</html>