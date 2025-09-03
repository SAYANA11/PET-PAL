<?php
session_start();
include('../config/config.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit();
}

// Fetch data from `boardingapplicants` where `status = 'Complete'`
$query = "
    SELECT 
        r.petName AS petName, 
        r.pet_species AS pet_species, 
        r.pet_age AS pet_age, 
        CONCAT(s.first_name, ' ', s.middle_name, ' ', s.last_name) AS previous_owner_full_name, 
        s.email AS previous_owner_email, 
        CONCAT(a.first_name, ' ', a.middle_name, ' ', a.last_name) AS adopter_full_name,
        a.address, 
        r.pet_image AS pet_image
    FROM adoptionapplication a
    JOIN pet_request r ON a.post_id = r.post_id
    JOIN signup s ON r.user_id = s.user_id
    WHERE a.status = 'Complete'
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
    <title>Pet Adoption Records</title>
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
        

        .Acontent {
            margin-left: 250px; 
            padding: 50px;
            background-color:rgb(211, 214, 219);
            min-height: 100vh;
            width: 100%;
        }

        .Acontainer {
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

        /* Modal Styles */
        .modal {
            display: none; /* Hidden by default */
            position: fixed;
            z-index: 1; /* Sit on top */
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4); /* Black with opacity */
            padding-top: 60px;
        }

        .modal-content {
            margin: auto;
            display: block;
            width: 80%;
            max-width: 700px;
        }

        .modal-content img {
            width: 100%;
            height: auto;
            border-radius: 8px;
        }

        .close {
            position: absolute;
            top: 15px;
            right: 35px;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            transition: 0.3s;
        }

        .close:hover,
        .close:focus {
            color: #bbb;
            text-decoration: none;
            cursor: pointer;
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
    </style>
</head>

<body>
    <?php include('admin_sidebar.php'); ?>

    <!-- Main Content Section -->
    <div class="Acontent">
        <div class="Acontainer">
            <a href="record_button.php" class="back-button">
                <i class="fas fa-arrow-left"></i> Back
            </a>
            <h2>Pet Adoption Records</h2>
            <table>
                <thead>
                    <tr>
                        <th>Pet Name</th>
                        <th>Pet Type</th>
                        <th>Age</th>
                        <th>Previous Owner</th>
                        <th>Adopter Name</th>
                        <th>Destination</th>
                        <th>View Image</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($boardingRecords)) {
                        foreach ($boardingRecords as $record) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($record['petName']); ?></td>
                                <td><?php echo htmlspecialchars($record['pet_species']); ?></td>
                                <td><?php echo htmlspecialchars($record['pet_age']); ?></td>
                                <td><?php echo htmlspecialchars($record['previous_owner_full_name']); ?></td>
                                <td><?php echo htmlspecialchars($record['adopter_full_name']); ?></td>
                                <td><?php echo htmlspecialchars($record['address']); ?></td>
                                <td><a href="#" class="view-image-btn" onclick="showImage('<?php echo htmlspecialchars('../udash/pet_images/' . $record['pet_image']); ?>')">View Image</a></td>
                            </tr>
                        <?php }
                    } else { ?>
                        <tr>
                            <td colspan="8">No records found.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            <button class="close-btn" onclick="window.close();">Close</button>
        </div>
    </div>

    <!-- The Modal -->
    <div id="myModal" class="modal">
        <span class="close" onclick="closeImage()">&times;</span>
        <img class="modal-content" id="modalImage">
    </div>

    <script>
        // Function to open the modal and display the image
        function showImage(src) {
            var modal = document.getElementById("myModal");
            var modalImg = document.getElementById("modalImage");
            modal.style.display = "block";
            modalImg.src = src;
        }

        // Function to close the modal
        function closeImage() {
            var modal = document.getElementById("myModal");
            modal.style.display = "none";
        }
    </script>

</body>

</html>
