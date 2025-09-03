<?php
session_start();
error_reporting(E_ALL);

include('../config/config.php');

// Check if the verification was successful (using query parameter)
if (isset($_GET['verified']) && $_GET['verified'] == 'true') {
    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11.6.10/dist/sweetalert2.all.min.js'></script>
    <script>
        Swal.fire({
            title: 'Email Verified!',
            text: 'Your email has been successfully verified. You can now log in.',
            icon: 'success',
            confirmButtonText: 'OK'
        }).then(function() {
            window.location = 'login.php'; // Redixrect to login after confirmation
        });
    </script>";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetPal-Login</title>
    <link rel="stylesheet" href="login.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>

.register{
    text-align: center;
}
.register a{
    font-weight: 500;
    text-decoration: underline;
    color: #ffffff;
}
.signup-link:hover {
    color: lightblue;
}
.input-submit{
    width: 100%;
    height: 50px;
    background: #ffffff;
    font-size: 16px;
    font-weight: 500;
    border: none;
    border-radius: 30px;
    cursor: pointer;
    transition: .3s;
    color: #0085dd;
}
.input-submit:hover{
    background: lightblue;

}
.forget{
    display: flex;
    justify-content: center;
    font-size: 15px;
    text-decoration: underline;
    color: #ffffff;
}
.forget a{
    color: #ffffff;
}
.forget-link:hover{
    color: lightblue;
}
.logo {
    position: absolute;
    top: 2%; 
    left: -3%; 
    width: 180px; 
    height: auto; 
}
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="login_box">
            <div class="login_header">
                <span>Login</span>
            </div>
            <img src="img/f.logo.png" alt="Logo" class="logo">
            <form method="POST" action="">
                <div class="input_box">
                    <input type="text" name="email" id="user" class="input-field" required autocomplete="none">
                    <label for="user" class="label">Email</label>
                    <i class="bx bx-user icon"></i>
                </div>
                <div class="input_box">
                    <input type="password" name="password" id="pass" class="input-field" required autocomplete="none">
                    <label for="password" class="label">Password</label>
                    <i class="bx bx-lock-alt icon"></i>
                </div>
                <div class="forget">
                    <a href="forget.html" class="forget-link">Forget Password?</a>
                </div>
                <div class="input_box">
                    <input type="submit" class="input-submit" value="Login">
                </div>
            </form>
            <div class="login_with">
                <hr class="line">
            </div>
            <div class="social_buttons">
            </div>
            <div class="register">
                <span>Need an account? <a href="signup.php" class="signup-link">Sign Up</a></span>
            </div>
        </div>
    </div>
</body>

</html>

<?php
// Your login logic here
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email']) && isset($_POST['password'])) {
    function validate($data)
    {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $Email = validate($_POST['email']);
    $Password = validate($_POST['password']);

    // Prepare and execute SQL query
    $stmt = $con->prepare("SELECT * FROM signup WHERE email = ?");
    $stmt->bind_param("s", $Email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if user exists
    if ($result->num_rows == 1) {
        // Fetch user data
        $row = $result->fetch_assoc();
        $hashed_password = $row['password'];
        $verify_status = $row['verify_status'];
        $UserType = $row['user_type'];
        $user_id = $row['user_id'];
        $recommend = $row['recommend'];

        // Check if the account is verified
        if ($verify_status == 0) {
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11.6.10/dist/sweetalert2.all.min.js'></script>
            <script>
                Swal.fire({
                    title: 'Email Not Verified',
                    text: 'Your account has not been verified yet. Please check your email to verify.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                }).then(function() {
                    window.location = 'login.php'; // Redirect back to login page after confirming the alert
                });
            </script>";
            exit();
        }

        // Verify password
        if (password_verify($Password, $hashed_password)) {
            // Set sessions
            $_SESSION['email'] = $Email;
            $_SESSION['user_type'] = $UserType;
            $_SESSION['user_id'] = $user_id;

            // Check if the user profile exists
            $profile_check_query = "SELECT * FROM user_profile WHERE user_id = ?";
            $profile_stmt = $con->prepare($profile_check_query);
            $profile_stmt->bind_param("i", $user_id);
            $profile_stmt->execute();
            $profile_result = $profile_stmt->get_result();

            if ($profile_result->num_rows === 0) {
                $insert_profile_query = "INSERT INTO user_profile (user_id, full_name, age, gender, phone, occupation, bio, social_media)
                                          VALUES (?, '', NULL, NULL, NULL, NULL, NULL, NULL)";
                $insert_stmt = $con->prepare($insert_profile_query);
                $insert_stmt->bind_param("i", $user_id);
                $insert_stmt->execute();
                $insert_stmt->close();
            }

            // Redirect based on user type and recommend value
            if ($UserType === 'admin') {
                $_SESSION['admin'] = true;
                header("Location: ../adash/dashboard.php");
                exit();
            } elseif ($UserType === 'user') {
                $_SESSION['user'] = true;
                if ($recommend == 0) {
                    header("Location: recommend.php");
                    exit();
                } elseif ($recommend == 1) {
                    header("Location: ../udash/profile.php");
                    exit();
                } else {
                    echo "Unknown recommend status.";
                    exit();
                }
            } else {
                echo "Unknown user type.";
                exit();
            }
        } else {
            // Incorrect password
            echo "<script>alert('Invalid Password')</script>";
            echo "<script>window.open('login.php','_self')</script>";
            exit();
        }
    } else {
        echo "<script>alert('User not found')</script>";
        echo "<script>window.open('login.php','_self')</script>";
        exit();
    }
}
?>
