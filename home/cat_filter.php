<?php
session_start();
include ('../config/config.php');
include ('../login/encryptor.php');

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

$result_count = mysqli_query($con, "SELECT COUNT(*) as total_post FROM pet_request WHERE pet_breed = 'Cat'") or die(mysqli_error($con));
if (!$result_count) {
    die("SQL Error: " . mysqli_error($con));
}

$posts = mysqli_fetch_array($result_count);
$total_post = $posts['total_post'];

// get total pages 
$total_no_pages = ceil($total_post / $total_post_display);




if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conditions = ["status = 'post'", "pet_species = 'Cat'", "pet_action = 'Adoption'"];

    if (!empty($_POST['pet_breed'])) {
        $breed = mysqli_real_escape_string($con, $_POST['pet_breed']);
        $conditions[] = "pet_breed = '$breed'";
    }
    if (!empty($_POST['pet_age'])) {
        $age = mysqli_real_escape_string($con, $_POST['pet_age']);
        $conditions[] = "age = '$age'";
    }
    if (!empty($_POST['pet_gender'])) {
        $gender = mysqli_real_escape_string($con, $_POST['pet_gender']);
        $conditions[] = "gender = '$gender'";
    }
    if (!empty($_POST['good_with'])) {
        $good_with = mysqli_real_escape_string($con, $_POST['good_with']);
        $conditions[] = "FIND_IN_SET('$good_with', behavior)";
    }
    if (!empty($_POST['color'])) {
        $color = mysqli_real_escape_string($con, $_POST['color']);
        $conditions[] = "pet_color = '$color'";
    }

    $conditionString = implode(' AND ', $conditions);
    $query = "SELECT * FROM pet_request WHERE $conditionString";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
       echo "<div class='pet-images'>"; // Start the first pet-images div

while ($row = mysqli_fetch_assoc($result)) {
    $post_id = $row['post_id'];
    $petName = $row['petName'];
    $pet_image_string = $row["pet_image"];
    $pet_images = explode(',', $pet_image_string);
    $first_pet_image = '../udash/pet_images/' . trim($pet_images[0]);
    $encrypted_post_id = encryptor('encrypt', $post_id);

    echo "
        <div class='animal-box'>
            <img src='{$first_pet_image}' alt='Animal' class='animal-pic'>
                   <a href='animal_adoption.php?post_id=" . urlencode($encrypted_post_id) . "' class='more-animals-button'>$petName</a>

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
?>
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
            margin-top: 5px;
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

        .sidebar {
            padding: 25px;
            height: 100%;
            width: 25%;
            float: left;
            height: 135vh;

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
        }

        .filter-group select:focus {
            border-color: #007bff;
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
            color: #194e86;
            font-size: 30px;
            cursor: pointer;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .heart-button:hover {
            background-color: #0085dd;
            color: white;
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

        .pets-available h2 {
            display: inline-flex;
            align-items: center;

        }

        .pets-available i {
            margin-left: 8px;
            font-size: 14px;
        }
    </style>
        