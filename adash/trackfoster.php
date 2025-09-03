<?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');

// Check if user is logged in
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login/login.php");
    exit();
}

// Ensure the `id` parameter exists in the URL and is properly encrypted
if (isset($_GET['id'])) {
    $encrypted_id = $_GET['id'];

    // Decrypt the ID using the encryptor method
    $id = encryptor('decrypt', $encrypted_id);

    // Ensure the decrypted ID is a valid integer
    if (is_numeric($id)) {
        // Fetch foster application and pet request details (join both tables)
        $query = "
            SELECT fa.*, pr.pet_weight, pr.pet_image,fa.phone_number,pr.petName,pr.pet_age,pr.pet_breed,pr.pet_gender,pr.pet_characteristics,pr.pet_description
            FROM fosterapplication fa
            JOIN pet_request pr ON fa.post_id = pr.post_id
            WHERE fa.id = ?
        ";
        $stmt = $con->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        // Check if the applicant was found
        if ($result->num_rows > 0) {
            $foster = $result->fetch_assoc();

            // Store original values for comparison
            $original_message = $foster['update_description'];
            $original_weight = $foster['pet_weight'];
            $update_foster_status = $foster['update_foster']; // Get the update_board status

        } else {
            echo "No applicant found with the provided ID.";
            exit();
        }
        
        // Update the `update_board` field to 0
        $updateQuery = "UPDATE fosterapplication SET `update_foster` = 0 WHERE id = ?";
        $updateStmt = $con->prepare($updateQuery);
        $updateStmt->bind_param("i", $id);

        // Execute the update query
        if ($updateStmt->execute()) {
            // Successfully updated
            // Optionally, you can display a success message here
        } else {
            echo "Error updating record: " . $updateStmt->error;
        }
        $updateStmt->close();

        $stmt->close();
    } else {
        echo "Invalid ID provided.";
        exit();
    }
} else {
    echo "No ID provided.";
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

    .content {
        padding: 20px;
        background-color: #e9ecef;
        min-height: 70vh;
        margin-left: auto;
    }

    .btn-secondary {
        border-radius: 5px;
    }

    .green-text {
        color: green;
    }
</style>

<body>
    <div class="container-fluid">
        <div class="row">
            <?php include('admin_sidebar.php'); ?>

            <div class="col-10 content">
                <div class="row mt-3 mb-3 align-items-center">
                    <!-- <div class="col">
                        <div class="search-container">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" placeholder="Search..." class="search-bar">
                        </div>
                    </div> -->
                    <!-- <div class="col-auto d-flex align-items-center">
                        <img src="img/logoo.png" alt="Girl Image" class="round-image">
                        <button class="btn btn-link ms-3">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </div>
                </div> -->

                <?php
                // Encrypt the ID again for further usage (e.g., passing in URLs)
                $re_encrypted_id = urlencode(encryptor('encrypt', $id));
                ?>
                <div id="editSection">
                    <button onclick="window.history.back()" class="btn btn-secondary">Back</button>
                    <h4>Information Update</h4>
                    <div style="display: flex; justify-content: space-between;">
                        <div style="width: 90%;">
                            <p><strong>Owner Email:</strong> <?= htmlspecialchars($foster['email_request']); ?></p>
                            <p><strong>Owner Phone:</strong> <?= htmlspecialchars($foster['phone_number']); ?></p>

                            <p><strong>Pet Name:</strong> <?= htmlspecialchars($foster['petName']); ?></p>
                            <p><strong>Age:</strong> <?= htmlspecialchars($foster['pet_age']); ?></p>
                            <p><strong>Breed:</strong> <?= htmlspecialchars($foster['pet_breed']); ?></p>
                            <p><strong>Weight:</strong> <?= htmlspecialchars($foster['pet_weight']); ?>
                                <?php if ($update_foster_status == 1) { echo '<span class="green-text"> (Updated)</span>'; } ?>
                            </p>
                            <p><strong>Gender:</strong> <?= htmlspecialchars($foster['pet_gender']); ?></p>
                            <p><strong>Pet Characteristics:</strong> <?= htmlspecialchars($foster['pet_characteristics']); ?></p>
                        
                        </div>
                        <div style="width: 90%;">
                        <p><strong>Images:</strong></p>
                        <img src="../udash/pet_images/<?= htmlspecialchars($foster['pet_image']); ?>" alt="Pet Image" style="width: 200px; height: auto; margin-bottom:18px;">

                        <p><strong>Pet Condition:</strong> <?= htmlspecialchars($foster['pet_description']); ?></p>
                            <p><strong>Message:</strong> <?= htmlspecialchars($foster['update_description']); ?>
                                <?php if ($update_foster_status == 1) { echo '<span class="green-text"> (Updated)</span>'; } ?>
                            </p>
                                    <!-- Button to Toggle Update Image -->
                                    <p><strong>Updated Image:</strong></p>
                            <button id="toggleImageButton" class="btn btn-primary" onclick="toggleUpdatedImage()">Show
                                Updated Image</button>

                            <!-- Modal Structure -->
                            <div id="imageModal" class="modal" style="display: none;">
                                <div class="modal-content">
                                    <span class="close-btn" onclick="closeModal()">&times;</span>
                                    <img id="modalImage" src="" alt="Updated Pet Image"
                                        style="width: 500px; height: auto;">
                                </div>
                            </div>
                            <!-- Button to Show Old Updates -->
<button id="viewOldUpdatesButton" class="btn btn-warning" onclick="toggleOldUpdates()">View Previous Updates</button>

<!-- Old Updates Modal -->
<div id="oldUpdatesModal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="close-btn" onclick="closeOldUpdatesModal()">&times;</span>
        <h4>Previous Updates</h4>
        <table class="table">
            <thead>
                <tr>
                    <th>Old Description</th>
                    <th>Old Weight</th>
                    <th>Old Image</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query_logs = "SELECT * FROM pet_update_logs WHERE pet_id = ? ORDER BY updated_at DESC";
                $stmt_logs = $con->prepare($query_logs);
                $stmt_logs->bind_param("i", $id);
                $stmt_logs->execute();
                $result_logs = $stmt_logs->get_result();

                while ($log = $result_logs->fetch_assoc()) {
                ?>
                    <tr>
                        <td><?= htmlspecialchars($log['old_description']); ?></td>
                        <td><?= $log['old_weight']; ?> kg</td>
                        <td><img src="<?= htmlspecialchars($log['old_image']); ?>" width="80"></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- CSS for Modal -->
<style>
    .modal {
        display: none;
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.4);
    }

    .modal-content {
        position: relative;
        margin: 10% auto;
        padding: 20px;
        background-color: white;
        border-radius: 10px;
        width: 50%;
        text-align: center;
    }

    .close-btn {
        position: absolute;
        top: 10px;
        right: 15px;
        font-size: 30px;
        cursor: pointer;
    }

    .close-btn:hover {
        color: red;
    }
</style>

<!-- JavaScript to Toggle Modal -->
<script>
    function toggleOldUpdates() {
        document.getElementById("oldUpdatesModal").style.display = "block";
    }

    function closeOldUpdatesModal() {
        document.getElementById("oldUpdatesModal").style.display = "none";
    }
</script>

                            <style>
                                /* Modal Styling */
                                .modal {
                                    display: none;
                                    /* Hidden by default */
                                    position: fixed;
                                    /* Stay in place */
                                    z-index: 1;
                                    /* Sit on top */
                                    left: 0;
                                    top: 0;
                                    width: 100%;
                                    /* Full width */
                                    height: 100%;
                                    /* Full height */
                                    overflow: auto;
                                    /* Enable scroll if needed */
                                    background-color: rgba(0, 0, 0, 0.4);
                                    /* Black background with transparency */
                                }

                                .modal-content {
                                    position: relative;
                                    margin: 15% auto;
                                    padding: 20px;
                                    background-color: white;
                                    border-radius: 10px;
                                    width: 60%;
                                    /* Width of the modal */
                                    max-width: 600px;
                                    /* Maximum width of the modal */
                                    text-align: center;
                                }

                                .close-btn {
                                    position: absolute;
                                    top: 5px;
                                    right: 10px;
                                    font-size: 30px;
                                    color: #aaa;
                                    font-weight: bold;
                                    cursor: pointer;
                                }

                                .close-btn:hover,
                                .close-btn:focus {
                                    color: black;
                                    text-decoration: none;
                                    cursor: pointer;
                                }

                                #modalImage {
                                    width: 100%;
                                    /* Set the image width to 100% of the modal */
                                    height: auto;
                                    max-width: 100%;
                                    /* Prevent the image from becoming larger than the modal */
                                }
                            </style>
                            <script>
                                function toggleUpdatedImage() {
                                    var modal = document.getElementById("imageModal");
                                    var modalImage = document.getElementById("modalImage");
                                    var toggleButton = document.getElementById("toggleImageButton");

                                    // Check if the modal is currently visible
                                    if (modal.style.display === "none") {
                                        modal.style.display = "block"; // Show the modal
                                        modalImage.src = "<?= htmlspecialchars($foster['update_image']); ?>"; // Set image source
                                        toggleButton.textContent = "Hide Updated Image"; // Change button text
                                    } else {
                                        modal.style.display = "none"; // Hide the modal
                                        toggleButton.textContent = "Show Updated Image"; // Revert button text
                                    }
                                }

                                // Close the modal when the user clicks the "x" button
                                function closeModal() {
                                    var modal = document.getElementById("imageModal");
                                    modal.style.display = "none";
                                    var toggleButton = document.getElementById("toggleImageButton");
                                    toggleButton.textContent = "Show Updated Image"; // Revert button text
                                }
                            </script>


                        </div>
                    </div>
                    <hr>
                </div>

            </div>
        </div>
    </div>
</body>

</html>
