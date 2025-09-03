<?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');

// Check if user is an admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login/login.php");
    exit();
}
// Get the search term from the form submission
$searchTerm = isset($_POST['search']) ? $_POST['search'] : '';
// Define the SQL query to fetch the necessary details, including the first image from the pet_image array.
$query = "
    SELECT 
    adoptionapplication.id AS adoption_id,  -- Selecting the adoptionapplication ID
    adoptionapplication.*, 
    pet_request.petName, 
    pet_request.pet_image, 
    pet_request.pet_breed
FROM adoptionapplication
INNER JOIN pet_request ON adoptionapplication.post_id = pet_request.post_id
WHERE adoptionapplication.status = 'Approve' 
  AND adoptionapplication.pick_up_date = CURDATE()
";
date_default_timezone_set('Asia/Manila');
// Check if a search term is provided
if (!empty($searchTerm)) {
    $searchTerm = mysqli_real_escape_string($con, $searchTerm); // Sanitize the search term
    // Add the search condition, properly format it to ensure SQL is valid
    $query .= " AND (petName LIKE '%$searchTerm%' OR email_request LIKE '%$searchTerm%' OR pet_breed LIKE '%$searchTerm%' OR last_name LIKE '%$searchTerm%')";
}

// Execute the query
$result = mysqli_query($con, $query);


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PETPAL</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <style>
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

        .pinbtn {
            display: inline-block;
            outline: 0;
            border: 0;
            cursor: pointer;
            background: #0085dd;
            color: #FFFFFF;
            border-radius: 5px;
            padding: 14px 24px 16px;
            font-size: 18px;
            font-weight: bold;
            line-height: 1;
            transition: transform 200ms, background 200ms;
        }

        .pinbtn:hover {
            transform: translateY(-2px);
            color: #fff;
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
    </style>

    <style>
        /* General Styles */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
            color: #333;
        }

        #adoption-schedule {
            max-width: 800px;
            margin: 40px auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        #adoption-schedule h2 {
            font-family: 'Poppins', sans-serif;
            text-align: center;
            font-size: 24px;
            font-weight: 600;
            color: #0085dd;
            margin-bottom: 20px;
            margin-top: 50px;

        }

        .pet-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            padding: 10px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: #f9f9f9;
        }

        .pet-card:hover {
            transform: scale(1.02);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.1);
        }

        .pet-card img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 20px;
        }

        .details {
            flex-grow: 1;
        }

        .details h4 {
            font-size: 18px;
            margin: 0;
            color: #444;
        }

        .details p {
            margin: 5px 0;
            font-size: 14px;
            color: #555;
        }

        .datetime {
            font-weight: 600;
            color: #0085dd;
        }

        .buttons {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .buttons button {
            width: 100%;
            margin: 5px 0;
            padding: 5px;
            font-size: 12px;
            background-color: #0085dd;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            text-align: center;
        }

        .buttons button:hover {
            background-color: #005bb5;
        }

        .buttons button.cancel {
            background-color: #f44336;
        }

        .buttons button.cancel:hover {
            background-color: #d32f2f;
        }

        .buttons button.completed {
            background-color: #4caf50;
        }

        .buttons button.completed:hover {
            background-color: #388e3c;
        }

        .back-button {
            position: absolute;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            color: white;
            background-color: #0085dd;
            padding: 10px 15px;
            border-radius: 5px;
            border: 1px solid #0085dd;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .back-button:hover {
            color: white;
            background-color: #007bda;
        }

        .search-bar {
            position: absolute;
            left: 850px;
            display: flex;
            align-items: center;
            background-color: white;
            border: 1px solid #e0e0e0;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .search-input {
            border: none;
            padding: 8px 12px;
            font-size: 14px;
            outline: none;
            width: 200px;
            background: transparent;
        }

        .search-btn {
            background-color: #0085dd;
            color: white;
            border: none;
            padding: 11px 10px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
            align-items: center;
            justify-content: center;
        }

        .search-btn:hover {
            background-color: #007bda;
        }
    </style>
    <script>
        function confirmAction(event, action, adoptionId) {
            // Prevent the default form submission behavior
            event.preventDefault();

            Swal.fire({
                title: `Are you sure you want to ${action} this adoption?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: `Yes, ${action}!`,
                cancelButtonText: 'No, cancel!',
            }).then((result) => {
                if (result.isConfirmed) {
                    // Send an AJAX request to handle the query
                    const xhr = new XMLHttpRequest();
                    xhr.open("POST", "a_update.php", true);
                    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                    xhr.onload = function () {
                        if (xhr.status == 200) {
                            Swal.fire({
                                title: 'Success!',
                                text: `The adoption has been ${action}d.`,
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload();  // Reload the page after update
                            });
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: 'There was an error processing your request.',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    };

                    // Send the adoption ID and the action to the backend
                    xhr.send(`adoption_id=${adoptionId}&action=${action}`);
                }
            });
        }
    </script>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <?php include('admin_sidebar.php'); ?>

            <div class="col-10 content">
                <div id="adoption-schedule">
                    <a href="schedule.php" class="back-button">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                    <div class="search-bar">
                        <form method="POST" action="">
                            <input type="text" name="search" placeholder="Search..." class="search-input"
                                style="overflow: hidden;" value="<?php echo htmlspecialchars($searchTerm); ?>">
                            <button class="search-btn">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                    <h2>Today's Pick-Up Schedule</h2>

                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <?php
                            // Extract image and other fields from the row
                            $pet_image_string = $row["pet_image"];
                            $pet_images = explode(',', $pet_image_string);
                            $first_pet_image = '../udash/pet_images/' . trim($pet_images[0]);
                            $adoption_id = $row['adoption_id'];
                            $encrypted_id = encryptor('encrypt', $adoption_id);
                            ?>
                            <div class="pet-card">
                                <img src="<?= htmlspecialchars($first_pet_image) ?>"
                                    alt="<?= htmlspecialchars($row['petName']); ?>">
                                <div class="details">
                                    <h4><?= htmlspecialchars($row['petName']); ?></h4>
                                    <p>Owner: <?= htmlspecialchars($row['email_request']); ?></p>
                                    <p class="datetime">Pickup Time: <?= date('F j, Y', strtotime($row['pick_up_date'])); ?></p>
                                </div>
                                <div class="buttons">
                                    <!-- Form for viewing pet details -->
                                    <input type="hidden" name="adoption_id" value="<?= htmlspecialchars($adoption_id); ?>">
                                    <button
                                        onclick="window.location.href='../home/form_request/adoption_app.php?id=<?= urlencode($encrypted_id); ?>'"
                                        class="view"> View</button>

                                    <!-- Separate Buttons for 'Complete' and 'Cancel' -->
                                    <button type="button" class="completed"
                                        onclick="confirmAction(event, 'Complete', <?= htmlspecialchars($adoption_id); ?>)">Complete</button>
                                    <button type="button" class="cancel"
                                        onclick="confirmAction(event, 'Cancel', <?= htmlspecialchars($adoption_id); ?>)">Cancel</button>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p style="text-align: center;">No pick-up schedules for today.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>

</html>