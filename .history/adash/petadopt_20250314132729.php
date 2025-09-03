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
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            max-width: 1000px;
            width: 100%;
        }

        h2 {
            color: #0085dd;
            text-align: center;
            margin-bottom: 20px;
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
            background-color: #0085dd;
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
    </style>
</head>

<body>
<?php include ('admin_sidebar.php'); ?>
    <div class="container">
        <h2>Pet Adoption Records</h2>
        <table>
            <thead>
                <tr>
                    <th>Pet Name</th>
                    <th>Pet type</th>
                    <th>Age</th>
                    <th>Previous Owner</th>
                    <th>Previous Owner Email</th>
                    <th>Adopter Name</th>
                    <th>Destination</th>
                    <th>Location</th>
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
                            <td><?php echo htmlspecialchars($record['previous_owner_email']); ?></td>
                            <td><?php echo htmlspecialchars($record['adopter_full_name']); ?></td>
                            <td><?php echo htmlspecialchars($record['address']); ?></td>
                            <td><a href="<?php echo htmlspecialchars('../udash/pet_images' . $record['pet_image']); ?>"
                                    class="view-image-btn" target="_blank">View Image</a></td>
                        </tr>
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
</body>

</html>