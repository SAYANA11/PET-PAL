<?php
session_start();
include('../config/config.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login/login.php");  // Redirect to login page
    exit();
}

// Query for boarding data
$boardingQuery = "SELECT COUNT(*) AS count FROM boardingapplicants WHERE status = 'Complete'";
$boardingResult = $conn->query($boardingQuery);
$boardingCount = $boardingResult->fetch_assoc()['count'];

// Query for adoption data
$adoptionQuery = "SELECT COUNT(*) AS count FROM adoptionapplication WHERE status = 'Complete'";
$adoptionResult = $conn->query($adoptionQuery);
$adoptionCount = $adoptionResult->fetch_assoc()['count'];

// Return data as JSON
$response = [
  'boarding' => $boardingCount,
  'adoption' => $adoptionCount
];

header('Content-Type: application/json');
echo json_encode($response);
?>
