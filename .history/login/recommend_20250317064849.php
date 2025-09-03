<?php
session_start();
include('../config/config.php');

// Check if user is logged in
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'user') {
  header("Location: ../login/login.php");  // Redirect to login page
  exit();
}
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pet Selection</title>
  <link rel="stylesheet" href="path/to/your/css/styles.css">
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">


</head>
<style>
  /* General Styling */
  body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #005c9a, #009de0);
    color: #fff;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background-size: cover;
  }

/* Ensure the main container keeps everything inside */
.container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    width: 80%; /* Adjust width as needed */
    max-width: 600px; /* Prevents checkboxes from spilling out */
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    overflow: hidden; /* Prevents overflow */
}


  h2,
  h3 {
    text-align: center;
    margin-bottom: 30px;
    font-weight: 700;
    font-size: 2.2rem;
    color: #0085dd;
    margin-top: 5px;
  }

  label {
    display: flex;
    align-items: center;
    font-size: 18px;
    margin: 15px 0;
    padding: 15px;
    border: 2px solid #0085dd;
    border-radius: 10px;
    transition: all 0.3s;
    background-color: #f7f7f7;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    cursor: pointer;
    color: #0085dd;
  }

  label:hover {
    background: rgb(137, 204, 233);
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
  }

  /* Custom Checkbox & Radio Button */
  input[type="radio"],
  input[type="checkbox"] {
    appearance: none;
    width: 25px;
    height: 25px;
    border: 2px solid #0085dd;
    border-radius: 50%;
    margin-right: 15px;
    cursor: pointer;
    transition: all 0.3s;
    position: relative;
  }

  input[type="radio"]:checked,
  input[type="checkbox"]:checked {
    background-color: #0085dd;
    border-color: #0085dd;
  }

  input[type="radio"]:checked::before,
  input[type="checkbox"]:checked::before {
    content: '';
    display: block;
    width: 15px;
    height: 15px;
    background: #0085dd;
    border-radius: 50%;
    margin: 5px auto;
  }

  /* Pet Selection */
  .pet-option {
    display: inline-block;
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 180px;
    height: 180px;
    margin-bottom: 10px;
  }

  .pet-option input {
    display: none;
  }

  .pet-option label {
    display: block;
    font-size: 1.4rem;
    color: #333;
  }

  .pet-option i {
    font-size: 9rem;
    color: #0085dd;
    margin-bottom: 15px;
  }

  .pet-option span {
    font-size: 1.9rem;
    font-weight: 700;
    color: #0085dd;
  }

  /* Selected Pet Option */
  .pet-option input:checked+label {
    background-color: #0085dd;
    color: #fff;
  }

  .pet-option input:checked+label i,
  .pet-option input:checked+label span {
    color: #fff;
  }

  /* Button Styling */
  .btn-primary,
  #submitBtn {
    display: block;
    width: 50%;
    padding: 20px;
    background: #0085dd;
    color: #fff;
    font-size: 1.5rem;
    font-weight: 600;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    margin: 50px auto 10px;
    transition: background 0.3s, transform 0.2s;
  }

  .btn-primary:hover,
  #submitBtn:hover {
    background: #009de0;
    transform: translateY(-3px);
  }

  /* Size Selection */
  .size-selection {
    display: flex;
    justify-content: center;
    gap: 20px;
    padding: 20px;
  }

  button {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 10px;
    background-color: #fff;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s ease;
    outline: none;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    text-align: center;
  }

  /* Size Buttons */
  #smallBtn,
  #mediumBtn,
  #largeBtn {
    color: white;
  }

  #smallBtn {
    width: 70px;
    height: 70px;
    font-size: 12px;
    background: linear-gradient(135deg, #ff7e5f, #feb47b);
  }

  #smallBtn:hover {
    background: linear-gradient(135deg, #feb47b, #ff7e5f);
  }

  #mediumBtn {
    width: 80px;
    height: 80px;
    font-size: 16px;
    background: linear-gradient(135deg, #6a11cb, #2575fc);
  }

  #mediumBtn:hover {
    background: linear-gradient(135deg, #2575fc, #6a11cb);
  }

  #largeBtn {
    width: 100px;
    height: 100px;
    font-size: 20px;
    background: linear-gradient(135deg, #00c6ff, #0072ff);
  }

  #largeBtn:hover {
    background: linear-gradient(135deg, #0072ff, #00c6ff);
  }

  #step3 {
    margin: 20px;
    padding: 20px;
    background-color: #f7f7f7;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }

  #step3 h2 {
    color: #0073c0;
  }

  /* Characteristics Form */
  #characteristicsForm {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
  }

  .checkbox-container {
    display: flex;
    justify-content: space-between;
    width: 100%;
    gap: 20px;
  }

  .checkbox-column {
    width: 48%;
  }

  .checkbox-column label {
    display: block;
  }

  /* Responsive Design */
  @media (max-width: 768px) {
    .container {
      width: 95%;
      padding: 20px;
    }

    h2,
    h3 {
      font-size: 1.8rem;
    }

    label {
      font-size: 16px;
      padding: 12px;
    }

    .btn-primary {
      font-size: 18px;
      padding: 15px;
    }
  }

  /* Fade-In Animation */
  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(20px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
</style>

<body>
  <form id="petForm" method="POST" action="">
    <div class="container fade-in" id="step1">
      <h2>Which pet do you like?</h2>
      <div class="pet-option">
        <input type="radio" name="petType" value="Dog" id="dog">
        <label for="dog">
          <i class="fas fa-dog"></i>
          <span>Dog</span>
        </label>
      </div>
      <div class="pet-option">
        <input type="radio" name="petType" value="Cat" id="cat">
        <label for="cat">
          <i class="fas fa-cat"></i>
          <span>Cat</span>
        </label>
      </div>
      <button type="button" id="nextBtnStep1" class="btn-primary">Next</button>
    </div>

    <div class="container fade-in" id="step2" style="display: none;">
      <h3>Select Breed:</h3>
      <div id="dogBreeds" class="breed-selection">
        <h3>Dog Breeds:</h3>
        <label><input type="checkbox" name="breed[]" value="Golden Retriever"> Golden Retriever</label>
        <label><input type="checkbox" name="breed[]" value="Labrador Retriever"> Labrador Retriever</label>
        <label><input type="checkbox" name="breed[]" value="German Shepherd"> German Shepherd</label>
        <label><input type="checkbox" name="breed[]" value="Poodle"> Poodle</label>
        <label><input type="checkbox" name="breed[]" value="Bulldog"> Bulldog</label>
        <label><input type="checkbox" name="breed[]" value="Beagle"> Beagle</label>
        <label><input type="checkbox" name="breed[]" value="Dachshund"> Dachshund</label>
        <label><input type="checkbox" name="breed[]" value="Shih Tzu"> Shih Tzu</label>
        <label><input type="checkbox" name="breed[]" value="Rottweiler"> Rottweiler</label>
        <label><input type="checkbox" name="breed[]" value="Doberman Pinscher"> Doberman Pinscher</label>
        <label><input type="checkbox" name="breed[]" value="Boxer"> Boxer</label>

      </div>

      <div id="catBreeds" class="breed-selection">
        <h3>Cat Breeds:</h3>
        <label><input type="checkbox" name="breed[]" value="Persian"> Persian</label>
        <label><input type="checkbox" name="breed[]" value="Maine Coon"> Maine Coon</label>
        <label><input type="checkbox" name="breed[]" value="Sphynx"> Sphynx</label>
        <label><input type="checkbox" name="breed[]" value="Bengal"> Bengal</label>
        <label><input type="checkbox" name="breed[]" value="Siamese"> Siamese</label>
        <label><input type="checkbox" name="breed[]" value="Scottish Fold"> Scottish Fold</label>
        <label><input type="checkbox" name="breed[]" value="Ragdoll"> Ragdoll</label>
        <label><input type="checkbox" name="breed[]" value="British Shorthair"> British Shorthair</label>
        <label><input type="checkbox" name="breed[]" value="Abyssinian"> Abyssinian</label>
        <label><input type="checkbox" name="breed[]" value="Birman"> Birman</label>
        <label><input type="checkbox" name="breed[]" value="Russian Blue"> Russian Blue</label>


      </div>

      <button type="button" id="nextBtnStep2" class="btn-primary">Next</button>
    </div>
<style>
  .container-step-3 {
    width: 90%;  /* Increase the width */
    max-width: 800px;  /* Allow more space */
    height: auto;  /* Adjust height dynamically */
    padding: 30px;  /* Increase padding for spacing */
}
</style>
    <div class="container" id="step3" style="display: none;">
      <h2>What characteristics do you want?</h2>
      <div class="checkbox-container">
        <label><input type="checkbox" name="characteristic[]" value="Affectionate"> Affectionate</label>
        <label><input type="checkbox" name="characteristic[]" value="Calm"> Calm</label>
        <label><input type="checkbox" name="characteristic[]" value="Energetic"> Energetic</label>
        <label><input type="checkbox" name="characteristic[]" value="Friendly"> Friendly</label>
        <label><input type="checkbox" name="characteristic[]" value="Loyal"> Loyal</label>
        <label><input type="checkbox" name="characteristic[]" value="Obedient"> Obedient</label>
        <label><input type="checkbox" name="characteristic[]" value="Playful"> Playful</label>
        <label><input type="checkbox" name="characteristic[]" value="Protective"> Protective</label>
        <label><input type="checkbox" name="characteristic[]" value="Quiet"> Quiet</label>
        <label><input type="checkbox" name="characteristic[]" value="Shy"> Shy</label>


      </div>
      <button type="submit" name="submit" class="btn-primary">Submit</button>
    </div>
  </form>

  <script>
    document.getElementById('nextBtnStep1').addEventListener('click', function () {
      const petType = document.querySelector('input[name="petType"]:checked');
      if (petType) {
        document.getElementById('step1').style.display = 'none';
        document.getElementById('step2').style.display = 'block';
        if (petType.value === 'Dog') {
          document.getElementById('dogBreeds').style.display = 'block';
          document.getElementById('catBreeds').style.display = 'none';
        } else {
          document.getElementById('dogBreeds').style.display = 'none';
          document.getElementById('catBreeds').style.display = 'block';
        }
      } else {
        alert('Please select a pet type!');
      }
    });
    document.getElementById('nextBtnStep2').addEventListener('click', function () {
      const breeds = document.querySelectorAll('input[name="breed[]"]:checked');
      if (breeds.length > 0) {
        document.getElementById('step2').style.display = 'none';
        document.getElementById('step3').style.display = 'block';
      } else {
        alert('Please select at least one breed!');
      }
    });
  </script>

  <?php
  // Handle form submission
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $petType = filter_input(INPUT_POST, 'petType', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $breeds = isset($_POST['breed']) ? array_map('htmlspecialchars', $_POST['breed']) : [];
    $characteristics = isset($_POST['characteristic']) ? array_map('htmlspecialchars', $_POST['characteristic']) : [];

    if (empty($petType) || empty($breeds) || empty($characteristics)) {
      echo "<script>alert('Please complete all selections!');</script>";
    } else {
      if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('User not logged in!');</script>";
        exit;
      }
      $user_id = $_SESSION['user_id'];

      $breedsImploded = implode(',', $breeds);
      $characteristicsImploded = implode(',', $characteristics);

      // Prepare the SQL statement with placeholders
      $sql = "UPDATE signup SET recommend = 1, pet_type = ?, breeds = ?, characteristics = ? WHERE user_id = ?";

      // Use mysqli_prepare to prepare the statement
      $stmt = mysqli_prepare($con, $sql);

      if ($stmt === false) {
        die('Error preparing the statement: ' . mysqli_error($con));
      }

      // Bind the parameters (string, string, string, integer)
      mysqli_stmt_bind_param($stmt, "sssi", $petType, $breedsImploded, $characteristicsImploded, $user_id);

      // Execute the statement
      if (mysqli_stmt_execute($stmt)) {
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
        echo '<script>
               Swal.fire({
                   title: "Success!",
                   text: "Preferences have been saved.",
                   icon: "success",
                   confirmButtonText: "OK"
               }).then(function() {
                   window.location.href = "../udash/profile.php";
               });
             </script>';
      } else {
        echo "<script>alert('Error saving preferences: " . mysqli_error($con) . "');</script>";
      }

      // Close the statement
      mysqli_stmt_close($stmt);
    }
  }
  ?>
</body>

</html>