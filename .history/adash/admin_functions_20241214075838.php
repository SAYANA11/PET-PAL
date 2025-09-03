<?php

// this function is to fetch the info of the admin
function admin_profile($con)
{
    $user_id = $_SESSION['user_id'];
    $encrypted_user_id = encryptor('encrypt', $user_id);

    $select_query = "
SELECT signup.email, admin_profile.full_name, admin_profile.year, admin_profile.address, 
       admin_profile.phone, admin_profile.occupation, admin_profile.bio, admin_profile.social_media, admin_profile.picture
FROM signup
JOIN admin_profile ON signup.user_id = admin_profile.aprofile_id
WHERE signup.user_id = ?";


    $stmt = $con->prepare($select_query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Initialize an array to hold user profile data
    $profile_data = [
        'full_name' => 'Not Provided',
        'year' => 'Not Provided',
        'address' => 'Not Parovided',
        'phone' => 'Not Provided',
        'email' => 'Not Provided',
        'occupation' => 'Not Provided',
        'bio' => 'Not Provided',
        'social_media' => 'Not Provided',
        'picture' => 'logo.jpg', // Default profile picture if none is provided
        'edit_link' => '<a href="aprofile_edit.php?user_id=' . urlencode($encrypted_user_id) . '" class="btn btn-primary">Edit Profile</a>',


    ];

    if ($row = $result->fetch_assoc()) {
        $profile_data['full_name'] = $row['full_name'] ?: $profile_data['full_name'];
        $profile_data['year'] = $row['year'] ?: $profile_data['year'];
        $profile_data['address'] = $row['address'] ?: $profile_data['address'];
        $profile_data['phone'] = $row['phone'] ?: $profile_data['phone'];
        $profile_data['email'] = $row['email'] ?: $profile_data['email'];
        $profile_data['occupation'] = $row['occupation'] ?: $profile_data['occupation'];
        $profile_data['bio'] = $row['bio'] ?: $profile_data['bio'];
        $profile_data['social_media'] = $row['social_media'] ?: $profile_data['social_media'];
        $profile_data['picture'] = $row['picture'] ?: $profile_data['picture']; // Get profile picture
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
