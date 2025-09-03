<?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');

// Check if user is logged in
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'user') {
    header("Location: ../login/login.php");  // Redirect to login page
    exit();
}
$user_id = $_SESSION['user_id'];
// Decrypt the post_id and validate it
$id = isset($_GET['id']) ? (int)encryptor('decrypt', $_GET['id']) : 0;  // Ensure it's an integer and non-zero
if ($id === 0) {
    header("Location: track.php");  // Redirect to the previous page if id is invalid
    exit();
}

// SQL query to fetch foster application details and join with pet request
$sql = "SELECT f.*, p.petName, p.pet_age, p.pet_breed, p.pet_weight,f.email_request, p.pet_gender, f.behavioral_issues, p.pet_image, p.pet_description,p.pet_species,p.pet_characteristics,f.update_description
        FROM fosterapplication f
        JOIN pet_request p ON f.post_id = p.post_id
        WHERE f.id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $id);  // Bind the post_id to the query
$stmt->execute();
$result = $stmt->get_result();
$pet = $result->fetch_assoc();

if (!$pet) {
    echo "No data found for the selected pet.";  // Display a message if no data is found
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

        <div id="editSection">
        <button class="btn btn-secondary" onclick="history.back();">Back</button>
          <a href="trackupdatef.php?id=<?= encryptor('encrypt', $pet['id']); ?>" class="btn btn-secondary">Edit</a> <!-- Edit Button Linking to update_pet.php -->
          
          <h4>Information Update</h4>
          <div style="display: flex; justify-content: space-between;">
            <div style="width: 90%;">
              <p><strong>Owner Email:</strong> <?= htmlspecialchars($pet['email'] ?? 'N/A'); ?></p>
              <p><strong>Phone Number:</strong>093654894562</p>

              <p><strong>Pet Name:</strong> <?= htmlspecialchars($pet['petName'] ?? 'N/A'); ?></p>
              <p><strong>Age:</strong> <?= htmlspecialchars($pet['pet_age'] ?? 'N/A'); ?></p>
              <p><strong>Pet:</strong> <?= htmlspecialchars($pet['pet_species'] ?? 'N/A'); ?></p>
              <p><strong>Breed:</strong> <?= htmlspecialchars($pet['pet_breed'] ?? 'N/A'); ?></p>
              <p><strong>Weight:</strong> <?= htmlspecialchars($pet['pet_weight'] ?? 'N/A'); ?> lbs</p>
              <p><strong>Gender:</strong> <?= htmlspecialchars($pet['pet_gender'] ?? 'N/A'); ?></p>
            </div>
            <div style="width: 90%;">
              <p><strong>Characterstic:</strong> <?= htmlspecialchars($pet['pet_characteristics'] ?? 'N/A'); ?></p>
              <p><strong>Behavior Issue:</strong> <?= htmlspecialchars($pet['behavioral_issues'] ?? 'N/A'); ?></p>
              <p><strong>Image:</strong></p>
              <?php if (!empty($pet['pet_image'])): ?>
                  <img src="../udash/pet_images/<?= htmlspecialchars($pet['pet_image']); ?>" alt="Pet Image" style="width: 100px; height: auto;">
              <?php else: ?>
                  <p>No image available</p>
              <?php endif; ?>
      
              <p><strong>Description:</strong></p>
              <p id="pet1Description"><?= htmlspecialchars($pet['update_description'] ?? 'N/A'); ?></p>
            </div>
          </div>
          <hr>
        </div>
      </div>
    </div>
  </div>
</body>