<?php
session_start();
include('../config/config.php');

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
    <title>User Dashboard - PETPAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- for select colors -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .sidebar {
            height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: #fafcfd;
            box-shadow: black;
        }

        .sidebar .nav-link {
            color: black;
            padding: 10px;
        }

        .sidebar .nav-link.active {
            background-color: #0085dd;
            color: white;
            border-radius: 12px;
        }

        .sidebar .nav-link:hover {
            background-color: #007bda;
            color: rgb(0, 0, 0);
            border-radius: 12px;
        }

        .sidebar .nav-link i {
            margin-right: 8px;
        }

        .round-image {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
        }

        .search-container {
            position: relative;
            width: 30px;
        }

        .search-bar {
            padding-left: 70px;
        }

        .search-icon {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
        }

        .content {
            padding: 20px;
            background-color: #e9ecef;
            min-height: 70vh;
        }

        #myPetSection {
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        #petsContainer {
            margin-top: 15px;
        }

        .mb-3 {
            margin-bottom: 15px;
        }

        .btn-primary {
            background-color: #0085dd;
            border: none;
            width: 200px;
        }

        .btn-primary:hover {
            background-color: #007bda;
        }

        .text-center {
            display: flex;

        }

        .form-label {
            font-weight: bold;
        }

        .form-control {
            border-radius: 4px;
            border: 1px solid #ced4da;
        }

        .form-control:focus {
            border-color: #0085dd;
            box-shadow: 0 0 5px rgba(30, 105, 185, 0.25);
        }

        .row {
            margin-bottom: 15px;
        }

        #resultContainer {
            margin-top: 20px;
            padding: 15px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        #resultImage {
            max-width: 100%;
            height: auto;
        }

        .add-new-pet {
            display: flex;
            align-items: center;
            color: #0085dd;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
        }

        .add-new-pet:hover {
            text-decoration: underline;
        }

        .add-new-pet i {
            margin-left: 5px;
        }

        .btn-save {
            display: inline-block;
            outline: 0;
            border: 0;
            cursor: pointer;
            background: 0085dd;
            color: #FFFFFF;
            border-radius: 8px;
            padding: 14px 24px 16px;
            font-size: 18px;
            font-weight: 700;
            line-height: 1;
            transition: transform 200ms, background 200ms;
        }

        .btn-save:hover {
            transform: translateY(-2px);
        }



        .btn-cancel {
            display: inline-block !important;
            outline: 0 !important;
            border: 0 !important;
            cursor: pointer !important;
            background: #ff1d1d !important;
            color: #FFFFFF !important;
            border-radius: 8px !important;
            padding: 14px 24px 16px !important;
            font-size: 18px !important;
            font-weight: 700 !important;
            line-height: 1 !important;
            transition: transform 200ms, background 200ms !important;
        }

        .btn-cancel:hover {
            transform: translateY(-2px) !important;
        }

        .back-arrow {

            display: inline-block;
            outline: 0;
            border: 0;
            cursor: pointer;
            background: #0085dd;
            color: #FFFFFF;
            border-radius: 8px;
            padding: 14px 24px 16px;
            font-size: 18px;
            font-weight: 700;
            line-height: 1;
            transition: transform 200ms, background 200ms;
        }

        .back-arrow:hover {
            transform: translateY(-2px);
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="container-fluid">
                <div class="row">
                    <?php include('sidebar.php'); ?>

                    <div class="col-10 content">
                        <div class="row mt-3 mb-3 align-items-center">
                            <!-- <div class="col">
                            </div>
                            <div class="col-auto d-flex align-items-center">
                                <img src="img/logoo.png" alt="Girl Image" class="round-image">
                                <button class="btn btn-link ms-3">
                                    <i class="fas fa-sign-out-alt"></i>
                                </button>
                            </div> -->
                        </div>
                        <div id="petFormContainer">
                            <a href="pet.php">
                                <button type="button" class="back-arrow">Back</button>
                            </a>
                            <form action="" method="POST" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="petName" class="form-label">Name of Pet</label>
                                        <input type="text" class="form-control" id="petName" name="petName"
                                            placeholder="Enter Pet Name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="pet_age" class="form-label">Age</label>
                                        <select class="form-select" id="pet_age" name="pet_age" required>
                                            <option value="" selected disabled>Select Options</option>
                                            <option value="8-10 weeks">8-10 weeks</option>
                                            <option value="11-14 weeks">11-14 weeks</option>
                                            <option value="15-18 weeks">15-18 weeks</option>
                                            <option value="19-24 weeks">19-24 weeks</option>
                                            <option value="6-8 months">6-8 months</option>
                                            <option value="1-2 years">1-2 years</option>
                                            <option value="3-4 years">3-4 years</option>
                                            <option value="5-6 years">5-6 years</option>
                                            <option value="7 years or more">7 years or more</option>

                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="pet_gender" class="form-label">Gender</label>
                                        <select class="form-select" id="pet_gender" name="pet_gender" required>
                                            <option value="" selected disabled>Select Options</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="pet_weight" class="form-label">Weight (kilo)</label>
                                        <input type="number" class="form-control" id="pet_weight" name="pet_weight"
                                            placeholder="Enter Pet Weight in Kg" required>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <label for="pet_species" class="form-label">Type of Pet</label>
                                            <select class="form-select" id="pet_species_select" name="pet_species"
                                                required onchange="updateBreedOptions()">
                                                <option value="" selected disabled>Select Options</option>
                                                <option value="dog">Dog</option>
                                                <option value="cat">Cat</option>
                                                <option value="others">Others</option> <!-- 'Others' option -->
                                            </select>

                                            <!-- Input field for custom species -->
                                            <input type="text" class="form-control mt-2" id="other_species"
                                                name="other_species" placeholder="Please specify"
                                                style="display:none;" />
                                        </div>

                                        <div class="col-md-6">
                                            <label for="pet_breed" class="form-label">Breed</label>
                                            <select class="form-select" id="pet_breed" name="pet_breed" required>
                                                <option value="" selected disabled>Select Options</option>
                                            </select>

                                            <!-- Input field for custom breed -->
                                            <input type="text" class="form-control mt-2" id="other_breed"
                                                name="other_breed" placeholder="Please specify breed"
                                                style="display:none;" />
                                        </div>
                                    </div>

                                    <script>
                                        // Function to update the breed options based on the selected species
                                        function updateBreedOptions() {
                                            const speciesSelect = document.getElementById('pet_species_select');
                                            const breedDropdown = document.getElementById('pet_breed');
                                            const customSpeciesInput = document.getElementById('other_species');
                                            const customBreedInput = document.getElementById('other_breed');

                                            // Predefined breed options for dog and cat species
                                            const dogBreeds = ["Labrador", "Bulldog", "Golden Retriever", "Poodle"];
                                            const catBreeds = ["Persian", "Siamese", "Maine Coon", "Bengal"];

                                            // Clear previous breed options
                                            breedDropdown.innerHTML = '<option value="" selected disabled>Select Options</option>';
                                            customSpeciesInput.style.display = 'none';
                                            customSpeciesInput.required = false;

                                            customBreedInput.style.display = 'none';
                                            customBreedInput.required = false;

                                            if (speciesSelect.value === 'dog') {
                                                // Add dog breeds to the breed dropdown
                                                dogBreeds.forEach(breed => {
                                                    const option = document.createElement('option');
                                                    option.value = breed.toLowerCase();
                                                    option.textContent = breed;
                                                    breedDropdown.appendChild(option);
                                                });
                                            } else if (speciesSelect.value === 'cat') {
                                                // Add cat breeds to the breed dropdown
                                                catBreeds.forEach(breed => {
                                                    const option = document.createElement('option');
                                                    option.value = breed.toLowerCase();
                                                    option.textContent = breed;
                                                    breedDropdown.appendChild(option);
                                                });
                                            } else if (speciesSelect.value === 'others') {
                                                customSpeciesInput.style.display = 'block';
                                                customSpeciesInput.required = true;

                                                customBreedInput.style.display = 'block';
                                                customBreedInput.required = true;

                                                // Remove 'required' from dropdown since custom breed will be used
                                                breedDropdown.required = false;
                                            }

                                            if (speciesSelect.value === 'dog' || speciesSelect.value === 'cat' || speciesSelect.value === 'others') {
                                                const option = document.createElement('option');
                                                option.value = 'other';
                                                option.textContent = 'Other (Specify Breed)';
                                                breedDropdown.appendChild(option);

                                                breedDropdown.addEventListener('change', function () {
                                                    if (breedDropdown.value === 'other') {
                                                        customBreedInput.style.display = 'block';
                                                        customBreedInput.required = true;

                                                        // Remove 'required' from dropdown since custom breed will be used
                                                        breedDropdown.required = false;
                                                    } else {
                                                        customBreedInput.style.display = 'none';
                                                        customBreedInput.required = false;
                                                        breedDropdown.required = true;
                                                    }
                                                });
                                            }
                                        }
                                    </script>
                                    <div class="col-md-6">
                                        <label for="pet_color" class="form-label">Pet Color</label>
                                        <select id="pet_color" class="form-select" multiple="multiple"
                                            name="pet_color[]" required>

                                            <option value="black">Black</option>
                                            <option value="white">White</option>
                                            <option value="brown">Brown</option>
                                            <option value="spotted">Spotted</option>
                                            <option value="golden">Golden</option>
                                            <option value="grey">Grey</option>
                                            <option value="">Others</option>
                                        </select>
                                        <div class="col-md-6" id="custom_color_container" style="display: none;">
                                            <label for="custom_color" class="form-label">Custom Color</label>
                                            <input type="text" id="custom_color" name="custom_color"
                                                class="form-control" />
                                        </div>
                                        <script>
                                            $(document).ready(function () {
                                                $('#pet_color').select2({
                                                    placeholder: "Select Options",
                                                    allowClear: true
                                                }).on('change', function () {
                                                    if ($(this).find("option[value='']").is(':selected')) {
                                                        $('#custom_color_container').show();
                                                    } else {
                                                        $('#custom_color_container').hide();
                                                    }
                                                });
                                            });
                                        </script>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="pet_health" class="form-label">Health Condition</label>
                                        <select class="form-select" id="pet_health" name="pet_health" required>
                                            <option value="" disabled selected>Select Health Condition</option>
                                            <option value="healthy">Healthy</option>
                                            <option value="injured">Injured</option>
                                            <option value="recovering">Recovering</option>
                                            <option value="vaccinated">Vaccinated</option>
                                            <option value="not_vaccinated">Not Vaccinated</option>
                                            <option value="Allergic Reaction">Allergic Reaction</option>
                                            <option value="Chronic Condition">Chronic Condition</option>
                                            <option value="disabled">Disabled</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <label for="goodWith" class="form-label">Good in a Home With</label>
                                        <select class="form-select" id="good_with" name="good_with[]"
                                            multiple="multiple" required>
                                            <option value="" disabled>Select Options</option>
                                            <option value="active lifestyle">Active Lifestyle</option>
                                            <option value="apartment living">Apartment Living</option>
                                            <option value="cats">Cats</option>
                                            <option value="children">Children</option>
                                            <option value="dogs">Dogs</option>
                                            <option value="elderly people">Elderly People</option>
                                            <option value="first time owners">First-time Pet Owners</option>
                                            <option value="no kids">No Kids</option>
                                            <option value="no other pets">No Other Pets</option>
                                            <option value="outdoor space">Outdoor Space</option>
                                            <option value="other pets">Other Pets</option>
                                            <option value="quiet household">Quiet Household</option>
                                            <option value="working professionals">Working Professionals</option>
                                        </select>
                                    </div>
                                    <script>
                                        $(document).ready(function () {
                                            $('#good_with').select2({
                                                allowClear: true,
                                                placeholder: "Select options"
                                            });
                                        });
                                    </script>


                                    <div class="col-md-6">
                                        <label for="pet_purpose" class="form-label">Purpose</label>
                                        <select class="form-select" id="pet_purpose" name="pet_action" required>
                                            <option value="" selected disabled>Select Post for</option>
                                            <option value="adoption">Adopt</option>
                                            <option value="breeding">Breeding</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="pet_characteristics" class="form-label">Characteristics</label>
                                        <select class="form-select" id="pet_characteristics" multiple="multiple"
                                            name="pet_characteristics[]" required>
                                            <option value="affectionate">Affectionate</option>
                                            <option value="alert">Alert</option>
                                            <option value="calm">Calm</option>
                                            <option value="curious">Curious</option>
                                            <option value="easygoing">Easygoing</option>
                                            <option value="energetic">Energetic</option>
                                            <option value="friendly">Friendly</option>
                                            <option value="good guard dog">Good Guard Dog</option>
                                            <option value="good with cats">Good with Cats</option>
                                            <option value="good with dogs">Good with Dogs</option>
                                            <option value="good with kids">Good with Kids</option>
                                            <option value="independent">Independent</option>
                                            <option value="intelligent">Intelligent</option>
                                            <option value="loyal">Loyal</option>
                                            <option value="obedient">Obedient</option>
                                            <option value="playful">Playful</option>
                                            <option value="protective">Protective</option>
                                            <option value="quiet">Quiet</option>
                                            <option value="shy">Shy</option>
                                            <option value="sociable">Sociable</option>
                                        </select>
                                        <script>
                                            $(document).ready(function () {
                                                $('#pet_characteristics').select2({
                                                    placeholder: "Select Characteristics",
                                                    allowClear: true

                                                });
                                            });
                                        </script>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <label for="pet_description" class="form-label">Description</label>
                                        <textarea class="form-control" id="pet_description" name="pet_description"
                                            placeholder="Provide Some Description" rows="3" required></textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="uploadImage" class="form-label">Upload Image</label>
                                        <input type="file" class="form-control" id="uploadImage" name="pet_image[]"
                                            multiple accept="image/*" required onchange="previewImages(event)">
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <h6>Image Preview:</h6>
                                        <div id="imagePreview" style="display: flex; gap: 10px; flex-wrap: wrap;">
                                            <!-- Images will be displayed here -->
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col text-center">
                                        <!-- Save and Cancel buttons -->
                                        <button type="submit" name="submit" class="btn btn-save me-2">Save</button>
                                        <button type="button" class="btn btn-cancel ms-2"
                                            onclick="window.location.href = 'mypetform.php';">Cancel</button>
                                    </div>
                                </div>

                                <!-- JavaScript for image preview -->
                                <script>
                                    function previewImages(event) {
                                        const imagePreview = document.getElementById('imagePreview');
                                        imagePreview.innerHTML = ''; // Clear previous previews

                                        const files = event.target.files;

                                        for (let i = 0; i < files.length; i++) {
                                            const file = files[i];

                                            if (file && file.type.startsWith('image/')) {
                                                const reader = new FileReader();

                                                reader.onload = function (e) {
                                                    const imgElement = document.createElement('img');
                                                    imgElement.src = e.target.result;
                                                    imgElement.style.width = '100px'; // Set image size
                                                    imgElement.style.height = '100px';
                                                    imgElement.style.objectFit = 'cover';
                                                    imgElement.style.marginRight = '10px';

                                                    imagePreview.appendChild(imgElement);
                                                };

                                                reader.readAsDataURL(file);
                                            } else {
                                                alert('Please select valid image files.');
                                            }
                                        }
                                    }
                                </script>

                                <?php
                                if (isset($_POST['submit'])) {
                                    $user_id = $_SESSION['user_id'];

                                    // Sanitize user input
                                    $petName = mysqli_real_escape_string($con, $_POST['petName']);
                                    $pet_age = mysqli_real_escape_string($con, $_POST['pet_age']);
                                    $pet_gender = mysqli_real_escape_string($con, $_POST['pet_gender']);
                                    $pet_weight = mysqli_real_escape_string($con, $_POST['pet_weight']);
                                    $pet_species = mysqli_real_escape_string($con, $_POST['pet_species']);
                                    // If "Others" is selected, and there's an input for custom species, retrieve it
                                    if ($pet_species === 'others' && !empty($_POST['other_species'])) {
                                        $pet_species = mysqli_real_escape_string($con, $_POST['other_species']);
                                    }
                                    // Capitalize the first letter (for both predefined and custom species)
                                    $pet_species = ucfirst(strtolower($pet_species)); // Ensure the first letter is uppercase and rest lowercase                               
                                    // Handle custom breed for 'Others' species
                                    $pet_breed = mysqli_real_escape_string($con, string: $_POST['pet_breed']);
                                    if ($pet_species === 'others' && !empty($_POST['other_breed'])) {
                                        $pet_breed = mysqli_real_escape_string($con, $_POST['other_breed']);
                                    } elseif ($pet_breed === 'other' && !empty($_POST['other_breed'])) {
                                        $pet_breed = mysqli_real_escape_string($con, $_POST['other_breed']);
                                    }
                                    $pet_breed = ucfirst(strtolower($pet_breed)); // Ensure proper capitalization
                                    $pet_colors = $_POST['pet_color']; // This is an array
                                    $pet_color = implode(',', array_map(function ($color) use ($con) {
                                        return mysqli_real_escape_string($con, $color);
                                    }, $pet_colors));
                                    // Check if there's a custom color
                                    if (!empty($_POST['custom_color'])) {
                                        $custom_color = mysqli_real_escape_string($con, $_POST['custom_color']);
                                        $pet_color .= ',' . $custom_color; // Append the custom color
                                    }
                                    $pet_action = mysqli_real_escape_string($con, $_POST['pet_action']);

                                    // Capitalize the first letter of each word in the 'good_with' array
                                    $good_with = isset($_POST['good_with']) ? $_POST['good_with'] : [];
                                    $good_with = array_map(function ($value) {
                                        return ucwords(str_replace('_', ' ', $value)); // Replace underscores with spaces and capitalize each word
                                    }, $good_with);
                                    $good_with_values = implode(',', $good_with); // Combine the array values into a comma-separated string
                                
                                    // Capitalize the first letter of each word in the 'pet_characteristics' array
                                    $pet_characteristics = isset($_POST['pet_characteristics']) ? $_POST['pet_characteristics'] : [];
                                    $pet_characteristics = array_map(function ($value) {
                                        return ucwords(str_replace('_', ' ', $value)); // Replace underscores with spaces and capitalize each word
                                    }, $pet_characteristics);
                                    $pet_characteristics = implode(',', $pet_characteristics); // Combine the array values into a comma-separated string
                                
                                    // Escape the 'pet_health' value before using in SQL
                                    // Escape and capitalize the first letter of 'pet_health'
                                    $pet_health = isset($_POST['pet_health']) ? $_POST['pet_health'] : '';
                                    $pet_health = ucfirst(mysqli_real_escape_string($con, $pet_health)); // Capitalize first letter
                                

                                    $pet_description = mysqli_real_escape_string($con, $_POST['pet_description']);

                                    // Handle multiple file uploads
                                    $uploaded_images = [];
                                    $upload_errors = [];
                                    $upload_dir = "../udash/pet_images/";

                                    foreach ($_FILES['pet_image']['name'] as $key => $image) {
                                        $image_name = $_FILES['pet_image']['name'][$key];
                                        $temp_image = $_FILES['pet_image']['tmp_name'][$key];

                                        // Check for upload errors
                                        if ($_FILES['pet_image']['error'][$key] == 0) {
                                            $image_path = $upload_dir . basename($image_name);
                                            if (move_uploaded_file($temp_image, $image_path)) {
                                                // Store successfully uploaded image
                                                $uploaded_images[] = $image_name;
                                            } else {
                                                // Log upload error for this image
                                                $upload_errors[] = "Failed to upload image: $image_name";
                                            }
                                        }
                                    }

                                    // Check if any images were uploaded successfully
                                    if (count($uploaded_images) > 0) {
                                        $images_string = implode(',', $uploaded_images); // Convert image names to a comma-separated string
                                        // Insert into database
                                        $insert_query = "INSERT INTO pet_request (user_id, petName, pet_age, pet_gender, pet_weight, pet_species, pet_breed, pet_health, pet_color, pet_characteristics, pet_image, pet_action, pet_description, good_with) 
        VALUES ('$user_id', '$petName', '$pet_age', '$pet_gender', '$pet_weight', '$pet_species', '$pet_breed', '$pet_health', '$pet_color', '$pet_characteristics', '$images_string', '$pet_action', '$pet_description', '$good_with_values')";

                                        $sql_execute = mysqli_query($con, $insert_query);

                                        if ($sql_execute) {
                                            echo "<script>
                Swal.fire({
                    title: 'Successful!',
                    text: 'Please wait for confirmation.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'mypost.php';
                    }
                });
                </script>";
                                        } else {
                                            echo "Error: " . mysqli_error($con);
                                        }
                                    } else {
                                        echo "No images were uploaded.";
                                    }

                                    // Handle errors if any
                                    if (!empty($upload_errors)) {
                                        echo "<script>alert('" . implode('\n', $upload_errors) . "');</script>";
                                    }

                                    mysqli_close($con);
                                }
                                ?>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>