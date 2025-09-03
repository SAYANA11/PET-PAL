<?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');
$searchTerm = isset($_POST['search']) ? $_POST['search'] : '';

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
  header("Location: ../login/login.php");  // Redirect to login page
  exit();
}

// Fetch adoption requests
$current_user_id = $_SESSION['user_id'];
$current_user_email = $_SESSION['email'];



// for pages
if (isset($_GET['page']) && $_GET['page'] !== "") {
  $page = $_GET['page'];
} else {
  $page = 1;
}

// total rows to display 
$total_post_display = 12;
$offset = ($page - 1) * $total_post_display;

// next and previous page button 
$previous_page = $page - 1;
$next_page = $page + 1;

$result_count = mysqli_query($con, "SELECT COUNT(*) as total_post FROM pet_request WHERE status = 'unpost' AND user_id = 'user_id'") or die(mysqli_error($con));
if (!$result_count) {
  die("SQL Error: " . mysqli_error($con));
}

$posts = mysqli_fetch_array($result_count);
$total_post = $posts['total_post'];

// get total pages 
$total_no_pages = ceil($total_post / $total_post_display);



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
  <!-- swift align-items-center -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- bootstrap -->
  <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script> -->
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
    width: 75%;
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


    .search-input {
      padding-left: 40px;
      width: 100%;
      padding: 8px 15px;
      border-radius: 4px;
      border: 1px solid #ced4da;
    }

    .search-btn {
      position: absolute;
      left: 10px;
      top: 50%;
      transform: translateY(-50%);
      border: none;
      background-color: transparent;
      color: #007bda;
    }
    .content {
      padding: 20px;
      background-color: #e9ecef;
      min-height: 70vh;
    }

    #myPetSection {
      padding: 20px;
      background-color: #f8f9fa;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    #petsContainer {
      margin-top: 15px;
    }

    .mb-3 {
      margin-bottom: 15px;
    }

    .btn-primary {
      background-color: #0085dd;
      border: none;
      width: 200px;
      align-items: center;
    }

    .btn-primary:hover {
      background-color: #007bda;
    }

    .form-label {
      font-weight: bold;
    }

    .form-control {
      border-radius: 4px;
      border: 1px solid #ced4da;
    }

    .form-control:focus {
      border-color: #0085dd;
      box-shadow: 0 0 5px rgba(30, 105, 185, 0.25);
    }

    .row {
      margin-bottom: 15px;
    }

    #resultContainer {
      margin-top: 20px;
      padding: 15px;
      background-color: #ffffff;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    #resultImage {
      max-width: 100%;
      height: auto;
    }

    .add-new-pet {
      display: flex;
      align-items: center;
      color: #0085dd;
      text-decoration: none;
      font-weight: bold;
    }

    .add-new-pet:hover {
      text-decoration: underline;
    }

    .add-new-pet i {
      margin-left: 5px;
    }

    .pindot {
      display: flex;
      justify-content: center;
      gap: 15px;
      /* Space between buttons */
      margin-top: 10px;
    }

    .pindot a {
      text-decoration: none;
      color: white;
    }

    .pindot-danger {
      display: inline-block;
      outline: 0;
      border: 0;
      cursor: pointer;
      background: #0085dd;
      color: #FFFFFF;
      border-radius: 5px;
      padding: 16px 24px 16px;
      font-size: 16px;
      font-weight: 700;
      line-height: 1;
      transition: transform 200ms, background 200ms;
      align-items: center;

    }


    .pindot-success {
      display: inline-block;
      outline: 0;
      border: 0;
      cursor: pointer;
      background: green;
      color: #FFFFFF;
      border-radius: 5px;
      padding: 16px 24px 16px;
      font-size: 16px;
      font-weight: 700;
      line-height: 1;
      transition: transform 200ms, background 200ms;
    }

    .pindot-success:hover {
      transform: translateY(-2px);
      color: white;
    }


    .pindot a:hover {
      transform: translateY(-2px);
      color: white;
    }

    .menu-icon {
      position: absolute;
      top: 10px;
      right: 10px;
      cursor: pointer;
    }

    .menu-options {
      display: none;
      position: absolute;
      top: 35px;
      right: 10px;
      background-color: white;
      font-size: 20px;
      border: 1px solid #ccc;
      border-radius: 5px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    .menu-options a {
      display: block;
      padding: 5px 10px;
      color: #000;
      text-decoration: none;
    }

    .menu-options a:hover {
      background-color: #f0f0f0;
    }

    .show {
      display: block;
    }

    /* Dropdown Styles */
    .dropdown {
      position: relative;
      display: inline-block;
      margin-top: 10px;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      background-color: white;
      min-width: 100px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
      z-index: 1;
      border-radius: 5px;
      padding: 5px 0;
    }

    /* back button */
    .back-arrow {
      display: inline-block;
      padding: 10px 20px;
      font-size: 14px;
      background-color: #0085dd;
      color: #fff;
      text-decoration: none;
      border-radius: 5%;
      font-weight: 700;

    }

    .back-arrow:hover {
      transform: translateY(-2px);
      background-color: #0085dd;
      color: white;
    }

    .dropdown-content a {
      color: black;
      padding: 12px 16px;
      text-decoration: none;
      display: block;
    }

    .dropdown-content a:hover {
      background-color: #aaacaf;
    }

    .dropdown:hover .dropdown-content {
      display: block;
    }

    .btn {
      border-radius: 5px;
      width: 100px;
    }
    .menu-icon {
    display: inline-block;
    cursor: pointer;
    padding: 10px;
    border-radius: 5px;
    transition: background-color 0.3s ease;
  }

   .menu-icon:hover {
      background-color: rgba(0, 133, 221, 0.1); /* Light blue hover effect */
    }

    .menu-icon i {
      color: #0085dd; /* Set ellipsis color */
      font-size: 20px;
      transition: color 0.3s ease;
    }

    .menu-icon:hover i {
      color: #005bb5; /* Darker blue on hover */
    }
  </style>
</head>

<body>
  <div class="container-fluid">
    <div class="row">
      <?php include('admin_sidebar.php'); ?>

      <div class="col-10 content">
        <div class="row mt-3 mb-3 align-items-center">
          <div class="col">
            <div class="search-container">
              <i class="fas fa-search search-icon"></i>
              <form method="POST" action="">
                <input type="text" name="search" placeholder="Search for pets..." class="search-bar form-control"
                  value="<?php echo htmlspecialchars($searchTerm); ?>">
              </form>
            </div>
          </div>
          <div class="col-auto d-flex align-items-center">
            <img src="img/logoo.png" alt="User Image" class="round-image">
            <button class="btn btn-link ms-3" title="Logout">
              <i class="fas fa-sign-out-alt"></i>
            </button>
          </div>
        </div>

        <div id="postsSection" class="section mt-4">
          <a href="pet.php" class="back-arrow">
            <i class="fas fa-arrow-left"></i> Back
          </a>
          <h4>My Pet</h4>
          <div class="btn-group mb-3">
            <!-- Purpose Filter Dropdown -->
            <div class="btn-group mb-3">
              <div class="dropdown">
                <button class="btn btn-primary dropdown-toggle" type="button">
                  Purpose
                </button>
                <div class="dropdown-content">
                  <form method="POST" action="">
                    <button type="submit" name="pet_action" value="Foster" class="dropdown-item">Foster</button>
                    <button type="submit" name="pet_action" value="Adoption" class="dropdown-item">Adoption</button>
                    <button type="submit" name="pet_action" value="all" class="dropdown-item">All</button>
                  </form>
                  <script>
                    function selectAction(action) {
                      // Create a hidden form field and submit the form with the selected action
                      var form = document.createElement('form');
                      form.method = 'POST';
                      form.action = '';

                      var input = document.createElement('input');
                      input.type = 'hidden';
                      input.name = 'pet_action';
                      input.value = action;

                      form.appendChild(input);
                      document.body.appendChild(form);
                      form.submit();
                    }
                  </script>
                </div>
              </div>
            </div>
          </div>
          <div id="petProfiles" class="row">
            <?php mypet($con, $total_post_display, $offset, $searchTerm) ?>
            <nav aria-label="Page navigation example">
              <ul class="pagination">
                <li class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
                  <a class="page-link" <?= ($page > 1) ? 'href="?page=' . $previous_page . '"' : ''; ?>>
                    Previous
                  </a>
                </li>

                <?php for ($i = 1; $i <= $total_no_pages; $i++): ?>
                  <li class="page-item <?= ($page == $i) ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a>
                  </li>
                <?php endfor; ?>

                <li class="page-item <?= ($page >= $total_no_pages) ? 'disabled' : ''; ?>">
                  <a class="page-link" <?= ($page < $total_no_pages) ? 'href="?page=' . $next_page . '"' : ''; ?>>
                    Next
                  </a>
                </li>
              </ul>
            </nav>

            <div class="p-10">
              <strong>Page <?= $page; ?> of <?= $total_no_pages; ?></strong>
            </div>
            <script>

              function confirmPost(post_id) {
                Swal.fire({
                  title: "Are you sure you want to post this pet?",
                  text: "You can unpost it again later if needed.",
                  icon: "warning",
                  showCancelButton: true,
                  confirmButtonText: "Yes",
                  cancelButtonText: "Cancel",
                  confirmButtonColor: "#d33",
                  cancelButtonColor: "#3085d6"
                }).then((result) => {
                  if (result.isConfirmed) {
                    // Submit the form to unpost the pet
                    document.getElementById('post-form-' + post_id).submit();
                  } else if (result.dismiss === Swal.DismissReason.cancel) {
                    Swal.fire("Action canceled", "Your post remains active", "info");
                  }
                });
              }
            </script>

          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>

<?php

?>
<?php

function mypet($con, $total_post_display, $offset, $searchTerm)
{
  $alertMessage = '';

  $pet_action = isset($_POST['pet_action']) ? $_POST['pet_action'] : 'all';
  // Handle delete request
  if (isset($_POST['delete_post_id'])) {
    $delete_post_id = $_POST['delete_post_id'];
    $query_delete = "DELETE FROM pet_request WHERE post_id = '$delete_post_id'";
    $run_delete = mysqli_query($con, $query_delete);

    if ($run_delete) {
      $alertMessage = "Post deleted successfully!";
    } else {
      $alertMessage = "Failed to delete post.";
    }
  }

  // Handle post request
  if (isset($_POST['post_id'])) {
    $post_id = $_POST['post_id'];
    $query_update = "UPDATE pet_request SET status = 'post' WHERE post_id = '$post_id'";
    $run_update = mysqli_query($con, $query_update);

    if ($run_update) {
      $alertMessage = "Post published successfully!";
    } else {
      $alertMessage = "Failed to publish post.";
    }
  }

  // Fetch and display pets with unposted status
  $user_id = $_SESSION['user_id'];
  $query = "SELECT * FROM pet_request WHERE status = 'unpost' AND user_id = '$user_id'";

  // Add search functionality
  if (!empty($searchTerm)) {
    $searchTerm = mysqli_real_escape_string($con, $searchTerm); // Sanitize the search term
    $query .= " AND (petName LIKE '%$searchTerm%' OR pet_breed LIKE '%$searchTerm%')";
  }
  if ($pet_action !== 'all') {
    $query .= " AND pet_action = '$pet_action'";
  }

  $query .= " LIMIT $total_post_display OFFSET $offset"; // Add pagination
  $run_query = mysqli_query($con, $query);

  if ($run_query && mysqli_num_rows($run_query) > 0) {
    while ($row = mysqli_fetch_assoc($run_query)) {
      $post_id = $row["post_id"];
      $pet_breed = $row["pet_breed"];
      $petName = $row["petName"];
      $pet_action = $row["pet_action"];
      $pet_image = '../udash/pet_images/' . $row["pet_image"];
      $pet_images = explode(',', $pet_image);
      $first_pet_image = '../pet_images/' . trim($pet_images[0]);
      $encrypted_post_id = encryptor('encrypt', $post_id);


      echo "
                <div class='col-md-4 mb-4'>
                    <div class='card'>
                        <img src='$first_pet_image' class='card-img-top' alt='Pet'>
                        <div class='menu-icon' onclick='toggleMenu($post_id)'>
                            <i class='fas fa-ellipsis-v'></i>
                        </div>
                       <div class='menu-options' id='menu-options-$post_id'>
       <a href='mypetform_edit.php?post_id=" . urlencode($encrypted_post_id) ."'>Edit</a>
        <a href='#' onclick='confirmDelete($post_id)'>Delete</a>
    </div>
                        <div class='card-body'>
                            <h5 class='card-title d-flex justify-content-between align-items-center'>
                                $petName
                                <span class='badge bg-success fw-light'>This pet is Unposted</span>
                            </h5>
                            <p class='card-text'>$pet_breed</p>
                            <div class='pindot'>
                                <a href='mypostview.php?post_id=" . urlencode($encrypted_post_id) . "' class='pindot-danger'>View</a>
                              

                                <form method='POST' action='' id='post-form-$post_id' style='display:inline;'>
                                    <input type='hidden' name='post_id' value='$post_id'>
                                    <button type='button' onclick='confirmPost($post_id)' class='pindot-success'>Post</button>
                                </form>

                                <form method='POST' action='' id='delete-form-$post_id' style='display:none;'>
                                    <input type='hidden' name='delete_post_id' value='$post_id'>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <script>
                    function toggleMenu(postId) {
                        var menu = document.getElementById('menu-options-' + postId);
                        menu.classList.toggle('show');
                    }

                    function confirmPost(postId) {
                        Swal.fire({
                            title: 'Are you sure?',
                            text: 'Do you want to post this pet?',
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Yes, post it!'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                document.getElementById('post-form-' + postId).submit();
                            }
                        });
                    }

                    function confirmDelete(postId) {
                        Swal.fire({
                            title: 'Are you sure?',
                            text: 'You won\\'t be able to recover this post!',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#d33',
                            cancelButtonColor: '#3085d6',
                            confirmButtonText: 'Yes, delete it!'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                document.getElementById('delete-form-' + postId).submit();
                            }
                        });
                    }
                </script>";
    }
  } else {
    echo "<p>No posts available</p>";
  }

  if ($alertMessage) {
    echo "<script>
                Swal.fire({
                    title: '$alertMessage',
                    text: 'Action completed.',
                    icon: 'success'
                });
            </script>";
  }
}
?>