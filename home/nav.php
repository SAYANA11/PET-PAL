<?php


include('../config/config.php');

// Check if the user ID is set in the session
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
}

$profilepic = "../udash/profile_pic/default.png"; // Default image
$name = "User"; // Default name

$query = "SELECT * FROM user_profile WHERE user_id = '$user_id'";
$result_query = mysqli_query($con, $query);

if ($result_query && mysqli_num_rows($result_query) > 0) {
    $row = mysqli_fetch_assoc($result_query);
    if (!empty($row['picture'])) {
        $profilepic = "../udash/profile_pic/" . $row['picture'];
    }
    if (!empty($row['full_name'])) {
        $name = $row['full_name'];
    }
}
?>
<nav class="navigation">
<style>
        .navigation {
            background-color: #0085dd;
            color: #fff;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 75px;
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
        .logo {
    display: flex;
    align-items: center;
    border-radius: 5px
}
.logo-img {
    width: 110px; 
    height: 90px; 
    border-radius: 40px; 
    position: relative;
    top: 10px;
}


    </style>
    <a href="index1.php">
        <div class="logo">
            <img src="img/f.logo.png" alt="Logo" class="logo-img">
            <span class="logo-name"></span>
        </div>
    </a>
    <ul>
        <li class="nav-item">
            <a href="" class="nav-link">Adopt or Get Involved</a>
            <div class="dropdown">
                <ul>
                    <li><a href="about-us.php">About PetPal</a></li>
                    <li><a href="adopsite_other.php">Adopting Pets</a></li>
                    <li><a href="fostersite.php">Find a Foster Pet</a></li>
                    <li><a href="breedingsite.php">Pet Breeding</a></li>
                </ul>
            </div>
        </li>
        <li class="nav-item">
            <a href="" class="nav-link">Dogs and Puppies</a>
            <div class="dropdown">
                <ul>
                    <li><a href="adoptsite_dog.php">Dog Adoption</a></li>
                    <li><a href="dog-breeds.php">Dog Breeds</a></li>
                    <li><a href="about-dogs.php">About Dogs</a></li>
                </ul>
            </div>
        </li>
        <li class="nav-item">
            <a href="" class="nav-link">Cats and Kittens</a>
            <div class="dropdown">
                <ul>
                    <li><a href="adoptsite_cat.php">Cat Adoption</a></li>
                    <li><a href="cat-breeds.php">Cat Breeds</a></li>
                    <li><a href="about-cats.php">About Cats</a></li>
                </ul>
            </div>
        </li>
        <li class="nav-item">
            <a href="adopsite_other.php" class="nav-link">Other Types of Pets</a>
        </li>
    </ul>
    <div class="topnav-right">
        <a href="../udash/profile.php">
            <img src="<?php echo htmlspecialchars($profilepic, ENT_QUOTES, 'UTF-8'); ?>" alt="user" class="user-img">
        </a>
        <a href="../udash/profile.php">
            <span class="user-name"><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></span>
        </a>
    </div>
</nav>