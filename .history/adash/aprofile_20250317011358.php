<?php

session_start();
include('../config/config.php');
include('../udash/user_function.php');
// include('../login/encryptor.php');
if (!isset($_SESSION['user_type'])) {
  header("Location: ../login/login.php");  // Redirect to login page
  exit;

}

$admin_profile_data = user_profile($con);

// var_dump($profile_data);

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



  h4 {
    font-family: 'Poppins', sans-serif;
    margin-top: 15px;
  }

  h2 {
    font-family: 'Times New Roman', Times, serif;
  }

  .card {
    background-color: #fff;
    border: 1px solid #dee2e6;
    border-radius: 2rem;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    margin-top: 20px;
  }

  .card-title {
    font-family: 'Poppins', sans-serif;
  }

  .card-text i {
    margin-right: 8px;
  }

  .info-box {
    width: 90%px;
    min-height: 20px;
    border: 1px solid #ccc;
    padding: 8px;
    overflow: auto;
    border-radius: 15px;

  }

  .text-center.btn-primary {
    margin-top: 10px;
  }

  .custom-button {

    display: inline-block;
    outline: 0;
    border: 0;
    cursor: pointer;
    background: #000000;
    color: #FFFFFF;
    border-radius: 8px;
    padding: 14px 24px 16px;
    font-size: 18px;
    font-weight: 700;
    line-height: 1;
    transition: transform 200ms, background 200ms;
  }

  .custom-button:hover {
    transform: translateY(-2px);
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

            </div>
          </div>
          <div class="col-auto d-flex align-items-center">

            <button class="btn btn-link ms-3">
              <i class="fas fa-sign-out-alt"></i>
            </button>
          </div>
        </div>

        <div id="profileSection" class="section">
          <h4>Account Information</h4>
          <div class="card">
            <div class="card-body text-center">
              <div class="row">
                <div class="col-md-3">
                  <div class="position-relative">
                    <img
                      src='<?php echo !empty($admin_profile_data['picture']) ? "../udash/profile_pic/" . $admin_profile_data['picture'] : "logo.jpg"; ?>'
                      class='rounded-circle mb-3' alt='User Picture' width='200' height='200'>

                    <label for="fileInput" class="edit-profile-pic">
                      <input type="file" id="fileInput" style="display:none;">
                    </label>
                  </div>
                </div>
                <div class="col-md-9">
                  <div class="profile-info">
                    <div class="row mb-3">
                      <div class="col-md-6">
                        <p class="card-text"><i class="fas fa-user"></i> Full Name:</p>
                        <div class="info-box"><?php echo $admin_profile_data['full_name']; ?></div>
                      </div>
                      <div class="col-md-6">
                        <p class="card-text"><i class="fas fa-birthday-cake"></i> Year:</p>
                        <div class="info-box"><?php echo $admin_profile_data['age']; ?></div>
                      </div>
                    </div>
                    <div class="row mb-3">
                      <div class="col-md-6">
                        <p class="card-text"><i class="fas fa-location"></i> Address:</p>
                        <div class="info-box"><?php echo $admin_profile_data['address']; ?></div>
                      </div>
                      <div class="col-md-6">
                        <p class="card-text"><i class="fas fa-phone"></i> Phone Number:</p>
                        <div class="info-box"><?php echo $admin_profile_data['phone']; ?></div>
                      </div>
                    </div>
                    <div class="row mb-3">
                      <div class="col-md-6">
                        <p class="card-text"><i class="fab fa-facebook"></i> Social Media:</p>
                        <div class="info-box"><a href="<?php echo $admin_profile_data['social_media']; ?>"
                            target="_blank">PetPal</a></div>
                      </div>
                      <div class="col-md-6">
                        <p class="card-text"><i class="fas fa-envelope"></i> Email:</p>
                        <div class="info-box"><?php echo $admin_profile_data['email']; ?></div>
                      </div>
                    </div>
                    <div class="row mb-3">
                      <div class="col-md-6">
                        <p class="card-text"><i class="fas fa-briefcase"></i> Occupation:</p>
                        <div class="info-box"><?php echo $admin_profile_data['occupation']; ?></div>
                      </div>
                    </div>
                    <div class="row mb-3">
                      <div class="col-md-12">
                        <p class="card-text"><i class="fas fa-info-circle"></i> Bio:</p>
                        <div class="info-box resizable">
                          <?php echo $admin_profile_data['bio']; ?>.
                        </div>
                      </div>
                    </div>
                    <div class="text-center">
                      <form action="aprofile_edit.php" method="get">
                        <input type="hidden" name="user_id" value="<?php echo urlencode($encrypted_user_id); ?>">
                        <button type="submit" class="btn btn-primary btn-lg"
                          style="padding: 12px 24px; font-size: 16px; border-radius: 8px;">
                          Edit Profile
                        </button>
                      </form>
                    </div>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</body>

</html>