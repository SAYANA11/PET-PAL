<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome to PetPal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f5f7fa;
      margin: 0;
      padding: 0;
      background-image: url(behavior\ dog.jpg); 
      background-size: cover; 
      background-position: center;
    }

    .navbar,
    .navigation,
    .footer {
      background-color: #0085dd;
      color: white;
    }

    .hero {
      text-align: center;
      padding: 100px 20px; 
      color: white;
    }

    .hero h1 {
      font-size: 3rem;
      font-weight: bold;
      color: white;
    }

    .hero p {
      font-size: 1.2rem;
      margin-top: 10px;
      font-weight: 700;
      color: white;
    }

    .hero .btn {
      background-color: white;
      color: #0085dd;
      border: none;
    }

    .hero .btn:hover {
      background-color: #0085dd;
      color: white;
    }

    .features {
      padding: 20px 10px;
      
    }

    .features h2 {
      font-weight: bold;
      margin-bottom: 30px;
      text-align: center;
      color: #ffffff;
    }

    .features .card {
      border: none;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      transition: transform 0.2s;
    }

    .features .card:hover {
      transform: translateY(-10px);
    }


    .navigation {
      padding: 10px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 75px;
    }

    .navigation ul {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
    }

    .navigation .nav-item {
      margin: 0 15px;
      position: relative;
    }

    .navigation .nav-link {
      color: white;
      text-decoration: none;
    }

    .navigation .dropdown ul {
      list-style: none;
      margin: 0;
      padding: 10px 0;
      position: absolute;
      display: none;
      background-color: white;
      border: 1px solid #ddd;
      border-radius: 5px;
      box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
      z-index: 1000;
      width: 200px;
    }

    .navigation .dropdown ul li {
      padding: 10px 15px;
    }

    .navigation .dropdown ul li a {
      color: #0085dd;
      text-decoration: none;
    }

    .navigation .dropdown ul li a:hover {
      text-decoration: underline;
    }

    .navigation .nav-item:hover .dropdown ul {
      display: block;
    }

    .topnav-right {
      display: flex;
      align-items: center;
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
    }
  .footer {
  padding: 20px 20px;
  background-color: #0085dd;
  color: white;
}

.footer-content {
  display: flex;
  justify-content: space-between; 
  align-items: flex-start; 
  flex-wrap: wrap; 
}

.footer-left,
.resources,
.footer-right {
  flex: 1; 
  margin-right: 20px;
  min-width: 250px; 
}

.footer-left h3, .resources h3, .footer-right h3 {
  font-weight: bold;
}

.social-icons a {
  margin-right: 10px;
  color: white;
  font-size: 20px;
}

.footer-bottom {
  text-align: center;
  padding: 10px 0;
  background-color: #0085dd;
  color: white;
}
.resources a{
 color: white;
 
}
.topnav-right .btn {
    border-radius: 5px;
    background-color: whitesmoke;
    color: #0085dd;
    border: none;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: large;
    text-decoration: none; 
  }

  .topnav-right .btn:hover {
    background-color: #058feb; 
    color: whitesmoke; 
    transition: 0.3s ease;
  }
  </style>
</head>
<body>

<!-- Navigation -->
<nav class="navigation">
  <a href="index1.php">
    <div class="logo">
      <img src="f.logo.png" alt="Logo" style="width: 100px; height: auto;">
    </div>
  </a>
  <ul>
    <li class="nav-item">
      <a href="#" class="nav-link">Adopt or Get Involved</a>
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
      <a href="#" class="nav-link">Dogs and Puppies</a>
      <div class="dropdown">
        <ul>
          <li><a href="adoptsite_dog.php">Dog Adoption</a></li>
          <li><a href="dog-breeds.php">Dog Breeds</a></li>
          <li><a href="about-dogs.php">About Dogs</a></li>
        </ul>
      </div>
    </li>
    <li class="nav-item">
      <a href="#" class="nav-link">Cats and Kittens</a>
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
    <a href="login/login.php" class="btn btn-light btn-lg px-4">
      Login
    </a>
  </div>
</nav>

<!-- Hero Section -->
<div class="hero">
  <h1>Welcome to PetPal</h1>
  <p>Your trusted partner in pet adoption, fostering, and care.</p>
  <a href="home/index1.php" class="btn btn-light btn-lg mt-3">Get Started</a>
</div>

<!-- Features Section -->
<div class="features">
  <div class="container">
    <h2>Why Choose PetPal?</h2>
    <div class="row g-4 mt-4">
      <div class="col-md-4">
        <div class="card p-4">
          <div class="card-body text-center">
            <i class="fas fa-paw fa-3x text-primary"></i>
            <h5 class="card-title mt-3">Find Your Perfect Pet</h5>
            <p class="card-text">Browse pets available for adoption and find the perfect match for your family.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-4">
          <div class="card-body text-center">
            <i class="fas fa-heart fa-3x text-danger"></i>
            <h5 class="card-title mt-3">Foster & Care</h5>
            <p class="card-text">Provide temporary homes for pets in need and help them thrive.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-4">
          <div class="card-body text-center">
            <i class="fas fa-user-shield fa-3x text-success"></i>
            <h5 class="card-title mt-3">Safe & Secure</h5>
            <p class="card-text">A trusted platform for both pet owners and adopters, ensuring responsible care.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<footer class="footer">
  <div class="footer-content">
      <div class="footer-left">
          <h3>Contact Us</h3>
          <p>Email: PetPal@gmail.com</p>
          <p>Phone: 0925638137 | 062-931-4567</p>
          <p>Address: 123 Main St, Zamboanga City, Philippines</p>
      </div>
      <div class="resources">
          <h3>RESOURCES</h3>
          <ul>
              <li><a href="pet-adoption-faqs.php">FAQs</a></li>
              <li><a href="#">Put PETPAL On Your Site</a></li>
              <li><a href="#">For Developers</a></li>
          </ul>
      </div>
      <div class="footer-right">
          <h3>Follow Us</h3>
          <div class="social-icons">
              <a href="#" class="social-icon"><i class="fab fa-facebook"></i></a>
              <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
              <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
              <a href="#" class="social-icon"><i class="fab fa-pinterest"></i></a>
          </div>
      </div>
  </div>
  </div>
  <div class="footer-bottom">
      <p>&copy; 2024 PETPAL. All rights reserved.</p>
      <p>Designed by PETPAL</p>
  </div>
</footer>

</body>
</html>
