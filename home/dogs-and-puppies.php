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
    background-image: url(img/dog.jpg); 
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
  background-color: rgba(255, 255, 255, 0.479); 
  border-radius: 12px;
  box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
}

.search-breed-container h2 {
  font-size: 26px;
  color: #194e86;
  margin-bottom: 20px;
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
  border-color: #194e86;
  outline: none;
}

.search-btn {
  position: absolute;
  right: 10px;
  top: 50%;
  transform: translateY(-50%);
  background-color: transparent;
  border: none;
  color: #194e86;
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
    color: #194e86; 
}
.overlay-link:hover {
    text-decoration: underline; 
}
.more-animals-button {
    display: inline-block; 
    background-color: #fff; 
    font-weight: normal;
    color: #194e86; 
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
    background-color: #194e86; 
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
    margin-top: 20px; 
    color: #49444e;
    font-weight: normal;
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
</style>
</head>
<body>
<?php include ('nav.php'); ?>

    <div class="background-container">
        <div class="search-breed-container">
            <h2>Find Your Perfect Dog or Puppy Breed</h2>
            <form action="#">
              <div class="input-container">
                <input type="text" id="breed-search" name="breed-search" placeholder="Search breed name...">
                <button type="submit" class="search-btn">
                  <i class="bx bx-search"></i>
                </button>
                <button type="button" class="clear-btn" onclick="document.getElementById('breed-search').value = '';">&times;</button>
              </div>
            </form>
          </div>
    </div>
    <div class="pets-available">
        <h2>Dog Breeds</h2>
        <div class="pet-images">
            <div class="animal-box">
                <img src="img/dog1.jpg" alt="Animal" class="animal-pic">
                <a href="aspin-dogs-puppies.html" class="overlay-link">
                    <div class="overlay-text">Aspin</div>
                </a>                
                <a href="cat_adoption.html" class="more-animals-button">View available for Adoption</a>
            </div>
            <div class="animal-box">
                <img src="img/db4.jpg" alt="Animal" class="animal-pic">
                <a href="cat_adoption.html" class="overlay-link">
                    <div class="overlay-text"> Beagle </div>
                </a>                
                <a href="cat_adoption.html" class="more-animals-button">View available for Adoption</a>
            </div>
            <div class="animal-box">
                <img src="img/dc1.jpg" alt="Animal" class="animal-pic">
                <a href="cat_adoption.html" class="overlay-link">
                    <div class="overlay-text"> Chihuahua</div>
                </a>                
                <a href="cat_adoption.html" class="more-animals-button">View available for Adoption</a>
            </div>
            <div class="animal-box">
                <img src="img/dogf4.jpg" alt="Animal" class="animal-pic">
                <a href="cat_adoption.html" class="overlay-link">
                    <div class="overlay-text"> Chow Chow</div>
                </a>                
                <a href="cat_adoption.html" class="more-animals-button">View available for Adoption</a>
            </div>
        </div>
        <div class="pet-images">
            <div class="animal-box">
                <img src="img/dogb2.jfif" alt="Animal" class="animal-pic">
                <a href="cat_adoption.html" class="overlay-link">
                    <div class="overlay-text">German Shepard</div>
                </a>                
                <a href="cat_adoption.html" class="more-animals-button">View available for Adoption</a>
            </div>
            <div class="animal-box">
                <img src="img/dogb3.jpg" alt="Animal" class="animal-pic">
                <a href="cat_adoption.html" class="overlay-link">
                    <div class="overlay-text"> Pit Bull Terrier</div>
                </a>                
                <a href="cat_adoption.html" class="more-animals-button">View available for Adoption</a>
            </div>
            <div class="animal-box">
                <img src="img/db1.jpg" alt="Animal" class="animal-pic">
                <a href="cat_adoption.html" class="overlay-link">
                    <div class="overlay-text"> Poodle</div>
                </a>                
                <a href="cat_adoption.html" class="more-animals-button">View available for Adoption</a>
            </div>
            <div class="animal-box">
                <img src="img/dogb1.webp" alt="Animal" class="animal-pic">
                <a href="cat_adoption.html" class="overlay-link">
                    <div class="overlay-text">Shih Tzu</div>
                </a>                
                <a href="cat_adoption.html" class="more-animals-button">View available for Adoption</a>
            </div>
        </div>
        <div class="pagination">
            <span class="page-info">1/10</span>
            <button class="pagination-button">NEXT <i class="fas fa-chevron-right"></i></button>
        </div>

    </div>
</body>
</html>
