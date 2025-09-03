<?php
include('../../config/config.php'); // Database connection
include('../../login/encryptor.php'); // For decryption

// Get data from AJAX request
$input = json_decode(file_get_contents('php://input'), true);

if (isset($input['respond_id'], $input['pick_up_date'], $input['pick_up_time'])) {
    $respond_id = intval($input['respond_id']);
    $pick_up_date = $input['pick_up_date'];
    $pick_up_time = $input['pick_up_time'];

    // Prepare SQL query to update pick-up date and time
    $stmt = $con->prepare("UPDATE responses SET pick_up_date = ?, pick_up_time = ? WHERE respond_id = ?");
    $stmt->bind_param("ssi", $pick_up_date, $pick_up_time, $respond_id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "error" => $stmt->error]);
    }
    $stmt->close();
} else {
    echo json_encode(["success" => false, "error" => "Invalid input"]);
}
?>
