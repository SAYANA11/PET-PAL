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
    <title>Dog Behavior | PetPal</title>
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
    height: 590%;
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
    color: #1464b9;
    font-weight: normal;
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
    height: 9%;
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
    font-weight: 600;
    font-size: 20px;
    margin-bottom: -10px;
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
    margin-top: 298%;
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
    color: #0085dd; 
    font-size: 30px;
    cursor: pointer;
    transition: background-color 0.3s ease, color 0.3s ease;
}
.article-container {
    display: flex;
    justify-content: center;
    margin-top: 20%;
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
            <h1>Understanding Dog Behavior: A Guide to a Happy and Harmonious Relationship
           </h1>
           <p>
            Dogs are intelligent, social animals with behaviors deeply rooted in their instincts and individual personalities. Understanding your dog’s behavior is essential for building trust and fostering a positive relationship. Below is a comprehensive guide to common dog behaviors and what they mean.
            <video width="100%" height="80%" style="margin-top:5px; margin-bottom:10px;" controls>
                <source src="img/Understanding Dog Behaviour.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </P>
                <p>
                    <h3>1. Communication Through Body Language</h3>
                </p>
                <p>
                    Dogs primarily communicate through body language, and learning to interpret these signals can help you understand their emotions and needs.
                    <br> <strong>Happy and Relaxed:</strong> 
                    <br> • Tail wagging loosely
                    <br> • Soft eyes, slightly open mouth
                    <br> • Relaxed body posture
    
                    <br> <Strong>Fear or Anxiety:</Strong>
                    <br> • Tucked tail
                    <br> • Ears pinned back
                    <br> • Cowering or hiding
                    <br> • Panting, licking lips, or yawning
                    
                    <br> <Strong>Aggression:</Strong>                
                    <br> • Stiff body posture
                    <br> • Growling or snarling
                    <br> • Ears forward, teeth bared
                    <br> • Direct, hard stare
                    
                    <br> <Strong>Curiosity or Alertness:</Strong>                
                    <br> • Ears perked up
                    <br> • Tail held high
                    <br> • Leaning forward
                </P>
                <p>
                <h3>2. Barking</h3>
                </p>
                <p>
                    Barking is a natural behavior, but understanding why your dog is barking is key to addressing it.
                    <br> • <strong>Excitement:</strong> High-pitched, rapid barking, often accompanied by wagging tail.
                    <br> • <strong>Alarm/Warning:</strong> Loud, sharp barks to signal potential danger or intruders.
                    <br> • <strong>Attention-Seeking:</strong>Attention-Seeking: Repetitive barking to get your focus or express boredom.
                    <br> • <strong>Separation Anxiety:</strong> Continuous barking when left alone, often accompanied by destructive behavior.
                    <br><strong>What to Do:</strong>
                    • Identify the cause of barking and address it, whether through training, mental stimulation, or removing triggers.
                    <br> • Teach the “quiet” command using positive reinforcement.
                </P>
                <p>
                    <h3>3. Chewing</h3>
                </p>
                <p>
                    Chewing is a natural behavior, especially for puppies teething or dogs seeking mental stimulation.
                    <br><strong>Why Dogs Chew:</strong>
                    <br> • Teething discomfort (puppies)
                    <br> • Boredom or anxiety
                    <br> • Exploring their environment
                    <br><strong>What to Do:</strong>
                    <br> • Provide chew toys to redirect destructive chewing.
                    <br> • Avoid giving household items like old shoes or socks, as this can confuse them.
                    <br> • Use deterrent sprays on furniture or inappropriate items.            
                   </P>
                   
                <p>
                    <h3>4. Digging</h3>
                </p>
                <p>
                    Some dogs have an instinctual need to dig, especially breeds like Terriers or Huskies.
                    <br><strong>Reasons for Digging:</strong>
                    <br> • Seeking cool spots to lie down
                    <br> • Burying toys or food
                    <br> • Escaping confinement
                    <br> • Boredom or anxiety
                    <br><strong>What to Do:</strong>
                    <br> • Provide a designated digging area, like a sandbox.
                    <br> • Ensure your dog gets enough exercise and mental stimulation.
                    <br> • Secure your yard to prevent escape digging.
                </P>
                <p>
                    <h3>
                        5. Jumping
                    </h3>
                </p>
                <p>
                Dogs often jump to greet people or seek attention.  
                <br><strong>What to Do:</strong>
                <br> • Provide a designated digging area, like a sandbox.
                <br> • Ignore your dog when they jump and reward calm behavior.
                <br> • Teach the “sit” command as an alternative greeting.
                <br> • Be consistent, ensuring all family members and visitors follow the same rules.
            </p>
                <p>
                    <h3>6. Separation Anxiety</h3>
                   </p>
                   <p>
                    Dogs are social animals, and some struggle with being left alone.
                    <br><strong>Signs of Separation Anxiety:</strong>
                    <br> • Destructive behavior
                    <br> • Excessive barking or howling
                    <br> • Pacing or drooling
                 
                    <br><strong>What to Do:</strong>
                    Gradually increase the time you spend away from your dog to build confidence.
                    <br> •Provide interactive toys or puzzles to keep them occupied.
                    <br> •Avoid long, emotional goodbyes or greetings
                   </P>
                   <p>
                    <h3>7. Socialization and Play</h3>
                </p>
                <p>
                    Proper socialization is crucial for a well-adjusted dog.
    
                    <br><strong>Puppy Socialization:</strong> Expose puppies to various people, animals, and environments during their early months.
                    <br><strong>Play Behavior:</strong> Dogs use play to bond and practice social skills. This may include chasing, play-biting, and bowing (the “play bow”).
                    <br><strong>What to Do:</strong>
                    <br> • Encourage positive interactions with other dogs and people.
                    <br> • Monitor play to ensure it remains friendly and doesn’t escalate into aggression.
                    <br> • Some dogs have an instinctual need to dig, especially breeds like Terriers or Huskies.
                </p>
                <p>
                    <h3> 8. Excessive Licking</h3>
                </p>
                <p>
                    Licking is a natural behavior that can mean various things:
                    <br> • Affection or bonding
                    <br> • Grooming themselves or others
                    <br> • Anxiety or compulsion
                    <br><strong>What to Do:</strong>
                    <br> • If licking becomes obsessive, redirect their attention with toys or activities.
                    <br> • Consult a veterinarian if licking is due to allergies or health issues.
                </p>
                <p>
                    <h3> 9. Resource Guarding</h3>
                </p>
                <p>
                    Some dogs exhibit protective behavior over food, toys, or sleeping areas.
                    <br><strong>What to Do:</strong>
                    <br> • Avoid punishing the dog; this can worsen the issue.
                    <br> • Practice trading objects by offering something of higher value.
                    <br> • Seek professional training if the behavior persists.
                </p>
                <p>
                    <h3>10. Training and Behavior Modification</h3>
                </p>
                <p>
                    Training is essential for managing and improving behavior.
                    <br><strong>What to Do:</strong>
                    <br> • Positive Reinforcement: Reward good behavior with treats, praise, or play.
                    <br> • Consistency: Stick to the same commands and routines.
                    <br> • Patience: Behavioral changes take time and effort.
                </p>
        <div class="adopt-container">
            <div class="top-content">
                <img src="img/dogb3.jpg" alt="Adoptable Pet" class="adopt-image">
            </div>
            <div class="pets-content">
                <h3>Looking for a Dog to <strong>Adopt?</strong></h3>
             </div>
             <a href="adoptsite_dog.php" class="get-button">CHECK IT NOW!</a>  
        </div>
        </div>
</body>
</html>
