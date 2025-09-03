<!-- <?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');
if (!isset($_SESSION['user_type'])) {
  header("Location: ../login/login.php");  // Redirect to login page
  exit;
}
?> -->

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
      /* Red background */
      border: none;
    }

    .btn-secondary:hover {
      background-color: #c82333 !important;
      /* Darker red on hover */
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
          <div class="row mb-3 align-items-center">
            <div class="col">

            </div>
            <div class="col-auto d-flex align-items-center">
              <img src="img/logoo.png" alt="Girl Image" class="round-image">
              <button class="btn btn-link ms-3">
                <i class="fas fa-sign-out-alt"></i>
              </button>
            </div>
          </div>

          <div class="form-container">
            <a href="addboardingroom.php">
              <i class="fas fa-arrow-left back-icon"></i>
            </a>
            <h3>Add a New Room</h3>
            <form action="" method="POST" enctype="multipart/form-data">
              <div class="mb-3">
                <label for="roomName" class="form-label">Room Name</label>
                <input type="text" class="form-control" id="roomName" name="room_name" required>
              </div>
              <div class="mb-3">
                <label for="roomType" class="form-label">Room Type</label>
                <input type="text" class="form-control" id="roomType" name="room_type" required>
              </div>
              <div class="mb-3">
                <label for="cost" class="form-label">Cost</label>
                <input type="number" class="form-control" id="cost" name="price_per_day" required>
              </div>
              <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" required></textarea>
              </div>
              <div class="mb-3">
                <label for="availableRooms" class="form-label">Available Rooms</label>
                <input type="number" class="form-control" id="availableRooms" name="available_rooms" required>
              </div>
              <div class="mb-3">
                <label for="image" class="form-label">Room Image</label>
                <input type="file" class="form-control" id="image" name="image_url" accept="image/*" required>
              </div>
              <img id="imagePreview" src="#" alt="Image Preview" style="display: none; max-width: 80%; margin-top: 10px; margin-bottom: 10px;" />

              <script>
                document.getElementById('image').addEventListener('change', function (event) {
                  const preview = document.getElementById('imagePreview');
                  const file = event.target.files[0];

                  if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                      preview.src = e.target.result;
                      preview.style.display = 'block';
                    }
                    reader.readAsDataURL(file);
                  } else {
                    preview.src = '#';
                    preview.style.display = 'none';
                  }
                });
              </script>

              <div class="form-buttons">
                <button type="submit" class="btn btn-primary" name="submit">Add Room</button>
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
    $available_rooms = mysqli_real_escape_string($con, $_POST['available_rooms']);

    // Handle file upload
    $target_dir = "../home/imgb/"; // Directory for uploaded images
    $target_file = $target_dir . basename($_FILES["image_url"]["name"]);
    $upload_ok = 1;
    $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if the file is an image
    $check = getimagesize($_FILES["image_url"]["tmp_name"]);
    if ($check === false) {
      echo "File is not an image.";
      $upload_ok = 0;
    }

    // Check file size (limit to 2MB)
    if ($_FILES["image_url"]["size"] > 2000000) {
      echo "Sorry, your file is too large.";
      $upload_ok = 0;
    }

    // Allow only certain file formats
    if (!in_array($image_file_type, ["jpg", "jpeg", "png", "gif"])) {
      echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
      $upload_ok = 0;
    }

    // Check if $upload_ok is set to 0 due to an error
    if ($upload_ok == 0) {
      echo "Sorry, your file was not uploaded.";
    } else {
      if (move_uploaded_file($_FILES["image_url"]["tmp_name"], $target_file)) {
        // Insert data into the database
        $created_at = date('Y-m-d H:i:s');
        $updated_at = $created_at; // Initially the same as created date
  
        $sql = "INSERT INTO rooms (room_name, room_type, price_per_day, description,available_rooms, image_url, created_at, updated_at)
                    VALUES ('$room_name', '$room_type', '$price_per_day', '$description','$available_rooms', '$target_file', '$created_at', '$updated_at')";

        if (mysqli_query($con, $sql)) {
          // Success Alert using SweetAlert2
          echo "
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Room Added Successfully!',
                        text: 'The room has been added to the database.',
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
      } else {
        echo "Sorry, there was an error uploading your file.";
      }
    }
  } else {
    echo "Invalid request.";
  }
  ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>