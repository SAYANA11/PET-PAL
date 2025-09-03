<?php session_start();
include('../config/config.php');
include('../login/encryptor.php');

if (isset($_GET['post_id'])) {
  $encrypted_post_id = $_GET['post_id'];

  // Decrypt the post_id
  $post_id = encryptor('decrypt', $encrypted_post_id);
}

$query = "SELECT * FROM pet_request WHERE post_id = '$post_id'";
$post = $con->query($query);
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
  <style>
    .sidebar {
      height: 100vh;
      background-color: #f8f9fa;
      padding: 15px;
      position: fixed;
    }


    .nav-link {
      font-size: 16px;
      color: #333;
    }


    .sidebar ul {
      max-height: calc(100vh - 150px);
      overflow-y: auto;
    }

    .sidebar img {
      width: 80px;
      height: auto;
    }

    .content {
      margin-left: 220px;
      padding: 20px;
    }


    .my-post {
      max-height: calc(100vh - 200px);
      overflow-y: auto;
    }
  </style>
</head>

<body>
  <div class="container-fluid">
    <div class="row">
    <?php include ('admin_sidebar.php'); ?>



      <div class="col-10 content">
        <div class="row mt-3 mb-3 align-items-center">
          <div class="col">
            <div class="search-container">
              <i class="fas fa-search search-icon"></i>
              <input type="text" placeholder="Search..." class="search-bar">
            </div>
          </div>
          <div class="col-auto d-flex align-items-center">
            <img src="img/logoo.png" alt="User Image" class="round-image">
            <button class="btn btn-link ms-3">
              <i class="fas fa-sign-out-alt"></i>
            </button>
          </div>
        </div>

        <!-- Pet Profile Container -->
        <div id="petProfileContainer">
          <a href="mypet.php" class="btn btn-secondary mb-3">Back</a>

          <?php if ($post && mysqli_num_rows($post) > 0) { ?>
            <div class="d-flex align-items-start mt-3">
              <?php while ($row = mysqli_fetch_assoc($post)) { ?>
                <img id="petProfileImage" src="<?php echo "../udash/pet_images/" . htmlspecialchars($row['pet_image']); ?>"
                  alt="Pet Profile Image" class="img-thumbnail me-3" style="width: 200px; height: auto;">

                <div class="profile-details">
                  <h5 id="petProfileName" class="mb-3"><?php echo htmlspecialchars($row['petName']); ?></h5>
                  <div class="info-box d-flex">
                    <div class="flex-fill">
                      <p><strong>Breed:</strong> <?php echo htmlspecialchars($row['pet_breed']); ?></p>
                    </div>
                    <div class="separator"></div>
                  </div>

                  <div class="info-box d-flex">
                    <div class="flex-fill">
                      <p><strong>Age:</strong> <?php echo htmlspecialchars($row['pet_age']); ?></p>
                    </div>
                    <div class="separator"></div>
                    <div class="flex-fill">
                      <p><strong>Weight:</strong> 25 kg</p>
                    </div>
                    <div class="flex-fill">
                      <p><strong>Purpose:</strong> Adoption</p>
                    </div>
                  </div>

                  <div class="info-box d-flex">
                    <div class="flex-fill">
                      <p><strong>Gender:</strong> Male</p>
                    </div>
                    <div class="separator"></div>
                    <div class="flex-fill">
                      <p><strong>Health:</strong> Healthy</p>
                    </div>
                  </div>

                  <div class="info-box d-flex">
                    <div class="flex-fill">
                      <p><strong>Characteristics:</strong> Friendly, Active</p>
                    </div>
                    <div class="separator"></div>
                    <div class="flex-fill">
                      <p><strong>Good in a Home With:</strong> Other dogs, children</p>
                    </div>
                  </div>

                  <div class="info-box d-flex">
                    <div class="flex-fill">
                      <p><strong>Description:</strong> This pet is very friendly and loves playing outdoors.</p>
                    </div>
                  </div>
                </div>
              <?php } ?>
            </div>
          <?php } else { ?>
            <p>No pet found for this post.</p>
          <?php } ?>
        </div>
      </div>
    </div>

  </div>

  </div>
  </div>
</body>

</html>