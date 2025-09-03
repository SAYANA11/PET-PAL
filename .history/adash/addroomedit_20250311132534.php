<?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');
if (!isset($_SESSION['user_type'])) {
  header("Location: ../login/login.php"); // Redirect to login page
  exit;
}

if (isset($_GET['room_id'])) {
  $encrypted_room_id = $_GET['room_id'];

  // Decrypt the room_id
  $room_id = encryptor('decrypt', $encrypted_room_id);
}
// Fetch room details
$query = "SELECT * FROM rooms WHERE room_id = '$room_id'";
$result = mysqli_query($con, $query);
if ($result && mysqli_num_rows($result) > 0) {
  $room = mysqli_fetch_assoc($result);
} else {
  echo "Room not found!";
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Room - PETPAL</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
    }

    .form-container {
      max-width: 600px;
      margin: 20px auto;
      padding: 20px;
      border: 1px solid #dee2e6;
      border-radius: 8px;
      background-color: #f9f9f9;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      position: relative;
    }

    .back-icon {
      position: absolute;
      top: 15px;
      left: 15px;
      font-size: 24px;
      cursor: pointer;
    }

    .form-container h3 {
      text-align: center;
      margin-bottom: 20px;
      font-size: 24px;
    }

    .btn-primary {
      background-color: #0085dd;
      border: none;
    }

    .btn-primary:hover {
      background-color: #007bda;
    }

    .btn-secondary {
      background-color: #dc3545 !important;
      border: none;
    }

    .btn-secondary:hover {
      background-color: #c82333 !important;
    }

    label {
      font-weight: 600;
      margin-bottom: 5px;
    }

    .form-buttons {
      display: flex;
      justify-content: space-between;
    }
  </style>
</head>

<body>
  <div class="container-fluid">
    <div class="row">
      <?php include('admin_sidebar.php'); ?>

      <div class="col-md-10 content">
        <div class="container mt-3">
          <div class="form-container">
            <a href="addboardingroom.php">
              <i class="fas fa-arrow-left back-icon"></i>
            </a>
            <h3>Edit Room</h3>
            <form action="" method="POST" enctype="multipart/form-data">
              <div class="mb-3">
                <label for="roomName" class="form-label">Room Name</label>
                <input type="text" class="form-control" id="roomName" name="room_name"
                  value="<?= htmlspecialchars($room['room_name']); ?>" required>
              </div>
              <div class="mb-3">
                <label for="roomType" class="form-label">Room Type</label>
                <input type="text" class="form-control" id="roomType" name="room_type"
                  value="<?= htmlspecialchars($room['room_type']); ?>" required>
              </div>
              <div class="mb-3">
                <label for="cost" class="form-label">Cost</label>
                <input type="number" class="form-control" id="cost" name="price_per_day"
                  value="<?= htmlspecialchars($room['price_per_day']); ?>" required>
              </div>
              <div class="mb-3">
                <label for="available_rooms" class="form-label">Available Rooms</label>
                <input type="number" class="form-control" id="available_rooms" name="available_rooms"
                  value="<?= htmlspecialchars($room['available_rooms']); ?>" required>
              </div>
              <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description"
                  required><?= htmlspecialchars($room['description']); ?></textarea>
              </div>
              <div class="mb-3">
                <label for="image" class="form-label">Room Image</label>
                <input type="file" class="form-control" id="image" name="image_url" accept="image/*"
                  onchange="previewImage(event)">
                <p>Current Image:</p>
                <img id="preview" src="<?= $room['image_url']; ?>" alt="Room Image" width="100">
              </div>
              <script>
                function previewImage(event) {
                  const preview = document.getElementById('preview');
                  const file = event.target.files[0];

                  if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                      preview.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                  }
                }
              </script>

              <div class="form-buttons">
                <button type="submit" class="btn btn-primary" name="submit">Update Room</button>
                <button type="button" class="btn btn-secondary"
                  onclick="window.location.href='addboardingroom.php';">Cancel</button>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>

  <?php
  if (isset($_POST['submit'])) {
    // Retrieve form inputs
    $room_name = mysqli_real_escape_string($con, $_POST['room_name']);
    $room_type = mysqli_real_escape_string($con, $_POST['room_type']);
    $price_per_day = mysqli_real_escape_string($con, $_POST['price_per_day']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $updated_at = date('Y-m-d H:i:s');

    // Handle image upload
    if ($_FILES["image_url"]["name"]) {
      $target_dir = "../home/imgb/";
      $target_file = $target_dir . basename($_FILES["image_url"]["name"]);
      $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

      // Validate file
      if (move_uploaded_file($_FILES["image_url"]["tmp_name"], $target_file)) {
        $image_url = $target_file;
      } else {
        echo "Error uploading image.";
        exit;
      }
    } else {
      $image_url = $room['image_url']; // Use existing image
    }

    // Update query
    $sql = "UPDATE rooms SET 
                  room_name = '$room_name', 
                  room_type = '$room_type', 
                  price_per_day = '$price_per_day', 
                  description = '$description', 
                  image_url = '$image_url', 
                  updated_at = '$updated_at' 
              WHERE room_id = '$room_id'";

    if (mysqli_query($con, $sql)) {
      echo "
              <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
              <script>
                  Swal.fire({
                      icon: 'success',
                      title: 'Room Updated Successfully!',
                      text: 'The room details have been updated.',
                      confirmButtonText: 'OK'
                  }).then((result) => {
                      if (result.isConfirmed) {
                          window.location.href = 'addboardingroom.php'; // Redirect back to form
                      }
                  });
              </script>";
    } else {
      echo "Error: " . mysqli_error($con);
    }
  }
  ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>