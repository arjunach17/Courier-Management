<?php
session_start();
if (isset($_SESSION['uid'])) {
    header('location: home.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courier Management - User Login</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f5f5f5; /* Light gray background for a clean look */
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            height: 100%;
            overflow-y: auto; /* Enable vertical scrolling */
        }

        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px; /* Added padding for smaller screens */
        }

        .login-box {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px; /* Ensures proper size on all screens */
        }

        .login-box h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px; /* Adjusted font size for better visibility */
            color: #333;
        }

        .login-box .form-group label {
            font-weight: bold;
            color: #555;
        }

        .login-box .btn-primary {
            width: 100%;
            font-size: 16px; /* Adjusted font size for better visibility */
            font-weight: bold;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .login-box .btn-primary:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }

        .login-box a {
            color: #007bff;
            text-decoration: none;
            display: block;
            text-align: center;
            margin-top: 10px;
        }

        .login-box a:hover {
            color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h2>User Login</h2>
            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary">Login</button>
            </form>
            <a href="register.php">Don't have an account? Register here</a>
        </div>
    </div>
</body>
</html>

<?php
if (isset($_POST['login'])) {
    include('../dbconnection.php');
    $email = $_POST['email'];
    $password = $_POST['password'];

    $qry = "SELECT * FROM `login` WHERE `email` = '$email' AND `password` = '$password'";
    $run = mysqli_query($dbcon, $qry);

    if (mysqli_num_rows($run) > 0) {
        $data = mysqli_fetch_assoc($run);
        $_SESSION['uid'] = $data['u_id'];
        $_SESSION['emm'] = $data['email'];
        header('location: home.php');
    } else {
        ?>
        <script>
            alert('Invalid Email or Password!');
            window.open('login.php', '_self');
        </script>
        <?php
    }
}
?>
