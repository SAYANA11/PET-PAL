<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dog Articles | PetPal</title>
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
    width: 58%;
    height: 835%;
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
    color: #194e86;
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
    margin-top: 298%;
}

.pets-available h2 {
    font-size: 2em;
    margin-bottom: 20px;
    color: #194e86;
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
<body>   
<?php include ('nav.php'); ?>

        <div class="white-container">
            <h1>Dog Adoption Tips – Bringing Home a New Rescue Dog
           </h1>
            <p>
                Bringing home a shelter dog that you adopt may be a rescued stray or a dog that someone has voluntarily surrendered for adoption.            </p>
            <P>
                Whether he was born in the bushes behind the laundromat or an adolescent abandoned on the streets by his once-upon-a-time owner, the streetwise stray can be a real challenge to incorporate into your life. The famous “he followed me home, can I keep him, Mom?” canine is a special animal that needs time and space, patience, and understanding.
            </P>
            <p>
                The first few days in your home are special and critical for a pet. Your new dog will be confused about where he is and what to expect from you. Setting up some clear structure with your family for your dog will be paramount in making as smooth a transition as possible.
            </p>
            <p>
                <h3>Before You Bring Your Dog Home:
                </h3>
                <p>
                    <br>
                    • Determine where your dog will be spending most of his time. Because he will be under a lot of stress with the change of environment (from a shelter or foster home to your house), he may forget any housebreaking (if any) he’s learned. Often a kitchen will work best for easy clean-up.
                </p>
                <p> • If you plan on crate training your dog, be sure to have a crate set up and ready to go for when you bring your new dog home. Find out more about<a href="training_dog.html"> crate training your dog</a>.</p>
                <p>
                    • Dog-proof the area where your pooch will spend most of his time during the first few months. This may mean taping loose electrical cords to baseboards; storing household chemicals on high shelves; removing plants, rugs, and breakables; setting up the crate, and installing baby gates.
                </p>
                <p>
                    • Training your dog will start the first moment you have him. Take time to create a vocabulary list everyone will use when giving your dog directions. This will help prevent confusion and help your dog learn his commands more quickly. Not sure which commands to use? Check out<a href="obedience.html"> How to Talk to Your Dog</a>.
                </p>  
                <br>
                <img src="img/d4.jfif" alt="Parents with Adopted Dog" style="width:100%; height:10%; margin-bottom:20px;" > 
<br>
                    <p>
                        <h3>FIRST DAY:
                        </h3>                        <br>
                        <P>
                            • We know moving is stressful — and your new dog feels the same way! Give him time to acclimate to your home and family before introducing him to strangers. Make sure children know how to approach the dog without overwhelming him. Go here for more on introducing dogs and children.
                        </P>
                        <P>
                            • When you pick up your dog, remember to ask what and when he was fed. Replicate that schedule for at least the first few days to avoid gastric distress. If you wish to switch to a different brand, do so over a period of about a week by adding one part new food to three parts of the old for several days; then switch to half new food, half old, and then one part old to three parts new. For more information about your dog’s diet, check out our section on <a href="URL_DOG_NUTRITION"> Dog Nutrition</a>.

                        </P>
                        <P>
                            • On the way home, your dog should be safely secured, preferably in a crate. Some dogs find car trips stressful, so having him in a safe place will make the trip home easier for him and you.
                        </P>
                        <p>
                            • Once home, take him to his toileting area immediately and spend a good amount of time with him so he will get used to the area and relieve himself. Even if your dog does relieve himself during this time, be prepared for accidents. Coming into a new home with new people, new smells and new sounds can throw even the most housebroken dog off-track, so be ready just in case. Need more housetraining tips? Check out our Dog Housetraining section.
                        </p>
                        <P>
                            • From there, start your schedule of feeding, toileting, and play/exercise. From Day One, your dog will need family time and brief periods of solitary confinement. Don’t give in and comfort him if he whines when left alone. Instead, give him attention for good behavior, such as chewing on a toy or resting quietly.
                        </P>
                        <P>
                            • For the first few days, remain calm and quiet around your dog, limiting too much excitement (such as the dog park or neighborhood children). Not only will this allow your dog to settle in easier, but it will also give you more one-on-one time to get to know him and his likes/dislikes. 
                        </P>
                        <P>
                            • If he came from another home, objects like leashes, hands, rolled-up newspapers and magazines, feet, chairs, and sticks are just some of the pieces of “training equipment” that may have been used on this dog. Words like “come here” and “lie down” may bring forth a reaction other than the one you expect. Or maybe he led a sheltered life and was never socialized to children or sidewalk activity. This dog may be the product of a never-ending series of scrambled communications and unreal expectations that will require patience on your part.
                        </P>
                        <P>
                            • Keep him off balconies, elevated porches, and decks. Keep all cleaning supplies, detergents, bleach, and other chemicals and medicines out of the puppy’s reach, preferably on high shelves.
                        </P>
                        <p>
                            • Remove poisonous houseplants, such as amaryllis, mistletoe, holly, or poinsettia, or keep them in hanging baskets up high, where your puppy cannot reach them.
                        </p>
                        <p>
                            • Keep toilet lids closed, unplug electrical cords and remove them from the floor, and keep plastic bags and ribbons out of your puppy’s reach.
                        </p>
                        <br>
                        <h3>FOLLOWING WEEKS:
                        </h3>                        <br>
                        <p>
                            • People often say they don’t see their dog’s true personality until several weeks after adoption. Your dog may be a bit uneasy at first as he gets to know you. Be patient and understanding while also keeping to the schedule you intend to maintain for feeding, walks, etc. This schedule will show your dog what is expected of him as well as what he can expect from you.
                        </p>
                        <p>
                            • After discussing it with your veterinarian to ensure your dog has all the necessary vaccines, you may wish to take your dog to group training classes or the dog park. Pay close attention to your dog’s body language to be sure he’s having a good time — and is not fearful or a dog park bully. If you’re unsure of what signs to watch for, check out this video on safety at the dog park.
                        </p>
                        <p>
                            • To have a long and happy life together with your dog, stick to the original schedule you created, ensuring your dog always has the food, potty time, and attention he needs. You’ll be bonded in no time! For more information on creating a feeding schedule for your dog visit <a href="URL_HOW_TO_TALK_TO_YOUR_DOG"> How Often Should You Feed Your Dog?</a>
                        </p>
                        <br>
                        <img src="img/d11.jpg" alt="Parents with Adopted Dog" style="width:100%; height:10%; margin-bottom:20px;" > 
                        <br>
                        <h3>Responsibilities for the Parents of the Newly Adopted Dog:
                        </h3>                        <br>
                        <p>
                            1. Never, ever leave a child alone with your new dog. Not even for a second to turn your head and answer the phone. The type of relationship we see on TV between children and dogs is a fantasy, and not a reflection of what real dogs can be like with children.
                        </p>
                        <p>
                            2. No one in the family should be encouraging rough play, wrestling, or the dog to play with his mouth on human body parts or clothes. This is especially relevant when an adult member of the household plays with the dog in this manner, because when the child next excites the dog, the dog may be stimulated to play in the same rough manner, thereby putting the child at risk for injury.
                        </p>
                        <p>
                            3. Your dog should be fed his meals in an area completely protected from and away from children, as much for a bit of peace and privacy as it is to prevent guarding behaviors. The dog should also be fed portions that are quickly finished, so there is nothing left in the bowl for the dog to linger over and guard. Empty bowls should be taken up and put away, so the dog won’t consider guarding the feeding area.
                        </p>
                        <p>
                            4. Most children are not bitten by their own dog, but by a friend or neighbor’s dog. This means two things: watch your own dog closely when your child has a friend (or friends) over. Many dogs will tolerate a lot from their own family’s child, but not tolerate a visiting child. Visiting children often do not behave as well as, or may behave differently from your own children, and could bother or provoke your dog. Consequently, if your child’s friends have dogs, you need to, (as a responsible parent) go over and meet the friend’s dog BEFORE you allow your child to visit their house. It is a good idea to see the size and general nature of your child’s friend’s dog, and check to see if the owner of this dog will allow unsupervised interaction between the children and the dog, to ask where and when the dog is fed, and to check if there are any chewable toys or bones lying around, and then to either request that they be picked up and put away while your child visits, or ensure that their dog has no possessiveness problems.
                        </p>
                        <br>
                        <h3>When to Phone the Shelter for Advice:
                        </h3>
                              <br>
                        <p>
                            • Any signs of physical rough play from the dog towards the child
                        </p>
                        <p>
                            • Any signs of displays of rough, physical strength from the dog towards the child
                        </p>
                        <p>
                            • Any growling (even during play)
                        </p>
                        <p>
                            • Any snapping or nipping
                        </p>
                        <p>
                            • Any humping or mounting of the child OR adults
                        </p>
                        <p>
                            • Any avoidance or resentment of physical contact (dog backs off or leaves the room when child hugs or pets or gets close to your dog.)
                        </p>
                        <p>
                            • Any signs the dog is afraid of the child (your dog backs away or tries to escape when the child appears or gets close.)
                        </p>
                        <p>
                            • Your dog seems “jealous” of intimacy or physical affection between parents or especially between child and parent (the dog barks or cuts in between people during intimacy.)
                        </p>
                        <p>
                            • Any signs the dog is guarding his food bowl, his bones, his toys, or “stolen” items (the dog may tense up, freeze, stiffen, growl, snap, show his teeth, snarl, or just give a ‘hairy eyeball’ to anyone approaching or coming to near his item.)
                        </p>
                        <p>
                            • Your dog seems out of control or disobedient and “wild” with children who are playing or running around.
                        </p>
                        <p>
                            Remember that with proper puppy care, your new pet will grow into a happy, healthy dog — and provide you with love and companionship for years to come.
                        </p>
                
        <div class="adopt-container">
            <div class="top-content">
                <img src="img/cat6.jpg" alt="Adoptable Pet" class="adopt-image">
            </div>
            <div class="pets-content">
                <h3>Find your best <strong>MATCH</strong></h3>
             </div>
             <a href="adoptsite_dog.html" class="get-button">GET STARTED</a>  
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
    <h3>Dog Adoption Articles</h3>
     <p>Learn more about caring for new dog. </p>
 </div>
     <a href="training_dog.html" class="read-more-button">READ MORE</a>    
</div>
<div class="article-box">
    <div class="article-photo">
        <img src="img/cat.ar.jpg" alt="Article Photo" class="article-photo">      
</div>
<div class="article-content">
<h3>Cat Adoption Articles</h3>
 <p>Helpful insights on what to expect.</p>
</div>
 <a href="" class="read-more-button">READ MORE</a>    
</div>
</div>
    </div>
    </div>
</body>
</html>
