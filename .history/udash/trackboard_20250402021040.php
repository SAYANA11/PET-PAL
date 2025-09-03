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
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'user') {
    header("Location: ../login/login.php");
    exit();
}

// Ensure the `id` parameter exists in the URL
if (isset($_GET['id'])) {
    $encrypted_id = $_GET['id'];
    $id = encryptor('decrypt', $encrypted_id);

    if (is_numeric($id)) {
        // Fetch pet details
        $query = "SELECT * FROM boardingapplicants WHERE id = ?";
        $stmt = $con->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $boarding = $result->fetch_assoc();
            $original_message = $boarding['message'];
            $original_weight = $boarding['weight'];
            $update_board_status = $boarding['update_board']; // Get update status

            // Update `update_board` to 0
            $updateQuery = "UPDATE boardingapplicants SET `update_board` = 0 WHERE id = ?";
            $updateStmt = $con->prepare($updateQuery);
            $updateStmt->bind_param("i", $id);
            $updateStmt->execute();
            $updateStmt->close();
        } else {
            echo "No applicant found.";
            exit();
        }
        $stmt->close();
    } else {
        echo "Invalid ID.";
        exit();
    }
} else {
    echo "No ID provided.";
    exit();
}

// Fetch previous updates for this pet
$previousUpdates = [];
$updateQuery = "SELECT old_description, old_weight, old_image, timestamp FROM pet_update_logs WHERE pet_id = ? ORDER BY timestamp DESC";
$updateStmt = $con->prepare($updateQuery);
$updateStmt->bind_param("i", $id);
$updateStmt->execute();
$updateResult = $updateStmt->get_result();

while ($row = $updateResult->fetch_assoc()) {
    $previousUpdates[] = $row;
}
$updateStmt->close();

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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<style>
    body { font-family: 'Poppins', sans-serif; }
    .content { padding: 20px; background-color: #e9ecef; min-height: 70vh; }
    .green-text { color: green; }
    .modal { display: none; position: fixed; z-index: 1; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.4); }
    .modal-content { margin: 10% auto; padding: 20px; background-color: white; border-radius: 10px; width: 50%; text-align: center; }
    .close-btn { position: absolute; top: 5px; right: 10px; font-size: 30px; color: #aaa; cursor: pointer; }
    .close-btn:hover { color: black; }
    .update-entry { border-bottom: 1px solid #ddd; padding: 10px; }
    .update-entry img { max-width: 100px; height: auto; margin-top: 5px; }
</style>

<body>
    <div class="container-fluid">
        <div class="row">
            <?php include('sidebar.php'); ?>

            <div class="col-10 content">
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
                            <?php if ($update_board_status == 1) { echo '<span class="green-text"> (Updated)</span>'; } ?>
                        </p>
                        <p><strong>Gender:</strong> <?= htmlspecialchars($boarding['pet_gender']); ?></p>
                        <p><strong>Medical Condition:</strong> <?= htmlspecialchars($boarding['medical_issues']); ?></p>
                        <p><?= htmlspecialchars($boarding['medical_details']); ?></p>
                    </div>
                </div>
                
                <p><strong>Behavior Issue:</strong> <?= htmlspecialchars($boarding['behavioral_issues']); ?></p>
                <p><strong>Images:</strong></p>
                <img src="../home/appform/<?= htmlspecialchars($boarding['pet_photo']); ?>" alt="Pet Image" style="width: 100px; height: auto;">

                <p><strong>Updated Image:</strong></p>
                <button id="toggleImageButton" class="btn btn-primary" onclick="toggleUpdatedImage()">Show Updated Image</button>
                <div id="imageModal" class="modal" style="display: none;">
                    <div class="modal-content">
                        <span class="close-btn" onclick="closeModal()">&times;</span>
                        <img id="modalImage" src="../udash/pet_images/<?= htmlspecialchars($boarding['update_image']); ?>" style="width: 500px; height: auto;">
                    </div>
                </div>

                <p><strong>Message:</strong> <?= htmlspecialchars($boarding['message']); ?>
                    <?php if ($update_board_status == 1) { echo '<span class="green-text"> (Updated)</span>'; } ?>
                </p>

                <button class="btn btn-info" onclick="openPreviousUpdatesModal()">View Previous Updates</button>

                <div id="previousUpdatesModal" class="modal">
                    <div class="modal-content">
                        <span class="close-btn" onclick="closePreviousUpdatesModal()">&times;</span>
                        <h3>Previous Updates</h3>
                        <div id="previousUpdatesContent">
                            <?php if (!empty($previousUpdates)): ?>
                                <?php foreach ($previousUpdates as $update): ?>
                                    <div class="update-entry">
                                        <p><strong>Date:</strong> <?= htmlspecialchars($update['timestamp']); ?></p>
                                        <p><strong>Previous Message:</strong> <?= htmlspecialchars($update['old_description']); ?></p>
                                        <p><strong>Previous Weight:</strong> <?= htmlspecialchars($update['old_weight']); ?> kg</p>
                                        <?php if (!empty($update['old_image'])): ?>
                                            <p><strong>Previous Image:</strong></p>
                                            <img src="../udash/pet_images/<?= htmlspecialchars($update['old_image']); ?>" alt="Previous Image">
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p>No previous updates found.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <script>
                    function openPreviousUpdatesModal() { document.getElementById("previousUpdatesModal").style.display = "block"; }
                    function closePreviousUpdatesModal() { document.getElementById("previousUpdatesModal").style.display = "none"; }
                </script>

            </div>
        </div>
    </div>
</body>
</html>
