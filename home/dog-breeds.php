<?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'user') {
    header("Location: ../login/login.php");  // Redirect to login page
    exit();
}
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore All Dogs and Puppy Breeds | Petpal</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    
<style>
.background-container {
    background-image: url(img/dogw.jpg); 
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    min-height: 75vh; 
    padding: 40px; 
    position: relative;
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
.search-breed-container {
  text-align: center;
  margin: 40px auto;
  padding: 20px;
  max-width: 600px;
  background-color: rgba(255, 255, 255, 0.795);
  border-radius: 12px;
  box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
}

.search-breed-container h2 {
  font-size: 26px;
  color: #0085dd;
  margin-bottom: -10px;
  font-weight: normal;
}

.input-container {
  position: relative;
  margin-bottom: 20px;
}

input[type="text"] {
  width: 100%;
  padding: 12px 50px 12px 20px;  
  font-size: 16px;
  border: 2px solid #ddd;
  border-radius: 8px;
  transition: border-color 0.3s;
}

input[type="text"]:focus {
  border-color: #0085dd;
  outline: none;
}

.search-btn {
  position: absolute;
  right: 10px;
  top: 50%;
  transform: translateY(-50%);
  background-color: transparent;
  border: none;
  color: #0085dd;
  cursor: pointer;
  font-size: 18px;
  padding: 0;
}

.search-btn i {
  font-size: 20px;
}

.clear-btn {
  position: absolute;
  right: 40px;
  top: 50%;
  transform: translateY(-50%);
  background-color: transparent;
  border: none;
  font-size: 18px;
  cursor: pointer;
  color: #ccc;
  display: none;
}

input[type="text"]:not(:placeholder-shown) + .clear-btn {
  display: block;
}

input::-webkit-calendar-picker-indicator {
  display: none !important;
}
.overlay-link {
    text-decoration: none; 
    font-size: 18px; 
    font-weight: bold;
    color: #0085dd; 
}
.overlay-link:hover {
    text-decoration: underline; 
}
.more-animals-button {
    display: inline-block; 
    background-color: #fff; 
    font-weight: normal;
    color: #0085dd; 
    font-size: 15px; 
    border-radius: 5px; 
    text-decoration: none; 
    transition: background-color 0.3s; 
}

.more-animals-button:hover {
    background-color: #ffffff; 
    text-decoration: underline; 
}
.pagination {
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 20px 0; 
}

.pagination-button {
    background-color: #0085dd; 
    color: #fff; 
    border: none;
    border-radius: 100px;
    padding: 15px 40px;
    margin: 0 10px;
    cursor: pointer;
    font-size: 15px;
    font-weight: bolder;
    transition: background-color 0.3s;
}

.pagination-button:hover {
    background-color: #045f9c;
}

.page-info {
    font-size: 16px;
    color: #49444e; 
    margin: 0 10px;
    font-weight: bold;
}
.pets-available h2 {
    margin-top: -10px; 
    color: #49444e;
    font-weight: normal;
    margin-bottom: -10px;
}
@media (max-width: 768px) {
  .search-breed-container {
    padding: 15px;
  }

  .search-btn {
    padding: 10px 20px;
    font-size: 14px;
  }

  input[type="text"] {
    padding: 10px 45px 10px 15px;
    font-size: 14px;
  }
}

.tooltip-inner {
  background-color: rgba(0, 000, 000, 0.9); 
  color: white;
  font-size: 14px;
  padding: 10px;
  border-radius: 5px;
  max-width: 300px;
  text-align: center;
}

.tooltip-arrow {
    color: rgba(0, 133, 221, 0.9);
}
.info-icon {
    font-size: 18px; 
    color: #3498db; 
    cursor: pointer; 
    margin-left: 220px; 
    vertical-align: middle; 
    transition: color 0.3s ease-in-out; 
    position: relative;
    top: -25px; 
}
.info-icon:hover {
    color: #1d6fa5; 
}


</style>
</head>
<body>
<?php include ('nav.php'); ?>
    <div class="pets-available">
        <h2>Dog Breeds</h2>              <i class="fas fa-info-circle info-icon"
               data-bs-toggle="tooltip" 
               data-bs-placement="right" 
               title="The best chance for a successful match is finding a dog or puppy that will be a fit for your lifestyle, activity level, and living conditions."></i>
        <div class="pet-images">
            <div class="animal-box">
            <img src="img/dog1.jpg" alt="Animal" class="animal-pic">
            <a href="aspin-dog-breeds.php" class="overlay-link">
            <div class="overlay-text" style="background-color: #0085dd ;color: #ffffff; padding: 10px;">Aspin</div>
            </a>                
            </div>
            <div class="animal-box">
                <img src="img/db4.jpg" alt="Animal" class="animal-pic">
                <a href="beagle.php" class="overlay-link">
                <div class="overlay-text" style="background-color: #0085dd ;color: #ffffff; padding: 10px;">Beagel</div>
                </a>                
            </div>
            <div class="animal-box">
                <img src="img/dc1.jpg" alt="Animal" class="animal-pic">
                <a href="chihuahua.php" class="overlay-link">
                <div class="overlay-text" style="background-color: #0085dd ;color: #ffffff; padding: 10px;">Chihuahua</div>
                </a>                
            </div>
            <div class="animal-box">
                <img src="img/dogf4.jpg" alt="Animal" class="animal-pic">
                <a href="chowchow.php" class="overlay-link">
                <div class="overlay-text" style="background-color: #0085dd ;color: #ffffff; padding: 10px;"> Chow Chow</div>
                </a>                
            </div>
        </div>
        <div class="pet-images">
            <div class="animal-box">
                <img src="img/dogb2.jpg" alt="Animal" class="animal-pic">
                <a href="germanshepherd.php" class="overlay-link">
                <div class="overlay-text" style="background-color: #0085dd ;color: #ffffff; padding: 10px;">German Shepherd</div>
                </a>                
            </div>
            <div class="animal-box">
                <img src="img/dogb3.jpg" alt="Animal" class="animal-pic">
                <a href="Pitbull.php" class="overlay-link">
                <div class="overlay-text" style="background-color: #0085dd ;color: #ffffff; padding: 10px;"> Pit Bull</div>
                </a>                
            </div>
            <div class="animal-box">
                <img src="img/db1.jpg" alt="Animal" class="animal-pic">
                <a href="poodle.php" class="overlay-link">
                <div class="overlay-text" style="background-color: #0085dd ;color: #ffffff; padding: 10px;">Poodle</div>
                </a>                
            </div>
            <div class="animal-box">
                <img src="img/dogb1.webp" alt="Animal" class="animal-pic">
                <a href="shihtzu.php" class="overlay-link">
                <div class="overlay-text" style="background-color: #0085dd ;color: #ffffff; padding: 10px;">Shih Tzu</div>
                </a>                
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function () {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.forEach(function (tooltipTriggerEl) {
                new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
</body>
</html>
<?php include ('footer.php') ?>
