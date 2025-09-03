<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit();
}

$user_id = $_SESSION['user_id']; // Retrieve user_id from session
include('../config/config.php');
include('../login/encryptor.php');
// new visits 
if (isset($_GET['post_id'])) {
    $post_id = encryptor('decrypt', $_GET['post_id']);

    // Fetch pet details from the database
    $query = "SELECT * FROM pet_request WHERE post_id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param('i', $post_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $pet = $result->fetch_assoc()) {
        // Add the current pet visit to the recent visits
        $newVisit = [
            'post_id' => $pet['post_id'],
            'petName' => $pet['petName'],
            'pet_action' => $pet['pet_action'],
            'pet_image' => '../udash/pet_images/' . explode(',', $pet['pet_image'])[0],
            'user_id' => $pet['user_id']
        ];

        if (!isset($_SESSION['recent_visits'])) {
            $_SESSION['recent_visits'] = [];
        }

        // Remove the pet if it already exists in the recent visits
        $_SESSION['recent_visits'] = array_filter($_SESSION['recent_visits'], function ($visit) use ($post_id) {
            return $visit['post_id'] !== $post_id;
        });

        // Add the new visit at the beginning
        array_unshift($_SESSION['recent_visits'], $newVisit);

        // Limit to 4 entries
        $_SESSION['recent_visits'] = array_slice($_SESSION['recent_visits'], 0, 4);
    }
}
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

    // Query for pets with the same breed or species
    $query = "
        SELECT * 
        FROM pet_request 
        WHERE (pet_breed = ? OR pet_species = ?) 
        AND status = 'post'
        ORDER BY RAND()
        LIMIT 5";

    $stmt = $con->prepare($query);
    $stmt->bind_param('ss', $lastBreed, $lastSpecies);
    $stmt->execute();
    $result = $stmt->get_result();

    $recommendations = [];
    while ($row = $result->fetch_assoc()) {
        $recommendations[] = [
            'post_id' => $row['post_id'],
            'petName' => $row['petName'],
            'pet_action' => $row['pet_action'],
            'pet_image' => '../udash/pet_images/' . explode(',', $row['pet_image'])[0]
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
$recommendations = getRecommendations($con, $_SESSION['recent_visits'] ?? []);
if (!empty($recommendations)) {
    $count = 0; // ➡️ Added to track the number of displayed items
    foreach ($recommendations as $rec) {
        if ($count >= 4) break; // ➡️ Stops loop after 4 items
        if ($rec['user_id'] == $_SESSION['user_id']) continue; // ➡️ Skips the current user's post

        // Determine the correct URL based on the pet's action
        $actionPage = '';
        switch (strtolower($rec['pet_action'])) {
            case 'adoption':
                $actionPage = 'animal_adoption.php';
                break;
            case 'foster':
                $actionPage = 'animal_foster.php';
                break;
            case 'breeding':
                $actionPage = 'animal_breeding.php';
                break;
            default:
                $actionPage = '#';
        }

        // 🔒 Encrypt the post_id before adding it to the URL
        $encrypted_post_id = encryptor('encrypt', $rec['post_id']);

        echo "
        <div class='animal-box'>
            <img src='{$rec['pet_image']}' alt='Animal' class='animal-pic'>
            <a href='{$actionPage}?post_id=" . urlencode($encrypted_post_id) . "' 
               class='more-animals-button'>
                " . htmlspecialchars($rec['petName']) . "
            </a>
        </div>";

        $count++; // ➡️ Increment the count only for valid posts
    }
} else {
    echo "<p>No recommended pets available based on your recent views.</p>";
}
?>


        </div>
    </div>

    <?php include('footer.php'); ?>
</body>

</html>