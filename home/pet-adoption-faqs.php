<?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');


if (!isset($_SESSION['user'])) {
    header("Location: ../login/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet-Adoption Faqs | PetPal</title>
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
    color: #0085dd;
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
    height: 368%;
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
.white-container h1, .white-container p {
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
    height: 16%;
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
.top-content h3{
    font-weight: 400;
}
.adopt-image {
    width: 150%; 
    height: 37%;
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
    font-size: 18px;
    margin-bottom: -5px;
    margin-top: -15px;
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
    background-color: #007bda !important; 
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
    margin-top: 90%;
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
    background-color:rgba(255, 255, 255, 0.926);
    color: #0085dd; 
    font-size: 30px;
    cursor: pointer;
    transition: background-color 0.3s ease, color 0.3s ease;
}
.article-container {
    display: flex;
    justify-content: center;
    margin-top: -5%;
    flex-wrap: wrap; 
    gap: 20px;
}


.article-box {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: center;
    width: 40%;
    max-height: 400px; 
    border: 1px solid #ccc;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    margin-bottom: 50px;
    margin-top: 330px;
}

.article-photo {
    width: 100%;
    height: 70%; 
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
    font-size: 16px; 
    line-height: 1.6;
    margin-top: 5px; 

}
.article-content h3{
    font-weight: 600;
    margin-bottom: 5px;
    margin-top: 5px;
}.read-more-button {
    display: block;
    align-items: center;
    justify-content: center;
    text-align: center;
    background-color: #0085dd;
    color: white;
    width: 100%;
    padding: 15px 0;
    text-decoration: none;
    font-size: 18px;
    font-weight: bold;
    border-top: 1px solid #ccc;
    transition: background-color 0.3s ease;
}
.read-more-button:hover {
    background-color: #007bda; 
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

.footer-left, .footer-right {
    flex: 1;
    min-width: 500px;
}

.footer-left h3{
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
.footer-left p, .footer-right p {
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

.resources, .adopt, .about-dogs, .about-cats {
    flex: 1;
    margin-left: 100px;
}

.resources h3, .adopt h3, .about-dogs h3, .about-cats h3 {
    color: #fff;
    font-size: 1.1rem;
    margin-bottom: 10px;

}

.resources ul, .adopt ul, .about-dogs ul, .about-cats ul {
    list-style: none;
    padding: 0;
}

.resources ul li, .adopt ul li, .about-dogs ul li, .about-cats ul li {
    margin-bottom: 5px;
}

.resources ul li a, .adopt ul li a, .about-dogs ul li a, .about-cats ul li a {
    color: #fff;
    text-decoration: none;
    font-size: 0.9rem;
    transition: color 0.3s ease;
}

.resources ul li a:hover, .adopt ul li a:hover, .about-dogs ul li a:hover, .about-cats ul li a:hover {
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
<body>  
<?php include ('nav.php'); ?>

        <div class="white-container">
            <h1><strong>Pet-Adoption FAQs</strong> </h1>
            <p>
                Thank you for using PetPal! We’re here to help you every step of the way from “just looking” at adoptable pets, to bringing your pet home, to living a long and happy life with your new family member. The following links will take you to some of the most frequently asked questions about adopting a pet that you see on PetPal. If you can’t find the answer below, please contact us (see the bottom of this page) with any additional questions you have.
            </p>
            <h3>How Do I Search For a Pet?</h3>
            <P>
                <br>Petpal.com is a searchable list of pets from shelters and pet owners in Zamboanga City. To find an adoptable pet, you can begin your search using “Adopt or Get Involved” located above. Since PetPal is updated regularly, we recommend that you keep checking back or create a saved search email alert to be notified when new pets matching your search criteria are added to the site.
            </P>
            <p>
                • Is the Pet I See on PetPal Still Adoptable?<br>
Across the shelter and pet owners  in PetPal's, each is responsible for updating adoptable pet listings. To learn about a specific pet, please contact the shelter or owner directly by going to the Petpal or pet owner profile page.
            </p>
            <p>
                • How Often is PetPal Updated?<br>
                Because the shelter and pet owners is responsible for keeping its adoptable pet listings current, PetPal is continuously updated.            </p>
            <h3>How Do I Adopt a Pet I See On Petpal?</h3>
                <p><br>PetPal is a website and searchable database for  animal shelter to post their adoptable pets. While PetPal does provide a web-based adoption platform. Each adoption owner's using our site has its own adoption policies and procedures and solely handles its own pet adoptions. To adopt a pet you see listed on PetPal, please click on the pet’s profile. You will then be given the owner's contact information.
                </p>
                <p>
                    • How Do I Meet a Pet I See on PetPal?<br>
   Once you find a pet you’re interested in adopting, you’ll probably want to meet him or her. Go to the Pet Profile page by clicking on the pet’s picture or name on a search results page. This takes you to the pet’s detail page. Click the owner's profile to directly link you to the shelter or pet's owner profile to inquire further.
                </p>
                <p>
                    • Does Contacting the Shelter or pet owner Reserve the Pet I’m Interested In?<br>
                    Submitting an adoption application does not guarantee that the pet you’ve inquired about will still be available. But For more information regarding the status of your inquiry, or the pet you’ve applied for, please contact the shelter or pet owner that listed the pet. The shelter’s address and pet owner, contact information can also be found on the pet’s profile page.

                </p>
                <p>
                    • How Will I Know If I’ve Been Approved to Adopt a Pet?
                    <br>
                    After submitting an adoption application inquiry, the system will notify you if your application is approved by the shelter or pet owner with the pet you’re interested and they will contact you. You may also reach out to the shelter or pet owner directly to follow up.
                </p>
                <p>
                    • How Long Will It Take to Hear Back from the Adoption?
                    <br>
                    Petpal is a community and, like all communities, each individual is a little bit different. Some days you might send in an inquiry and get a response within a few minutes and other groups may take a few days or a week. Don’t be afraid to follow up with the shelter or pet owner.                </p>
                    <h3>What Are The Requirements For Adopting A Pet?
                    </h3>
                    <P>
                        <br>Each adoption owners that lists its pets on Petpal has its own rules and requirements for adopting pets. If you’re interested in a specific pet, please reach out to the adoption owner that created the pet listing to find out what their policies are.
                    </P>
                    <p>
                        • Will There Be An Adoption Fee?
                        <br>
                        Petpal doesn’t dictate adoption policy, including adoption requirements and fees. If you’re interested in a specific pet and want to pay a fee for adoption, it’s up to you. It’s not a requirement; the payment can be a donation instead. When adopting from another pet owner, it can be free or it depends on both parties to negotiate the terms. However, the primary goal is to help the pet find a loving home.
                        <P>
                            • Why Do Shelters and pet owner accept donations or Fees? 
                            <br>Donations and adoption fees help shelters cover the costs of medical care, food, and transportation for animals. They also support animals with higher medical needs and fund the organization’s mission to rescue and rehome pets. These contributions enable shelters to improve services, facilities, and outreach programs that benefit both animals and the community.
                        </P>
                        <h3>Why Wasn't I Selected to Adopt?
                        </h3>
                        <P>
                            <br>Thank you for thinking adoption first! Each shelter and pet owner has its own adoption standards. Although we do encourage them to do everything possible to facilitate finding good homes for their adoptable pets. We hope you won’t let this one experience change your mind about providing a loving home to a pet in need. Thank you for helping an adoptable pet and we wish you the best of luck in your search to find a new member of your family. If you have specific questions or concerns about a shelter, please contact us below.
                        </P>
                        <h3>How Can I Tell If a shelter or pet owner is Real or a Scam?
                        </h3>
                        <P>
                            <br>All the pet owners who list their pets on Petpal have been thoroughly vetted by our system. If you have any concerns about a shelter or pet owner associated with Petpal, please don't hesitate to contact us. When considering adoption options outside of Petpal, it's important to watch out for potential warning signs. While no single red flag guarantees that a group is illegitimate, encountering multiple concerns may indicate that it's best to continue your search for a pet through other channels. Petpal is committed to ensuring the safety and well-being of all pets listed on our platform.
                        </P>
             

                
        <div class="adopt-container">
            <div class="top-content">
                <img src="img/cat6.jpg" alt="Adoptable Pet" class="adopt-image">
            </div>
            <div class="pets-content">
            <h3>There are pets available for <strong>ADOPTION</strong> in the shelter!</h3>
</div>
             <a href="fostersite.php" class="get-button">CHECK IT OUT!</a>  
        </div>
        </div>
<div class="page-container">    
<div class="pets-available">
    <div class="article-container">
        <div class="article-box">
        <div class="article-photo">
            <img src="img/d7.jpg" alt="Article Photo" class="article-photo">      
</div>
<div class="article-content">
<h3>Everything About Dogs</h3>
<p>Learn more about caring for new dog. </p>
 </div>
     <a href="about-dogs.php" class="read-more-button">READ MORE</a>    
</div>
<div class="article-box">
    <div class="article-photo">
        <img src="img/cat.ar.jpg" alt="Article Photo" class="article-photo">      
</div>
<div class="article-content">
<h3>Everything About Cats</h3>
 <p>Helpful insights on what to expect.</p>
</div>
 <a href="about-cats.php" class="read-more-button">READ MORE</a>    
</div>
</div>
    </div>
    <?php include ('footer.php') ?>
    </div>
    
</body>
</html>
