<?php
session_start();
include('../config/config.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit();
}

// Fetch data from `boardingapplcants` where `status = 'Complete'`
$query = "
    SELECT 
        first_name, 
        species, 
        pet_name, 
        age, 
        pet_gender, 
        weight, 
        start_date, 
        end_date, 
        address, 
        start_date, 
        end_date, 
        reason, 
        pet_photo
    FROM boardingapplicants 
    WHERE status = 'Complete'
";

$result = $con->query($query);

if (!$result) {
    die("Query Failed: " . $con->error);
}

$boardingRecords = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Boarding Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            display: flex;
        }

        .sidebar {
            width: 150px;
            height: 100vh;
            background-color: #fafcfd;
            box-shadow: black;
            position: fixed;
            margin-left: 10px;
        }

        .Bcontent {
            margin-left: 250px; 
            padding: 50px;
            background-color: rgb(211, 214, 219);
            min-height: 100vh;
            width: 100%;
        }

        .Bcontainer {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 100%;
            margin: 0 auto; 
            margin-top: 70px;
        }

        h2 {
            color: #0085dd;
            text-align: center;
            margin-bottom: 20px;
            font-family: 'Poppins', sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #0085dd;
            color: #ffffff;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .close-btn {
            background-color: #0085dd;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            display: block;
            margin: 0 auto;
        }

        .close-btn:hover {
            background-color: #0078cc;
        }

        .view-image-btn {
            color: #ffffff;
            text-decoration: none;
            padding: 5px 10px;
            background-color: #0085dd;
            border-radius: 4px;
        }

        .view-image-btn:hover {
            background-color: #0078cc;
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

        /* Modal Styling */
        .modal-content {
            position: relative;
            width: 80%;
            margin: auto;
        }

        .modal img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
        }
    </style>
</head>
<body>
<?php include('admin_sidebar.php'); ?>

<div class="Bcontent">
    <div class="Bcontainer">
        <a href="record_button.php" class="back-button">
            <i class="fas fa-arrow-left"></i> Back
        </a>
        <h2>Pet Boarding Records</h2>
        <table>
            <thead>
                <tr>
                    <th>Owner</th>
                    <th>Pet Type</th>
                    <th>Pet Name</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Location</th>
                    <th>Date Started</th>
                    <th>Date Return</th>
                    <th>Reason</th>
                    <th>View Image</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($boardingRecords)) {
                    foreach ($boardingRecords as $record) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($record['first_name']); ?></td>
                            <td><?php echo htmlspecialchars($record['species']); ?></td>
                            <td><?php echo htmlspecialchars($record['pet_name']); ?></td>
                            <td><?php echo htmlspecialchars($record['age']); ?></td>
                            <td><?php echo htmlspecialchars($record['pet_gender']); ?></td>
                            <td><?php echo htmlspecialchars($record['address']); ?></td>
                            <td><?php echo date('Y-m-d', strtotime($record['start_date'])); ?></td>
                            <td><?php echo date('Y-m-d', strtotime($record['end_date'])); ?></td>
                            <td><?php echo htmlspecialchars($record['reason']); ?></td>
                            <td>
                                <button class="view-image-btn" data-bs-toggle="modal" data-bs-target="#imageModal<?php echo $record['pet_name']; ?>">View Image</button>
                            </td>
                        </tr>

                        <!-- Modal for Image -->
                        <div class="modal fade" id="imageModal<?php echo $record['pet_name']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-body">
                                        <img src="<?php echo htmlspecialchars('../home/appform/' . $record['pet_photo']); ?>" alt="Pet Image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="10">No records found.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        <button class="close-btn" onclick="window.close();">Close</button>
    </div>
</div>

<!-- Bootstrap JS and Modal Script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
