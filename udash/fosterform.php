<?php
session_start();
include('../config/config.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'user') {
    header("Location: ../login/login.php");  // Redirect to login page
    exit();
  }
  // Fetch adoption requests
  $current_user_id = $_SESSION['user_id'];
  $current_user_email = $_SESSION['email'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - PETPAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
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
            background-color: #194e86;
            color: white;
            border-radius: 12px;
        }

        .sidebar .nav-link:hover {
            background-color: #194e86;
            color: rgb(0, 0, 0);
            border-radius: 12px;
        }

        .sidebar .nav-link i {
            margin-right: 8px;
        }

        .content {
            padding: 20px;
            background-color: #e9ecef;
            min-height: 70vh;
        }

        .section {
            display: none;
        }

        .section.active {
            display: block;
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

        .pet-info-form label {
            display: block;
            margin-top: 10px;
            font-weight: 600;
        }

        .pet-info-form input,
        .pet-info-form textarea {
            width: 100%;
            margin-top: 5px;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .btn {
            margin-top: 10px;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }

        .back-icon {
            margin-right: 10px;
            font-size: 24px;
            cursor: pointer;
        }

        .header h2 {
            margin: 0;
        }

        .search-bar {
            margin: 20px 0;
            margin-left: 20%;
        }

        .search-bar input {
            width: 50%;
            padding: 10px;
            border-radius: 4px;

            border: 1px solid #ccc;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Section -->
            <?php include ('sidebar.php'); ?>
            <!-- Main Content Section -->
            <div class="col-10 main-content">
                <div class="search-bar">
                    <input type="text" class="form-control" placeholder="Search...">
                </div>
                <div id="BoardingSection" class="section active">
                    <div class="card">
                        <div class="card-body">
                            <div id="editSection">
                                <a href="foster.php"> <button class="btn btn-secondary">Back</button></a>
                                <h4>Edit Pet Information</h4>
                                <div id="pet1Info" class="pet-info-form">
                                    <label for="pet1Name">Name:</label>
                                    <input type="text" id="pet1Name" value="Hershey" readonly>

                                    <label for="pet1Age">Age:</label>
                                    <input type="text" id="pet1Age" value="2" readonly>

                                    <label for="pet1Breed">Breed:</label>
                                    <input type="text" id="pet1Breed" value="Breed 1" readonly>

                                    <label for="pet1Size">Size:</label>
                                    <input type="text" id="pet1Size">

                                    <label for="pet1Weight">Weight:</label>
                                    <input type="text" id="pet1Weight">

                                    <label for="pet1Image">Image:</label>
                                    <input type="file" id="pet1Image">

                                    <label for="pet1Description">Description:</label>
                                    <textarea id="pet1Description"></textarea>

                                    <button class="btn btn-secondary">Cancel</button>
                                    <button class="btn btn-success">Save Changes</button>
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