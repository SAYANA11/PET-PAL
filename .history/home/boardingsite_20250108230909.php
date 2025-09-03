<?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit();
}
$user_id = $_SESSION['user_id']; // Retrieve user_id from session


// Fetch rooms from the database
$rooms_query = "SELECT * FROM rooms"; // Adjust the condition based on your requirements
$rooms_result = $con->query($rooms_query);

if (!$rooms_result) {
    die("Query failed: " . $con->error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Boarding | PetPal</title>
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
            height: 82%;
            border-radius: 10px;
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: left;
            align-items: left;
            position: absolute;
            top: 15%;
            left: 35%;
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

        .white-container h1,
        .white-container p {
            margin: 0;
            padding: 0;
        }

        .white-container h1 {
            margin-bottom: 15px;
            font-weight: 500;
        }

        .white-container h2 {
            margin-bottom: 10px;
            margin-top: 5px;
            font-weight: 500;
        }

        .white-container p {
            margin-top: -5px;
            margin-bottom: 15px;
            font-size: medium;
            color: #484848;
        }

        .white-container hr {
            width: 100%;
            margin-top: 15px;
            margin-bottom: 15px;
            border: 1px solid #e0e0e0;

        }

        .adopt-container {
            width: 50%;
            height: 50%;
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

        .top-content {
            flex: 1;
            display: flex;
            margin-top: 5x;
            margin-bottom: -80px;
        }

        .top-content h3 {
            font-weight: 400;
            margin-top: -100px;
        }

        .adopt-image {
            width: 150%;
            height: 33%;
            border-radius: 10px;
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
            margin-bottom: 1px;
            margin-top: -40px;
            color: #0085dd;

        }

        .get-button {
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background-color: #0085dd !important;
            color: white !important;
            text-decoration: none !important;
            width: 100%;
            padding: 10px 0;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            opacity: 1;
            transition: background-color 0.3s ease;
            z-index: 1;
        }

        .get-button:hover {
            background-color: #398be2 !important;
            text-decoration: none;

        }

        .adopt-container2 {
            width: 25%;
            height: 60%;
            border-radius: 10px;
            background-color: #ffffff;
            color: #0085dd;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: absolute;
            bottom: 148px;
            left: 83%;
            transform: translateX(-50%);
            box-shadow: 0 2px 5px rgb(0, 0, 0);
            padding: 10px;
            box-sizing: border-box;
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

        .adopt-image2 {
            width: 150%;
            height: 40%;
            border-radius: 10px;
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
            margin-bottom: 1px;
            margin-top: -25px;
            color: #0085dd;

        }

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
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            opacity: 1;
            transition: background-color 0.3s ease;
            z-index: 1;
        }

        .get-button2:hover {
            background-color: #398be2 !important;
            text-decoration: none;

        }

        .pets-available {
            text-align: center;
            padding: 20px;
            margin-top: -10px;
            background-color: #f9f9f9;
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
            top: 160%;
            color: #484848;
        }

        .animal-box {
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
            margin-top: -20%;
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
            margin-bottom: 50px;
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
        }

        .profile-link {
            display: inline-block;
            vertical-align: middle;
            margin-top: -40px;
            margin-left: 60px;
        }

        .profile-link a {
            text-decoration: none;
            color: #415d85;
            font-weight: bold;
            text-decoration: underline;
        }

        .profile-link a:hover {
            text-decoration: underline;
            color: #398be2;
        }

        .footer {
            background-color: #0085dd;
            color: #ffffff;
            padding: 40px 20px;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .footer-left,
        .footer-right {
            width: 45%;
        }

        .footer-left h3,
        .footer-right h3 {
            color: #ffffff;
            font-size: 1.2rem;
            margin-bottom: 10px;
        }

        .footer-left p,
        .footer-right p {
            color: #ffffff;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .footer-right .social-icons {
            margin-top: 10px;
        }

        .social-icon {
            color: #ffffff;
            font-size: 1.2rem;
            margin-right: 10px;
            transition: color 0.3s ease;
        }

        .social-icon:hover {
            color: #398be2;
        }

        .footer-bottom {
            margin-top: 20px;
            text-align: center;
            color: #ffffff;
            font-size: 0.8rem;
        }

        .footer-additional {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .resources,
        .adopt,
        .about-dogs,
        .about-cats {
            width: calc(25% - 20px);
            margin-right: 20px;
            margin-bottom: 20px;
        }

        .resources h3,
        .adopt h3,
        .about-dogs h3,
        .about-cats h3 {
            color: #ffffff;
            font-size: 1.1rem;
            margin-bottom: 10px;
        }

        .resources ul,
        .adopt ul,
        .about-dogs ul,
        .about-cats ul {
            list-style-type: none;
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
            color: #ffffff;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .resources ul li a:hover,
        .adopt ul li a:hover,
        .about-dogs ul li a:hover,
        .about-cats ul li a:hover {
            color: #ffffff;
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

        .rooms-section {
            text-align: center;
            padding: 50px 20px;
            background-color: #f7f9fc;
        }

        .rooms-section h2 {
            font-size: 2em;
            color: #0085dd;
            margin-bottom: 10px;
            margin-top: -35px;
        }

        .room-cards-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .room-card {
            position: relative;
            background: #ffffff;
            border: 1px solid #d2d1d3;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 100%;
            max-width: 300px;
            text-align: left;
            transition: transform 0.3s ease;
            margin-bottom: -35px;
        }

        .room-card:hover {
            transform: translateY(-10px);
        }

        .room-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
        }

        .room-card h3 {
            font-size: 1.5em;
            color: #0085dd;
            margin: 15px 0 10px;
            margin-top: -5px;
        }

        .room-card p {
            font-size: 1em;
            color: #484848;
            line-height: 1.6;
        }

        .learn-more-button {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 50px;
            background-color: #0085dd;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s ease;
            margin-left: 38px;
        }

        .learn-more-button:hover {
            background-color: #007bda;
        }
    </style>
</head>

<body>
    <nav class="navigation">
        <a href="index1.php">
            <div class="logo">
                <img src="img/logo.png" alt="Logo" class="logo-img">
                <span class="logo-name"></span>
            </div>
        </a>

        <ul>
            <li class="nav-item">
                <a href="boarding.php" class="nav-link">Adopt or Get Involved</a>
                <div class="dropdown">
                    <ul>
                        <li><a href="about us.php">About PetPal</a></li>
                        <li><a href="adopsite_other.php">Adopting Pets</a></li>
                        <li><a href="fostersite.php">Find a Foster Pet</a></li>
                        <li><a href="breedingsite.php">Pet Breeding</a></li>
                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a href="Dog.php" class="nav-link">Dogs and Puppies</a>
                <div class="dropdown">
                    <ul>
                        <li><a href="#">Dog Adoption</a></li>
                        <li><a href="dogs-and-puppies.html">Dog Breeds</a></li>
                        <li><a href="#">About Dogs</a></li>
                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a href="" class="nav-link">Cats and Kittens</a>
                <div class="dropdown">
                    <ul>
                        <li><a href="#">Cat Adoption</a></li>
                        <li><a href="#">Cat Breeds</a></li>
                        <li><a href="#">About Cats</a></li>
                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a href="other.html" class="nav-link">Other Types of Pets</a>
                <div class="dropdown">
                    <ul>
                        <li><a href="#">Birds</a></li>
                        <li><a href="#">Fish</a></li>
                        <li><a href="#">Guinea Pigs</a></li>
                        <li><a href="#">Rabbits</a></li>
                    </ul>
                </div>
            </li>
        </ul>
        <div class="topnav-right">
            <a href="../udash/profile.php">
                <img src="img/girl1.jfif" alt="user" class="user-img">
            </a>
            <a href="../udash/profile.php">
                <span class="user-name">Paula Palen</span>
            </a>
        </div>
    </nav>
    <div class="rooms-section">
        <h2>Available Boarding Rooms for Dogs</h2>
        <div class="room-cards-container">
            <?php
            $counter = 0; // Initialize a counter
            while ($room = $rooms_result->fetch_assoc()) {
                if ($counter > 0 && $counter % 3 === 0) {
                    // Close the current row and start a new one after every 3 cards
                    echo '</div><div class="room-cards-container">';
                }
                $room_id = $room['room_id'];
                // Encrypt the room_id using the encrypt function from encryptor.php
                $encrypted_room_id = encryptor('encrypt', $room_id);


                ?>
                <div class="room-card">
                    <h3><?php echo htmlspecialchars($room['room_name']); ?></h3>
                    <img src="<?php echo htmlspecialchars($room['image_url']); ?>"
                        alt="<?php echo htmlspecialchars($room['room_name']); ?>" class="room-image">
                    <h4>₱<?php echo number_format($room['price_per_day'], 2); ?>/day</h4>
                    <p><?php echo htmlspecialchars($room['description']); ?></p>
                    <?php if ($room['available_rooms'] > 0) { ?>
                        <a href="afff_p1.php?room_id=<?php echo urlencode($encrypted_room_id); ?>"
                            class="learn-more-button">Book Now!</a>
                    <?php } else { ?>
                        <button class="learn-more-button" disabled>Unavailable</button>
                    <?php } ?>
                </div>
                <?php
                $counter++; // Increment the counter
            }
            ?>
        </div>

    </div>
    <style>
        .room-card {
            margin-bottom: 20px;
            /* Adjust the value for more or less space between rows */
        }

        .room-cards-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            /* Adjust the gap between cards */
        }
    </style>
</body>

</html>

<?php include('footer.php') ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Initialize Bootstrap tooltips
    document.addEventListener('DOMContentLoaded', function () {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl, {
                customClass: 'inline-tooltip'
            });
        });
    });
</script>

</body>

</html>