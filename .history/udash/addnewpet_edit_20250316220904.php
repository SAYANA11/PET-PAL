<?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'user') {
    header("Location: ../login/login.php");  // Redirect to login page
    exit();
}


if (isset($_GET['post_id'])) {
    $encrypted_post_id = $_GET['post_id'];

    // Decrypt the post_id
    $post_id = encryptor('decrypt', $encrypted_post_id);

    // Query to fetch data from the database
    $query = "SELECT * FROM pet_request WHERE post_id = '$post_id'";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $pet = mysqli_fetch_assoc($result); // Fetch data

        // Assign data to variables
        $pet_Name = $pet['petName'];
        $petAge = $pet['pet_age'];
        $petGender = $pet['pet_gender'];
        $petWeight = $pet['pet_weight'];
        $petSpecies = $pet['pet_species'];
        $petBreed = $pet['pet_breed'];
        $petColor = explode(',', $pet['pet_color']); // For multiple values
        $petHealth = $pet['pet_health'];
        $petGoodWith = explode(',', $pet['good_with']); // For multiple values
        $petPurpose = $pet['pet_action'];
        $petCharacteristics = explode(',', $pet['pet_characteristics']); // For multiple values
        $petDescription = $pet['pet_description'];
        $petImages = explode(',', $pet['pet_image']);
    } else {
        echo "<script>alert('Pet not found!');</script>";
        header("Location: mypetform.php");
        exit;
    }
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
            font-weight: bold !important;
        }

        .form-control {
            border-radius: 4px !important;
            border: 1px solid #ced4da !important;
        }

        .form-control:focus {
            border-color: #0085dd !important;
            box-shadow: 0 0 5px rgba(30, 105, 185, 0.25) !important;
        }

        .row {
            margin-bottom: 15px !important;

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
                                        <label for="pet_name" class="form-label">Pet Name</label>
                                        <input type="text" class="form-control" name="petName"
                                            value="<?php echo htmlspecialchars($pet_Name); ?>" required>

                                    </div>
                                    <div class="col-md-6">
                                        <label for="pet_age" class="form-label">Age</label>
                                        <select class="form-select" id="pet_age" name="pet_age" required>
                                            <option value="" selected disabled>Select Options</option>
                                            <option value="8-10 weeks" <?php echo ($petAge === '8-10 weeks') ? 'selected' : ''; ?>>8-10 weeks</option>
                                            <option value="11-14 weeks" <?php echo ($petAge === '11-14 weeks') ? 'selected' : ''; ?>>11-14 weeks</option>
                                            <option value="15-18 weeks" <?php echo ($petAge === '15-18 weeks') ? 'selected' : ''; ?>>15-18 weeks</option>
                                            <option value="19-24 weeks" <?php echo ($petAge === '19-24 weeks') ? 'selected' : ''; ?>>19-24 weeks</option>
                                            <option value="6-8 months" <?php echo ($petAge === '6-8 months') ? 'selected' : ''; ?>>6-8 months</option>
                                            <option value="1-2 years" <?php echo ($petAge === '1-2 years') ? 'selected' : ''; ?>>1-2 years</option>
                                            <option value="3-4 years" <?php echo ($petAge === '3-4 years') ? 'selected' : ''; ?>>3-4 years</option>
                                            <option value="5-6 years" <?php echo ($petAge === '5-6 years') ? 'selected' : ''; ?>>5-6 years</option>
                                            <option value="7 years or more" <?php echo ($petAge === '7 years or more') ? 'selected' : ''; ?>>7 years or more</option>

                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="pet_gender" class="form-label">Pet Gender</label>
                                        <select class="form-select" id="pet_gender" name="pet_gender" required>
                                            <option value="" disabled>Select Gender</option>
                                            <option value="male" <?php echo ($petGender === 'male') ? 'selected' : ''; ?>>
                                                Male</option>
                                            <option value="female" <?php echo ($petGender === 'female') ? 'selected' : ''; ?>>Female</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="pet_weight" class="form-label">Weight (kilo)</label>
                                        <input type="number" class="form-control" id="pet_weight" name="pet_weight"
                                            value="<?php echo htmlspecialchars($petWeight); ?>"
                                            placeholder="Enter Pet Weight in Kg" required>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <label for="pet_species" class="form-label">Type of Pet</label>
                                        <select class="form-select" id="pet_species_select" name="pet_species" required
                                            onchange="updateBreedInput()">
                                            <option value="" disabled>Select Options</option>
                                            <option value="dog" <?php echo ($petSpecies === 'dog') ? 'selected' : ''; ?>>
                                                Dog</option>
                                            <option value="cat" <?php echo ($petSpecies === 'cat') ? 'selected' : ''; ?>>
                                                Cat</option>
                                            <option value="others" <?php echo ($petSpecies === 'others') ? 'selected' : ''; ?>>Others</option>
                                        </select>

                                        <!-- Input field for custom species -->
                                        <input type="text" class="form-control mt-2" id="other_species"
                                            name="other_species" placeholder="Please specify"
                                            value="<?php echo ($petSpecies === 'others') ? htmlspecialchars($petSpeciesOther) : ''; ?>"
                                            style="display: <?php echo ($petSpecies === 'others') ? 'block' : 'none'; ?>;"
                                            <?php echo ($petSpecies === 'others') ? 'required' : ''; ?> />
                                    </div>
                                    <div class="col-md-6">
                                        <label for="pet_breed" class="form-label">Breed</label>
                                        <!-- Input field for breed -->
                                        <input type="text" class="form-control mt-2" id="pet_breed" name="pet_breed"
                                            placeholder="Please specify breed"
                                            value="<?php echo htmlspecialchars($petBreed); ?>" style="display: block;"
                                            required />
                                    </div>
                                </div>

                                <script>
                                    // Function to update the breed input based on the selected species
                                    function updateBreedInput() {
                                        const speciesSelect = document.getElementById('pet_species_select');
                                        const customSpeciesInput = document.getElementById('other_species');
                                        const breedInput = document.getElementById('pet_breed');

                                        customSpeciesInput.style.display = 'none';
                                        customSpeciesInput.required = false;
                                        breedInput.style.display = 'block';
                                        breedInput.required = true;

                                        if (speciesSelect.value === 'others') {
                                            customSpeciesInput.style.display = 'block';
                                            customSpeciesInput.required = true;
                                        }
                                    }
                                </script>



                                <div class="col-md-6">
                                    <label for="pet_color" class="form-label">Pet Color</label>
                                    <select id="pet_color" class="form-select" multiple="multiple" name="pet_color[]"
                                        required>
                                        <option value="black" <?php echo in_array('black', $petColor) ? 'selected' : ''; ?>>Black</option>
                                        <option value="white" <?php echo in_array('white', $petColor) ? 'selected' : ''; ?>>White</option>
                                        <option value="brown" <?php echo in_array('brown', $petColor) ? 'selected' : ''; ?>>Brown</option>
                                        <option value="spotted" <?php echo in_array('spotted', $petColor) ? 'selected' : ''; ?>>Spotted</option>
                                        <option value="golden" <?php echo in_array('golden', $petColor) ? 'selected' : ''; ?>>Golden</option>
                                        <option value="grey" <?php echo in_array('grey', $petColor) ? 'selected' : ''; ?>>Grey</option>
                                        <option value="" <?php echo in_array('others', $petColor) ? 'selected' : ''; ?>>
                                            Others</option>
                                    </select>
                                </div>

                                <div class="col-md-6" id="custom_color_container"
                                    style="display: <?php echo in_array('others', $petColor) ? 'block' : 'none'; ?>;">
                                    <label for="custom_color" class="form-label">Custom Color</label>
                                    <input type="text" id="custom_color" name="custom_color" class="form-control"
                                        value="<?php echo htmlspecialchars($customColor ?? ''); ?>" />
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

                                        // Show the custom color input if "Others" is already selected on page load
                                        if ($('#pet_color').find("option[value='']").is(':selected')) {
                                            $('#custom_color_container').show();
                                        }
                                    });
                                </script>

                                <div class="col-md-6">
                                    <label for="pet_health" class="form-label">Health Condition</label>
                                    <select class="form-select" id="pet_health" name="pet_health" required>
                                        <option value="" disabled>Select Health Condition</option>
                                        <option value="healthy" <?php echo ($petHealth === 'healthy') ? 'selected' : ''; ?>>Healthy</option>
                                        <option value="injured" <?php echo ($petHealth === 'injured') ? 'selected' : ''; ?>>Injured</option>
                                        <option value="recovering" <?php echo ($petHealth === 'recovering') ? 'selected' : ''; ?>>Recovering</option>
                                        <option value="vaccinated" <?php echo ($petHealth === 'vaccinated') ? 'selected' : ''; ?>>Vaccinated</option>
                                        <option value="not_vaccinated" <?php echo ($petHealth === 'not_vaccinated') ? 'selected' : ''; ?>>Not Vaccinated</option>
                                        <option value="allergic_reaction" <?php echo ($petHealth === 'allergic_reaction') ? 'selected' : ''; ?>>Allergic
                                            Reaction</option>
                                        <option value="chronic_condition" <?php echo ($petHealth === 'chronic_condition') ? 'selected' : ''; ?>>Chronic
                                            Condition</option>
                                        <option value="disabled" <?php echo ($petHealth === 'disabled') ? 'selected' : ''; ?>>Disabled</option>
                                    </select>
                                </div>

                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label for="goodWith" class="form-label">Good in a Home With</label>
                                <select class="form-select" id="good_with" name="good_with[]" multiple="multiple"
                                    required>
                                    <option value="" disabled>Select Options</option>
                                    <option value="children" <?php echo (in_array('children', $petGoodWith)) ? 'selected' : ''; ?>>Children</option>
                                    <option value="other_pets" <?php echo (in_array('other_pets', $petGoodWith)) ? 'selected' : ''; ?>>Other Pets</option>
                                    <option value="dogs" <?php echo (in_array('dogs', $petGoodWith)) ? 'selected' : ''; ?>>Dogs</option>
                                    <option value="cats" <?php echo (in_array('cats', $petGoodWith)) ? 'selected' : ''; ?>>Cats</option>
                                    <option value="elderly_people" <?php echo (in_array('elderly_people', $petGoodWith)) ? 'selected' : ''; ?>>Elderly People</option>
                                    <option value="active_lifestyle" <?php echo (in_array('active_lifestyle', $petGoodWith)) ? 'selected' : ''; ?>>Active Lifestyle</option>
                                    <option value="quiet_household" <?php echo (in_array('quiet_household', $petGoodWith)) ? 'selected' : ''; ?>>Quiet Household</option>
                                    <option value="first_time_owners" <?php echo (in_array('first_time_owners', $petGoodWith)) ? 'selected' : ''; ?>>First-time Pet Owners</option>
                                    <option value="outdoor_space" <?php echo (in_array('outdoor_space', $petGoodWith)) ? 'selected' : ''; ?>>Outdoor Space</option>
                                    <option value="apartment_living" <?php echo (in_array('apartment_living', $petGoodWith)) ? 'selected' : ''; ?>>Apartment Living</option>
                                    <option value="working_professionals" <?php echo (in_array('working_professionals', $petGoodWith)) ? 'selected' : ''; ?>>
                                        Working Professionals</option>
                                    <option value="no_other_pets" <?php echo (in_array('no_other_pets', $petGoodWith)) ? 'selected' : ''; ?>>No Other Pets</option>
                                    <option value="no_kids" <?php echo (in_array('no_kids', $petGoodWith)) ? 'selected' : ''; ?>>No Kids</option>
                                </select>
                            </div>

                            <script>
                                $(document).ready(function () {
                                    $('#good_with').select2({
                                        allowClear: true,
                                        placeholder: "Select options"
                                    });
                                })
                            </script>


                            <div class="col-md-6">
                                <label for="pet_purpose" class="form-label">Purpose</label>
                                <select class="form-select" id="pet_purpose" name="pet_action" required>
                                    <option value="" disabled>Select Post for</option>
                                    <option value="adoption" <?php echo ($petPurpose === 'adoption') ? 'selected' : ''; ?>>Adopt</option>
                                    <option value="boarding" <?php echo ($petPurpose === 'boarding') ? 'selected' : ''; ?>>Board</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="pet_characteristics" class="form-label">Characteristics</label>
                                <select class="form-select" id="pet_characteristics" name="pet_characteristics[]"
                                    multiple="multiple" required>
                                    <option value="friendly" <?php echo (in_array('friendly', $petCharacteristics)) ? 'selected' : ''; ?>>Friendly</option>
                                    <option value="playful" <?php echo (in_array('playful', $petCharacteristics)) ? 'selected' : ''; ?>>Playful</option>
                                    <option value="quiet" <?php echo (in_array('quiet', $petCharacteristics)) ? 'selected' : ''; ?>>Quiet</option>
                                    <option value="protective" <?php echo (in_array('protective', $petCharacteristics)) ? 'selected' : ''; ?>>Protective</option>
                                    <option value="calm" <?php echo (in_array('calm', $petCharacteristics)) ? 'selected' : ''; ?>>Calm</option>
                                    <option value="affectionate" <?php echo (in_array('affectionate', $petCharacteristics)) ? 'selected' : ''; ?>>Affectionate</option>
                                    <option value="energetic" <?php echo (in_array('energetic', $petCharacteristics)) ? 'selected' : ''; ?>>Energetic</option>
                                    <option value="independent" <?php echo (in_array('independent', $petCharacteristics)) ? 'selected' : ''; ?>>Independent</option>
                                    <option value="sociable" <?php echo (in_array('sociable', $petCharacteristics)) ? 'selected' : ''; ?>>Sociable</option>
                                    <option value="curious" <?php echo (in_array('curious', $petCharacteristics)) ? 'selected' : ''; ?>>Curious</option>
                                    <option value="loyal" <?php echo (in_array('loyal', $petCharacteristics)) ? 'selected' : ''; ?>>Loyal</option>
                                    <option value="good_with_kids" <?php echo (in_array('good_with_kids', $petCharacteristics)) ? 'selected' : ''; ?>>Good with Kids</option>
                                    <option value="good_with_dogs" <?php echo (in_array('good_with_dogs', $petCharacteristics)) ? 'selected' : ''; ?>>Good with Dogs</option>
                                    <option value="good_with_cats" <?php echo (in_array('good_with_cats', $petCharacteristics)) ? 'selected' : ''; ?>>Good with Cats</option>
                                    <option value="easygoing" <?php echo (in_array('easygoing', $petCharacteristics)) ? 'selected' : ''; ?>>Easygoing</option>
                                    <option value="alert" <?php echo (in_array('alert', $petCharacteristics)) ? 'selected' : ''; ?>>Alert</option>
                                    <option value="intelligent" <?php echo (in_array('intelligent', $petCharacteristics)) ? 'selected' : ''; ?>>Intelligent</option>
                                    <option value="obedient" <?php echo (in_array('obedient', $petCharacteristics)) ? 'selected' : ''; ?>>Obedient</option>
                                    <option value="shy" <?php echo (in_array('shy', $petCharacteristics)) ? 'selected' : ''; ?>>Shy</option>
                                    <option value="good_guard_dog" <?php echo (in_array('good_guard_dog', $petCharacteristics)) ? 'selected' : ''; ?>>Good Guard Dog</option>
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
                                <textarea class="form-control" id="pet_description" name="pet_description" rows="4"
                                    required><?php echo htmlspecialchars($petDescription); ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="uploadImage" class="form-label">Upload Image</label>
                                <!-- Display the current image if it exists -->
                                <div id="currentImage" style="display: block;">
                                    <img id="currentImagePreview" src="path/to/current/image.jpg"
                                        alt="Current Pet Image"
                                        style="width: 150px; height: auto; border-radius: 5px; outline: 1px solid #ccc;">
                                    <input type="hidden" name="current_image" value="current_image.jpg">
                                    <!-- Store the current image name in a hidden field -->
                                </div>

                                <div id="imageUpload" style="display: none;">
                                    <!-- Image upload input and preview will appear here -->
                                    <input type="file" class="form-control" id="uploadImage" name="pet_image[]"
                                        accept="image/*" onchange="previewImages(event)">
                                    <div id="imagePreview"
                                        style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 10px;">
                                        <!-- Preview the selected image -->
                                    </div>
                                </div>
                            </div>

                            <script>
                                function previewImages(event) {
                                    const currentImageDiv = document.getElementById('currentImage');
                                    const imageUploadDiv = document.getElementById('imageUpload');
                                    const imagePreview = document.getElementById('imagePreview');

                                    // Hide the current image and show the image upload input when a new file is selected
                                    currentImageDiv.style.display = 'none';
                                    imageUploadDiv.style.display = 'block';
                                    imagePreview.innerHTML = ''; // Clear previous previews

                                    const files = event.target.files;

                                    // Loop through selected files
                                    for (let i = 0; i < files.length; i++) {
                                        const file = files[i];

                                        // Check if the file is an image
                                        if (file && file.type.startsWith('image/')) {
                                            const reader = new FileReader();

                                            reader.onload = function (e) {
                                                const imgElement = document.createElement('img');
                                                imgElement.src = e.target.result;
                                                imgElement.style.width = '100px';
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
                                    onclick="window.location.href = 'mypet.php';">Cancel</button>
                            </div>
                        </div>


                        <!-- JavaScript for image preview -->
                        <!-- <script>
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
                        </script> -->


                        <?php
                        if (isset($_POST['submit'])) {
                            $user_id = $_SESSION['user_id'];

                            // Check if editing an existing post
                            if (isset($_GET['post_id'])) {
                                $encrypted_post_id = $_GET['post_id'];
                                // Decrypt the post_id
                                $post_id = encryptor('decrypt', $encrypted_post_id);
                            }

                            // Sanitize user input
                            $petName = mysqli_real_escape_string($con, $_POST['petName']);
                            $pet_age = mysqli_real_escape_string($con, $_POST['pet_age']);
                            $pet_gender = mysqli_real_escape_string($con, $_POST['pet_gender']);
                            $pet_weight = mysqli_real_escape_string($con, $_POST['pet_weight']);
                            // When processing form submission (for the edit section):
                            $pet_species = mysqli_real_escape_string($con, $_POST['pet_species']);
                            if ($pet_species === 'others' && !empty($_POST['other_species'])) {
                                $pet_species = mysqli_real_escape_string($con, $_POST['other_species']);
                            }
                            $pet_species = ucfirst(strtolower($pet_species));  // Capitalize the first letter
                        
                            // Handle the breed
                            $pet_breed = mysqli_real_escape_string($con, $_POST['pet_breed']);
                            if ($pet_breed === 'other' && !empty($_POST['other_breed'])) {
                                $pet_breed = mysqli_real_escape_string($con, $_POST['other_breed']);
                            }
                            $pet_breed = ucfirst(strtolower($pet_breed));  // Capitalize the first letter
                            $pet_health = mysqli_real_escape_string($con, $_POST['pet_health']);
                            $pet_colors = $_POST['pet_color'];
                            $pet_color = implode(',', array_map(function ($color) use ($con) {
                                return mysqli_real_escape_string($con, $color);
                            }, $pet_colors));

                            if (!empty($_POST['custom_color'])) {
                                $custom_color = mysqli_real_escape_string($con, $_POST['custom_color']);
                                $pet_color .= ',' . $custom_color;
                            }

                            $pet_characteristics = isset($_POST['pet_characteristics']) ? implode(',', $_POST['pet_characteristics']) : '';
                            $pet_action = mysqli_real_escape_string($con, $_POST['pet_action']);
                            $good_with = isset($_POST['good_with']) ? $_POST['good_with'] : [];
                            $good_with_values = implode(',', $good_with);

                            $pet_description = mysqli_real_escape_string($con, $_POST['pet_description']);

                            // Handle multiple file uploads
                            $uploaded_images = [];
                            $upload_errors = [];
                            $upload_dir = "../udash/pet_images/";

                            foreach ($_FILES['pet_image']['name'] as $key => $image) {
                                $image_name = $_FILES['pet_image']['name'][$key];
                                $temp_image = $_FILES['pet_image']['tmp_name'][$key];

                                if ($_FILES['pet_image']['error'][$key] == 0) {
                                    $image_path = $upload_dir . basename($image_name);
                                    if (move_uploaded_file($temp_image, $image_path)) {
                                        $uploaded_images[] = $image_name;
                                    } else {
                                        $upload_errors[] = "Failed to upload image: $image_name";
                                    }
                                }
                            }

                            // Convert images to string
                            $images_string = implode(',', $uploaded_images);

                            // Check if editing or inserting a new post
                            if (isset($post_id)) {
                                // Update existing post
                                $update_query = "UPDATE pet_request SET 
            petName = '$petName',
            pet_age = '$pet_age',
            pet_gender = '$pet_gender',
            pet_weight = '$pet_weight',
            pet_species = '$pet_species',
            pet_breed = '$pet_breed',
            pet_health = '$pet_health',
            pet_color = '$pet_color',
            pet_characteristics = '$pet_characteristics',
            pet_image = '$images_string',
            pet_action = '$pet_action',
            pet_description = '$pet_description',
            good_with = '$good_with_values'
            WHERE post_id = '$post_id'";

                                $sql_execute = mysqli_query($con, $update_query);

                                if ($sql_execute) {
                                    echo "<script>
                Swal.fire({
                    title: 'Update Successful!',
                    text: 'The post has been updated.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'mypet.php';
                    }
                });
                </script>";
                                } else {
                                    echo "Error: " . mysqli_error($con);
                                }
                            } else {
                                // Insert a new post
                                if (count($uploaded_images) > 0) {
                                    $insert_query = "INSERT INTO pet_request (user_id, petName, pet_age, pet_gender, pet_weight, pet_species, pet_breed, pet_health, pet_color, pet_characteristics, pet_image, pet_action, pet_description, good_with) 
                                                 VALUES ('$user_id', '$petName', '$pet_age', '$pet_gender', '$pet_weight', '$pet_species', '$pet_breed', '$pet_health', '$pet_color', '$pet_characteristics', '$images_string', '$pet_action', '$pet_description', '$good_with_values')";

                                    $sql_execute = mysqli_query($con, $insert_query);

                                    if ($sql_execute) {
                                        echo "<script>
                             Swal.fire({
                           title: 'Submission Successful!',
                          text: 'Please wait for confirmation.',
                              icon: 'success',
                            confirmButtonText: 'OK'
                              }).then((result) => {
                                   if (result.isConfirmed) {
                        window.location.href = 'mypet.php';
                               }
                            });
                                          </script>";
                                    } else {
                                        echo "Error: " . mysqli_error($con);
                                    }
                                } else {
                                    echo "No images were uploaded.";
                                }
                            }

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