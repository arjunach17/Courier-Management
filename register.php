<?php
require_once "dbconnection.php";
require_once "session.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {

    $fullname = $_POST['name'];
    $phn = $_POST['ph'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if email already exists
    $checkEmailQuery = "SELECT * FROM `users` WHERE `email` = '$email'";
    $checkEmailResult = mysqli_query($dbcon, $checkEmailQuery);

    if (mysqli_num_rows($checkEmailResult) > 0) {
        ?>  
        <script>
            alert('Email is already registered. Please use a different email or log in.');
            window.open('register.php', '_self');
        </script>
        <?php
    } elseif ($password == $confirm_password) {
        $qry = "INSERT INTO `users` (`email`, `name`, `pnumber`) VALUES ('$email', '$fullname', '$phn')";
        $run = mysqli_query($dbcon, $qry);
        
        if ($run == true) {
            $psqry = "INSERT INTO `login` (`email`, `password`, `u_id`) VALUES ('$email', '$password', LAST_INSERT_ID())";
            $psrun = mysqli_query($dbcon, $psqry);
            ?>  
            <script>
                alert('Registration Successfully :)'); 
                window.open('index.php', '_self');
            </script>
            <?php
        }
    } else {
        ?>  
        <script>
            alert('Password mismatched!!'); 
        </script>
        <?php
    }
}   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courier Management - Register</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f5f5f5; /* Light gray background for a clean look */
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            height: 100%;
            overflow-y: auto; /* Enable vertical scrolling */
        }

        .register-container {
            display: flex;
            justify-content: center;
            align-items: flex-start; /* Align to the top */
            min-height: 100vh;
            padding: 20px; /* Added padding for smaller screens */
        }

        .register-box {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px; /* Ensures proper size on all screens */
            margin-top: 20px; /* Add margin to ensure visibility when zoomed */
        }

        .register-box h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px; /* Adjusted font size for better visibility */
            color: #333;
        }

        .register-box .form-group label {
            font-weight: bold;
            color: #555;
        }

        .register-box .btn-danger {
            width: 100%;
            font-size: 16px; /* Adjusted font size for better visibility */
            font-weight: bold;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .register-box .btn-danger:hover {
            background-color: #c82333;
            transform: scale(1.05);
        }

        .register-box a {
            color: #007bff;
            text-decoration: none;
            display: block;
            text-align: center;
            margin-top: 10px;
        }

        .register-box a:hover {
            color: #0056b3;
        }

        .notice {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-box">
            <h2>Register</h2>
            <p>Please fill this form to create an account.</p>
            <form action="" method="post">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="number" name="ph" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
                <div class="form-group">
                    <input type="submit" name="submit" class="btn btn-danger" value="Register">
                </div>
                <p>Already have an account? <a href="index.php">Login here</a>.</p>
            </form>
            <div class="notice">
                <p>Notice: If the email ID is already registered, it will not respond.</p>
                <p>In this case, reset your password or register with a different email ID.</p>
            </div>
        </div>
    </div>
</body>
</html>