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
        // Fetch boarding applicant details
        $query = "SELECT * FROM boardingapplicants WHERE id = ?";
        $stmt = $con->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        // Check if the applicant was found
        if ($result->num_rows > 0) {
            $boarding = $result->fetch_assoc();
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
</style>

<body>
    <div class="container-fluid">
        <div class="row">
            <?php include('admin_sidebar.php'); ?>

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
                <button onclick="window.location.href = 'trackboard.php';" class="btn btn-secondary">Back</button>
                    <a href="trackupdate.php?id=<?= $re_encrypted_id ?>" class="btn btn-secondary">Update</a>
                    <h4>Information Update</h4>
                    <div style="display: flex; justify-content: space-between;">
                        <div style="width: 90%;">
                        <p><strong>Owner Email:</strong> <?= htmlspecialchars($boarding['email_request']); ?></p>
                        <p><strong>Owner Phone:</strong> <?= htmlspecialchars($boarding['phone_no']); ?></p>

                            <p><strong>Pet Name:</strong> <?= htmlspecialchars($boarding['pet_name']); ?></p>
                            <p><strong>Age:</strong> <?= htmlspecialchars($boarding['age']); ?></p>
                            <p><strong>Breed:</strong> <?= htmlspecialchars($boarding['breed']); ?></p>
                            <p><strong>Weight:</strong> <?= htmlspecialchars($boarding['weight']); ?></p>
                            <p><strong>Gender:</strong> <?= htmlspecialchars($boarding['pet_gender']); ?></p>
                            <p><strong>Medical Condition:</strong>
                                <?= htmlspecialchars($boarding['medical_issues']); ?></p>
                                <?= htmlspecialchars($boarding['medical_details']); ?></p>
                        </div>
                        <div style="width: 90%;">
                            <p><strong>Behavior Issue:</strong> <?= htmlspecialchars($boarding['behavioral_issues']); ?>
                            </p>
                            <p><strong>Images:</strong></p>
                            <img src="../home/appform/<?= htmlspecialchars($boarding['pet_photo']); ?>" alt="Pet Image" style="width: 150px; height: auto; border-radius: 5px; outline: 3px solid #007bff;">
                            <p><strong>Message:</strong></p>
                            <p id="pet1Description"><?= htmlspecialchars($boarding['message']); ?></p>
                        </div>
                    </div>
                    <hr>
                </div>

            </div>
        </div>
    </div>
</body>

</html>