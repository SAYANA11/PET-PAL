
<?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
  header("Location: ../login/login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pickup Schedule</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        /* Styling adjustments */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: #f9f9f9;
            text-align: center;
        }

        .button-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
            padding: 20px;
            background: #fff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            width: 100%;
            max-width: 800px;
            margin: 20px auto;
        }

  /* Pickup Button */
#pickup-btn {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    font-weight: 600;
    color: #fff;
    background: #17a2b8; 
    cursor: pointer;
    transition: background 0.3s ease, transform 0.3s ease;
}

#pickup-btn:hover {
    background: #117a8b; 
    transform: scale(1.05);
}

#return-btn {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    font-weight: 600;
    color: #fff;
    background: #146c91; 
    cursor: pointer;
    transition: background 0.3s ease, transform 0.3s ease;
}

#return-btn:hover {
    background: #0d4f69;
    transform: scale(1.05);
}

        .button-container button{
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            color: #fff;
            background: #0085dd;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.3s ease;
        }
        .button-container button:hover {
    background: #007bda; 
    transform: scale(1.05); 
}


      
        #foster-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
            border-radius: 10px;
            width: 100%;
            max-width: 800px;
            margin: 20px auto;
        }
#boarding-buttons {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 20px;
    border-radius: 10px;
    width: 100%;
    max-width: 800px;
    margin: 20px auto;
}
#pickup-btn {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    font-weight: 600;
    color: #fff;
    background: #17a2b8; 
    cursor: pointer;
    transition: background 0.3s ease, transform 0.3s ease;
}

#pickup-btn:hover {
    background: #117a8b; 
    transform: scale(1.05);
}

#return-btn {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    font-weight: 600;
    color: #fff;
    background: #146c91; 
    cursor: pointer;
    transition: background 0.3s ease, transform 0.3s ease;
}

#return-btn:hover {
    background: #0d4f69;
    transform: scale(1.05);
}

#boarding-pickup-btn {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    font-weight: 600;
    color: #fff;
    background: #17a2b8; 
    cursor: pointer;
    transition: background 0.3s ease, transform 0.3s ease;
}

#boarding-pickup-btn:hover {
    background: #117a8b; 
    transform: scale(1.05);
}

#boarding-dropoff-btn {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    font-weight: 600;
    color: #fff;
    background: #146c91;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.3s ease;
}

#boarding-dropoff-btn:hover {
    background: #0d4f69; 
    transform: scale(1.05);
}

        .schedule-list {
            display: none;
            margin-top: 20px;
            padding: 20px;
            background: #fff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            width: 100%;
            max-width: 800px;
            margin: 20px auto;
        }

        .schedule-list h2 {
            font-size: 24px;
            margin-bottom: 10px;
            color: #333;
        }

        .pet-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f3f3f3;
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .pet-card img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 15px;
        }

        .pet-card .details {
            text-align: left;
            flex: 1;
        }

        .pet-card .details h4 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }

        .pet-card .details p {
            margin: 5px 0;
            font-size: 14px;
            color: #555;
        }

        .pet-card .details .datetime {
            font-size: 16px;
            font-weight: bold;
            color: #e74c3c;
        }

        .pet-card .actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .pet-card .actions button {
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.3s ease;
        }

        .pet-card .actions .view-btn {
            background: #0085dd;
        }

        .pet-card .actions .view-btn:hover {
            background: #007bda;
        }

        .pet-card .actions .complete-btn {
            background: #28a745;
        }

        .pet-card .actions .complete-btn:hover {
            background: #218838;
        }

        .pet-card .actions .cancel-btn {
            background: #ff1d1d;
        }

        .pet-card .actions .cancel-btn:hover {
            background: #ff0000;
        }

        .no-schedule {
            font-size: 18px;
            color: #888;
        }
    </style>
</head>
<body>
  
    <!-- Button Section -->
    <div class="button-container">
        <button id="adoption-btn">Adoption</button>
        <button id="foster-btn">Foster</button>
        <button id="boarding-btn">Boarding</button>
    </div>

    <!-- Dynamic Schedule List -->
    <div id="schedule-list" class="schedule-list">
        <h2>Today's Scheduled</h2>
        
        <!-- Foster Buttons Section -->
        <div id="foster-buttons" style="display: none;">
            <button id="pickup-btn">Pick-up</button>
            <button id="return-btn">Drop-off</button>
        </div>

        <!-- Boarding Buttons Section -->
        <div id="boarding-buttons" style="display: none;">
            <button id="boarding-pickup-btn">Pick-up</button>
            <button id="boarding-dropoff-btn">Drop-off</button>
        </div>

        <div id="pet-list"></div>
    </div>

    <script>
        // Mock data for pet pickups
        const scheduleData = {
            adoption: [
                { name: "Buddy", type: "Dog", image: "img/dog1.jpg", username: "john_doe", datetime: "10:00 AM" },
                { name: "Luna", type: "Cat", image: "img/cat2.jpg", username: "jane_doe", datetime: "12:00 PM" }
            ],
            foster: {
                pickup: [
                    { name: "Max", type: "Dog", image: "img/dog2.jpg", username: "sam_smith", datetime: "02:00 PM" },
                    { name: "Mittens", type: "Cat", image: "img/cat3.jpg", username: "alice_wonder", datetime: "04:00 PM" }
                ],
                return: [
                    { name: "Charlie", type: "Dog", image: "img/cat4.jpg", username: "johnny_cash", datetime: "05:00 PM" }
                ]
            },
            boarding: {
                pickup: [
                    { name: "Bella", type: "Dog", image: "img/dog3.jpg", username: "charlie_brown", datetime: "09:00 AM" }
                ],
                dropoff: [
                    { name: "Oliver", type: "Cat", image: "img/cat5.jpg", username: "emily_clark", datetime: "11:00 AM" }
                ]
            }
        };

        // Buttons
        const adoptionBtn = document.getElementById("adoption-btn");
        const fosterBtn = document.getElementById("foster-btn");
        const boardingBtn = document.getElementById("boarding-btn");

        // Schedule List
        const scheduleList = document.getElementById("schedule-list");
        const petList = document.getElementById("pet-list");
        const fosterButtons = document.getElementById("foster-buttons");
        const boardingButtons = document.getElementById("boarding-buttons");

        // Foster buttons
        const pickupBtn = document.getElementById("pickup-btn");
        const returnBtn = document.getElementById("return-btn");

        // Boarding buttons
        const boardingPickupBtn = document.getElementById("boarding-pickup-btn");
        const boardingDropoffBtn = document.getElementById("boarding-dropoff-btn");

        // Function to display the schedule
        function showSchedule(type) {
            // Clear the current list
            petList.innerHTML = "";

            // Show foster or boarding buttons based on the type
            if (type === "foster") {
                fosterButtons.style.display = "flex";
                boardingButtons.style.display = "none";
            } else if (type === "boarding") {
                fosterButtons.style.display = "none";
                boardingButtons.style.display = "flex";
            } else {
                fosterButtons.style.display = "none";
                boardingButtons.style.display = "none";
            }

            // Determine which pet schedule to show based on type
            let schedule = [];
            if (type === "adoption") {
                schedule = scheduleData.adoption;
            } else if (type === "boarding") {
                schedule = []; // Boarding section starts empty, relies on specific buttons
            }

            // Check if there are scheduled pets
            if (schedule.length > 0) {
                schedule.forEach(pet => {
                    const petCard = document.createElement("div");
                    petCard.classList.add("pet-card");

                    petCard.innerHTML = `
                        <img src="${pet.image}" alt="${pet.name}">
                        <div class="details">
                            <h4>${pet.name}</h4>
                            <p>Type: ${pet.type}</p>
                            <p>User: ${pet.username}</p>
                            <p class="datetime">${pet.datetime}</p>
                        </div>
                        <div class="actions">
                            <button class="view-btn">View</button>
                            <button class="complete-btn">Complete</button>
                            <button class="cancel-btn">Cancel</button>
                        </div>
                    `;

                    petList.appendChild(petCard);
                });
            } else {
                petList.innerHTML = '<p class="no-schedule">No pets scheduled for pickup today.</p>';
            }

            // Show the schedule list
            scheduleList.style.display = "block";
        }

        // Functions for Foster Section
        pickupBtn.addEventListener("click", () => {
            petList.innerHTML = "";
            scheduleData.foster.pickup.forEach(createPetCard);
        });

        returnBtn.addEventListener("click", () => {
            petList.innerHTML = "";
            scheduleData.foster.return.forEach(createPetCard);
        });

        // Functions for Boarding Section
        boardingPickupBtn.addEventListener("click", () => {
            petList.innerHTML = "";
            scheduleData.boarding.pickup.forEach(createPetCard);
        });

        boardingDropoffBtn.addEventListener("click", () => {
            petList.innerHTML = "";
            scheduleData.boarding.dropoff.forEach(createPetCard);
        });

        // Reusable function to create pet cards
        function createPetCard(pet) {
            const petCard = document.createElement("div");
            petCard.classList.add("pet-card");

            petCard.innerHTML = `
                <img src="${pet.image}" alt="${pet.name}">
                <div class="details">
                    <h4>${pet.name}</h4>
                    <p>Type: ${pet.type}</p>
                    <p>User: ${pet.username}</p>
                    <p class="datetime">${pet.datetime}</p>
                </div>
                <div class="actions">
                    <button class="view-btn">View</button>
                    <button class="complete-btn">Complete</button>
                    <button class="cancel-btn">Cancel</button>
                </div>
            `;
            petList.appendChild(petCard);
        }

        // Event listeners for main buttons
        adoptionBtn.addEventListener("click", () => showSchedule("adoption"));
        fosterBtn.addEventListener("click", () => showSchedule("foster"));
        boardingBtn.addEventListener("click", () => showSchedule("boarding"));
    </script>
</body>
</html>