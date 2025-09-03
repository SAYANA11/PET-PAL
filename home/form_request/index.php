<?php
// Database connection
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'petpal';

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die(json_encode(["error" => "Database connection failed"]));
}

// Find matches for a specific pet
function findMatches($pet_id) {
    global $conn;

    // Get the details of the pet
    $stmt = $conn->prepare("SELECT breed, age, gender, location FROM pets WHERE id = ?");
    $stmt->bind_param("i", $pet_id);
    $stmt->execute();
    $pet = $stmt->get_result()->fetch_assoc();

    if (!$pet) {
        return ["error" => "Pet not found"];
    }

    // Find matches
    $stmt = $conn->prepare("
        SELECT * FROM pets
        WHERE breed = ? AND gender != ? AND ABS(age - ?) <= 2 AND location = ? AND id != ?
    ");
    $stmt->bind_param("ssisi", $pet['breed'], $pet['gender'], $pet['age'], $pet['location'], $pet_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $matches = [];
    while ($row = $result->fetch_assoc()) {
        $matches[] = $row;
    }

    return $matches;
}

// Check if pet_id is set
if (!isset($_GET['pet_id'])) {
    echo json_encode(["error" => "pet_id parameter is missing"]);
    exit;
}

// Example usage
$pet_id = $_GET['pet_id']; // Get pet ID from the request
echo json_encode(findMatches($pet_id));
?>
 