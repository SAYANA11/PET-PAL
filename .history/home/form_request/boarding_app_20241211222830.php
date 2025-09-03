<?php
session_start();
include('../../config/config.php');
include('../../login/encryptor.php');

// Decrypt the user_id
if (isset($_GET['id'])) {
    $encrypted_id = $_GET['id'];
    $id = encryptor('decrypt', $encrypted_id);
}
if ($id) {
    $id = mysqli_real_escape_string($con, $id);

    $select_query = "
    SELECT aa.*, up.user_id, r.image_url,r.room_type
    FROM boardingapplicants aa
    JOIN user_profile up ON aa.user_id = up.user_id
    JOIN rooms r ON aa.room_id = r.room_id
    WHERE aa.id = $id
";
    $result_query = mysqli_query($con, $select_query);

    if ($result_query) {
        if (mysqli_num_rows($result_query) > 0) {
            $row = mysqli_fetch_assoc($result_query);
            //  put code here
            $first_name = $row['first_name'];
            $middle_name = $row['middle_name'];
            $last_name = $row['last_name'];
            $birth_date = $row['birth_date'];
            $gender = $row['gender'];
            $address = $row['address'];
            $email_request = $row['email_request'];
            $phone_no = $row['phone_no'];
            $occupation = $row['occupation'];
            $social_media_link = $row['social_media_link'];
            $id_pic = "../../home/appform/" . $row["id_pic"]; // File upload
            $pet_name = $row['pet_name'];
            $weight = $row['weight'];
            $species = $row['species'];
            $age = $row['age'];
            $breed = $row['breed'];
            $pet_gender = $row['pet_gender'];
            $pet_photo = "../../home/appform/" . $row["pet_photo"]; // File upload
            $compatible_with_pets = $row['compatible_with_pets'];
            $spayed_neutered = $row['spayed_neutered'];
            $temperament = $row['temperament'];
            $known_allergies = $row['known_allergies'];
            $behavioral_issues = $row['behavioral_issues'];
            $medical_issues = $row['medical_issues'];
            $medical_details = $row['medical_details'];
            $medications = $row['medications'];
            $medication_details = $row['medication_details'];
            $surgery = $row['surgery'];
            $surgery_details = $row['surgery_details'];
            $room_id = $row['room_id'];
            $start_date = $row['start_date'];
            $end_date = $row['end_date'];
            $total_price = $row['total_price'];
            $reason = $row['reason'];
            $status = $row['status']; // Use fetched status
            $emergency_name = $row['emergency_name'];
            $emergency_email = $row['emergency_email'];
            $emergency_number = $row['emergency_number'];
            $emergency_relationship = $row['emergency_relationship'];
            $has_vaccination_record = $row['has_vaccination_record'];
            $vaccination_type = !empty($row['vaccination_type']) ? $row['vaccination_type'] : null;
            $vaccination_date = !empty($row['vaccination_date']) ? $row['vaccination_date'] : null;
            $vaccination_image = "../../home/" . $row["vaccination_image"];
            $room_img = "../". $row['image_url'];
            $date = $row['created_at'];
            $formatted_date = date("g:i A, M j, Y", strtotime($date));
            $encrypted_id = encryptor('encrypt', $id);
            $room_type = $row['room_type'];


        }
    }
}

// code for approve and decline
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['approve'])) {
        $status = 'Accepted';  // Approve action
        $message = 'Application Approved!';
    } elseif (isset($_POST['decline'])) {
        $status = 'Declined';  // Decline action
        $message = 'Application Declined!';
    }

    // Update the adoption application status in the database
    if (isset($status)) {
        $update_query = "UPDATE boardingapplicants SET status = '$status' WHERE id = $id";
        if (mysqli_query($con, $update_query)) {
            echo "<script>
                   Swal.fire({
  title: 'Do you want to save the changes?'',
  showDenyButton: true,
  showCancelButton: true,
  confirmButtonText: 'Save',
  denyButtonText: `Don't save`
}).then((result) => {
  /* Read more about isConfirmed, isDenied below */
  if (result.isConfirmed) {
    Swal.fire('Saved!', '', 'success');
  } else if (result.isDenied) {
    Swal.fire('Changes are not saved', '', 'info');
  }
});
                  </script>";
            exit();
        } else {
            echo "Error updating record: " . mysqli_error($con);
        }
    }
}


// this code is for unread and read count
if (isset($_GET['id'], $_GET['mark_read'])) {
    $decrypted_id = encryptor('decrypt', $_GET['id']);

    if (is_numeric($decrypted_id)) {
        $stmt = $con->prepare("UPDATE boardingapplicants SET is_read = 1 WHERE id = ?");
        $stmt->bind_param("i", $decrypted_id);
        if ($stmt->execute()) {
            // Success
        } else {
            error_log("Failed to update notification: " . $stmt->error); // Log error
            echo "An error occurred. Please try again later.";
        }
        $stmt->close();
    } else {
        echo "Invalid notification ID.";
    }
} else {
    
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOARDING APPLICATION</title>
    <link rel="stylesheet" href="x.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .questionnaire .accordion-toggle {
            display: none;
        }

        .questionnaire label {
            cursor: pointer;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 5px;
            background-color: #f9f9f9;
            border: 1px solid #bdbdbd;
            position: relative;
            width: 100%;
            box-sizing: border-box;
            margin-top: 10px;
        }

        .questionnaire label:hover {
            background-color: #f5f5f5;
        }

        .questionnaire label .accordion-content-wrapper {
            display: flex;
            flex-direction: column;
            width: 100%;
        }

        .questionnaire .accordion-content {
            display: none;
            margin-top: 5px;
            padding-left: 2px;
            font-weight: normal;
            font-style: normal;
            width: 100%;
            margin-bottom: -5px;
        }

        .questionnaire .accordion-toggle:checked+label .accordion-content {
            display: block;
        }

        .questionnaire .fa-chevron-down {
            background-color: #f0f0f0;
            border-radius: 50%;
            padding: 10px;
        }

        .questionnaire .fa-chevron-up {
            background-color: #f0f0f0;
            border-radius: 50%;
            padding: 10px;
        }

        .questionnaire .accordion-toggle:checked+label .fa-chevron-up {
            display: block;
            position: absolute;
            top: 5px;
            right: 5px;
        }

        .questionnaire .accordion-toggle:checked+label .fa-chevron-down {
            display: block;
            position: absolute;
            top: 5px;
            right: 5px;
        }

        .questionnaire .accordion-toggle:not(:checked)+label .fa-chevron-down {
            display: block;
            position: absolute;
            top: 5px;
            right: 5px;
        }

        .questionnaire label i {
            margin-left: 10px;
        }

        .form-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .submitted-date {
            font-size: 0.9em;
            color: #0085dd;
            position: absolute;
            top: 100px;
            right: 40px;
        }

        .view-profile-btn {
            display: inline-flex;
            align-items: center;
            padding: 5px 10px;
            background-color: #0085dd;
            color: #f5f5f5;
            text-decoration: none;
            border-radius: 50px;
            cursor: pointer;
            margin-top: 10px;
        }

        .view-profile-btn:hover {
            background-color: #0598fa;
        }

        .social-media-link {
            color: #494949;
            text-decoration: none;
            transition: color 0.3s;
        }

        .social-media-link:hover {
            color: #0085dd;
        }

        h4+.form-section.applicant-info {
            margin-top: -20px;
        }

        .emergency-contact .form-group {
            padding-top: 20px;
        }

        .emergency-contact .form-group label,
        .emergency-contact .form-group .input {
            display: inline-block;
            padding-top: 10px;
        }

        .button-container {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
        }

        .backbtn,
        .nextbtn {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 45px;
            max-width: 150px;
            width: 100%;
            background-color: gray;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 5px;
            border: none;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 600;
        }

        .nextbtn {
            background-color: #007bda;
        }

        .nextbtn:hover {
            background-color: #0085dd;
        }

        .backbtn {
            background-color: #ff0000;
        }

        .backbtn:hover {
            background-color: #ff1d1d;
        }

        .button-container button:hover {
            opacity: 0.8;
        }
    </style>
</head>

<body>

    <div class="form-container">
        <h2>BOARDING APPLICATION</h2>
        <div class="form-header">
            <h4 class="applicant-info">APPLICANT'S INFORMATION</h4>
            <span class="submitted-date">Submitted on: Sept. 12, 2024</span>
            <a href="profilesite.html" class="view-profile-btn">
                <i class="fa fa-user"></i> View Profile
            </a>
        </div>

        <div class="form-section applicant-info">
            <div class="form-group">
                <label style="margin-top: 5px;">First Name:</label>
                <span class="input"><?php echo $first_name ?></span>
            </div>
            <div class="form-group">
                <label style="margin-top: 5px;">Middle Name:</label>
                <span class="input"><?php echo $middle_name ?></span>
            </div>
            <div class="form-group">
                <label>Last Name:</label>
                <span class="input"><?php echo $last_name ?></span>
            </div>
            <div class="form-group">
                <label>Birth Date:</label>
                <span class="input"><?php echo $birth_date ?></span>
            </div>
            <div class="form-group">
                <label>Gender:</label>
                <span class="input"><?php echo $gender ?></span>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <span class="input"><?php echo $email_request ?></span>
            </div>
            <div class="form-group">
                <label>Occupation:</label>
                <span class="input"><?php echo $occupation ?></span>
            </div>
            <div class="form-group">
                <label>Phone Number:</label>
                <span class="input"><?php echo $phone_no ?></span>
            </div>
            <div class="form-group">
                <label>Address:</label>
                <span class="input"><?php echo $address ?></span>
            </div>
            <div class="form-group">
                <label>Social Media Profile Link:</label>
                <span class="input">
                    <a href="<?php echo $social_media_link ?>" target="_blank" rel="noopener noreferrer"
                        class="social-media-link">
                        <?php echo $social_media_link ?>
                    </a>
                </span>
            </div>
        </div>
        <div class="form-section1 questionnaire">
            <div class="form-group">
                <input type="checkbox" id="q16" class="accordion-toggle">
                <label for="q16">
                    <div class="accordion-content-wrapper">
                        <span>Image of a Valid ID:</span>
                        <div class="accordion-content">
                            <a href="img/ID copy.jpg" download="ID_Image">
                                <img src="<?php echo $id_pic ?>" alt="Uploaded ID" class="id-image">
                            </a>
                        </div>
                    </div>
                    <i class="fa fa-chevron-down chevron"></i>
                    <i class="fa fa-chevron-up chevron chevron-up"></i>
                </label>
            </div>
        </div>

        <h4>PET'S INFORMATION</h4>
        <div class="form-section applicant-info">
            <div class="form-group">
                <label style="margin-top: 25px;">Name:</label>
                <span class="input"><?php echo $pet_name ?></span>
            </div>
            <div class="form-group">
                <label style="margin-top: 25px;">Weight:</label>
                <span class="input"><?php echo $weight ?>Kg</span>
            </div>
            <div class="form-group">
                <label style="margin-top: -5px;">Species:</label>
                <span class="input"><?php echo $species ?></span>
            </div>
            <div class="form-group">
                <label style="margin-top: -5px;">Age:</label>
                <span class="input"><?php echo $age ?></span>
            </div>
            <div class="form-group">
                <label style="margin-top: -5px;">Breed:</label>
                <span class="input"><?php echo $breed ?></span>
            </div>
            <div class="form-group">
                <label style="margin-top: -5px;">Gender:</label>
                <span class="input"><?php echo $pet_gender ?></span>
            </div>
        </div>
        <div class="form-section1 questionnaire">
            <div class="form-group">
                <input type="checkbox" id="q17" class="accordion-toggle">
                <label for="q17">
                    <div class="accordion-content-wrapper">
                        <span>Attached Image of the Pet:</span>
                        <div class="accordion-content">
                            <a href="<?php echo $pet_photo ?>" download="ID_Image">
                                <img src="<?php echo $pet_photo ?>" alt="Uploaded ID" class="id-image">
                            </a>
                        </div>
                    </div>
                    <i class="fa fa-chevron-down chevron"></i>
                    <i class="fa fa-chevron-up chevron chevron-up"></i>
                </label>
            </div>
        </div>

        <h4>ASSESSMENT</h4>
        <div class="form-section1 questionnaire">
            <div class="form-group">
                <input type="checkbox" id="q1" class="accordion-toggle">
                <label for="q1">
                    <div class="accordion-content-wrapper">
                        <span>Is your pet compatible with other pets?</span>
                        <div class="accordion-content">
                            <span class="input"><?php echo $compatible_with_pets ?></span>
                        </div>
                    </div>
                    <i class="fa fa-chevron-down chevron"></i>
                    <i class="fa fa-chevron-up chevron chevron-up"></i>
                </label>
            </div>

            <div class="form-group">
                <input type="checkbox" id="q2" class="accordion-toggle">
                <label for="q2">
                    <div class="accordion-content-wrapper">
                        <span>Spayed/Neutered</span>
                        <div class="accordion-content">
                            <span class="input"><?php echo $spayed_neutered ?></span>
                        </div>
                    </div>
                    <i class="fa fa-chevron-down chevron"></i>
                    <i class="fa fa-chevron-up chevron chevron-up"></i>
                </label>
            </div>

            <div class="form-group">
                <input type="checkbox" id="q5" class="accordion-toggle">
                <label for="q5">
                    <div class="accordion-content-wrapper">
                        <span>How would you describe your pet's temperament?</span>
                        <div class="accordion-content">
                            <span class="input"><?php echo $temperament ?></span>
                        </div>
                    </div>
                    <i class="fa fa-chevron-down chevron"></i>
                    <i class="fa fa-chevron-up chevron chevron-up"></i>
                </label>
            </div>

            <div class="form-group">
                <input type="checkbox" id="q9" class="accordion-toggle">
                <label for="q9">
                    <div class="accordion-content-wrapper">
                        <span>Does your pet have any known allergies?</span>
                        <div class="accordion-content">
                            <span class="input"><?php echo $known_allergies ?></span>
                        </div>
                    </div>
                    <i class="fa fa-chevron-down chevron"></i>
                    <i class="fa fa-chevron-up chevron chevron-up"></i>
                </label>
            </div>
            <div class="form-group">
                <input type="checkbox" id="q11" class="accordion-toggle">
                <label for="q11">
                    <div class="accordion-content-wrapper">
                        <span>Does your pet have any behavioral issues?
                        </span>
                        <div class="accordion-content">
                            <span class="input"><?php echo $behavioral_issues ?></span>
                        </div>
                    </div>
                    <i class="fa fa-chevron-down chevron"></i>
                    <i class="fa fa-chevron-up chevron chevron-up"></i>
                </label>
            </div>
            <div class="form-group">
                <input type="checkbox" id="q12" class="accordion-toggle">
                <label for="q12">
                    <div class="accordion-content-wrapper">
                        <span>Does your pet have any known medical conditions?</span>
                        <div class="accordion-content">
                            <span class="input"><?php echo $medical_issues ?>, <?php echo $medical_details ?></span>
                        </div>
                    </div>
                    <i class="fa fa-chevron-down chevron"></i>
                    <i class="fa fa-chevron-up chevron chevron-up"></i>
                </label>
                <div class="accordion-content">
                    <span class="input">Yes</span>
                </div>
            </div>
            <div class="form-group">
                <input type="checkbox" id="q13" class="accordion-toggle">
                <label for="q13">
                    <div class="accordion-content-wrapper">
                        <span>Is your pet currently taking any medication?</span>
                        <div class="accordion-content">
                            <span class="input"><?php echo $medication_details ?></span>
                        </div>
                    </div>
                    <i class="fa fa-chevron-down chevron"></i>
                    <i class="fa fa-chevron-up chevron chevron-up"></i>
                </label>
                <div class="accordion-content">
                    <span class="input">Yes</span>
                </div>
            </div>
            <div class="form-group">
                <input type="checkbox" id="q14" class="accordion-toggle">
                <label for="q14">
                    <div class="accordion-content-wrapper">
                        <span>Has your pet recently undergone surgery?</span>
                        <div class="accordion-content">
                            <span class="input"><?php echo $surgery_details ?></span>
                        </div>
                    </div>
                    <i class="fa fa-chevron-down chevron"></i>
                    <i class="fa fa-chevron-up chevron chevron-up"></i>
                </label>
                <div class="accordion-content">
                    <span class="input">Yes</span>
                </div>
            </div>
            <div class="form-group">
                <input type="checkbox" id="q15" class="accordion-toggle">
                <label for="q15">
                    <div class="accordion-content-wrapper">
                        <span>Pet Vaccination Record(date,type of vaccination,image)</span>
                        <div class="accordion-content">
                            <span class="input"><?php echo $vaccination_type ?>,<?php echo $vaccination_date ?></span>
                            <a href="img/certificate.webp" download="ID_Image">
                                <img src="<?php echo $vaccination_image ?>" alt="Uploaded ID" class="id-image"
                                    style="width: 500px; height: 500px;">
                            </a>
                        </div>
                    </div>
                    <i class="fa fa-chevron-down chevron"></i>
                    <i class="fa fa-chevron-up chevron chevron-up"></i>
                </label>
            </div>
        </div>
        <div class="form-section1 questionnaire">
            <div class="form-group">
                <input type="checkbox" id="q19" class="accordion-toggle">
                <label for="q19">
                    <div class="accordion-content-wrapper">
                        <span>Why do you want to board your pet?</span>
                        <div class="accordion-content">
                            <span class="input"><?php echo $reason ?></span>
                        </div>
                    </div>
                    <i class="fa fa-chevron-down chevron"></i>
                    <i class="fa fa-chevron-up chevron chevron-up"></i>
                </label>
            </div>
        </div>

        <div class="form-section1 questionnaire">
            <div class="form-group">
                <input type="checkbox" id="q21" class="accordion-toggle">
                <label for="q21">
                    <div class="accordion-content-wrapper">
                        <span>Pet Accommodation Details</span>
                        <div class="accordion-content">
                            <span class="input" style="margin-top: -5px;"><b>Room:</b></span>
                            <span style="margin-top: -5px;"><?php echo $room_type ?></span>
                            <a href="img/catio.jpg" download="ID_Image">
                                <img src="<?php echo $room_img ?>" alt="Uploaded ID" class="id-image"
                                    style="width: 500px; height: 500px;">
                            </a>
                            <span class="input" style="margin-top: 5px;"><b>Start Date:</b></span>
                            <span style="margin-top: -5px;"><?php echo $start_date ?></span>
                            <span class="input" style="margin-top: 5px;"><b>End Date:</b></span>
                            <span style="margin-top: -5px;"><?php echo $end_date ?></span>
                            <span class="input" style="margin-top: 5px;"><b>Total Price:</b></span>
                            <label style="margin-top: -5px;"><?php echo $total_price ?></label>

                        </div>
                    </div>
                    <i class="fa fa-chevron-down chevron"></i>
                    <i class="fa fa-chevron-up chevron chevron-up"></i>
                </label>
            </div>
        </div>
        <h4>EMERGENCY CONTACT</h4>
        <div class="form-section applicant-info">
            <div class="form-group">
                <label style="margin-top: 30px;">Full Name:</label>
                <span class="input"><?php echo $emergency_name ?></span>
            </div>

            <div class="form-group">
                <label>Email:</label>
                <span class="input"><?php echo $emergency_email ?></span>
            </div>
            <div class="form-group">
                <label>Relationship:</label>
                <span class="input"><?php echo $emergency_relationship ?></span>
            </div>

            <div class="form-group">
                <label>Phone Number:</label>
                <span class="input"><?php echo $emergency_number ?></span>
            </div>
        </div>
        <div class="button-container">
        <?php if ($row['status'] === 'Pending'): ?>
            <a href="declined_foster_app.php?id=<?php echo urlencode($encrypted_id); ?>&mark_read=1'" class="backbtn">
                <span class="btnText">Decline</span>
            </a>
            <a href="boarding_approved.php?id=<?php echo urlencode($encrypted_id); ?>&mark_read=1" class="nextbtn">
                <span class="btnText">Approve</span>
            </a>
            <?php else: ?>
                <p class="status-text">This application is already <strong><?php echo $row['status']; ?></strong>.</p>
            <?php endif; ?>
        </div>
      

    </div>
    </div>
</body>

</html>