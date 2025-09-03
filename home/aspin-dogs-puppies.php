<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aspin Dog & Puppy Breed | Petpal</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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

.nav-item ul{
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
    box-shadow: 0 8px 16px rgba(0,0,0,0.2);
    border-radius: 15px;
    width:  100%;
}

.dropdown a:hover {
    text-decoration: underline; 
}
.dropdown ul li a {
    display: block;
    padding: 10px;
    text-decoration: none;
    color: #194e86;
    text-align: justify;
    
}
.search-container {
    text-align: center;
    margin-top: 40px;
    
}
.search-container i{
    background-color: #f2f4f5;;
    width: 55px;
    padding: 21px ;
    border: 1px solid #fcfcfc;
    border-radius: 4px;
    box-sizing: border-box;
}
.search-container i:hover{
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
    display:flex;
    justify-content: center;
    margin-top:10%;
    gap: 10px;
    
}
.box-container .icon-label{
    color: #045f9c;
}
.box-container i{
    color: #194e86;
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
.box i{
    size: 25px;
}
.icon-large {
    font-size: 70px; 
}
.box span{
    font-size: large;
}
.topnav {
    background-color: #194e86;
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
    width: 80%; 
    height: auto; 
    max-height: 1000px; 
    border-radius: 10px;
    background-color: #ffffff;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    position: absolute;
    top: 69%; 
    left: 50%;
    transform: translate(-50%, -50%);
    box-shadow: 0 2px 5px rgb(0, 0, 0);
    padding: 20px;
    box-sizing: border-box;
    color: #194e86;
    margin-top: 10%;
}
.content {
    display: flex; 
    align-items: flex-start; 
}
.left-image {
    width: 50%; 
    height: 300px;
    border-radius: 5px;
    margin-right: 20px; 
    margin-top: -1px; 
}

.text-content {
    width: 60%; 
}
.text-content h2 {
    margin: 0 0 10px 0;
}
.text-content p {
    margin: 0; 
}
.white-container a {
    text-decoration: underline;
    color: #415d85;
    font-weight: normal;
}

.white-container h1, .white-container p {
    margin: 0;
    padding: 0;
}
.white-container h1 {
    margin-bottom: 5px;
    font-weight: 500;
    color: #49444e;
    font-weight: normal;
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
    color: #49444e;
}

.white-container hr {
    width: 100%;
    margin-top: 15px; 
    margin-bottom: 15px; 
    border: 1px solid #e0e0e0;
    
}
.bar {
    background: #ddd;
    border-radius: 5px;
    margin: 10px 0;
    position: relative;
}

.bar span {
    position: absolute;
    left: 10px;
    color: #333;
}

.progress {
    background: #194e86;
    height: 10px;
    border-radius: 5px;
}

.adopt-container {
    width: 50%;
    height: 18%;
    border-radius: 10px;
    background-color: #ffffff;
    color: #194e86;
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
.top-content h3{
    font-weight: 400;
}
.adopt-image {
    width: 150%; 
    height: 45%;
    border-radius: 10px; 
}
.pets-content {
    margin-top: -70%;
    text-align: center;
    text-decoration: none;
    margin-bottom: 10px;
}

.pets-content h3 {
    font-weight: 600;
    font-size: 25px;
    margin-bottom: 5px;
    margin-top: 1px;
    color: #194e86;

}

.get-button {
    display: flex; 
    align-items: center;
    justify-content: center;
    text-align: center;
    background-color: #194e86 !important;
    color: white !important;
    text-decoration: none !important;
    width: 100%;
    padding: 20px 0;
    text-decoration: none;
    font-size: 20px;
    font-weight: bold;
    opacity: 1; 
    transition: background-color 0.3s ease;
    z-index: 1; 
}

.get-button:hover {
    background-color: #398be2 !important; 
    text-decoration: none; 

}
.pet-image-1,
.pet-image-2,
.pet-image-3 {
    flex: 1;
    height: 100%;
    overflow: hidden;
    position: relative;
}

.pet-image-1 img,
.pet-image-2 img,
.pet-image-3 img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.expand-button {
    position: absolute;
    bottom: 210px; 
    left: 1223px; 
    background-color: #fff;
    padding: 10px; 
    cursor: pointer; 
}
.pet-image-1 img,
.pet-image-3 img {
filter: grayscale(70%); 
opacity: 0.20;
}
.expand-button:hover {
    background-color: #f0f0f0; 
}

.right-button {
    position: fixed; 
    bottom: 400px; 
    right: 90px; 
    padding: 10px;
    background-color: #fff;
    color: #000;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    z-index: 1000;
}

.right-button i {
    font-size: 20px;
}

.left-button {
    position: fixed; 
    bottom: 400px; 
    right: 1230px; 
    padding: 10px;
    background-color: #fff;
    color: #000;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    z-index: 1000;
}

.left-button i {
    font-size: 20px;
}
.pets-available {
    text-align: center;
    padding: 20px;
    margin-top: 68%;
}

.pets-available h2 {
    font-size: 2em;
    margin-bottom: 20px;
    color: #194e86;
    font-weight: 400;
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

.pet-images img, .more-pets-content {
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
    top: 140%;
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
.animal-box:hover{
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
    background-color: #194e86;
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
    background-color:rgba(255, 255, 255, 0.926);
    color: #194e86; 
    font-size: 30px;
    cursor: pointer;
    transition: background-color 0.3s ease, color 0.3s ease;
}
.article-container {
    display: flex;
    justify-content: center;
    margin-top: -10%;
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
    margin-top: -5%;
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
.article-content h3{
    font-weight: 600;
    margin-bottom: 5px;
    margin-top: 5px;
}
.read-more-button {
    display: block;
    align-items: center;
    justify-content: center;
    text-align: center;
    background-color: #194e86;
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
    background-color: #194e86;
    color: #ffffff;
    padding: 40px 20px;
}

.footer-content {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
}

.footer-left, .footer-right {
    width: 45%;
}

.footer-left h3, .footer-right h3 {
    color: #ffffff;
    font-size: 1.2rem;
    margin-bottom: 10px;
}

.footer-left p, .footer-right p {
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

.resources, .adopt, .about-dogs, .about-cats {
    width: calc(25% - 20px);
    margin-right: 20px;
    margin-bottom: 20px;
}

.resources h3, .adopt h3, .about-dogs h3, .about-cats h3 {
    color: #ffffff;
    font-size: 1.1rem;
    margin-bottom: 10px;
}

.resources ul, .adopt ul, .about-dogs ul, .about-cats ul {
    list-style-type: none;
    padding: 0;
}

.resources ul li, .adopt ul li, .about-dogs ul li, .about-cats ul li {
    margin-bottom: 5px;
}

.resources ul li a, .adopt ul li a, .about-dogs ul li a, .about-cats ul li a {
    color: #ffffff;
    text-decoration: none;
    font-size: 0.9rem;
    transition: color 0.3s ease;
}

.resources ul li a:hover, .adopt ul li a:hover, .about-dogs ul li a:hover, .about-cats ul li a:hover {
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
    background-color: #194e86;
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
    position:relative;
    align-items: center;
    margin-right: 85px;
    
}
.nav-item ul{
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

</style>
</head>
<body>  <?php include ('nav.php'); ?>

        <div class="white-container">
            <h1>Aspin, (Asong Pinoy) Dogs & Puppies
           </h1>
               
        <div class="content">
            <img src="img/dog1.jpg" alt="Description" class="left-image">
            <div class="text-content">
                <p>
                    The Aspin, or Asong Pinoy, is a strong and adaptable dog. They are medium-sized with a solid, athletic build and come in many different coat colors and types, from short and smooth to slightly longer and fluffy. Aspins are smart and resourceful, making them loyal pets and excellent protectors of their families.These dogs are known for their confident stride and playful, alert personality. They love to be active and enjoy games, making them great companions for kids and adults alike. Their friendly nature allows them to get along well with other pets, too.Aspins thrive in the warm climate thanks to their short to medium-length coats that keep them comfortable and protect them from pests. They are also low-maintenance when it comes to grooming, which is a bonus for busy owners. Their loyalty and protective instincts make them wonderful family pets.
                </p>
        </div>
        </div>
        <div class="progress-group" style="display: flex; flex-wrap: wrap;">
            <div class="progress-column" style="flex: 1; margin-right: 10px;">
                <span style="font-weight: bold; color: #49444e;">ENERGY LEVEL</span>
                <div class="bar" style="width: 90%;">
                    <div class="progress" style="width: 80%;"></div>
                </div>
                
                <span style="font-weight: bold; color: #49444e;">PLAYFULNESS</span>
                <div class="bar" style="width: 90%;">
                    <div class="progress" style="width: 90%;"></div>
                </div>
               
                <span style="font-weight: bold; color: #49444e;">FRIENDLINESS TO DOGS</span>
                <div class="bar" style="width: 90%;">
                    <div class="progress" style="width: 75%;"></div>
                </div>
                <span style="font-weight: bold; color: #49444e;">FRIENDLINESS TO STRANGERS</span>
                <div class="bar" style="width: 90%;">
                    <div class="progress" style="width: 65%;"></div>
                </div>
                <span style="font-weight: bold; color: #49444e;">EASE OF TRAINING</span>
                <div class="bar" style="width: 90%;">
                    <div class="progress" style="width: 75%;"></div>
                </div>
                <span style="font-weight: bold; color: #49444e;">HEAT SENSITIVITY</span>
                <div class="bar" style="width: 90%;">
                    <div class="progress" style="width: 50%;"></div>
                </div>
            </div>
        
            <div class="progress-column" style="flex: 1;">
                <span style="font-weight: bold; color: #49444e;">EXERCISE REQUIREMENTS</span>
                <div class="bar" style="width: 90%;">
                    <div class="progress" style="width: 70%;"></div>
                </div>
                <span style="font-weight: bold; color: #49444e;">AFFECTION LEVEL</span>
                <div class="bar" style="width: 90%;">
                    <div class="progress" style="width: 85%;"></div>
                </div>
                <span style="font-weight: bold; color: #49444e;">FRIENDLINESS TO OTHERS PETS</span>
                <div class="bar" style="width: 90%;">
                    <div class="progress" style="width: 70%;"></div>
                </div>
                <span style="font-weight: bold; color: #49444e;">WATCHFULLNESS</span>
                <div class="bar" style="width: 90%;">
                    <div class="progress" style="width: 80%;"></div>
                </div>
            
                <span style="font-weight: bold; color: #49444e;">GROOMING REQUIREMENTS</span>
                <div class="bar" style="width: 90%;">
                    <div class="progress" style="width: 60%;"></div>
                </div>
              
                <span style="font-weight: bold; color: #49444e;">VOCALITY</span>
                <div class="bar" style="width: 90%;">
                    <div class="progress" style="width: 55%;"></div>
                </div>
            </div>
        </div>
        <p style="font-size: 0.8em; line-height: 1.2; margin-top: 10px;">
            Disclaimer: While the characteristics mentioned here may frequently represent this breed, dogs are individuals whose personalities and appearances will vary. Please consult the adoption organization for details on a specific pet.
        </p>
    </div>
    <div class="pets-available">
        <h2>Aspin Available for Adoption</h2>
        <div class="pet-images">
            <div class="animal-box">
                <img src="img/dog2.jpg" alt="Animal" class="animal-pic">
                <a href="cat_adoption.html" class="more-animals-button">Popcorn</a>
            </div>
            <div class="animal-box">
                <img src="img/dog4.jpg" alt="Animal" class="animal-pic">
                <a href="cat_adoption.html" class="more-animals-button">Kitkat</a>
            </div>
            <div class="animal-box">
                <img src="img/puppy2.jpg" alt="Animal" class="animal-pic">
                <a href="cat_adoption.html" class="more-animals-button">Mili</a>
            </div>
            <div class="animal-box">
                <img src="img/d11.jpg" alt="Animal" class="animal-pic">
                <a href="adopsite_other.html" class="more-animals-button">MEET THEM</a>
            </div>
        </div>
        </div>    
</body>
</html>
