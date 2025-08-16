<?php
session_start();
if (!isset($_SESSION['uid'])) {
    header('location: adminlogin.php');
    exit;
}

include('../dbconnection.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $qry = "DELETE FROM `contacts` WHERE `id` = '$id'";
    $run = mysqli_query($dbcon, $qry);

    if ($run) {
        ?> 
        <script>
            alert('Message deleted successfully.');
            window.open('viewMessages.php', '_self');
        </script>
        <?php
    } else {
        ?> 
        <script>
            alert('Failed to delete the message.');
            window.open('viewMessages.php', '_self');
        </script>
        <?php
    }
} else {
    header('location: viewMessages.php');
}
?>
