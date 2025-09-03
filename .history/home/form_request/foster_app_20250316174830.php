<?php
session_start();
include('../../config/config.php');
include('../../login/encryptor.php');

// if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
//     header("Location: ../../login/login.php");  // Redirect to login page
//     exit();
// }
// Decrypt the user_id
if (isset($_GET['id'])) {
    $encrypted_id = $_GET['id'];
    $id = encryptor('decrypt', $encrypted_id);
}
if ($id) {
    $id = mysqli_real_escape_string($con, $id);

    $select_query = "SELECT * FROM fosterapplication WHERE id = $id";
    $result_query = mysqli_query($con, $select_query);

    if ($result_query) {
        if (mysqli_num_rows($result_query) > 0) {
            $row = mysqli_fetch_assoc($result_query);
            $first_name = $row['first_name'];
            $middle_name = $row['middle_name'];
            $last_name = $row['last_name'];
            $birth_date = $row['birth_date'];
            $gender = $row['gender'];
            $address = $row['address'];
            $email_request = $row['email'];
            $phone_number = $row['phone_number'];
            $occupation = $row['occupation'];
            $social_media = $row['social_media'];
            $building_type = $row['building_type'];
            $id_pic = "../../home/" . $row["valid_id"];

            $fostered = $row['fostered'];
            $currently_have_pets = $row['currently_have_pets'];
            $allergic = $row['allergic'];
            $behavioral_issues = $row['behavioral_issues'];
            $special_needs = $row['special_needs'];
            $financial_responsibility = $row['financial_responsibility'];
            $people_in_house = $row['people_in_house'];
            $reason_for_fostering = $row['reason_for_fostering'];
            $emergency_name = $row['emergency_name'];
            $emergency_middlename = $row['emergency_middlename'];
            $emergency_lastname = $row['emergency_lastname'];
            $emergency_gender = $row['emergency_gender'];
            $emergency_relationship = $row['emergency_relationship'];
            $emergency_number = $row['emergency_number'];
            $pickup_date = $row['pickup_date'];
            $end_date = $row['end_date'];
            $date = $row['created_at'];
            $formatted_date = date("g:i A, M j, Y", strtotime($date));
            $encrypted_id = encryptor('encrypt', $id);

        }
    }
}
// Calculate foster days in PHP
if (!empty($pickup_date) && !empty($end_date)) {
    $pickup_date_obj = new DateTime($pickup_date);
    $end_date_obj = new DateTime($end_date);

    if ($end_date_obj >= $pickup_date_obj) {
        $foster_days = $end_date_obj->diff($pickup_date_obj)->days . " days";
    } else {
        $foster_days = "0 days";
    }
} else {
    $foster_days = "0 days";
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
        $update_query = "UPDATE fosterapplication SET status = '$status' WHERE id = $id";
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
        $stmt = $con->prepare("UPDATE fosterapplication SET is_read = 1 WHERE id = ?");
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
    <title>FOSTER APPLICATION</title>
    <link rel="stylesheet" href="../x.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background-color: #1f618d;
        }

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
            pointer-events: auto;
            z-index: 10;
            position: relative;
            font-size: 20px;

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
            background-color: #0085dd;
        }

        .nextbtn:hover {
            background-color: #007bda;
        }

        .backbtn {
            background-color: #ff1d1d;
        }

        .backbtn:hover {
            background-color: #ff0000;
        }

        .button-container button:hover {
            opacity: 0.8;
        }

        .form-group label,
        .form-group span.input {
            color: #1c2833;
        }
    </style>
</head>

<body>
    <div class="form-container">
        <h2 style="color: black;">FOSTER APPLICATION</h2>
        <div class="form-header">
            <h4 style="color: black;" class="applicant-info">APPLICANT'S INFORMATION</h4>
            <span class="submitted-date">Submitted on: <?php echo $formatted_date ?></span>
            <button onclick="history.back()" class="view-profile-btn">
                <i class="fa fa-user"></i>Go Back
            </button>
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
                <span class="input">j<?php echo $email_request ?></span>
            </div>
            <div class="form-group">
                <label>Occupation:</label>
                <span class="input"><?php echo $occupation ?></span>
            </div>
            <div class="form-group">
                <label>Phone Number:</label>
                <span class="input"><?php echo $phone_number ?></span>
            </div>
            <div class="form-group">
                <label>Address:</label>
                <span class="input"><?php echo $address ?></span>
            </div>
            <div class="form-group">
                <label>Social Media Profile Link:</label>
                <span class="input">
                    <a href="<?php echo $social_media ?>" target="_blank" rel="noopener noreferrer"
                        class="social-media-link">
                        <?php echo $social_media ?>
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
                            <a href="<?php echo $id_pic ?>" download="ID_Image">
                                <img src="<?php echo $id_pic ?>" alt="Uploaded ID" class="id-image">
                            </a>
                        </div>
                    </div>
                    <i class="fa fa-chevron-down chevron"></i>
                    <i class="fa fa-chevron-up chevron chevron-up"></i>
                </label>
            </div>
        </div>

        <h4 style="color: black;">QUESTIONNAIRE</h4>
        <div class="form-section1 questionnaire">
            <div class="form-group">
                <input type="checkbox" id="q1" class="accordion-toggle">
                <label for="q1">
                    <div class="accordion-content-wrapper">
                        <span>What type of building do you live in?</span>
                        <div class="accordion-content">
                            <span class="input"><?php echo $building_type ?></span>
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
                        <span>How many people are do you live with?</span>
                        <div class="accordion-content">
                            <span class="input"><?php echo $people_in_house ?></span>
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
                        <span>How long can you foster this pet?</span>
                        <div class="accordion-content">
                            <span class="input" id="foster-days"></span>
                        </div>
                    </div>
                    <i class="fa fa-chevron-down chevron"></i>
                    <i class="fa fa-chevron-up chevron chevron-up"></i>
                </label>
            </div>

            <script>
                // Get the pick_up_date and end_date from PHP and pass them to JavaScript
                var pickupDate = "<?php echo $pickup_date; ?>";  // Retrieved from database
                var endDate = "<?php echo $end_date; ?>";        // Retrieved from database

                function calculateFosterDays(pickupDate, endDate) {
                    // Convert string dates to Date objects
                    var pickupDateObj = new Date(pickupDate);
                    var endDateObj = new Date(endDate);

                    // Check if the end date is later than or equal to the pickup date
                    if (endDateObj >= pickupDateObj) {
                        // Calculate the difference in days
                        var timeDiff = endDateObj - pickupDateObj;
                        var days = timeDiff / (1000 * 3600 * 24); // Convert milliseconds to days
                        return days + " days";
                    } else {
                        return "0 days";  // Invalid date range
                    }
                }

                // Calculate and display the foster days
                var fosterDays = calculateFosterDays(pickupDate, endDate);
                document.getElementById("foster-days").textContent = fosterDays;
            </script>

            <div class="form-group">
                <input type="checkbox" id="q9" class="accordion-toggle">
                <label for="q9">
                    <div class="accordion-content-wrapper">
                        <span>Do you currently have any pets?</span>
                        <div class="accordion-content">
                            <span class="input">Yes, Cat, Siamese</span>
                        </div>
                    </div>
                    <i class="fa fa-chevron-down chevron"></i>
                    <i class="fa fa-chevron-up chevron chevron-up"></i>
                </label>
            </div>

            <div class="form-group">
                <input type="checkbox" id="q10" class="accordion-toggle">
                <label for="q10">
                    <div class="accordion-content-wrapper">
                        <span>Have you ever fostered a pet before?</span>
                        <div class="accordion-content">
                            <span class="input">Yes, Cat, Domestic Shorthair</span>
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
                <input type="checkbox" id="q11" class="accordion-toggle">
                <label for="q11">
                    <div class="accordion-content-wrapper">
                        <span>Are any members of your household allergic to animals?
                        </span>
                        <div class="accordion-content">
                            <span class="input">Yes</span>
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
                        <span>Are you willing to foster pets with behavioral issues?</span>
                        <div class="accordion-content">
                            <span class="input">Yes</span>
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
                        <span>Are you willing to foster pets with special needs or medical conditions?</span>
                        <div class="accordion-content">
                            <span class="input">Yes</span>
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
                        <span>Are you ready for the financial responsibility, including food and medical
                            expenses?</span>
                        <div class="accordion-content">
                            <span class="input">Yes</span>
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
                        <span> Why do you want to foster this pet?</span>
                        <div class="accordion-content">
                            <span class="input">I love animals and want to provide a caring home for a pet in
                                need.</span>
                        </div>
                    </div>
                    <i class="fa fa-chevron-down chevron"></i>
                    <i class="fa fa-chevron-up chevron chevron-up"></i>
                </label>
            </div>
        </div>

        <h4 style="color: black;">EMERGENCY CONTACT</h4>
        <div class="form-section applicant-info">
            <div class="form-group">
                <label style="margin-top: 30px;">First Name:</label>
                <span class="input">Mj</span>
            </div>
            <div class="form-group">
                <label style="margin-top: 30px;">Middle Name:</label>
                <span class="input">Canoy</span>
            </div>
            <div class="form-group">
                <label>Last Name:</label>
                <span class="input">Paula</span>
            </div>
            <div class="form-group">
                <label>Gender:</label>
                <span class="input">Female</span>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <span class="input">MjPalen123@example.com</span>
            </div>
            <div class="form-group">
                <label>Relationship:</label>
                <span class="input">Friend</span>
            </div>

            <div class="form-group">
                <label>Phone Number:</label>
                <span class="input">09019283745</span>
            </div>
            <div class="form-group">
                <label>Address:</label>
                <span class="input">123 Main St, Tetuan, Zamboanga City</span>
            </div>
        </div>
        <div class="button-container">
            <?php if ($row['status'] === 'Pending'): ?>
                <a href="adoption_declined-app.php?id=<?php echo urlencode($encrypted_id); ?>" class="backbtn">
                    <span class="btnText">Decline</span>
                </a>
                <a href="adoption_approved_application.php?id=<?php echo urlencode($encrypted_id); ?>" class="nextbtn">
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