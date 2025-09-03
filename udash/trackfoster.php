<?php
session_start();
session_regenerate_id(true);
include('../config/config.php');
include('../login/encryptor.php');

// Check if user is logged in
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'user') {
    header("Location: ../login/login.php");  // Redirect to login page
    exit();
}
$user_id = $_SESSION['user_id'];

// Pagination variables
$posts_per_page = 3;
$page_no = isset($_GET['page_no']) ? $_GET['page_no'] : 1;
$offset = ($page_no - 1) * $posts_per_page;

// Update status to 'return' for boarding applicants whose end_date has passed
$query_update_status = "UPDATE fosterapplication SET status = ?, pet_status = ? WHERE status = ? AND end_date < NOW()";
$stmt = mysqli_prepare($con, $query_update_status);
if ($stmt) {
    $status = 'Return';
    $pet_status = 'dropoff';
    $active_status = 'Active';
    mysqli_stmt_bind_param($stmt, 'sss', $status, $pet_status, $active_status);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
} else {
    die('Error preparing statement: ' . mysqli_error($con));
}

// Calculate total pages for foster
$query_foster_count = "SELECT COUNT(*) as total_foster FROM fosterapplication WHERE status = 'Active'";
$result_foster_count = mysqli_query($con, $query_foster_count);
$row_foster_count = mysqli_fetch_assoc($result_foster_count);
$total_foster = $row_foster_count['total_foster'];
$total_pages_foster = ceil($total_foster / $posts_per_page);

// Fetch foster pets
$query_foster = "
    SELECT fa.*, 
        pr.petName, pet_breed, fa.id,pr.pet_image,
        DATEDIFF(end_date, CURDATE()) AS remaining_days
    FROM fosterapplication fa
    JOIN pet_request pr ON fa.post_id = pr.post_id
    WHERE fa.status = 'Active'
    LIMIT $offset, $posts_per_page
";
$result_foster = mysqli_query($con, $query_foster);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Foster - PETPAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="admin.css">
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
        background-color: #f7f7f7;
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
        border-radius: 5px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    #resultImage {
        max-width: 70%;
        height: auto;
    }

    .pindot-success,
    .pindot-view {
        display: inline-block;
        outline: 0;
        border: 0;
        cursor: pointer;
        background: #0085dd;
        color: #FFFFFF;
        border-radius: 5px;
        padding: 12px 20px 14px;
        font-size: 15px;
        font-weight: bold;
        line-height: 1;
        transition: transform 200ms, background 200ms;
    }

    .pindot-view:hover,
    .pindot-success:hover {
        transform: translateY(-2px);
        background-color: #0085dd;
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

    /* Show options when clicked */
    .show {
        display: block;
    }

    .blink {
        font-weight: bold;
        color: white;
        background-color: red;
        padding: 2px 8px;
        border-radius: 5px;
        animation: blinker 1s step-start infinite;
    }

    @keyframes blinker {
        50% {
            opacity: 0;
        }
    }

    /* Cards Styling */
    .card-container {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: flex-start;
    }

    .card {
        width: 30%;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: transform 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .card-img-top {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .card-body {
        padding: 15px;
    }

    .card-title {
        font-size: 1.2rem;
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-text {
        font-size: 1rem;
        color: #555;
    }

    .badge {
        background-color: #0085dd;
        color: white;
        padding: 5px 10px;
        border-radius: 12px;
    }


    .pagination {
        justify-content: center;
        margin-top: 20px;
    }

    .pagination .page-item {
        margin: 0 5px;
    }

    .pagination .page-item.active .page-link {
        background-color: #007bda;
        color: white;
    }

    .pagination .page-item:hover .page-link {
        background-color: #e9ecef;
    }
</style>

<body>
    <div class="container-fluid">
        <div class="row">
            <?php include('sidebar.php'); ?>
            <div class="col-10 content">
                <h3 class="d-inline" style="margin-top: 20px;">Foster Pets</h3>
                <i class="fas fa-info-circle" data-bs-toggle="tooltip" data-bs-placement="top"
                    title="Pets that are being fostered" style="cursor: pointer; margin-left: 10px;"></i>

                <div class="card-container">
                    <?php while ($foster = mysqli_fetch_assoc($result_foster)): ?>
                        <?php
                        $base_image_path = 'pet_images/';
                        $id = $foster['id'];
                        $encrypted_id = encryptor('encrypt', $id);
                        ?>
                        <div class="card">
                            <img src="<?= htmlspecialchars($base_image_path . $foster['pet_image']); ?>"
                                class="card-img-top" alt="Pet Image">

                            <div class="card-body">
                                <h5 class="card-title d-flex justify-content-between align-items-center">
                                    <?= $foster['petName']; ?>
                                    <span class="badge bg-success fw-light"><?= $foster['remaining_days']; ?> Days
                                        Remaining</span>
                                </h5>
                                <p class="card-text"><?= $foster['pet_breed']; ?></p>
                                <?php

                                ?>
                                <a href="trackfosterdetails.php?id=<?= $encrypted_id ?>" class="btn btn-primary">Update
                                    Details</a>

                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>

                <!-- Pagination -->
                <nav aria-label="Page navigation example">
                    <ul class="pagination">
                        <li class="page-item <?= ($page_no <= 1) ? 'disabled' : ''; ?>">
                            <a class="page-link" <?= ($page_no > 1) ? 'href="?page_no=' . ($page_no - 1) . '"' : ''; ?>>Previous</a>
                        </li>
                        <?php for ($i = 1; $i <= $total_pages_foster; $i++): ?>
                            <li class="page-item <?= ($page_no == $i) ? 'active' : ''; ?>">
                                <a class="page-link" href="?page_no=<?= $i; ?>"><?= $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= ($page_no >= $total_pages_foster) ? 'disabled' : ''; ?>">
                            <a class="page-link" <?= ($page_no < $total_pages_foster) ? 'href="?page_no=' . ($page_no + 1) . '"' : ''; ?>>Next</a>
                        </li>
                    </ul>
                </nav>
                <div class="p-10">
                    <strong style="color: #484848;">Page <?= $page_no; ?> of <?= $total_pages_foster; ?></strong>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"></script>
</body>

</html>