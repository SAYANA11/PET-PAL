<?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');



if (!isset($_SESSION['user_type']) || !isset($_SESSION['email'])) {
    header("Location: ../login/login.php");  // Redirect to login page
    exit;
}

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
// this isset is for pages when nexting the pages in the website
if (isset($_GET['page_no']) && $_GET['page_no'] !== "") {
    $page_no = $_GET['page_no'];
} else {
    $page_no = 1;
}

// total rows to display 
$total_post_display = 6;
$offset = ($page_no - 1) * $total_post_display;

// next and previous page button 
$previous_page = $page_no - 1;
$next_page = $page_no + 1;

$result_count = mysqli_query($con, "SELECT COUNT(*) as total_post FROM pet_request WHERE pet_action ='Foster' AND status = 'post'") or die(mysqli_error($con));
if (!$result_count) {
    die("SQL Error: " . mysqli_error($con));
}

$posts = mysqli_fetch_array($result_count);
$total_post = $posts['total_post'];

// get total pages 
$total_no_pages = ceil($total_post / $total_post_display);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pets Available for Fostering | PetPal</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
            background-color: #f2f2f2;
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
            color: black;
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

        .container {
            flex: 1;
            position: relative;
            max-width: 900px;
            width: 100%;
            height: 440px;
            border-radius: 6px;
            padding: 30px;
            margin: 30px auto;
            background-color: #ffffff;
            box-shadow: 0 5px 10px rgb(27, 33, 74);
            display: flex;
            flex-direction: column;
        }

        .button-container {
            display: flex;
            justify-content: flex-end;
        }

        .navigation {
            background-color: #045f9c;
            color: #fff;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 80px;
        }

        .navigation ul {
            list-style-type: none;
            text-align: center;
            margin-right: 70px;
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
            text-align: right;
            margin-top: 30px;

        }

        .search-container i {
            background-color: #f2f4f5;
            ;
            width: 30px;
            padding: 15px;
            border: 1px solid #fcfcfc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .search-container i:hover {
            border-color: #045f9c;
            border-width: 2px;
        }


        .search-box {
            width: 300px;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;

        }

        .container {
            flex: 1;
            position: relative;
            max-width: 900px;
            width: 100%;
            border-radius: 6px;
            padding: 30px;
            margin: 20px auto;
            background-color: #ffffff;
            box-shadow: 0 5px 10px rgb(27, 33, 74);
            display: flex;
            flex-direction: column;
        }

        .pets-available {
            text-align: center;
            padding: 20px;
            background-color: white;

        }

        .pets-available h2 {
            font-size: 2em;
            margin-bottom: 20px;
            color: #0085dd;
            font-weight: 500;
            margin-top: 10px;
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
            width: 300px;
            height: 350px;
            object-fit: cover;
            border-radius: 10px;
        }

        .animal-box {
            text-align: center;
            border: 1px solid #ccc;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            background-color: #fff;
            width: px;
            position: relative;
        }

        .animal-box:hover {
            transform: scale(1.05);
        }

        .animal-pic {
            width: 100%;
            height: auto;
        }

        .sidebar {
            padding: 25px;
    height: 135vh;
    width: 25%;
    float: left;
    position: relative; 
    top: 45px; 


        }

        .filter-group {
            margin-bottom: 15px;
            width: 100%;
            text-align: center;

        }

        .filter-group label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
            align-items: center;
            color: #484848;
            text-align: center;
        }

        .filter-group select {
            width: 90%;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
            color: #484848;
            transition: border-color 0.3s ease, box-shadow 0.3s ease; 
        }

        .filter-group select:focus {
            border-color: #0085dd;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.25);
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
            background-color: #007bda;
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

        .heart-button:hover {
            background-color: #0085dd;
            color: white;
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

        .page-container {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 100%;
            max-width: 100%;
            top: 250%;
            color: #ffffff;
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
            background-color: #007bda;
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
            margin-top: 5%;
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
            color: #484848;

        }

        .article-content h3 {
            font-weight: 600;
            margin-bottom: 5px;
            margin-top: 5px;
            color: #484848;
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
        .pets-available h2 {
            display: inline-flex;
            align-items: center;
        }

        .pets-available i {
            margin-left: 8px;
        }
        
        .search-bar {
    position: absolute;
    top: -10px; 
    left: 40px; 
    display: flex;
    align-items: center;
    background-color: white;
    border: 1px solid #e0e0e0;
    border-radius: 5px;
    overflow: hidden;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    width: 260px;
    transition: box-shadow 0.3s ease, border-color 0.3s ease;

}
.search-bar:focus-within {
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    border-color: #0085dd;
}
.search-input {
    border: none;
    padding: 8px 12px;
    font-size: 14px;
    outline: none;
    width: 200px;
    background: transparent;
}

.search-btn {
    background-color: #0085dd;
    color: white;
    border: none;
    padding: 11px 10px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-left: 23px; 
}

.search-btn:hover {
    background-color: #007bda;
}
.filter-group .btn {
    background-color: #0085dd; 
    color: white; 
    border: none; 
    padding: 12px 20px; 
    font-size: 16px; 
    border-radius: 5px; 
    width: 90%; 
    cursor: pointer; 
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.filter-group .btn:hover {
    background-color: #007bda; 
    transform: scale(1.05); 
}
    </style>
</head>

<body>
    <?php include('nav.php'); ?>

    <div class="sidebar" style="margin-top: 40px;">
        <form method="GET">
        <div class="filter-group">
        <div class="search-bar">
                        <form method="POST" action="">
                            <input type="text" name="search" placeholder="Search..." class="search-input">
                            <button class="search-btn">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                    </div>
            <div class="filter-group">
                <label for="type-of-pet">BREED</label>
                <select id="type-of-pet" name="breed">
                    <option value="">Select Breed</option>
                    <option value="Aspin" <?= $pet_breed == 'Aspin' ? 'selected' : ''; ?>>Aspin</option>
                    <option value="Beagle" <?= $pet_breed == 'Beagle' ? 'selected' : ''; ?>>Beagle</option>
                    <option value="Bulldog" <?= $pet_breed == 'Bulldog' ? 'selected' : ''; ?>>Bulldog</option>
                    <option value="Chihuahua" <?= $pet_breed == 'Chihuahua' ? 'selected' : ''; ?>>Chihuahua</option>
                    <option value="Golden retriever" <?= $pet_breed == 'Golden retriever' ? 'selected' : ''; ?>>Golden retriever</option>
                    <!-- Add other breed options here -->
                </select>
            </div>

            <div class="filter-group">
                <label for="age">AGE</label>
                <select id="age" name="age">
                    <option value="">Select Age</option>
                    <option value="6-8 months" <?= $age == '6-8 months' ? 'selected' : ''; ?>>6-8 months</option>
                    <option value="1-2 years" <?= $age == '1-2 years' ? 'selected' : ''; ?>>1-2 years</option>
                    <option value="3-4 years" <?= $age == '3-4 years' ? 'selected' : ''; ?>>3-4 years</option>
                    <option value="5-6 years" <?= $age == '5-6 years' ? 'selected' : ''; ?>>5-6 years</option>
                    <option value="7 years or more" <?= $age == '7 years or more' ? 'selected' : ''; ?>>7 years or more</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="gender">GENDER</label>
                <select id="gender" name="gender">
                    <option value="">Select Gender</option>
                    <option value="Male" <?= $gender == 'Male' ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?= $gender == 'Female' ? 'selected' : ''; ?>>Female</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="color">COLOR</label>
                <select id="color" name="color">
                    <option value="">Select Color</option>
                    <option value="Black" <?= $color == 'Black' ? 'selected' : ''; ?>>Black</option>
                    <option value="White" <?= $color == 'White' ? 'selected' : ''; ?>>White</option>
                    <option value="Brown" <?= $color == 'Brown' ? 'selected' : ''; ?>>Brown</option>
                    <option value="Gray" <?= $color == 'Gray' ? 'selected' : ''; ?>>Gray</option>
                    <option value="Golden" <?= $color == 'Golden' ? 'selected' : ''; ?>>Golden</option>
                    <option value="Other" <?= $color == 'Other' ? 'selected' : ''; ?>>Other</option>
                </select>
            </div>

            <div class="filter-group">
                <input type="submit" value="Apply Filters" class="btn btn-primary">
            </div>  
        </form>
    </div>

    <div class="pets-available">
        <h2>Pets Available for Fostering</h2>
        <i class="fas fa-info-circle" data-bs-toggle="tooltip" data-bs-placement="right"
            title="Pet fostering is a compassionate and increasingly popular way to help animals in need, offering them a safe and nurturing environment until they find their forever homes."
            style="color: black; font-size: 16px; position: relative; top: -5px; right: 5px;"></i>
        <?php foster_site($con, $offset, $total_post_display) ?>

            <style>
                  .pagination {
                font-size: 1.5rem;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .pagination .page-link {
                margin-left: 10px;
                padding: 0.75rem 2rem;
            }
            </style>
            <nav aria-label="Page navigation example">
                <ul class="pagination">
                    <li class="page-item <?= ($page_no <= 1) ? 'disabled' : ''; ?>">
                        <a class="page-link" <?= ($page_no > 1) ? 'href="?page_no=' . $previous_page . '"' : ''; ?>>
                            Previous
                        </a>
                    </li>

                    <?php for ($i = 1; $i <= $total_no_pages; $i++): ?>
                        <li class="page-item <?= ($page_no == $i) ? 'active' : ''; ?>">
                            <a class="page-link" href="?page_no=<?= $i; ?>"><?= $i; ?></a>
                        </li>
                    <?php endfor; ?>

                    <li class="page-item <?= ($page_no >= $total_no_pages) ? 'disabled' : ''; ?>">
                        <a class="page-link" <?= ($page_no < $total_no_pages) ? 'href="?page_no=' . $next_page . '"' : ''; ?>>
                            Next
                        </a>
                    </li>
                </ul>
            </nav>
            <div class="p-10">
            <strong style="color: #484848;">Page <?= $page_no; ?> of <?= $total_no_pages; ?></strong>
        </div>
            <h2>Recently Viewed Pets</h2>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
    </script>
</body>
</html>
<?php
function foster_site($con, $offset, $total_post_display) {
    $user_id = $_SESSION['user_id'];
    $query = "SELECT * FROM pet_request WHERE status = 'post' AND pet_action = 'Foster' AND user_id != '$user_id' LIMIT $offset, $total_post_display";
    $result_query = mysqli_query($con, $query);

    if ($result_query && mysqli_num_rows($result_query) > 0) {
        $count = 0; // Initialize a counter

        echo "<div class='pet-images'>"; // Start the first pet-images div

        while ($row = mysqli_fetch_assoc($result_query)) {
            $post_id = $row['post_id'];
            $petName = $row['petName'];
            $pet_image_string = $row["pet_image"];
            $pet_images = explode(',', $pet_image_string);
            $first_pet_image = '../udash/pet_images/' . trim($pet_images[0]);
            $encrypted_post_id = encryptor('encrypt', $post_id);

            echo "
                <div class='animal-box'>
                    <img src='{$first_pet_image}' alt='Animal' class='animal-pic'>
                    <a href='animal_foster.php?post_id=" . urlencode($encrypted_post_id) . "' class='more-animals-button'>$petName</a>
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
        echo "<p>No pets available for fostering.</p>"; 
    }
}



