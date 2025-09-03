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

    $select_query = "
    SELECT aa.*, up.user_id, pr.pet_image, petName
    FROM adoptionapplication aa
    JOIN user_profile up ON aa.user_id = up.user_id
    JOIN pet_request pr ON pr.post_id = aa.post_id
    WHERE aa.id = $id
";
    $result_query = mysqli_query($con, $select_query);

    if ($result_query) {
        if (mysqli_num_rows($result_query) > 0) {
            $row = mysqli_fetch_assoc($result_query);
            $id = $row['id'];
            $user_id = $row['user_id'];
            $first_name = $row["first_name"];
            $middle_name = $row["middle_name"];
            $last_name = $row["last_name"];
            $birth_date = $row["birth_date"];
            $gender = $row["gender"];
            $email_request = $row["email_request"];
            $occupation = $row["occupation"];
            $phone_no = $row["phone_no"];
            $address = $row["address"];
            $social_media_link = $row["social_media_link"];
            $id_pic = "../../home/appform/" . $row["id_pic"];
            $building_type = $row["building_type"];
            $emergency_gender = $row["emergency_gender"];
            $number_people = $row["number_people"];
            $rent = $row["rent"];
            $allergic = $row["allergic"];
            $preventive_treatments = $row["preventive_treatments"];
            $care_responsible = $row["care_responsible"];
            $pet_question = $row["pet_question"];
            $pet_past = $row["pet_past"];
            $invest = $row["invest"];
            $veterinary = $row["veterinary"];
            $why_adopt = $row["why_adopt"];
            $emergency_name = $row['emergency_name'];
            $emergency_middlename = $row['emergency_middlename'];
            $emergency_lastname = $row['emergency_lastname'];
            $emergency_number = $row['emergency_number'];
            $emergency_address = $row['emergency_address'];
            $emergency_relationship = $row['emergency_relationship'];
            $email = $row["email"];
            $post_id = $row["post_id"];
            $pet_image = "../../udash/pet_images/" .  $row["pet_image"];
            $pet_name = $row["petName"];
            $date = $row['created_at'];
            $formatted_date = date("g:i A, M j, Y", strtotime($date));
            $encrypted_id = encryptor('encrypt', $id);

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
        $update_query = "UPDATE adoptionapplication SET status = '$status' WHERE id = $id";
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
        $stmt = $con->prepare("UPDATE adoptionapplication SET is_read = 1 WHERE id = ?");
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
<link rel="stylesheet" href="../xs.css">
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
        <h2 style="color: black;">ADOPTION APPLICATION</h2>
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
                <span class="input"><?php echo $email ?></span>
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
        <div class="form-section1 questionnaire">
            <div class="form-group">
                <input type="checkbox" id="q17" class="accordion-toggle">
                <label for="q17">
                    <div class="accordion-content-wrapper">
                        <span>Image Pet of:  <?php echo $pet_name ?></span>
                        <div class="accordion-content">
                            <a href="img/ID copy.jpg" download="ID_Image">
                                <img src="<?php echo $pet_image ?>" alt="pet image " class="id-image">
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
                            <span class="input">House</span>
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
                            <span class="input"><?php echo $number_people ?></span>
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
                        <span>Aside from you,who will be responsible for taking care of your pet?</span>
                        <div class="accordion-content">
                            <span class="input"><?php echo $care_responsible ?></span>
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
                        <span>Do you currently have any pets?</span>
                        <div class="accordion-content">
                            <span class="input"><?php echo $pet_question ?></span>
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
                        <span>Have you had pets in the past?</span>
                        <div class="accordion-content">
                            <span class="input"><?php echo $pet_past ?></span>
                        </div>
                    </div>
                    <i class="fa fa-chevron-down chevron"></i>
                    <i class="fa fa-chevron-up chevron chevron-up"></i>
                </label>
                <div class="accordion-content">
                    <span>Are any members of your household allergic to animals?
                    </span>
                    <div class="accordion-content">
                        <span class="input"><?php echo $allergic ?></span>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <input type="checkbox" id="q11" class="accordion-toggle">
                <label for="q11">
                    <div class="accordion-content-wrapper">
                        <span>Are you willing to provide veterinary care for your pet, including routine
                            vaccinations?</span>
                        <div class="accordion-content">
                            <span class="input"><?php echo $veterinary ?></span>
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
                        <span>Are you willing to provide preventive treatments for your pet, such as flea and tick
                            control?</span>
                        <div class="accordion-content">
                            <span class="input"><?php echo $preventive_treatments ?></span>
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
                        <span>Are you willing to invest time and money in training if needed?</span>
                        <div class="accordion-content">
                            <span class="input"><?php echo $invest ?></span>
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
                        <span> Why do you want to adopt this pet?</span>
                        <div class="accordion-content">
                            <span class="input"><?php echo $why_adopt ?>.</span>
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
                <span class="input"><?php echo $emergency_name ?></span>
            </div>
            <div class="form-group">
                <label style="margin-top: 30px;">Middle Name:</label>
                <span class="input"><?php echo $emergency_middlename ?></span>
            </div>
            <div class="form-group">
                <label>Last Name:</label>
                <span class="input"><?php echo $emergency_lastname ?></span>
            </div>
            <div class="form-group">
                <label>Gender:</label>
                <span class="input"><?php echo $emergency_gender ?></span>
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