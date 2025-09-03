<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('../config/config.php');
include('../login/encryptor.php');

// Ensure the user is logged in
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'user') {
    header("Location: ../login/login.php");
    exit();
}
// Fetch current logged-in user's ID
$current_user = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

if (!$current_user) {
    die("User session error. Please log in again.");
}
$query_barangay = "SELECT barangay_text FROM user_profile WHERE user_id = ?";
$stmt_barangay = $con->prepare($query_barangay);
$stmt_barangay->bind_param('i', $current_user);
$stmt_barangay->execute();
$result_barangay = $stmt_barangay->get_result();
$current_user_barangay = ($result_barangay->num_rows > 0) ? $result_barangay->fetch_assoc()['barangay_text'] : null;


// Initialize page number for pagination
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;

// Total rows to display per page
$total_post_display = 6;
$offset = ($page - 1) * $total_post_display;

// Previous and next page logic
$previous_page = $page - 1;
$next_page = $page + 1;

if (isset($_GET['post_id'])) {
    // Get encrypted post_id
    $encrypted_post_id = $_GET['post_id'];
    // Decrypt post_id
    $post_id = encryptor('decrypt', $encrypted_post_id);

    // Fetch pet details for the given post_id
    $query = "SELECT * FROM pet_request WHERE post_id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param('s', $post_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $pet = $result->fetch_assoc()) {
        $pet_breed = $pet['pet_breed'];
        $pet_gender = $pet['pet_gender'];
        $pet_age = $pet['pet_age'];
        $pet_name = $pet['petName'];
        $pet_species = $pet['pet_species'];
        $pet_image = "pet_images/".$pet['pet_image'];
    } else {
        die("Pet not found.");
    }

    // Fetch total post count
    $count_query = "SELECT COUNT(*) as total_post FROM pet_request 
    WHERE pet_gender != ? 
    AND pet_species = ? 
    AND user_id != ? 
    AND pet_action = 'Breeding'";

    $stmt_count = $con->prepare($count_query);
    $stmt_count->bind_param('ssi', $pet_gender, $pet_species, $current_user);
    $stmt_count->execute();
    $count_result = $stmt_count->get_result();

    if ($count_result) {
        $total_post = $count_result->fetch_assoc()['total_post'];
        $total_no_pages = ceil($total_post / $total_post_display);
    }

    // Fetch recommended pets with pagination
    $recommendation_query = "SELECT pr.*, up.barangay_text
    FROM pet_request pr
    JOIN user_profile up ON pr.user_id = up.user_id
    WHERE pr.pet_gender != ? 
    AND pr.pet_species = ? 
    AND pr.user_id != ? 
    AND pr.pet_action = 'Breeding' 
    ORDER BY 
        CASE WHEN up.barangay_text = (SELECT barangay_text FROM user_profile WHERE user_id = ?) THEN 1 ELSE 2 END, 
        CASE WHEN pr.pet_breed = ? THEN 1 ELSE 2 END, 
        ABS(pr.pet_age - ?) ASC 
    LIMIT ? OFFSET ?";


    $statement_recommendation = $con->prepare($recommendation_query);
    $statement_recommendation->bind_param('ssssiiii', $pet_gender, $pet_species, $current_user, $current_user, $pet_breed, $pet_age, $total_post_display, $offset);
    $statement_recommendation->execute();
    $recommendation_result = $statement_recommendation->get_result();

} else {
    die("No pet found.");
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Match - PETPAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">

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

        .form-label {
            font-weight: bold;
        }

        .form-control {
            border-radius: 4px;
            border: 1px solid #ced4da;
        }

        .form-control:focus {
            border-color: #194e86;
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
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 100px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            z-index: 1;
            border-radius: 5px;
        }

        /* back button */
        .back-arrow {
            display: inline-block;
            padding: 10px 20px;
            font-size: 14px;
            background-color: #74b3ce;
            /* Same color as the other buttons */
            color: #fff;
            text-decoration: none;
            border-radius: 5%;
        }

        .back-arrow:hover {
            background-color: #89CFF0;
            /* Hover color to match other buttons */
            color: #000;
            /* Make sure the text is visible on hover */
            border: 1px #000;
            /* Optional: add a border for contrast */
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
            display: inline-block;
            outline: 0;
            border: 0;
            cursor: pointer;
            background: #0085dd;
            color: #FFFFFF;
            border-radius: 8px;
            padding: 12px 22px 14px;
            font-size: 14px;
            font-weight: 700;
            line-height: 1;
            transition: transform 200ms, background 200ms;
            border-radius: 5px;
        }

        .btn:hover {
            transform: translateY(-2px);
            color: white;
            background-color: #0085dd;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <?php include('sidebar.php'); ?>

            <div class="col-10 content">
                <div class="row mt-3 mb-3 align-items-center">
                    <div class="col">
                        <div class="search-container">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" placeholder="Search..." class="search-bar form-control">
                        </div>
                    </div>
                    <div class="col-auto d-flex align-items-center">
                        <img src="img/logoo.png" alt="User Image" class="round-image">
                        <button class="btn btn-link ms-3" title="Logout">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </div>
                </div>

                <div class="container mt-4">
                    <h3>Possible Partners for Your Pet: <?= $pet_name ?></h3>
                    <div class="row">
                        <?php
                        if ($recommendation_result && mysqli_num_rows($recommendation_result) > 0) {
                            while ($recommended_pet = mysqli_fetch_assoc($recommendation_result)) {
                                $recommended_pet_name = $recommended_pet['petName'];
                                $recommended_pet_breed = $recommended_pet['pet_breed'];
                                $recommended_pet_gender = $recommended_pet['pet_gender'];
                            
                                // Fix pet image handling
                                $recommended_pet_images = array_map('trim', explode(',', $recommended_pet['pet_image'])); // Split & clean
                                $recommended_pet_image = (!empty($recommended_pet_images[0])) ? '../pet_images/' . $recommended_pet_images[0] : '../pet_images/default.jpg';
                            
                                $recommended_pet_id = encryptor('encrypt', $recommended_pet['post_id']);
                                $recommended_pet_barangay = $recommended_pet['barangay_text'];
                            
                                // Check if barangay is the same as the current user's barangay
                                $is_nearby = ($recommended_pet_barangay === $current_user_barangay);
                            ?>
                                <div class="col-md-4 mb-4">
                                    <div class="card">
                                        <img src="<?= htmlspecialchars($recommended_pet_image) ?>" class="card-img-top"
                                            alt="<?= htmlspecialchars($recommended_pet_name) ?>">
                                        <div class="card-body">
                                            <h5 class="card-title"><?= $recommended_pet_name ?></h5>
                                            <p class="card-text">Breed: <?= $recommended_pet_breed ?></p>
                                            <p class="card-text">Gender: <?= $recommended_pet_gender ?></p>
                                            <p class="card-text">
                                                Barangay: <?= $recommended_pet_barangay ?>
                                                <?php if ($is_nearby): ?>
                                                    <span style="color: green; font-weight: bold;">(Nearby)</span>
                                                <?php endif; ?>
                                            </p>
                                            <a href="mypostcontent.php?post_id=<?= urlencode($recommended_pet_id) ?>" class="btn btn-primary">
                                                View Profile
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                            
                                <?php
                            }
                        } else {
                            echo "<p>No matching pets found.</p>";
                        }
                        ?>
                    </div>

                    <nav aria-label="Page navigation example">
                        <ul class="pagination">
                            <li class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
                                <a class="page-link" <?= ($page > 1) ? 'href="?page=' . $previous_page . '&post_id=' . urlencode($_GET['post_id']) . '"' : ''; ?>>Previous</a>
                            </li>

                            <?php for ($i = 1; $i <= $total_no_pages; $i++): ?>
                                <li class="page-item <?= ($page == $i) ? 'active' : ''; ?>">
                                    <a class="page-link"
                                        href="?page=<?= $i; ?>&post_id=<?= urlencode($_GET['post_id']); ?>"><?= $i; ?></a>
                                </li>
                            <?php endfor; ?>

                            <li class="page-item <?= ($page >= $total_no_pages) ? 'disabled' : ''; ?>">
                                <a class="page-link" <?= ($page < $total_no_pages) ? 'href="?page=' . $next_page . '&post_id=' . urlencode($_GET['post_id']) . '"' : ''; ?>>Next</a>
                            </li>
                        </ul>
                    </nav>

                </div>
            </div>
        </div>
    </div>
</body>

</html>