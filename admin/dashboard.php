<!-- admin dashboard page with vertically aligned buttons -->

<?php
session_start();
if (isset($_SESSION['uid'])) {
    echo "";
} else {
    header('location: ../login.php');
}

?>

<?php
include('head.php');
?>

<style>
    body {
        background-image: url('../images/admin.png');
        background-size: cover;
        background-attachment: fixed;
        background-position: center;
        background-repeat: no-repeat;
        font-family: 'Arial', sans-serif;
        color: white;
    }

    .admintitle {
        text-align: center;
        padding: 20px;
        background-color: rgba(0, 0, 0, 0.7);
        color: white;
        border-radius: 10px;
        margin: 20px auto;
        width: 80%;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.5);
    }

    .admintitle h1 {
        font-size: 36px;
        text-shadow: 2px 2px 5px #000;
    }

    .dashboard-buttons {
        display: flex;
        flex-direction: column; /* Align buttons vertically */
        align-items: center; /* Center buttons horizontally */
        gap: 20px;
        margin-top: 50px;
    }

    .dashboard-buttons a {
        display: inline-block;
        padding: 20px 40px;
        font-size: 18px;
        font-weight: bold;
        color: white;
        text-decoration: none;
        border: 2px solid white;
        border-radius: 50px;
        background-color: rgba(0, 0, 0, 0.5); /* Transparent background */
        transition: all 0.3s ease;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.5);
        width: 300px; /* Fixed width for uniformity */
        text-align: center;
    }

    .dashboard-buttons a:hover {
        background-color: rgba(255, 255, 255, 0.2); /* Slightly less transparent on hover */
        color: black;
        border-color: black;
        transform: scale(1.1); /* Slight zoom effect */
    }

    .dashboard-buttons a:active {
        transform: scale(1.05); /* Slightly reduce zoom on click */
    }

    .top-buttons {
        display: flex;
        justify-content: space-between;
        margin: 20px auto;
        width: 80%;
    }

    .top-buttons a {
        padding: 10px 20px;
        font-size: 16px;
        font-weight: bold;
        color: white;
        text-decoration: none;
        border: 2px solid white;
        border-radius: 20px;
        background-color: rgba(0, 0, 0, 0.5); /* Transparent background */
        transition: all 0.3s ease;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.5);
    }

    .top-buttons a:hover {
        background-color: rgba(255, 255, 255, 0.2); /* Slightly less transparent on hover */
        color: black;
        border-color: black;
        transform: scale(1.1); /* Slight zoom effect */
    }
</style>

<div class="admintitle">
    <h1>Welcome to Admin Dashboard</h1>
</div>

<div class="top-buttons">
    <a href="../index.php">Login as User</a>
    <a href="logout.php">Log Out</a>
</div>

<div class="dashboard-buttons">
    <a href="deletedata.php">Manage Courier Records</a>
    <a href="deleteusers.php">Manage Users</a>
    <a href="./get_log.php">View User Activity Logs</a>
    <a href="viewMessages.php">View User Messages</a>
</div>
</body>
</html>