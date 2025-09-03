<?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');
if (!isset($_SESSION['user_type'])) {
  header("Location: ../login/login.php");  // Redirect to login page
  exit;
}

$sql = "SELECT room_id, room_name, image_url, price_per_day, available_rooms FROM rooms";
$result = $con->query($sql);


// deleting room code 
if (isset($_POST['delete_room_id'])) {
  $delete_room_id = mysqli_real_escape_string($con, $_POST['delete_room_id']);

  $query_delete = "DELETE FROM rooms WHERE room_id = '$delete_room_id'";
  $run_delete = mysqli_query($con, $query_delete);

  if ($run_delete) {
      echo json_encode(['success' => true]);
  } else {
      echo json_encode(['success' => false]);
  }
  exit; // Prevents unexpected HTML output
}
?>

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
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
    }

    .room-container {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
    }

    .room-card {
      position: relative;
      border: 1px solid #dee2e6;
      border-radius: 8px;
      padding: 15px;
      text-align: center;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      width: 250px;
      background-color: #f9f9f9;
    }

    .room-card img {
      max-width: 100%;
      height: auto;
      border-radius: 8px;
    }

    .room-card h5 {
      font-size: 18px;
      margin-top: 10px;
    }

    .room-card p {
      font-size: 16px;
      color: #555;
    }

    .trash-icon {
      position: absolute;
      top: 10px;
      right: 10px;
      color: #e74c3c;
      font-size: 18px;
      cursor: pointer;
    }

    .trash-icon:hover {
      color: #c0392b;
    }

    .edit-btn {
      flex: 1;
      padding: 8px 18px;
      border-radius: 5px;
      color: white;
      font-size: 14px;
      text-decoration: none;
      text-align: center;
      background-color: #f39c12;
    }

    .edit-btn:hover {
      background-color: #e67e22;
      color: white;
      transform: translateY(-2px);

    }

    .add-room-btn {
      background-color: #0085dd;
      color: white;
      font-weight: bold;
      border-radius: 8px;
      padding: 10px 20px;
      text-decoration: none;
    }

    .add-room-btn:hover {
      background-color: #007bda;
      color: white;
    }

    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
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
          <div class="top-bar">
            <h3>Room Management</h3>
            <a href="addroom.php" class="add-room-btn">
              <i class="fas fa-plus"></i> Add Room
            </a>
          </div>

          <div class="room-container">
            <?php
            if ($result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                $encrypted_room_id = encryptor('encrypt', $row['room_id']);
                $availabilityText = ($row['available_rooms'] == 0) ? "<span class='unavailable'>Fully Booked</span>" : "<span class='available'>Available</span>";
                ?>
                <div class="room-card">
                  <a href="room-details.php?id=<?php echo $row['room_id']; ?>">
                    <img class="room-image" src="<?php echo $row['image_url']; ?>"
                      alt="<?php echo $row['room_name']; ?> Image">
                  </a>
                  <i class="fas fa-trash trash-icon" onclick="deleteRoom(<?php echo $row['room_id']; ?>)"></i>

                  <form method="POST" action="" id="delete-form-<?php echo $row['room_id']; ?>" style="display:none;">
                    <input type="hidden" name="delete_room_id" value="<?php echo $row['room_id']; ?>">
                  </form>
                  <h5><?php echo $row['room_name']; ?></h5>
                  <p>Cost per Day: PHP <?php echo number_format($row['price_per_day'], 2); ?></p>
                  <p>Status: <?php echo $availabilityText; ?></p>
                  <?php if ($row['available_rooms'] > 0) { ?>
                    <p>Rooms Available: <?php echo $row['available_rooms']; ?></p>
                  <?php } ?>
                  <a href="addroomedit.php?room_id=<?php echo urlencode($encrypted_room_id); ?>" class="edit-btn">Edit</a>
                </div>
                <?php
              }
            } else {
              echo "<p>No rooms available.</p>";
            }
            ?>
          </div>

          <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
          <script>
    function deleteRoom(roomId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('delete_room.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `delete_room_id=${roomId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Room deleted successfully!',
                            text: 'Action completed.',
                            icon: 'success'
                        }).then(() => {
                            window.location.reload(); // Reload the page after success
                        });
                    } else {
                        Swal.fire({
                            title: 'Failed to delete the room.',
                            text: 'Please try again.',
                            icon: 'error'
                        });
                    }
                });
            }
        });
    }
</script>




          <style>
            .room-card {
              width: 100%;
              /* Adjust to fit the layout */
              max-width: 300px;
              /* Ensures cards stay uniform */
              background-color: #fff;
              border: 1px solid #dee2e6;
              border-radius: 10px;
              box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
              overflow: hidden;
              /* Ensures content stays inside the card */
              text-align: center;
              padding: 15px;
            }

            .room-image {
              width: 100%;
              /* Makes all images stretch uniformly */
              height: 200px;
              /* Fixed height for consistency */
              object-fit: cover;
              /* Ensures images retain aspect ratio without distortion */
              border-top-left-radius: 10px;
              border-top-right-radius: 10px;
            }

            .trash-icon {
              position: absolute;
              top: 10px;
              right: 10px;
              color: red;
              cursor: pointer;
            }

            .edit-btn {
              width: 80px;
              background-color: #f39c12;
              border: none;
              border-radius: 5px;
              padding: 5px 0;
              color: #fff;
              text-decoration: none;
              display: inline-block;
            }
          </style>

</body>

</html>

<?php
$con->close();
?>
</div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>