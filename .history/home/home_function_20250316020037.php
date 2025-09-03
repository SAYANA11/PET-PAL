<?php
function dog_site($con)
{
    global $con;
    $query = "SELECT * FROM pet_request WHERE status = 'post' ORDER BY RAND() LIMIT 8";
    $result_query = mysqli_query($con, $query);

    if ($result_query && mysqli_num_rows($result_query) > 0) {
        $count = 0; // Initialize a counter

        while ($row = mysqli_fetch_assoc($result_query)) {
            $post_id = $row['post_id'];
            $petName = $row['petName'];
            $pet_image_string = $row["pet_image"];
            $pet_images = explode(',', $pet_image_string);
            $first_pet_image = '../udash/pet_images/' . trim($pet_images[0]);
            $encrypted_post_id = encryptor('encrypt', $post_id);

            echo "
            <div class='animal-box'>
                <img src='$first_pet_image' alt='Animal' class='animal-pic'>
                <a href='animal_adoption.php?post_id=" . urlencode($encrypted_post_id) . "' class='more-animals-button'>$petName</a>
            </div>";

            $count++;

            // Check if 4 items have been displayed
            if ($count % 4 == 0) {
                echo "</div><div class='pet-images'>"; // Close and open a new pet-images div
            }
        }
    } else {
        echo "No Dogs Available";
    }
}



?>

<?php
include('../login/encryptor.php');
function post_content($con)
{
    global $con;

    if (isset($_GET['post_id'])) {
        $encrypted_post_id = $_GET['post_id'];

        // Decrypt the post_id
        $post_id = encryptor('decrypt', $encrypted_post_id);

        // Check if decryption was successful
        if ($post_id) {
            // Query to join pet_request with user_profile to fetch the profile picture
            $query = "
                SELECT pet_request.*, user_profile.picture, user_profile.full_name
                FROM pet_request 
                JOIN user_profile 
                ON pet_request.user_id = user_profile.user_id 
                WHERE pet_request.post_id = '$post_id'
            ";

            $result_query = mysqli_query($con, $query);

            if ($result_query && mysqli_num_rows($result_query) > 0) {
                // Fetch the result as an associative array
                $row = mysqli_fetch_assoc($result_query);
                $full_name = $row['full_name'];
                $user_id = $row['user_id'];
                $post_id = $row['post_id'];
                $petName = $row['petName'];
                $pet_breed = $row['pet_breed'];
                $pet_images_string = $row['pet_image']; // This contains the comma-separated image names
                $pet_images = explode(',', $pet_images_string); // Convert the string into an array of image names
                $pet_age = $row['pet_age'];
                $pet_weight = $row['pet_weight'];
                $pet_gender = $row['pet_gender'];
                $pet_health = $row['pet_health'];
                $pet_description = $row['pet_description'];
                $user_picture = "../udash/profile_pic/" . $row['picture']; // Profile picture of the user

                // HTML structure for the container and images
                echo "<div class='container'>
                    <a href='#' class='arrow-left'>&#8249;</a>
                    <div class='image-group'>";

                // Loop through the pet images and display them
                foreach ($pet_images as $index => $image) {
                    $pet_image_path = '../udash/pet_images/' . trim($image); // Correct the image path
                    echo "<img class='image-above' src='$pet_image_path' alt='Pet Image' data-index='$index' style='display: none;'>";
                }

                echo "</div>
                    <a href='#' class='arrow-right'>&#8250;</a>
                </div>";

                // Additional pet information and adoption options
                echo "<div class='white-container'>
                    <h1>$petName</h1>
                    <h0><a href='puspin-cats-and-kittens.html'>$pet_breed</a> •</h0>
                    <hr>
                    <h0>$pet_age • $pet_gender • $pet_weight</h0>
                    <hr>
                    <h2>About</h2>
                    <h4>CHARACTERISTICS</h4>
                    <p>Affectionate, Playful, Loves kisses, Curious</p>
                    <h4>HEALTH</h4>
                    <p>$pet_health.</p>
                    <h4>GOOD IN A HOME WITH</h4>
                    <p>Other cats, dogs, children.</p>
                    <h2>Meet $petName</h2>
                    <p>$pet_description.</p>
                    <hr>
                    <h4>OWNER:</h4>
                    <img src='$user_picture' class='rounded-circle mb-3' alt='User Picture' width='60' height='60'>
                    <div class='profile-link'>
                        <a href='profilesite.php?post_id=" . urlencode($encrypted_post_id) . "'>$full_name</a>
                    </div>
                    <div class='adopt-container'>
                        <div class='top-content'>
                          <img src='$pet_image_path' alt='Adoptable Pet' class='adopt-image' style='width: 420px; height: 230px; border-radius: 10px;'>
                        </div>
                        <div class='pets-content'>
                            <h3>Considering $petName for Adoption?</h3>
                        </div>
                        <a href='af_p1.php?post_id=" . urlencode($encrypted_post_id) . "' class='get-button'>ADOPT</a>
                    </div>
                    <div class='adopt-container2'>
                        <div class='top-content2'>
                            <img src='img/dogf8.jpg' alt='Adoptable Pet' class='adopt-image2'>
                        </div>
                        <div class='pets-content2'>
                            <h3>There are <strong>FOSTER</strong> pets that are available in the shelter!</h3>
                        </div>
                        <a href='fostersite.html' class='get-button2'>CHECK IT OUT!</a>
                    </div>
                </div>";

                // JavaScript to implement the carousel functionality
                echo "<script>
                    let currentIndex = 0; // Start with the first image
                    const images = document.querySelectorAll('.image-above'); // Get all images
                    const totalImages = images.length;

                    // Function to show the image at a given index
                    function showImage(index) {
                        // Hide all images
                        images.forEach(image => image.style.display = 'none');
                        
                        // Show the image at the current index
                        images[index].style.display = 'block';
                    }

                    // Show the first image on page load
                    showImage(currentIndex);

                    // Handle the left arrow click (previous image)
                    document.querySelector('.arrow-left').addEventListener('click', function() {
                        // Move to the previous image
                        currentIndex = (currentIndex - 1 + totalImages) % totalImages; // Wrap around if necessary
                        showImage(currentIndex);
                    });

                    // Handle the right arrow click (next image)
                    document.querySelector('.arrow-right').addEventListener('click', function() {
                        // Move to the next image
                        currentIndex = (currentIndex + 1) % totalImages; // Wrap around if necessary
                        showImage(currentIndex);
                    });
                </script>";
            } else {
                // Handle no pet found case
                echo "No pet found with this ID.";
            }
        } else {
            // Handle invalid post_id or decryption failure
            echo "Invalid post ID.";
        }
    }
}










function adopt_cat_site($con, $offset, $total_post_display)
{
    $query = "SELECT * FROM pet_request WHERE status = 'post' LIMIT $offset, $total_post_display ";
    $result_query = mysqli_query($con, $query);

    if ($result_query && mysqli_num_rows($result_query) > 0) {
        $count = 0; // Initialize a counter

        echo "<div class='pet-images'>"; // Start the first pet-images div

        while ($row = mysqli_fetch_assoc($result_query)) {
            $post_id = $row['post_id'];
            $petName = $row['petName'];
            $pet_image = "../udash/pet_images/" . $row['pet_image'];
            $encrypted_post_id = encryptor('encrypt', $post_id);

            echo "
                <div class='animal-box'>
                    <img src='{$pet_image}' alt='Animal' class='animal-pic'>
                    <div class='heart-button'><i class='bx bx-heart'></i></div>
                    <a href='cat_adoption.html?id={$encrypted_post_id}' class='more-animals-button'>{$petName}</a>
                </div>
            ";

            $count++;

            // Check if 4 items have been displayed
            if ($count % 3 == 0) {
                echo "</div><div class='pet-images'>"; // Close and start a new pet-images div
            }
        }

        echo "</div>"; // Close the last pet-images div
    } else {
        echo "<p>No cats available for adoption.</p>"; // Proper error message
    }
}



function recent_visits($con) {
    // Check if 'recent_visits' session is set and contains data
    if (isset($_SESSION['recent_visits']) && count($_SESSION['recent_visits']) > 0) {
        foreach ($_SESSION['recent_visits'] as $recent_pet) {
            // Check if 'pet_action' exists in $recent_pet
            if (isset($recent_pet['pet_action'])) {
                // Debugging pet_action (you can remove this after testing)
                // echo "<pre>";
                // var_dump($recent_pet['pet_action']);
                // echo "</pre>";

                $encrypted_post_id = encryptor('encrypt', $recent_pet['post_id']);
                $pet_image_path = "../udash/pet_images/" . trim(explode(',', $recent_pet['pet_image'])[0]);

                // Trim any extra spaces in pet_action
                $pet_action = trim($recent_pet['pet_action']);

                // Correct action page logic
                $actionPage = '#'; // Default if no valid action is found
                switch ($pet_action) {
                    case 'Adoption':
                        $actionPage = 'animal_adoption.php';
                        break;
                    case 'Foster':
                        $actionPage = 'animal_foster.php';
                        break;
                    case 'Breeding':
                        $actionPage = 'animal_breeding.php';
                        break;
                    default:
                        $actionPage = '#'; // Default action if not found
                }

                echo "<div class='animal-box'>
                        <img src='$pet_image_path' alt='Animal' class='animal-pic'>
                        <a href='$actionPage?post_id=" . urlencode($encrypted_post_id) . "' 
                           class='more-animals-button'>" . htmlspecialchars($recent_pet['petName']) . "</a>
                      </div>";
            } else {
                echo "<p>No pet action found for this pet.</p>";
            }
        }
    } else {
        echo "<p>No recently viewed pets yet. Browse and view pets to see them here!</p>";
    }
}
?>



?>