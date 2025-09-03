<?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');

// Check if user is logged in
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'user') {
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
        // Fetch boarding applicant details
        $query = "SELECT * FROM boardingapplicants WHERE id = ?";
        $stmt = $con->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if the applicant was found
        if ($result->num_rows > 0) {
            $boarding = $result->fetch_assoc();

            // Store original values for comparison
            $original_message = $boarding['message'];
            $original_weight = $boarding['weight'];
            $update_board_status = $boarding['update_board']; // Get the update_board status

        } else {
            echo "No applicant found with the provided ID.";
            exit();
        }

        // Update the `update_board` field to 0
        $updateQuery = "UPDATE boardingapplicants SET `update_board` = 0 WHERE id = ?";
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
    <title>Petpal-User Dashboard - PETPAL</title>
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
            <?php include('sidebar.php'); ?>

            <div class="col-10 content">
                <div class="row mt-3 mb-3 align-items-center">
                    <div class="col">
                        <div class="search-container">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" placeholder="Search..." class="search-bar">
                        </div>
                    </div>
                    <div class="col-auto d-flex align-items-center">
                        <img src="img/logoo.png" alt="Girl Image" class="round-image">
                        <button class="btn btn-link ms-3">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </div>
                </div>

                <?php
                // Encrypt the ID again for further usage (e.g., passing in URLs)
                $re_encrypted_id = urlencode(encryptor('encrypt', $id));
                ?>
                <div id="editSection">
                    <button onclick="window.history.back()" class="btn btn-secondary">Back</button>
                    <h4>Information Update</h4>
                    <div style="display: flex; justify-content: space-between;">
                        <div style="width: 90%;">
                            <p><strong>Owner Email:</strong> <?= htmlspecialchars($boarding['email_request']); ?></p>
                            <p><strong>Owner Phone:</strong> <?= htmlspecialchars($boarding['phone_no']); ?></p>

                            <p><strong>Pet Name:</strong> <?= htmlspecialchars($boarding['pet_name']); ?></p>
                            <p><strong>Age:</strong> <?= htmlspecialchars($boarding['age']); ?></p>
                            <p><strong>Breed:</strong> <?= htmlspecialchars($boarding['breed']); ?></p>
                            <p><strong>Weight:</strong> <?= htmlspecialchars($boarding['weight']); ?>
                                <?php if ($update_board_status == 1) {
                                    echo '<span class="green-text"> (Updated)</span>';
                                } ?>
                            </p>
                            <p><strong>Gender:</strong> <?= htmlspecialchars($boarding['pet_gender']); ?></p>
                            <p><strong>Medical Condition:</strong> <?= htmlspecialchars($boarding['medical_issues']); ?>
                            </p>
                            <p><?= htmlspecialchars($boarding['medical_details']); ?></p>
                        </div>
                        <div style="width: 90%;">
                            <p><strong>Behavior Issue:</strong> <?= htmlspecialchars($boarding['behavioral_issues']); ?>
                            </p>
                            <p><strong>Images:</strong></p>
                            <img src="../home/appform/<?= htmlspecialchars($boarding['pet_photo']); ?>" alt="Pet Image"
                                style="width: 100px; height: auto;">
                            <!-- Original Pet Image -->
                            <!-- Button to Toggle Update Image -->
                            <p><strong>Updated Image:</strong></p>
                            <button id="toggleImageButton" class="btn btn-primary" onclick="toggleUpdatedImage()">Show
                                Updated Image</button>
                                <button class="btn btn-primary" onclick="toggleOldUpdates()">View Previous Updates</button>

                            <!-- Old Updates Modal -->
                            <div id="oldUpdatesModal" class="modal">
                                <div class="modal-content">
                                    <span class="close-btn" onclick="closeOldUpdatesModal()">&times;</span>
                                    <h4>Previous Updates</h4>
                                    <table class="table table-bordered">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Date Updated</th>
                                                <th>Old Description</th>
                                                <th>Old Weight</th>
                                                <th>Old Image</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $query_logs = "SELECT old_description, old_weight, old_image, updated_at 
                               FROM pet_update_logs 
                               WHERE pet_id = ? 
                               ORDER BY updated_at DESC";
                                            $stmt_logs = $con->prepare($query_logs);
                                            $stmt_logs->bind_param("i", $id);
                                            $stmt_logs->execute();
                                            $result_logs = $stmt_logs->get_result();

                                            while ($log = $result_logs->fetch_assoc()) { ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($log['updated_at']); ?></td>
                                                    <td><?= htmlspecialchars($log['old_description']); ?></td>
                                                    <td><?= htmlspecialchars($log['old_weight']); ?> kg</td>
                                                    <td>
                                                        <?php if (!empty($log['old_image'])) { ?>
                                                            <img src="../udash/pet_images/<?= htmlspecialchars($log['old_image']); ?>"
                                                                width="80"
                                                                onclick="openImageModal('<?= htmlspecialchars($log['old_image']); ?>')"
                                                                style="cursor: pointer;">
                                                        <?php } else {
                                                            echo "No Image";
                                                        } ?>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
<style>
    .modal {
        display: none;
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.4);
        overflow: auto;
    }

    .modal-content {
        margin: 10% auto;
        padding: 20px;
        background-color: white;
        border-radius: 10px;
        width: 60%;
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

                            <!-- Modal Structure -->
                            <div id="imageModal" class="modal" style="display: none;">
                                <div class="modal-content">
                                    <span class="close-btn" onclick="closeModal()">&times;</span>
                                    <img id="modalImage" src="" alt="Updated Pet Image"
                                        style="width: 500px; height: auto;">
                                </div>
                            </div>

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
    function toggleOldUpdates() {
        document.getElementById("oldUpdatesModal").style.display = "block";
    }

    function closeOldUpdatesModal() {
        document.getElementById("oldUpdatesModal").style.display = "none";
    }

    function openImageModal(imageSrc) {
        var modal = document.getElementById("imageModal");
        var modalImage = document.getElementById("modalImage");
        modalImage.src = "../udash/pet_images/" + imageSrc;
        modal.style.display = "block";
    }
</script>

                            <script>
                                function toggleUpdatedImage() {
                                    var modal = document.getElementById("imageModal");
                                    var modalImage = document.getElementById("modalImage");
                                    var toggleButton = document.getElementById("toggleImageButton");

                                    // Check if the modal is currently visible
                                    if (modal.style.display === "none") {
                                        modal.style.display = "block"; // Show the modal
                                        modalImage.src = "../udash/pet_images/<?= htmlspecialchars($boarding['update_image']); ?>"; // Set image source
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



                            <p><strong>Message:</strong> <?= htmlspecialchars($boarding['message']); ?>
                                <?php if ($update_board_status == 1) {
                                    echo '<span class="green-text"> (Updated)</span>';
                                } ?>
                            </p>
                        </div>
                    </div>
                    <hr>
                </div>

            </div>
        </div>
    </div>
</body>

</html>