<?php
session_start();
if (!isset($_SESSION['uid'])) {
    header('location: ../login.php');
    exit;
}

include('../dbconnection.php');

if (isset($_GET['sidd'])) {
    $courierId = $_GET['sidd'];

    // Update the status of the courier to "Received" and role to "received"
    $qry = "UPDATE `courier` SET `status` = 'Received', `role` = 'received' WHERE `c_id` = '$courierId'";
    $run = mysqli_query($dbcon, $qry);

    if ($run) {
        ?> 
        <script>
            alert('Status updated to "Received".');
            window.open('trackMenu.php', '_self');
        </script>
        <?php
    } else {
        ?> 
        <script>
            alert('Failed to update the status. Please try again.');
            window.open('trackMenu.php', '_self');
        </script>
        <?php
    }
} else {
    header('location: trackMenu.php');
}
?>
