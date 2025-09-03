<?php
include('../../config/config.php'); // Database connection
include('../../login/encryptor.php'); // For decryption

if (isset($_GET['respond_id'], $_GET['mark_read'])) {
    $decrypted_id = encryptor('decrypt', $_GET['respond_id']);

    if (is_numeric($decrypted_id)) {
        $stmt = $con->prepare("UPDATE responses SET is_read = 1 WHERE respond_id = ?");
        $stmt->bind_param("i", $decrypted_id);
        if ($stmt->execute()) {
            // Success
        } else {
            error_log("Failed to update notification: " . $stmt->error); // Log error
            echo "An error occurred. Please try again later.";
        }
        $stmt->close();
    } else {
        echo "Invalid notification ID.";
    }
} else {
    echo "Required parameters missing.";
}

if (isset($_GET['respond_id'])) {
    $encrypted_id = $_GET['respond_id'];
    $id = encryptor('decrypt', $encrypted_id);
}

if ($id) {
    $id = mysqli_real_escape_string($con, $id);
}

$query = "SELECT * FROM responses WHERE respond_id = '$id' ";
$query_result = mysqli_query($con, $query);

if ($query_result) {
    $response_data = mysqli_fetch_assoc($query_result);
    // Define values for application_type, message, pick_up_date, etc.
    $application_type = $response_data['application_type'];
    $message = $response_data['message'];
    $pick_up_date = $response_data['pick_up_date'];
    $pick_up_time = $response_data['pick_up_time'];
    $created_at = $response_data['created_at'];
    $status = $response_data['status'];

    // Format the pick_up_time and created_at in 12-hour format
    $formatted_pick_up_time = date("g:i A", strtotime($pick_up_time));
    $formatted_created_at = date("g:i A, M j, Y", strtotime($created_at));
} else {
    echo "No data found for this response.";
}


// for details of request application
$application_type = $response_data['application_type']; // Fetching the application type

// Set the title based on the application type
if ($application_type == 'foster') {
    $title = "Foster Pickup Details";
} elseif ($application_type == 'boarding') {
    $title = "Boarding Pickup Details";
} elseif ($application_type == 'adoption') {
    $title = "Adoption Pickup Details";
} else {
    $title = "Pick-up Details"; // Default title if no matching type
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> <!-- SweetAlert -->
    <title>Pet Pickup Request Details</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9f9f9;
            padding: 50px;
        }

        .container {
            max-width: 500px;
            margin: 0 auto;
            padding: 20px;
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .logo {
            max-width: 70px;
            height: auto;
            margin-right: 10px;
        }

        h1 {
            color: rgb(13, 48, 201);
            font-size: 24px;
            margin: 0;
            margin-left: 30px;
        }

        .detail-group {
            margin-bottom: 10px;
        }

        .detail-group label {
            font-weight: 600;
            display: block;
            margin-bottom: 5px;
        }

        .detail-group span {
            display: block;
            font-size: 16px;
            padding: 5px;
        }

        .button-container {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        .button {
            background-color: rgb(19, 120, 214);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            text-align: center;
        }

        .button-prefer-time {
            background-color: rgb(18, 158, 93);
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <img src="blue.png" alt="Logo" class="logo">
            <h1><?php echo $title; ?></h1>
        </div>
        <?php if ($application_type !== 'boarding'): ?>
            <div class="detail-group">
                <label>Pickup Date:</label>
                <span id="pickup-date"><?php echo htmlspecialchars($pick_up_date); ?></span>
            </div>
            <div class="detail-group">
                <label>Pickup Time:</label>
                <span id="pickup-time"><?php echo htmlspecialchars($formatted_pick_up_time); ?></span>
            </div>
        <?php endif; ?>

        <div class="detail-group">
            <label>Status:</label>
            <span id="status">Your Request Has Been <?php echo htmlspecialchars($status); ?></span>
        </div>
        <div class="detail-group">
            <label>Shelter's Feedback:</label>
            <span id="reason"><?php echo htmlspecialchars($message); ?></span>
        </div>

        <div class="button-container">
            <button class="button button-confirm" onclick="window.location.href='../../udash/requests.php'">OK</button>
            <button class="button button-prefer-time" id="preferTimeAndDate" <?php echo ($application_type === 'boarding' || $application_type === 'foster') ? 'style="display:none;"' : ''; ?>>
                Prefer Time and Date
            </button>

        </div>
    </div>

    <script>
        document.getElementById("preferTimeAndDate").addEventListener("click", function () {
            // Trigger SweetAlert
            Swal.fire({
                title: "Set Preferred Time and Date",
                html: `
            <label for="pickupDate">Pick-up Date:</label>
            <input type="date" id="pickupDate" class="swal2-input">
            <label for="pickupTime">Pick-up Time:</label>
            <input type="time" id="pickupTime" class="swal2-input">
        `,
                showCancelButton: true,
                confirmButtonText: "Submit",
                preConfirm: () => {
                    const date = document.getElementById("pickupDate").value;
                    const time = document.getElementById("pickupTime").value;

                    if (!date || !time) {
                        Swal.showValidationMessage("Please enter both a date and time");
                        return false;
                    }

                    return { date, time };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // AJAX request to update pick-up time and date
                    const respondId = "<?php echo $id; ?>"; // Pass the PHP respond_id
                    const { date, time } = result.value;

                    fetch("pickup_update.php", {
                        method: "POST",
                        headers: { "Content-Type": "application/json" },
                        body: JSON.stringify({ respond_id: respondId, pick_up_date: date, pick_up_time: time })
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire("Updated!", "The pick-up time and date have been updated.", "success")
                                    .then(() => {
                                        // Redirect to request.php after success
                                        window.location.href = "../../udash/requests.php";
                                    });
                                document.getElementById("pickup-date").textContent = date;
                                document.getElementById("pickup-time").textContent = new Date(`1970-01-01T${time}Z`).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                            } else {
                                Swal.fire("Error", "Failed to update pick-up time and date. Please try again.", "error");
                            }
                        })
                        .catch(error => {
                            Swal.fire("Error", "An unexpected error occurred. Please try again.", "error");
                        });
                }
            });
        });
    </script>
</body>

</html>