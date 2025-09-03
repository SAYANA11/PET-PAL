<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
var_dump($_POST);
ini_set('log_errors', 1);
ini_set('display_errors', 1);
ini_set('error_log', __DIR__ . '/php_error.log');
include('../config/config.php');
include('../login/encryptor.php');

// Check if user is logged in
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'user') {
    header("Location: ../login/login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

// Decrypt the post ID
$encrypted_id = $_GET['id'];
$pet_id = encryptor('decrypt', $encrypted_id);

// Fetch pet details
$query_pet = "
    SELECT fa.*, 
           pr.petName, 
           pr.pet_age, 
           pr.pet_breed, 
           pr.pet_weight, 
           pr.pet_gender, 
           pr.pet_image, 
           pr.pet_health,
           pr.pet_description,
           fa.update_image
    FROM fosterapplication fa
    JOIN pet_request pr ON fa.post_id = pr.post_id
    WHERE fa.id = $pet_id;
";

$result_pet = mysqli_query($con, $query_pet);
$pet = mysqli_fetch_assoc($result_pet);

// Check if form is submitted
if (isset($_POST['save'])) {
    $pet_id = $_POST['pet_id'];
    $update_description = $_POST['update_description'];
    $pet_weight = $_POST['pet_weight'];

    // Fetch previous data before update
    $query_old_data = "
    SELECT fa.update_description, pr.pet_weight, fa.update_image
    FROM fosterapplication fa
    JOIN pet_request pr ON fa.post_id = pr.post_id
    WHERE fa.id = ?;
";
    $stmt_old = $con->prepare($query_old_data);
    $stmt_old->bind_param("i", $pet_id);
    $stmt_old->execute();
    $result_old = $stmt_old->get_result();
    $old_data = $result_old->fetch_assoc();

    $old_description = $old_data['update_description'];
    $old_weight = $old_data['pet_weight'];
    $old_image = $old_data['update_image'];

    // Default to old image
    $new_image = $old_image;

    // Handling the image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $target_dir = '../udash/pet_images/';
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if the file is an image
        if (in_array($imageFileType, ['jpg', 'jpeg', 'png'])) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $new_image = $target_file; // Set new image path if upload succeeds
            }
        }
    }

    // Start transaction
    mysqli_begin_transaction($con);

    try {
        // Insert log before updating
        $query_log = "INSERT INTO pet_update_logs (pet_id, old_description, new_description, old_weight, new_weight, old_image, new_image)
                      VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt_log = $con->prepare($query_log);
        $stmt_log->bind_param("issddss", $pet_id, $old_description, $update_description, $old_weight, $pet_weight, $old_image, $new_image);
        $stmt_log->execute();

        // Update fosterapplication table
        $query_update_description = "UPDATE fosterapplication SET 
                                     update_description = ?, 
                                     update_image = ?, 
                                     update_foster = 1
                                     WHERE id = ?";
        $stmt1 = $con->prepare($query_update_description);
        $stmt1->bind_param("ssi", $update_description, $new_image, $pet_id);
        $stmt1->execute();

        // Update pet_request table with new pet_weight
        $query_update_weight = "UPDATE pet_request SET 
                                pet_weight = ? 
                                WHERE post_id = (
                                    SELECT post_id FROM fosterapplication WHERE id = ?
                                )";
        $stmt2 = $con->prepare($query_update_weight);
        $stmt2->bind_param("di", $pet_weight, $pet_id);
        $stmt2->execute();

        // Commit transaction
        mysqli_commit($con);

        // Success alert
        echo "
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    title: 'Success!',
                    text: 'Pet details have been updated successfully.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = 'trackfoster.php';
                });
            });
        </script>
        ";
    } catch (Exception $e) {
        // Rollback transaction on error
        mysqli_rollback($con);

        echo "
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    title: 'Error!',
                    text: 'An error occurred while updating pet details. Please try again.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            });
        </script>
        ";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pet Details - PETPAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f9f9f9;
        margin: 0;
        padding: 0;
        display: flex;
    }

    .sidebar {
        flex-shrink: 0;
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
        background-color: #fff;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        max-width: 400px;
        width: 90%;
    }

    h2 {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        text-align: center;
        margin-bottom: 20px;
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

<body>
    <?php include('sidebar.php'); ?>
    <div class="main-content">
        <div class="container">
            <h2>Edit Pet Details</h2>
            <form id="updateForm" action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="pet_id" value="<?= htmlspecialchars($pet['id']); ?>">
                <input type="hidden" name="update_board" value="1">

                <!-- Update Description -->
                <div class="mb-3">
                    <label for="update_description" class="form-label">Update Description</label>
                    <textarea class="form-control" id="update_description" name="update_description"
                    required><?= htmlspecialchars($pet['update_description'] ?? ""); ?></textarea>
                </div>

                <!-- Pet Weight -->
                <div class="mb-3">
                    <label for="pet_weight" class="form-label">Pet Weight</label>
                    <input type="number" class="form-control" id="pet_weight" name="pet_weight"
                        value="<?= htmlspecialchars($pet['pet_weight']); ?>" required step="0.01" min="0">
                </div>
                <!-- Upload Image -->

                <div class="col-md-6">
                    <label for="uploadImage" class="form-label">Upload Image</label>
                    <input type="file" class="form-control" id="uploadImage" name="image" multiple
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