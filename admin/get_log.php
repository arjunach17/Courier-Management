<!-- this page will display the logs related to user when User Log link clicked in log_display.php by admin -->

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
        background-color: white; /* Standardized background color */
    }

    .top-buttons {
        display: flex;
        justify-content: space-between;
        margin: 20px auto;
        width: 90%;
    }

    .top-buttons a {
        padding: 10px 20px;
        font-size: 16px;
        font-weight: bold;
        color: white;
        text-decoration: none;
        border: 2px solid white;
        border-radius: 20px;
        background-color: #007bff; /* Blue background */
        transition: all 0.3s ease;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
    }

    .top-buttons a:hover {
        background-color: #0056b3; /* Darker blue on hover */
        transform: scale(1.05); /* Slight zoom effect */
    }
</style>

<div class="top-buttons">
    <a href="dashboard.php">Back to Dashboard</a>
    <a href="logout.php">Log Out</a>
</div>

<div class="admintitle">
    <h1 align='center' style="text-shadow: 0.1em 0.1em 0.15em #f9829b;">User Activity Logs</h1>
</div>
<div style="overflow-x:auto;">
    <table width='80%' border="1px solid" style="margin-left: auto; margin-right:auto; margin-top:30px; font-weight:bold; border-collapse: separate ; border-color: white;">
        <tr style="background-color: indigo; ">
            <th style="color: white;" ><h3>No.</h3></th>
            <th style="color: white;"><h3>User ID</h3></th>
            <th style="color: white;"><h3>Timestamp</h3></th>
            <th style="color: white;"><h3>Action Description</h3></th>
            <th style="color: white;"><h3>Performed By</h3></th>
        </tr>
        <?php

        include('../dbconnection.php');
        $qry = "SELECT * FROM `logss`"; //need to find user_id proper one
        $run = mysqli_query($dbcon, $qry);

        if (mysqli_num_rows($run) < 1) {
            echo "<tr><td colspan='6'>There is no Data in Database</td></tr>";
        } else {
            $count = 0;
            while ($data = mysqli_fetch_assoc($run)) {
                $count++;
        ?>
                <tr align="center" style="background-color: grey" >
                    <td><?php echo $count; ?></td>
                    <td><?php echo $data['user_id']; ?></td>
                    <td><?php echo $data['action_time']; ?></td>
                    <td><?php echo $data['action_performed']; ?></td>
                    <td><?php echo $data['action_performed_by']; ?></td>
                </tr>
        <?php
            }
        }
        ?>

    </table>
</div>