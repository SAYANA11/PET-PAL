<?php 
session_start();  // Start the session

include('../config/config.php');
// Inserting query code
if (isset($_GET['room_id'])) {
    $encrypted_room_id = $_GET['room_id'];

    // Get the email from session
    $email = $_SESSION['email'];
    $user_id = $_SESSION['user_id'];
    // Decrypt the post_id
    $room_id = encryptor('decrypt', $encrypted_room_id);

}

// Handle form submission for booking
if (isset($_POST['submit'])) {
    // Get the form data
    // First, get the room_id from the POST data
    if (isset($_POST['room_id']) && !empty($_POST['room_id'])) {
        $room_id = $_POST['room_id']; // Room ID is passed from the form
    } else {
        // If room_id is missing, show an error
        echo "Room ID is required.";
        exit;
    }
    $first_name = $_POST['first_name'];
    $middle_name = $_POST['middle_name'];
    $last_name = $_POST['last_name'];
    $birth_date = $_POST['birth_date'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $email_request = $_POST['email_request'];
    $phone_no = $_POST['phone_no'];
    $occupation = $_POST['occupation'];
    $social_media_link = $_POST['social_media_link'];
    $id_pic = $_FILES['id_pic']['name']; // File upload
    $pet_name = $_POST['pet_name'];
    $weight = $_POST['weight'];
    $species = $_POST['species'];
    $age = $_POST['age'];
    $breed = $_POST['breed'];
    $days = $_POST['days'];
    $pet_gender = $_POST['pet_gender'];
    $pet_photo = $_FILES['pet_photo']['name']; // File upload
    $compatible_with_pets = $_POST['compatible_with_pets'];
    $spayed_neutered = $_POST['spayed_neutered'];
    $temperament = $_POST['temperament'];
    $known_allergies = $_POST['known_allergies'];
    $behavioral_issues = $_POST['behavioral_issues'];
    $medical_issues = $_POST['medical_issues'];
    $medical_details = $_POST['medical_details'];
    $medications = $_POST['medications'];
    $medication_details = $_POST['medication_details'];
    $surgery = $_POST['surgery'];
    $surgery_details = $_POST['surgery_details'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $total_price = $_POST['total_price'];
    $reason = $_POST['reason'];
    $status = 'pending'; // Default status (initial status before confirmation)
    $emergency_name = $_POST['emergency_name'];
    $emergency_email = $_POST['emergency_email'];
    $emergency_number = $_POST['emergency_number'];
    $emergency_relationship = $_POST['emergency_relationship'];
    $has_vaccination_record = $_POST['has_vaccination_record'];
    $vaccination_type = !empty($_POST['vaccination']['type']) ? $_POST['vaccination']['type'] : null;
    $vaccination_date = !empty($_POST['vaccination']['date']) ? $_POST['vaccination']['date'] : null;

    $current_user = $_SESSION['user_id'];  // Assuming 'user_id' is stored in the session

    // Get room_id from form
    $room_id = $_POST['room_id'];  // Make sure the form has a room_id field
    // Handle vaccination image upload (optional)
    $vaccination_image = null;
    if (!empty($_FILES['vaccination']['name']['image']) && $_FILES['vaccination']['error']['image'] == 0) {
        $target_dir = "appform/";
        $vaccination_image = $target_dir . basename($_FILES['vaccination']['name']['image']);
        move_uploaded_file($_FILES['vaccination']['tmp_name']['image'], $vaccination_image);

        // Handle file upload for pictures
        $target_dir = "appform/";
        $target_id_pic = $target_dir . basename($_FILES['id_pic']['name']);
        $target_pet_photo = $target_dir . basename($_FILES['pet_photo']['name']);

        // Move uploaded files to the target directory
        move_uploaded_file($_FILES['id_pic']['tmp_name'], $target_id_pic);
        move_uploaded_file($_FILES['pet_photo']['tmp_name'], $target_pet_photo);

        // Prepare SQL query to insert data into boardingapplicants
        $sql = "INSERT INTO boardingapplicants (
            first_name, middle_name, last_name, birth_date, gender, address, email_request, phone_no, 
            occupation, social_media_link, id_pic, pet_name, weight, species, age, breed, pet_gender, pet_photo, 
            compatible_with_pets, spayed_neutered, temperament, known_allergies, behavioral_issues, 
            medical_issues, medical_details, medications, medication_details, surgery, surgery_details, 
            user_id, start_date, end_date, total_price, reason, status, has_vaccination_record, 
            vaccination_type, vaccination_date, vaccination_image, room_id,days
        ) VALUES (
            '$first_name', '$middle_name', '$last_name', '$birth_date', '$gender', '$address', '$email_request', 
            '$phone_no', '$occupation', '$social_media_link', '$id_pic', '$pet_name', '$weight', '$species', 
            '$age', '$breed', '$pet_gender', '$pet_photo', '$compatible_with_pets', '$spayed_neutered', '$temperament', 
            '$known_allergies', '$behavioral_issues', '$medical_issues', '$medical_details', '$medications', 
            '$medication_details', '$surgery', '$surgery_details', '$current_user', '$start_date', 
            '$end_date', '$total_price', '$reason', '$status', '$has_vaccination_record', '$vaccination_type', 
            '$vaccination_date', '$vaccination_image', '$room_id','$days'
        )";

        // Execute the query
        if ($con->query($sql)) {
            // Successful booking
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
Swal.fire({
title: 'Booking Successful!',
text: 'Your booking has been recorded successfully.',
icon: 'success',
confirmButtonText: 'OK'
}).then((result) => {
if (result.isConfirmed) {
    window.location.href = 'index1.php';
}
});
</script>";
        } else {
            // Handle SQL error
            error_log("SQL Error: " . $con->error); // Log the error
            echo "<script>
Swal.fire({
    title: 'Error!',
    text: 'There was an issue with your booking: " . $con->error . "',
    icon: 'error',
    confirmButtonText: 'OK'
}).then((result) => {
    if (result.isConfirmed) {
        window.history.back();
    }
});
</script>";
        }
    }
}


?>