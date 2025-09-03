<?php
// Include necessary config
include('../config/config.php');
include('../login/encryptor.php');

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
           user_profile.city_text, user_profile.barangay_text,user_profile.street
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
        'street' => 'street',
        'edit_link' => '<a href="aprofile_edit.php?user_id=' . urlencode($encrypted_user_id) . '" class="btn btn-primary">Edit Profile</a>',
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
        $profile_data['street'] = $row['street'] ?: $profile_data['street'];
        $profile_data['picture'] = $row['picture'];
    }
    $stmt->close();

    return $profile_data; // Return the profile data array
}





?>
<?php

// this function is to fetch who sent a request for adoption
function adoption_notif($con)
{
    global $con;
    $select_query = "SELECT * FROM adoptionapplication";
    $result_query = mysqli_query($con, $select_query);

    // Check if the query was successful
    if ($result_query) {
        while ($row = mysqli_fetch_assoc($result_query)) {
            $id = $row["id"];
            $first_name = $row["first_name"];
            $last_name = $row["last_name"];


            echo "  
            <p><strong>$first_name $last_name</strong> wants to adopt your pet!</p>
                  <a href='form_request/adoption_app.php?id=$id' class='view-request-button'>View Request</a>
               ";
        }
    } else {
        // Handle query error
        echo "Error: " . mysqli_error($con);
    }
}




// this is for admin review posted post and unpost section



// my pet post section to ditto display mga pet na add pero dih pa posted 
