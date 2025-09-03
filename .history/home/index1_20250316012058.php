<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
include('../config/config.php');
include('../login/encryptor.php');

// Initialize 'recent_visits' if not set
if (!isset($_SESSION['recent_visits'])) {
    $_SESSION['recent_visits'] = [];
}

// Function to fetch recommended pets
function getRecommendations($con, $recentVisits) {
    if (empty($recentVisits)) {
        return [];
    }

    $lastVisit = reset($recentVisits);
    $lastBreed = $lastVisit['pet_breed'];
    $lastSpecies = $lastVisit['pet_species'];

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

// Function to display available pets based on user preferences
function home_site($con) {
    global $user_id; // Access session variable inside the function

    $query = "SELECT pet_type, breeds, characteristics FROM signup WHERE user_id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $userPreferences = $result->fetch_assoc();

    if ($userPreferences) {
        $petType = $userPreferences['pet_type'];
        $breeds = $userPreferences['breeds'];
        $characteristics = $userPreferences['characteristics'];

        $query = "
        SELECT * FROM pet_request
        WHERE user_id != ?
        AND (pet_species = ? OR FIND_IN_SET(pet_breed, ?) > 0 OR FIND_IN_SET(pet_characteristics, ?) > 0)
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
                $first_pet_image = '../udash/pet_images/' . explode(',', $row['pet_image'])[0];
                $encrypted_post_id = encryptor('encrypt', $post_id);

                echo "<div class='animal-box'>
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
</head>
<body>
    <?php include('nav.php'); ?>

    <div class="background-container">
        <div class="box-container">
            <a href="adopsite_other.php" class="box">Adopt</a>
            <a href="fostersite.php" class="box">Foster</a>
            <a href="boardingsite.php" class="box">Boarding</a>
            <a href="breedingsite.php" class="box">Breeding</a>
        </div>
    </div>

    <div class="pets-available">
        <h2>Find Your Pet!</h2>
        <div class="pet-images">
            <?php home_site($con); ?>
        </div>

        <h2>Recently Visited</h2>
        <div class="pet-images">
        <?php
        $recommendations = getRecommendations($con, $_SESSION['recent_visits']);
        if (!empty($recommendations)) {
            $count = 0;
            foreach ($recommendations as $rec) {
                if ($count >= 4) break;

                $actionPage = match(strtolower($rec['pet_action'])) {
                    'adoption' => 'animal_adoption.php',
                    'foster' => 'animal_foster.php',
                    'breeding' => 'animal_breeding.php',
                    default => '#'
                };

                $encrypted_post_id = encryptor('encrypt', $rec['post_id']);

                echo "<div class='animal-box'>
                    <img src='{$rec['pet_image']}' alt='Animal' class='animal-pic'>
                    <a href='{$actionPage}?post_id=" . urlencode($encrypted_post_id) . "' class='more-animals-button'>
                        " . htmlspecialchars($rec['petName']) . "
                    </a>
                </div>";

                $count++;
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
