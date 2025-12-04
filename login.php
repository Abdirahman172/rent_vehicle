<?php
// Start session
session_start();

// Connect to the database
$connection = mysqli_connect("localhost", "root", "", "vehicle_rental_system");

// Check if the connection is successful
if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if the login form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the username and password from the form
    $username = mysqli_real_escape_string($connection, $_POST['username']);
    $password = mysqli_real_escape_string($connection, $_POST['password']); // Assuming it's a plain password or number

    // Query to check if the user exists in the database
    $query = "SELECT * FROM users WHERE Username = '$username'";
    $result = mysqli_query($connection, $query);

    // Check if the user exists
    if (mysqli_num_rows($result) == 1) {
        // Fetch user data
        $user = mysqli_fetch_assoc($result);

        // Check if the password matches
        if ($password == $user['Password']) {
            // Set session variables
            $_SESSION['username'] = $username;
            $_SESSION['user_id'] = $user['user_id'];

            // Redirect to main.php
            header("Location: index.html");
            exit();
        } else {
            // Invalid password
            $error = "Invalid username or password!";
        }
    } else {
        // Invalid username
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Vehicle Rental System</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-image: url("rent4.jpg"); /* Correct path to your uploaded image */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 100vh;
            font-family: Arial, sans-serif;
        }

        .login-container {
            width: 100%;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            width: 500px; /* Increased width */
            padding: 60px; /* Increased padding */
            background-color: #0086b3;
            border-radius: 10px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 32px; /* Larger font size for the title */
            color: white;
        }

        .input-box {
            width: 100%;
            margin-bottom: 20px;
        }

        .input-box input {
            width: 100%;
            padding: 15px; /* Increased padding for input fields */
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 18px; /* Larger font size for input fields */
        }

        .forgot-password {
            text-align: right;
            margin-bottom: 30px; /* Increased margin for better spacing */
            font-size: 14px;
            color: #888;
        }

        .forgot-password a {
            text-decoration: none;
            color: white;
        }

        .login-button {
            width: 100%;
            padding: 15px; /* Increased padding for the button */
            background-color: black;
            border: none;
            border-radius: 5px;
            color: white;
            font-size: 18px; /* Larger font size for the button */
            cursor: pointer;
        }

        .login-button:hover {
            background-color: #ff3a3a;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <form action="login.php" method="post">
                <h2>Login</h2>
                
                <div class="input-box">
                    <input type="text" id="username" name="username" placeholder="Username" required>
                </div>
                <div class="input-box">
                    <input type="password" id="password" name="password" placeholder="Password" required>
                </div>
              <!--  <div class="forgot-password">
                    <a href="#">Forgot your password?</a>
                </div> -->
                <button class="login-button" type="submit" name="login">Sign In</button>
                
                <!-- Error message display -->
                <?php
                if (isset($error)) {
                    echo "<p style='color:red;'>$error</p>";
                }
                ?>
            </form>
        </div>
    </div>
</body>
</html>
