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

  .container {
    width: 90%;
    max-width: 800px;
    background: #ffffff;
    color: #333;
    border-radius: 15px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
    padding: 30px;
    text-align: center;
    animation: fadeIn 0.6s ease-in-out;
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
    color: #0085dd;
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
  }

  s input[type="radio"],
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

  .pet-option {
    display: inline-block;
    margin-top: -30px;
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

  .pet-option input:checked+label {
    background-color: #0085dd;
    color: #fff;
  }

  .pet-option input:checked+label i {
    color: #fff;
  }

  .pet-option input:checked+label span {
    color: #fff;
  }

  /* Button Styling */
  .btn-primary {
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
    margin-top: 50px;
    transition: background 0.3s, transform 0.2s;
    margin: 50px auto;
    margin-bottom: 10px;
  }

  .btn-primary:hover {
    background: #009de0;
    transform: translateY(-3px);
  }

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

  #smallBtn {
    width: 70px;
    height: 70px;
    font-size: 12px;
  }

  #mediumBtn {
    width: 80px;
    height: 80px;
    font-size: 16px;
  }

  #largeBtn {
    width: 100px;
    height: 100px;
    font-size: 20px;
  }

  #smallBtn .fas {
    font-size: 20px;
  }

  #mediumBtn .fas {
    font-size: 28px;
  }

  #largeBtn .fas {
    font-size: 36px;
  }

  #smallBtn {
    background: linear-gradient(135deg, #ff7e5f, #feb47b);
    color: white;
  }

  #smallBtn:hover {
    background: linear-gradient(135deg, #feb47b, #ff7e5f);
  }

  #mediumBtn {
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    color: white;
  }

  #mediumBtn:hover {
    background: linear-gradient(135deg, #2575fc, #6a11cb);
  }

  #largeBtn {
    background: linear-gradient(135deg, #00c6ff, #0072ff);
    /* Gradient from cyan to blue */
    color: white;
  }

  #largeBtn:hover {
    background: linear-gradient(135deg, #0072ff, #00c6ff);
    /* Reversed gradient on hover */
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

  #characteristicsForm label {
    display: block;
    margin: 10px 0;
  }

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
    margin-top: 50px;
    transition: background 0.3s, transform 0.2s;
    margin: 50px auto;
    margin-bottom: 10px;
  }

  #submitBtn:hover {
    background-color: #009de0;
    transform: translateY(-3px);

  }

  .checkbox-label {
    display: flex;
    align-items: center;
    margin: 5px 0;
  }

  .checkbox-label input {
    margin-right: 10px;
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



  .breed-selection h3 {
    font-size: 1.2rem;
    margin-bottom: 8px;
    margin-top: 5px;
  }


  .breed-selection {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
  }

  .breed-selection label {
    display: flex;
    align-items: center;
    font-size: 1rem;
    margin-top: 5px;
    margin-bottom: 10px;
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

  .breed-selection {
    display: none;
    margin-top: 20px;
  }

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

  .size-selection button.selected {
    background-color: #007bff;
    color: white;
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
        <label><input type="checkbox" name="breed[]" value="Siberian Husky"> Siberian Husky</label>
        <label><input type="checkbox" name="breed[]" value="Border Collie"> Border Collie</label>
        <label><input type="checkbox" name="breed[]" value="Chihuahua"> Chihuahua</label>
        <label><input type="checkbox" name="breed[]" value="Cocker Spaniel"> Cocker Spaniel</label>
        <label><input type="checkbox" name="breed[]" value="Great Dane"> Great Dane</label>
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
        <label><input type="checkbox" name="breed[]" value="Norwegian Forest Cat"> Norwegian Forest Cat</label>
        <label><input type="checkbox" name="breed[]" value="Oriental Shorthair"> Oriental Shorthair</label>
        <label><input type="checkbox" name="breed[]" value="American Shorthair"> American Shorthair</label>
        <label><input type="checkbox" name="breed[]" value="Turkish Van"> Turkish Van</label>
      </div>

      <button type="button" id="nextBtnStep2" class="btn-primary">Next</button>
    </div>

    <div class="container" id="step3" style="display: none;">
      <h2>What characteristics do you want?</h2>
      <div class="checkbox-container">
        <label><input type="checkbox" name="characteristic[]" value="Affectionate"> Affectionate</label>
        <label><input type="checkbox" name="characteristic[]" value="Playful"> Playful</label>
        <label><input type="checkbox" name="characteristic[]" value="Loyal"> Loyal</label>
        <label><input type="checkbox" name="characteristic[]" value="Independent"> Independent</label>
        <label><input type="checkbox" name="characteristic[]" value="Intelligent"> Intelligent</label>
        <label><input type="checkbox" name="characteristic[]" value="Energetic"> Energetic</label>
        <label><input type="checkbox" name="characteristic[]" value="Quiet"> Quiet</label>
        <label><input type="checkbox" name="characteristic[]" value="Trainable"> Trainable</label>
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