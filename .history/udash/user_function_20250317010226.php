<?php
// Include necessary config
include('../config/config.php');
include('../login/encryptor.php');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Function to fetch user profile data
function user_profile($con)
{

    $user_id = $_SESSION['user_id'];
    $encrypted_user_id = encryptor('encrypt', $user_id);

    $select_query = "
    SELECT signup.email, signup.first_name, signup.middle_name, signup.last_name, 
           user_profile.full_name, user_profile.age, user_profile.gender, 
           user_profile.address, user_profile.phone, user_profile.occupation,
           user_profile.bio, user_profile.social_media, user_profile.picture, 
           user_profile.city_text, user_profile.barangay_text
    FROM signup
    JOIN user_profile ON signup.user_id = user_profile.user_id
    WHERE signup.user_id = ?";

    $stmt = $con->prepare($select_query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Initialize an array to hold user profile data
    $profile_data = [
        'first_name' => 'Not Provided',
        'middle_name' => 'Not Provided',
        'last_name' => 'Not Provided',
        'full_name' => 'Not Provided',
        'age' => 'Not Provided',
        'gender' => 'Not Provided',
        'address' => 'Not Provided',
        'phone' => 'Not Provided',
        'email' => 'Not Provided',
        'occupation' => 'Not Provided',
        'bio' => 'Not Provided',
        'social_media' => 'Not Provided',
        'city_text' => 'Not Provided',
        'barangay_text' => 'Not Provided',
        'profile_pic' => 'profile.png',
        'edit_link' => ($_SESSION['user_id'] == 1)
            ? '<a href="../adash/aprofile_edit.php?user_id=' . urlencode($encrypted_user_id) . '" class="btn btn-primary">Edit Profile</a>'
            : '<a href="profile_edit.php?user_id=' . urlencode($encrypted_user_id) . '" class="btn btn-primary">Edit Profile</a>',

    ];

    if ($row = $result->fetch_assoc()) {
        $profile_data['first_name'] = $row['first_name'] ?: $profile_data['first_name'];
        $profile_data['middle_name'] = $row['middle_name'] ?: $profile_data['middle_name'];
        $profile_data['last_name'] = $row['last_name'] ?: $profile_data['last_name'];
        $profile_data['full_name'] = $row['full_name'] ?: $profile_data['full_name'];
        $profile_data['age'] = $row['age'] ?: $profile_data['age'];
        $profile_data['gender'] = $row['gender'] ?: $profile_data['gender'];
        $profile_data['phone'] = $row['phone'] ?: $profile_data['phone'];
        $profile_data['email'] = $row['email'] ?: $profile_data['email'];
        $profile_data['occupation'] = $row['occupation'] ?: $profile_data['occupation'];
        $profile_data['bio'] = $row['bio'] ?: $profile_data['bio'];
        $profile_data['social_media'] = $row['social_media'] ?: $profile_data['social_media'];
        $profile_data['city_text'] = $row['city_text'] ?: $profile_data['city_text'];
        $profile_data['barangay_text'] = $row['barangay_text'] ?: $profile_data['barangay_text'];
        $profile_data['picture'] = $row['picture'];
    }
    $stmt->close();

    return $profile_data; // Return the profile data array
}












function mypost($con)
{

    $user_id = $_SESSION['user_id'];
    $pet_action = isset($_GET['pet_action']) ? $_GET['pet_action'] : 'all';

    // Execute the query to fetch data based on email
    $query = "SELECT * FROM pet_request WHERE user_id = '$user_id' ";
    if ($pet_action !== 'all') {
        $query .= " AND pet_action = '$pet_action'";
    }
    $result = mysqli_query($con, $query);

    // Check if the query executed successfully
    if ($result) {
        // Check if at least one row was fetched
        if (mysqli_num_rows($result) > 0) {
            // Loop through each row
            echo '<div class="d-flex justify-content-start flex-row flex-wrap" style="gap: 1rem;">';
            while ($row = mysqli_fetch_assoc($result)) {
                // Access data from each row
                $post_id = $row['post_id'];
                $petName = $row['petName'];
                $pet_breed = $row['pet_breed'];
                $pet_image = "pet_images/" . $row['pet_image'];

                $encrypted_post_id = encryptor('encrypt', $post_id);
                // Output the fetched data
                echo "
          <hr>
          <div id='petProfiles'>
              <div class='row'>
            <div class='col-md-4 mb-4'>
                    <div class='card' style='width: 18rem;'>
                          <img src='$pet_image' class='card-img-top' alt='Pet 1'>
                          <div class='card-body'>
                              <h5 class='card-title'>$petName</h5>
                              <p class='card-text'>$pet_breed</p>
                         <a href='mypostcontent.php?post_id=" . urlencode($encrypted_post_id) . "' class='btn customize-btn'>View Profile</a>
                          </div>
                      </div>
                  </div>
                  <!-- Add more pet profiles here -->
              </div>
          </div>

";
            }
        } else {
            echo "No post Found";
        }
    } else {
        // Handle query execution error
        echo "Error: " . mysqli_error($con);
    }
}






?>