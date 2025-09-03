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
    pr.petName AS petName, 
    pr.pet_species AS pet_species, 
    pr.pet_health AS pet_health, 
    pr.pet_image AS pet_image, 
    fa.first_name AS foster_first_name, 
    fa.last_name AS foster_last_name, 
    DATE(fa.pick_up_date) AS pick_up_date, 
    DATE(fa.end_date) AS end_date
  FROM pet_request pr
  JOIN fosterapplication fa ON pr.post_id = fa.post_id
  WHERE fa.status = 'Complete';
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
    <title>Pet Foster Records</title>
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

        .Fcontent {
            margin-left: 250px; 
            padding: 50px;
            background-color:rgb(211, 214, 219);
            min-height: 100vh;
            width: 100%;
        }

        .Fcontainer {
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

     /* Modal Styles */
.modal {
    display: none;
    position: fixed;
    z-index: 1;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.4);
    padding-top: 60px;
}

.modal-content {
    background-color: #fefefe;
    margin: 10% auto; /* Reduced margin to bring the modal closer */
    padding: 15px; /* Reduced padding */
    border: 1px solid #888;
    width: 50%; /* Set width to 50% of the screen */
    max-width: 600px; /* Set a max width for larger screens */
}

.close-modal {
    color: #aaa;
    font-size: 24px; /* Reduced font size for close button */
    font-weight: bold;
    float: right;
    margin-top: -10px;
    margin-right: -10px;
}

.close-modal:hover,
.close-modal:focus {
    color: black;
    text-decoration: none;
    cursor: pointer;
}

/* Optional: For the image inside the modal */
#modalImage {
    width: 100%;
    height: auto;
    max-width: 500px; /* Set max width */
    max-height: 400px; /* Set max height */
    margin: 0 auto;
    display: block;
}

    </style>
</head>
<body>
<?php include ('admin_sidebar.php'); ?>
<div class="Fcontent">
    <div class="Fcontainer">
        <a href="record_button.php" class="back-button">
            <i class="fas fa-arrow-left"></i> Back
        </a>
        <h2>Pet Foster Records</h2>
        <table>
            <thead>
                <tr>
                    <th>Pet Name</th>
                    <th>Pet Type</th>
                    <th>Age</th>
                    <th>Medical Condition</th>
                    <th>Temporary Foster Parent</th>
                    <th>Days to Foster</th>
                    <th>Return Date</th>
                    <th>View Image</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($boardingRecords)) {
                    foreach ($boardingRecords as $record) {
                        // Calculate the number of days between pickup_date and end_date
                        $pickup_date = new DateTime($record['pick_up_date']);
                        $end_date = new DateTime($record['end_date']);
                        $interval = $pickup_date->diff($end_date);
                        $days_to_foster = $interval->days;

                        // Handle Image Preview: Assuming the image is stored in 'uploads/images/'
                        // You may need to update this depending on how images are stored.
                        $imagePath = '../udash/pet_images/' . basename($record['pet_image']);
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($record['petName']); ?></td>
                            <td><?php echo htmlspecialchars($record['pet_species']); ?></td>
                            <td>Young</td> <!-- Adjust with actual age if available -->
                            <td><?php echo htmlspecialchars($record['pet_health']); ?></td>
                            <td><?php echo htmlspecialchars($record['foster_first_name']) . " " . htmlspecialchars($record['foster_last_name']); ?></td>
                            <td><?php echo $days_to_foster; ?></td>
                            <td><?php echo $end_date->format('Y-m-d'); ?></td> <!-- End Date without Time -->
                            <td>
                                <?php if (!empty($imagePath) && file_exists($imagePath)) { ?>
                                    <button class="view-image-btn" onclick="openModal('<?php echo htmlspecialchars($imagePath); ?>')">View Image</button>
                                <?php } else { ?>
                                    No Image Available
                                <?php } ?>
                            </td>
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

<!-- Modal for Image Preview -->
<div id="imageModal" class="modal">
  <div class="modal-content">
    <span class="close-modal" onclick="closeModal()">&times;</span>
    <img id="modalImage" src="" alt="Pet Image" style="width: 100%; height: auto;">
  </div>
</div>

<script>
    function openModal(imageSrc) {
        // Set the image source to the clicked image
        document.getElementById("modalImage").src = imageSrc;
        // Show the modal
        document.getElementById("imageModal").style.display = "block";
    }

    function closeModal() {
        // Hide the modal
        document.getElementById("imageModal").style.display = "none";
    }
</script>
</body>
</html>
