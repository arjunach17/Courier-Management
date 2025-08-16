<?php
session_start();
if (!isset($_SESSION['uid'])) {
    header('location: ../login.php');
    exit;
}

include('header.php');
include('../dbconnection.php');

$idd = $_GET['sidd'];

$qryy = "SELECT * FROM `courier` WHERE `c_id` = '$idd'";
$run = mysqli_query($dbcon, $qryy);
$data = mysqli_fetch_assoc($run);

if ($data['role'] === 'received') {
    ?>
    <h1 style="margin: 100px;background-color:green;text-align:center">Status >> Received</h1>
    <br/><hr/>
    <div align='center'>
        <button onclick="window.location.href='trackMenu.php'" style="background-color:green;height:60px;width:130px;border-radius:15px;cursor:pointer">Go Back</button>
    </div>
    <?php
} elseif ($data['role'] === 'receiving') {
    ?>
    <h1 style="margin: 100px;background-color:red;text-align:center">Status >> On The Way...</h1>
    <br/><hr/>
    <div align='center'>
        <button onclick="window.location.href='trackMenu.php'" style="background-color:green;height:60px;width:130px;border-radius:15px;cursor:pointer">Go Back</button>
    </div>
    <?php
} else {
    ?>
    <h1 style="margin: 100px;background-color:red;text-align:center">Status >> On The Way<br /><p>HAVE A NICE DAY</p></h1>
    <br/><hr/>
    <div align='center'>
        <button onclick="window.location.href='trackMenu.php'" style="background-color:green;height:60px;width:130px;border-radius:15px;cursor:pointer">Go Back</button>
    </div>
    <?php
}
?>


