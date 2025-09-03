<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit();
}
// Check if the session variable for recent visits exists
if (isset($_SESSION['recent_visits'])) {
    // Dump the session data for recent visits
    var_dump($_SESSION['recent_visits']);
} else {
    echo "No recent visits stored in the session.";
}
$user_id = $_SESSION['user_id']; // Retrieve user_id from session
include('../config/config.php');
include('../login/encryptor.php');
// new visits 

// Function to fetch recommended pets based on pet_breed or pet_species
function getRecommendations($con, $recentVisits)
{
    if (empty($recentVisits)) {
        return [];
    }

    // Get the most recently viewed pet's details
    $lastVisit = reset($recentVisits); // First item in the array
    $lastBreed = $lastVisit['pet_breed'];
    $lastSpecies = $lastVisit['pet_species'];
    $lastAction = $lastVisit['pet_action'];

    // Get an array of post_ids from recent visits
    $recentPostIds = array_map(function ($pet) {
        return $pet['post_id'];
    }, $recentVisits);

    // Prepare the IN clause with the post_ids from recent visits
    $placeholders = implode(',', array_fill(0, count($recentPostIds), '?'));

    // Query for pets matching either breed, species, action, and prioritized by recent visit posts
    $query = "
        SELECT * 
        FROM pet_request 
        WHERE (pet_breed = ? OR pet_species = ? OR pet_action = ?) 
        AND status = 'post' 
        AND post_id IN ($placeholders)
        ORDER BY FIELD(post_id, $placeholders) 
        LIMIT 4";

    // Prepare and execute the statement
    $stmt = $con->prepare($query);
    $stmt->bind_param('sss' . str_repeat('i', count($recentPostIds)), $lastBreed, $lastSpecies, $lastAction, ...$recentPostIds);
    $stmt->execute();
    $result = $stmt->get_result();

    // Collect recommended pets with dynamic links
    $recommendations = [];
    while ($row = $result->fetch_assoc()) {
        // Dynamically set the link based on pet action
        $petAction = $row['pet_action'];
        $link = '';

        // Determine the link based on pet action
        if ($petAction === 'Foster') {
            $link = 'animal_foster.php?post_id=' . urlencode(encryptor('encrypt', $row['post_id']));
        } elseif ($petAction === 'Adoption') {
            $link = 'animal_adoption.php?post_id=' . urlencode(encryptor('encrypt', $row['post_id']));
        } elseif ($petAction === 'Breeding') {
            $link = 'animal_breeding.php?post_id=' . urlencode(encryptor('encrypt', $row['post_id']));
        } else {
            $link = '#'; // Default link if the action doesn't match
        }

        // Add pet details with the dynamic link
        $recommendations[] = [
            'post_id' => $row['post_id'],
            'petName' => $row['petName'],
            'pet_action' => $row['pet_action'],
            'pet_image' => '../udash/pet_images/' . explode(',', $row['pet_image'])[0],
            'link' => $link,  // Store the link dynamically
        ];
    }

    return $recommendations;
}

// Function to display available dogs
function home_site($con)
{
    $user_id = $_SESSION['user_id'];

    // Fetch user preferences from the `signup` table
    $query = "
        SELECT pet_type, breeds, characteristics 
        FROM signup 
        WHERE user_id = ?";

    $stmt = $con->prepare($query);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $userPreferences = $result->fetch_assoc();

    if ($userPreferences) {
        $petType = $userPreferences['pet_type'];
        $breeds = $userPreferences['breeds'];
        $characteristics = $userPreferences['characteristics'];

        // Query to get pets matching either user preferences and status 'Adoption'
        $query = "
        SELECT * 
        FROM pet_request 
        WHERE 
            user_id != ? AND
            (pet_species = ? OR FIND_IN_SET(pet_breed, ?) > 0 OR FIND_IN_SET(pet_characteristics, ?) > 0) 
            AND pet_action = 'Adoption'
        ORDER BY RAND() 
        LIMIT 8";

        $stmt = $con->prepare($query);
        $stmt->bind_param('ssss', $user_id, $petType, $breeds, $characteristics);
        $stmt->execute();
        $result_query = $stmt->get_result();

        if ($result_query && mysqli_num_rows($result_query) > 0) {
            $count = 0;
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
                if ($count % 4 == 0) {
                    echo "</div><div class='pet-images'>";
                }
            }
        } else {
            echo "No matching pets available for adoption based on your preferences.";
        }
    } else {
        echo "No user preferences found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | PetPal</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        .box {
            align-items: center;
            background-color: rgba(255, 255, 255, 0.795);
            border: 1px solid #d2d1d3;
            border-radius: 10px;
            box-shadow: 0 4px 4px rgba(0, 0, 0, .05);
            box-sizing: border-box;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            font-size: 24px;
            gap: 16px;
            height: 200px;
            justify-content: center;
            padding: 10px;
            text-decoration: none;
            width: 200px;

        }

        .background-container {
            height: 95vh;
            background: url(nom.jpg);
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            padding: 20px;
            margin: 0 auto;
            max-width: 1500px;
        }
    </style>
</head>

<body>
    <?php include('nav.php'); ?>

    <div class="background-container">
        <div class="box-container">
            <a href="adopsite_other.php" class="box">
                <i class="fas fa-hand-holding-heart icon-large"></i>
                <span class="icon-label">Adopt</span>
            </a>
            <a href="fostersite.php" class="box">
                <i class="fas fa-house icon-large"></i>
                <span class="icon-label">Foster</span>
            </a>
            <a href="boardingsite.php" class="box">
                <i class="fas fa-hotel icon-large"></i>
                <span class="icon-label">Boarding</span>
            </a>
            <a href="breedingsite.php" class="box">
                <i class="fas fa-paw icon-large"></i>
                <span class="icon-label">Breeding</span>
            </a>
        </div>
    </div>

    <div class="pets-available">
        <h2>Find Your Pet!</h2>
        <div class="pet-images">
            <?php home_site($con); ?>
        </div>

        <h2>Recently Visit</h2>
        <div class="pet-images">
        <?php
    if (isset($_SESSION['recent_visits']) && count($_SESSION['recent_visits']) > 0) {
        foreach ($_SESSION['recent_visits'] as $recent_pet) {
            // Prepare the encrypted post_id for the link
            $encrypted_post_id = encryptor('encrypt', $recent_pet['post_id']);
            $pet_image_path = "../udash/pet_images/" . trim(explode(',', $recent_pet['pet_image'])[0]);

            // Determine the link based on pet action
            $pet_action = $recent_pet['pet_action'];
            switch ($pet_action) {
                case 'Adoption':
                    $link = 'animal_adoption.php?post_id=' . urlencode($encrypted_post_id);
                    break;
                case 'Foster':
                    $link = 'animal_foster.php?post_id=' . urlencode($encrypted_post_id);
                    break;
                case 'Breeding':
                    $link = 'animal_breeding.php?post_id=' . urlencode($encrypted_post_id);
                    break;
                default:
                    $link = '#'; // Default link if the action doesn't match
                    break;
            }

            // Output the HTML for the pet
            echo "<div class='animal-box'>
                    <img src='$pet_image_path' alt='Animal' class='animal-pic'>
                    <a href='$link' class='more-animals-button'>" . htmlspecialchars($recent_pet['petName']) . "</a>
                  </div>";
        }
    } else {
        echo "<p>No recently viewed pets yet. Browse and view pets to see them here!</p>";
    }
    ?>


        </div>
    </div>

    <?php include('footer.php'); ?>
</body>

</html>