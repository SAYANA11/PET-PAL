<?php
session_start();

// Check if user is logged in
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
// Get the current user ID from session
$user_id = $_SESSION['user_id'];

function getRecommendations($con, $recentVisits)
{
    if (empty($recentVisits)) {
        return [];
    }

    // Get the most recently viewed pet's details
    $lastVisit = reset($recentVisits); // First item in the array
    $lastBreed = $lastVisit['pet_breed'];
    $lastSpecies = $lastVisit['pet_species'];

    // Get an array of post_ids from recent visits
    $recentPostIds = array_map(function ($pet) {
        return $pet['post_id'];
    }, $recentVisits);

    // Prepare the IN clause with the post_ids from recent visits
    $placeholders = implode(',', array_fill(0, count($recentPostIds), '?'));

    // Query for pets matching either breed or species, and prioritized by recent visit posts
    $query = "
        SELECT * 
        FROM pet_request 
        WHERE (pet_breed = ? OR pet_species = ?) 
        AND status = 'post' 
        AND post_id IN ($placeholders)
        ORDER BY FIELD(post_id, $placeholders) 
        LIMIT 4";

    // Prepare and execute the statement
    $stmt = $con->prepare($query);
    $stmt->bind_param('ss' . str_repeat('i', count($recentPostIds)), $lastBreed, $lastSpecies, ...$recentPostIds);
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

// Include the config and encryption files
include('../config/config.php');
include('../login/encryptor.php');

// Check if the pet post_id is passed in the URL
if (isset($_GET['post_id'])) {
    $encrypted_post_id = $_GET['post_id'];
    $post_id = encryptor('decrypt', $encrypted_post_id); // Decrypt the post_id

    // Query to get the pet details based on the post_id
    $query = "SELECT * FROM pet_request WHERE post_id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param('i', $post_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $row = $result->fetch_assoc()) {
        // Get the pet details
        $pet_breed = $row['pet_breed'];
        $pet_species = $row['pet_species'];
        $pet_action = $row['pet_action'];
        $pet_image = $row['pet_image']; // Ensure you're getting pet image

        // Store the visit in the session (ensure it's a new visit)
        if (!isset($_SESSION['recent_visits'])) {
            $_SESSION['recent_visits'] = [];
        }

        // Check if the post_id is already in the session, avoid duplicates
        $recentVisits = $_SESSION['recent_visits'];
        $existingPetIndex = array_search($post_id, array_column($recentVisits, 'post_id'));

        if ($existingPetIndex === false) {
            $_SESSION['recent_visits'][] = [
                'post_id' => $post_id,
                'pet_breed' => $pet_breed,
                'pet_species' => $pet_species,
                'pet_action' => $pet_action,
                'pet_image' => $pet_image, // Save the pet image here
            ];
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adopt Coco | PetPal</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600&display=swap');

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }



        .topnav-right {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
        }

        .user-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }

        .user-name {
            font-size: 16px;
            color: #fffcfc;
            margin-left: -20px;
        }

        .nav-item ul {
            font-size: 14px;
            align-items: center;

        }



        .nav-link {
            display: block;
            color: #ffffff;
            text-decoration: none;
            padding: 20px;
        }


        .dropdown {

            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #c0d5eb;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            border-radius: 15px;
            width: 100%;
        }

        .dropdown a:hover {
            text-decoration: underline;
        }

        .dropdown ul li a {
            display: block;
            padding: 10px;
            text-decoration: none;
            color: #0085dd;
            text-align: justify;

        }

        .search-container {
            text-align: center;
            margin-top: 40px;

        }

        .search-container i {
            background-color: #f2f4f5;
            ;
            width: 55px;
            padding: 21px;
            border: 1px solid #fcfcfc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .search-container i:hover {
            border-color: #045f9c;
            border-width: 2px;
        }


        .search-box {
            width: 700px;
            padding: 20px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;

        }

        .box-container {
            display: flex;
            justify-content: center;
            margin-top: 10%;
            gap: 10px;

        }

        .box-container .icon-label {
            color: #045f9c;
        }

        .box-container i {
            color: #0085dd;
        }

        .box {
            align-items: center;
            background: #fff;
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

        .box:hover {
            border-color: #045f9c;
            border-width: 4px;
            transform: translateY(-10px);
        }

        .box i {
            size: 25px;
        }

        .icon-large {
            font-size: 70px;
        }

        .box span {
            font-size: large;
        }

        .topnav {
            background-color: #0085dd;
            color: #fff;
            overflow: hidden;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topnav-left {
            flex: 1;
        }

        .topnav-right {
            flex: 1;
            align-items: flex-start;
        }

        .topnav-right a {
            color: #050505;
            text-decoration: none;
            margin-left: 20px;
        }

        .icon-label {
            display: block;
            margin-top: 10px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .button {
            background-color: #f7fcf7;
            color: rgb(5, 5, 5);
            border: none;
            padding: 10px 15px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 3px 2px;
            cursor: pointer;
            border-radius: 4px;
        }

        .button:hover {
            background-color: #65b1dd;
        }

        .white-container {
            width: 58%;
            height: 115%;
            border-radius: 10px;
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: left;
            align-items: left;
            position: absolute;
            top: 15%;
            margin-left: -15%;
            transform: translateX(-50%);
            box-shadow: 0 2px 5px rgb(0, 0, 0);
            padding: 20px;
            box-sizing: border-box;
            color: #0085dd;
        }

        .white-container a {
            text-decoration: underline;
            color: #0085dd;
            font-weight: bold;
        }

        .white-container a:hover {
            text-decoration: none;
            color: #398be2;
        }



        .adopt-container {
            width: 50%;
            height: 53%;
            border-radius: 10px;
            background-color: #ffffff;
            color: #0085dd;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: absolute;
            bottom: -105px;
            top: 0%;
            left: 130%;
            transform: translateX(-50%);
            box-shadow: 0 2px 5px rgb(0, 0, 0);
            padding: 10px;
            box-sizing: border-box;
        }

        .adopt-container2 {
            width: 50%;
            height: 45%;
            border-radius: 10px;
            background-color: #ffffff;
            color: #0085dd;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: absolute;
            bottom: -50px;
            left: 130%;
            transform: translateX(-50%);
            box-shadow: 0 2px 5px rgb(0, 0, 0);
            padding: 10px;
            box-sizing: border-box;
            bottom: 1px;
        }

        .adopt-image2,
        .adopt-image {
            width: 150%;
            height: 38%;
            border-radius: 10px;
        }

        .top-content {
            flex: 1;
            display: flex;
            margin-top: 5x;
            margin-bottom: -80px;
        }

        .top-content h3 {
            font-weight: 400;
        }


        .pets-content {
            margin-top: -70%;
            text-align: center;
            text-decoration: none;
            margin-bottom: 10px;
        }

        .pets-content h3 {
            font-weight: normal;
            font-size: 20px;
            margin-bottom: -10px;
            margin-top: 5px;
            color: #0085dd;

        }

        .top-content2 {
            flex: 1;
            display: flex;
            margin-top: 5x;
            margin-bottom: -80px;
        }

        .top-content2 h3 {
            font-weight: 400;
        }



        .pets-content2 {
            margin-top: -70%;
            text-align: center;
            text-decoration: none;
            margin-bottom: 10px;
        }

        .pets-content2 h3 {
            font-weight: normal;
            font-size: 18px;
            margin-bottom: -10px;
            margin-top: 100px;
            color: #0085dd;

        }



        .pets-available {
            text-align: center;
            margin-top: 5%;
            background-color: #ffffff;
        }

        .pets-available h2 {
            font-size: 2em;
            margin-bottom: 20px;
            color: #0085dd;
            font-weight: 500;
        }

        .pet-images {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .pet-images a:hover {
            transform: scale(1.05);
        }

        .pet-images img,
        .more-pets-content {
            width: 250px;
            height: 350px;
            object-fit: cover;
            border-radius: 10px;
        }

        .page-container {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 100%;
            max-width: 100%;
            top: 200%;
            color: #484848;
        }

        .animal-box {
            position: relative;
            text-align: center;
            border: 1px solid #ccc;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            background-color: #fff;
            width: px;
        }

        .animal-box:hover {
            transform: scale(1.05);
        }

        .animal-pic {
            width: 100%;
            height: auto;
        }

        .more-animals-button {
            display: block;
            width: 100%;
            padding: 10px 0;
            background-color: #0085dd;
            color: white;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            border-top: 1px solid #ccc;
            transition: background-color 0.3s ease;
        }

        .more-animals-button:hover {
            background-color: #398be2;
        }

        .heart-button {
            position: absolute;
            top: 10px;
            right: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.926);
            color: #0085dd;
            font-size: 30px;
            cursor: pointer;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .article-container {
            display: flex;
            justify-content: center;
            margin-top: 90%;
            flex-wrap: wrap;
            gap: 20px;
        }

        .article-box {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            width: 43%;
            max-height: 450px;
            border: 1px solid #ccc;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-top: -1%;
            margin-bottom: px;
        }

        .article-photo {
            width: 100%;
            height: 50%;
            overflow: hidden;
        }

        .article-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .article-content {
            padding: 20px;
            text-align: center;
        }

        .article-content p {
            font-size: 15px;
            line-height: 1.6;
            margin-top: 5px;

        }

        .article-content h3 {
            font-weight: 600;
            margin-bottom: 5px;
            margin-top: 5px;
        }

        .read-more-button {
            display: block;
            align-items: center;
            justify-content: center;
            text-align: center;
            background-color: #0085dd;
            color: white;
            width: 100%;
            padding: 20px 0;
            text-decoration: none;
            font-size: 15px;
            font-weight: bold;
            border-top: 1px solid #ccc;
            transition: background-color 0.3s ease;
        }

        .read-more-button:hover {
            background-color: #398be2;
        }

        .rounded-circle {
            border-radius: 50%;
            display: inline-block;
            margin-right: 1rem;
            float: left;
            margin-top: -10px;
        }

        .profile-link {
            display: inline-block;
            vertical-align: middle;
            margin-top: -40px;
            margin-left: 70px;
        }

        .profile-link a {
            text-decoration: none;
            color: #0085dd;
            font-weight: bold;
            text-decoration: none;
        }

        .profile-link a:hover {
            text-decoration: underline;
            color: #398be2;
        }


        .footer {
            background-color: #0085dd;
            color: #fdfdfd;
            padding: 15px 15px;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 20px;
        }

        .footer-left,
        .footer-right {
            flex: 1;
            min-width: 500px;
        }

        .footer-left h3 {
            color: #fdfdfd;
            font-size: 1.2rem;
            margin-bottom: 10px;
            margin-left: 50px;
        }

        .footer-right h3 {
            color: #fdfdfd;
            font-size: 1.2rem;
            margin-bottom: 10px;
            margin-left: 300px;
        }

        .footer-left p,
        .footer-right p {
            color: #fdfdfd;
            font-size: 0.9rem;
            margin-bottom: 5px;
            margin-left: 50px;

        }

        .footer-right .social-icons {
            margin-top: 10px;
            margin-left: 300px;

        }

        .social-icon {
            color: #fdfdfd;
            font-size: 1.2rem;
            margin-right: 10px;
            transition: color 0.3s ease;
        }

        .social-icon:hover {
            color: #eeeeee;
        }

        .footer-additional {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 30px;
        }

        .resources,
        .adopt,
        .about-dogs,
        .about-cats {
            flex: 1;
            margin-left: 100px;
        }

        .resources h3,
        .adopt h3,
        .about-dogs h3,
        .about-cats h3 {
            color: #fff;
            font-size: 1.1rem;
            margin-bottom: 10px;

        }

        .resources ul,
        .adopt ul,
        .about-dogs ul,
        .about-cats ul {
            list-style: none;
            padding: 0;
        }

        .resources ul li,
        .adopt ul li,
        .about-dogs ul li,
        .about-cats ul li {
            margin-bottom: 5px;
        }

        .resources ul li a,
        .adopt ul li a,
        .about-dogs ul li a,
        .about-cats ul li a {
            color: #fff;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .resources ul li a:hover,
        .adopt ul li a:hover,
        .about-dogs ul li a:hover,
        .about-cats ul li a:hover {
            color: #eeeeee;
        }

        .footer-bottom {
            margin-top: 30px;
            text-align: center;
            color: #fdfdfd;
            font-size: 0.8rem;
        }

        .background-container {
            height: 100%;
            background: url(img/cover1.jpg);
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            padding: 20px;
            margin: 0 auto;
            max-width: 1500px;
        }

        .navigation {
            background-color: #0085dd;
            color: #fff;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;

        }

        .logo {
            display: flex;
            align-items: center;
            border-radius: 5px
        }

        .logo-img {
            width: 130px;
            height: 130px;
            border-radius: 50px;
        }

        .navigation ul {
            list-style-type: none;
            text-align: center;
            margin-right: 70px;
            align-items: center;
            margin-left: 35px;

        }

        .nav-item {
            display: inline-block;
            position: relative;
            align-items: center;
            margin-right: 85px;

        }

        .nav-item ul {
            font-size: 14px;
            align-items: center;
            text-align: center;

        }

        .topnav-center {
            list-style-type: none;
            display: flex;
            margin: 0;
            padding: 0;
        }

        .nav-item {
            position: relative;
            margin: 0 15px;
        }

        .nav-link {
            text-decoration: none;
            color: #fff;
            padding: 10px 0;
            margin-left: 35px;
        }

        .dropdown {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #ffffff;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            z-index: 1;
        }

        .dropdown ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
        }

        .dropdown ul li {
            padding: 8px 16px;
        }

        .nav-item:hover .dropdown {
            display: block;
        }

        .topnav-right {
            display: flex;
            align-items: center;
        }


        .image-before {
            position: absolute;
            top: 15%;
            left: 15%;
            width: 150px;
            height: auto;
            transform: translateX(-50%);
        }

        .white-container {
            width: 58%;
            height: 115%;
            border-radius: 10px;
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: left;
            align-items: left;
            position: absolute;
            top: 15%;
            left: 50%;
            transform: translateX(-50%);
            box-shadow: 0 2px 5px rgb(0, 0, 0);
            padding: 20px;
            box-sizing: border-box;
            color: #0085dd;
        }

        .container {
            /* position: relative;
            display: flex;
            flex-direction: column;
            align-items: center; */
            position: relative;
            overflow: hidden;
        }

        .adopt-image {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .white-container {
            width: 58%;
            height: 115%;
            border-radius: 10px;
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: left;
            align-items: left;
            position: relative;
            box-shadow: 0 2px 5px rgb(0, 0, 0);
            padding: 20px;
            box-sizing: border-box;
            color: #0085dd;
        }

        .hehe {
            position: absolute;
            top: 10px;
            right: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.926);
            color: #0085dd;
            font-size: 30px;
            cursor: pointer;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .hehe:hover {
            background-color: #0085dd;
            color: white;
        }

        .hehe:hover i {
            color: white;
        }

        .image-group {
            display: flex;
            justify-content: center;
            margin-bottom: 2%;
            position: relative;
            overflow: hidden;
            width: 100%;
            background-color: rgba(0, 0, 0, 0.3);
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.3);
        }

        .image-above {
            display: none;
            width: 20%;
            height: 440px;
            object-fit: cover;
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .image-above.active {
            display: block;
            opacity: 1;
            transform: scale(1);
            z-index: 10;
        }

        .image-above.inactive {
            display: block;
            opacity: 0.3;
            transform: scale(0.8);
            z-index: 1;
        }

        .arrow-left,
        .arrow-right {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 60px;
            height: 60px;
            background-color: rgba(255, 255, 255, 0.5);
            font-size: 2.5rem;
            color: #fff;
            text-decoration: none;
            border-radius: 50%;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            z-index: 10;
        }

        .arrow-left {
            left: 20px;
        }

        .arrow-right {
            right: 20px;
        }

        .arrow-left:hover,
        .arrow-right:hover {
            background-color: rgba(255, 255, 255, 0.7);
        }

        .white-container h1,
        .white-container p {
            margin: 0;
            padding: 0;
        }

        .white-container h1 {
            margin-bottom: 15px;
            font-weight: 500;
            color: #484848;
        }

        .white-container h0 {
            margin-bottom: 5px;
            color: #484848;
            margin-top: -5px;
        }

        .white-container h2 {
            margin-bottom: 10px;
            margin-top: -10px;
            font-weight: 500;
            color: #484848;
        }

        .white-container h4 {
            margin-bottom: 10px;
            margin-top: -5px;
            font-weight: 500;
            color: #484848;
        }

        .white-container p {
            margin-top: -5px;
            margin-bottom: 15px;
            font-size: medium;
            color: #484848;
        }

        .white-container hr {
            width: 100%;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #e0e0e0;
        }

        /* Buttons */
        .get-button,
        .get-button2 {
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background-color: #0085dd !important;
            color: white !important;
            text-decoration: none !important;
            width: 100%;
            padding: 10px 0;
            font-size: 18px;
            font-weight: bold;
            opacity: 1;
            transition: background-color 0.3s ease;
        }

        .get-button:hover,
        .get-button2:hover {
            background-color: #398be2 !important;
        }


        /* Optional: Add hover effects for images */
        .image-above:hover {
            transform: scale(1.05);
            /* Slight zoom effect when hovering over images */
            cursor: pointer;
        }
    </style>
</head>

<body>
    <?php include('nav.php'); ?>


    <?php post_content($con) ?>

    <!-- end line  -->
    <div class="pets-available">
        <!-- <h2>Cats Available for Adoption</h2>
        <div class="pet-images">
            <div class="animal-box">
                <img src="img/cat9.jpg" alt="Animal" class="animal-pic">
                <a href="pet.html" class="more-animals-button">Nala</a>
            </div>
            <div class="animal-box">
                <img src="img/cat5.jpg" alt="Animal" class="animal-pic">
                <a href="pet.html" class="more-animals-button">Mili</a>
            </div>
            <div class="animal-box">
                <img src="img/cat11.jpg" alt="Animal" class="animal-pic">
                <a href="pet.html" class="more-animals-button">Cleo</a>
            </div>
            <div class="animal-box">
                <img src="img/cat4.jpg" alt="Animal" class="animal-pic">
                <a href="adoptsite_cat.php" class="more-animals-button">MEET THEM</a>
            </div>
        </div> -->
        <h2>Recently Viewed Pets</h2>
        <div class="pet-images">
            <?php
            if (isset($_SESSION['recent_visits']) && count($_SESSION['recent_visits']) > 0) {
                foreach ($_SESSION['recent_visits'] as $recent_pet) {
                    // Prepare the encrypted post_id for the link
                    $encrypted_post_id = encryptor('encrypt', $recent_pet['post_id']);
                    $pet_image_path = "../udash/pet_images/" . trim(explode(',', $recent_pet['pet_image'])[0]);

                    // Dynamically create the link based on pet_action
                    $pet_action = $recent_pet['pet_action'];
                    $link = '';

                    // Generate the correct link based on pet_action
                    if ($pet_action === 'Foster') {
                        $link = 'animal_foster.php?post_id=' . urlencode($encrypted_post_id);
                    } elseif ($pet_action === 'Adoption') {
                        $link = 'animal_adoption.php?post_id=' . urlencode($encrypted_post_id);
                    } elseif ($pet_action === 'Breeding') {
                        $link = 'animal_breeding.php?post_id=' . urlencode($encrypted_post_id);
                    } else {
                        $link = '#'; // Default link if the action doesn't match
                    }

                    echo "
            <div class='animal-box'>
                <img src='$pet_image_path' alt='Animal' class='animal-pic'>
                <a href='$link' class='more-animals-button'>" . htmlspecialchars($recent_pet['pet_breed']) . "</a>
                <p>Action: " . htmlspecialchars($recent_pet['pet_action']) . "</p>
            </div>";
                }
            } else {
                echo "<p>No recently viewed pets yet. Browse and view pets to see them here!</p>";
            }
            ?>

        </div>

    </div>

    <?php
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

                    // Add the pet to recent visits
                    if (!isset($_SESSION['recent_visits'])) {
                        $_SESSION['recent_visits'] = [];
                    }

                    $recentVisits = $_SESSION['recent_visits'];

                    // Remove duplicates
                    foreach ($recentVisits as $key => $visit) {
                        if ($visit['post_id'] == $row['post_id']) {
                            unset($recentVisits[$key]);
                        }
                    }

                    // Add the current pet to the beginning of the array
                    array_unshift($recentVisits, [
                        'post_id' => $row['post_id'],
                        'petName' => $row['petName'],
                        'pet_image' => $row['pet_image'],
                        'pet_breed' => $row['pet_breed'],
                        'pet_species' => $row['pet_species']
                    ]);

                    // Limit recent visits to 5
                    $_SESSION['recent_visits'] = array_slice($recentVisits, 0, 4);

                    // The rest of your existing post_content code here...
                    $full_name = $row['full_name'];
                    $user_id = $row['user_id'];
                    $post_id = $row['post_id'];
                    $petName = $row['petName'];
                    $pet_breed = $row['pet_breed'];
                    $pet_image_string = $row["pet_image"];
                    $pet_images = explode(',', $pet_image_string);
                    $first_pet_image = '../udash/pet_images/' . trim($pet_images[0]);
                    $pet_age = $row['pet_age'];
                    $pet_weight = $row['pet_weight'];
                    $pet_gender = $row['pet_gender'];
                    $pet_health = $row['pet_health'];
                    $pet_description = $row['pet_description'];
                    $user_picture = "../udash/profile_pic/" . $row['picture'];  // Profile picture of the user
    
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
                              <img src='$first_pet_image' alt='Adoptable Pet' class='adopt-image' style='width: 420px; height: 210px; border-radius: 10px;'>
                            </div>
                            <div class='pets-content'>
                                <h3>Considering $petName for Adoption?</h3>
                            </div>
                            <a href='af_p1.php?post_id=" . urlencode($encrypted_post_id) . "' class='get-button'>ADOPT NOW!</a>
                        </div>
                        <div class='adopt-container2'>
                            <div class='top-content2'>
                                <img src='img/dogf8.jpg' alt='Adoptable Pet' class='adopt-image2'>
                            </div>
                            <div class='pets-content2'>
                                <h3>There are <strong>FOSTER</strong> pets that are available in the shelter!</h3>
                            </div>
                            <a href='fostersite.php' class='get-button2'>CHECK IT OUT!</a>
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



    ?>
    <?php include('footer.php') ?>

</body>

</html>