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

// Define the SQL query to fetch the necessary details.

$query = "
    SELECT 
        id, first_name, middle_name, last_name, 
        email_request, occupation, id_pic, 
        pet_name, weight, species, pet_photo, 
        end_date, pet_status, start_date, status 
    FROM boardingapplicants
    WHERE 
        (start_date = CURDATE() AND pet_status = 'dropoff' AND status = 'Approve') 
        OR (end_date = CURDATE() AND pet_status = 'pickup' AND status = 'Return')
";

// Check if a search term is provided
if (!empty($searchTerm)) {
    $searchTerm = mysqli_real_escape_string($con, $searchTerm); // Sanitize the search term
    // Add the search condition, properly format it to ensure SQL is valid
    $query .= " AND (pet_name LIKE '%$searchTerm%' OR email_request LIKE '%$searchTerm%' OR first_name LIKE '%$searchTerm%' OR last_name LIKE '%$searchTerm%')";
}

// Execute the query
if ($result = mysqli_query($con, $query)):
    // Continue with the code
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

            .container {
                max-width: 800px;
                margin: 40px auto;
                background: #fff;
                border-radius: 10px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                padding: 20px;
            }

            .header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 20px;
            }

            .header h2 {
                font-family: 'Poppins', sans-serif;
                font-size: 24px;
                font-weight: 600;
                color: #0085dd;
                margin-top: 50px;
            }

            .filter-dropdown {
                display: flex;
                align-items: center;
                gap: 10px;
                margin-top: 55px;
            }

            select {
                font-size: 14px;
                padding: 10px 15px;
                border: 1px solid #0085dd;
                border-radius: 5px;
                outline: none;
                cursor: pointer;
                background-color: #fff;
                transition: all 0.3s ease;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }

            select:focus {
                border-color: #0085dd;
                box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
            }

            select:hover {
                border-color: #0085dd;
                box-shadow: 0 2px 8px rgba(0, 123, 255, 0.3);
            }


            .schedule-list .pet-card {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 20px;
                padding: 15px;
                border: 1px solid #e0e0e0;
                border-radius: 8px;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                background: #f9f9f9;
            }

            .schedule-list .pet-card:hover {
                transform: scale(1.02);
                box-shadow: 0 6px 10px rgba(0, 0, 0, 0.1);
            }

            .schedule-list .pet-card img {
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

            .pet-card .datetime {
                font-size: 16px;
                font-weight: bold;
                color: #e74c3c;
            }

            .buttons {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }

            .buttons button {
                padding: 5px 10px;
                border: none;
                border-radius: 5px;
                font-size: 14px;
                font-weight: 600;
                color: #fff;
                cursor: pointer;
                transition: background 0.3s ease, transform 0.3s ease;
            }

            .buttons button.cancel {
                background: #ff1d1d;
            }

            .buttons button.cancel:hover {
                background: #ff0000;
            }

            .buttons button.extend {
                background: #ff1d1d;
            }

            .buttons button.extend:hover {
                background: #ff0000;
            }

            .buttons button.completed {
                background: #28a745;
            }

            .buttons button.completed:hover {
                background: #218838;
            }

            .buttons button.view {
                background: #0085dd;
            }

            .buttons button.view:hover {
                background: #007bda;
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
                margin-top: 20px;
                margin-left: 25px;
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
                margin-top: 20px;
                margin-left: 150px;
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
                        <div class="container">
                            <div class="header">
                                <div class="filter-dropdown">
                                    <select id="filter" onchange="filterSchedule()">
                                        <option value="all">Show All</option>
                                        <option value="pickup">Pick-Up</option>
                                        <option value="dropoff">Drop-Off</option>
                                    </select>
                                </div>
                                <h2>Today's Schedule</h2>
                            </div>
                            <div id="schedule-list" class="schedule-list">
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <?php $boarding_id = $row['id'];
                                    $encrypted_id = encryptor('encrypt', $boarding_id); ?>
                                    <div class="pet-card" data-type="<?php echo $row['pet_status']; ?>">
                                        <img src="../home/appform/<?php echo $row['pet_photo']; ?>"
                                            alt="<?php echo $row['pet_name']; ?>">
                                        <div class="details">
                                            <h4><?php echo $row['pet_name']; ?></h4>
                                            <p>Owner: <?php echo $row['first_name'] . ' ' . $row['last_name']; ?></p>
                                            <p>Owner: <?php echo $row['email_request'] ?></p>
                                            <p class="datetime">
                                                <?php
                                                if ($row['pet_status'] === 'dropoff') {
                                                    echo 'Drop Off Date: ' . date('F j, Y', strtotime($row['start_date'])) . ' 10:00 AM to 4:00 PM';
                                                } else if ($row['pet_status'] === 'pickup') {
                                                    echo 'Pick Up Date: ' . date('F j, Y', strtotime($row['end_date'])) . ' 9:00 AM to 4:00 PM';
                                                }
                                                ?>
                                            </p>
                                        </div>
                                        <div class="buttons">
                                            <input type="hidden" name="boarding_id"
                                                value="<?= htmlspecialchars($boarding_id); ?>">

                                            <?php if ($row['pet_status'] === 'dropoff'): ?>
                                                <!-- Start Button -->
                                                <?php if ($row['status'] === 'Approve'): ?>
                                                    <button type="button" class="completed"
                                                        onclick="confirmAction(event, 'Start', <?= htmlspecialchars($boarding_id); ?>)">Start</button>
                                                <?php endif; ?>

                                                <!-- Cancel Button -->
                                                <button type="button" class="cancel"
                                                    onclick="confirmAction(event, 'Cancel', <?= htmlspecialchars($boarding_id); ?>)">Cancel</button>
                                            <?php elseif ($row['pet_status'] === 'pickup'): ?>
                                                <!-- Complete Button -->
                                                <?php if ($row['status'] === 'Return'): ?>
                                                    <button type="button" class="completed"
                                                        onclick="confirmAction(event, 'Complete', <?= htmlspecialchars($boarding_id); ?>)">Complete</button>
                                                <?php endif; ?>

                                                <!-- Cancel Button -->
                                                <button type="button" class="extend"
                                                    onclick="confirmAction(event, 'Extend', <?= htmlspecialchars($boarding_id); ?>)">Extend</button>
                                            <?php endif; ?>
                                            <button
                                                onclick="window.location.href='../home/form_request/boarding_app.php?id=<?= urlencode($encrypted_id); ?>'"
                                                class="view"> View</button>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <script>
                function filterSchedule() {
                    const filterValue = document.getElementById('filter').value;
                    const petCards = document.querySelectorAll('.pet-card');
                    petCards.forEach(card => {
                        if (filterValue === 'all' || card.dataset.type === filterValue) {
                            card.style.display = 'flex';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                }

                function confirmAction(event, action, boardingId) {
                    event.preventDefault();
                    Swal.fire({
                        title: `Are you sure you want to ${action} this Boarding?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: `Yes, ${action}!`,
                        cancelButtonText: 'No, cancel!',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Send AJAX request to b_update.php
                            const xhr = new XMLHttpRequest();
                            xhr.open("POST", "b_update.php", true);
                            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                            xhr.onload = function () {
                                if (xhr.status == 200) {
                                    Swal.fire({
                                        title: 'Success!',
                                        text: `The Boarding has been ${action}d.`,
                                        icon: 'success',
                                        confirmButtonText: 'OK'
                                    }).then(() => {
                                        location.reload(); // Reload the page
                                    });
                                } else {
                                    Swal.fire('Error!', 'Something went wrong.', 'error');
                                }
                            };
                            xhr.send(`id=${boardingId}&action=${action}`);
                        }
                    });
                }
            </script>
            <script>
                function filterSchedule() {
                    const filterValue = document.getElementById('filter').value;
                    const petCards = document.querySelectorAll('.pet-card');
                    petCards.forEach(card => {
                        if (filterValue === 'all' || card.dataset.type === filterValue) {
                            card.style.display = 'flex';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                }
            </script>

    </body>

    </html>
<?php else: ?>
    <p>Error executing query: <?php echo mysqli_error($con); ?></p>
<?php endif; ?>