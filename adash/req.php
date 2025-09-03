<?php
session_start();
include('../config/config.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login/login.php");
    exit();
}

$current_user_id = $_SESSION['user_id'];

// Unified query for all types of content
$all_content_query = "
    SELECT 'adoption' AS type, a.id, a.created_at, a.is_read, p.petName, 
           CONCAT(u.first_name, ' ', u.last_name) AS from_user
    FROM adoptionapplication a
    JOIN pet_request p ON a.post_id = p.post_id
    JOIN signup u ON a.email = u.email
    WHERE p.user_id = ?
    
    UNION ALL
    
    SELECT 'foster' AS type, f.id, f.created_at, f.is_read, p.petName, 
           CONCAT(u.first_name, ' ', u.last_name) AS from_user
    FROM fosterapplication f
    JOIN pet_request p ON f.post_id = p.post_id
    JOIN signup u ON f.email = u.email
    WHERE p.user_id = ?
    
    UNION ALL
    
    SELECT 'boarding' AS type, b.id, b.created_at, b.is_read, NULL AS petName, 
           CONCAT(b.first_name, ' ', b.last_name) AS from_user
    FROM boardingapplicants b
    
    ORDER BY is_read ASC, created_at DESC";

$stmt = $con->prepare($all_content_query);
$stmt->bind_param("ii", $current_user_id, $current_user_id); // Bind user ID
$stmt->execute();
$all_content_result = $stmt->get_result();

// Fetch results and convert to JSON
$all_content = [];
while ($row = $all_content_result->fetch_assoc()) {
    $all_content[] = $row;
}

header('Content-Type: application/json');
echo json_encode($all_content);
?>
