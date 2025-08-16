<?php
session_start();
if (!isset($_SESSION['uid'])) {
    header('location: ../login.php');
    exit;
}

include('header.php');
include('../dbconnection.php');

$email = $_SESSION['emm']; // Current user's email from session

// Query to fetch courier details where the user is either the sender or the receiver
$qryy = "SELECT *, 
            CASE 
                WHEN `semail` = '$email' THEN 'Sent'
                WHEN `remail` = '$email' AND `status` = 'Received' THEN 'Received'
                WHEN `remail` = '$email' THEN 'Receiving'
            END AS `role`
         FROM `courier`
         WHERE `semail` = '$email' OR `remail` = '$email'";
$run = mysqli_query($dbcon, $qryy);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courier Management - Track Your Courier</title>
</head>
<body>
<div style="overflow-x:auto;">
<table width='80%' border="1px dash" style="margin-top:30px;margin-left:auto ;margin-right:auto ;font-weight:bold;border-spacing: 5px 5px;border-collapse: collapse;">
    <tr style="background-color: green;font-size:30px; color: white;">
        <th>No.</th>
        <th>Item's Image</th>
        <th>Weight</th>
        <th>Processing Status</th>
        <th>Name</th>
        <th>Email</th>
        <th>Action</th>
    </tr>

    <?php
    if (mysqli_num_rows($run) < 1) {
        echo "<tr><td colspan='7'>No record found..</td></tr>";
    } else {
        $count = 0;
        while ($data = mysqli_fetch_assoc($run)) {
            $count++;
            ?>
            <tr align="center">
                <td><?php echo $count; ?></td>
                <td><img src="../dbimages/<?php echo $data['image']; ?>" alt="pic" style="max-width: 100px;" /> </td>
                <td><?php echo $data['weight']; ?> kg</td>
                <td><?php echo ucfirst($data['role']); ?></td>
                <?php if ($data['role'] === 'Sent') { ?>
                    <!-- Sender's view: Show receiver's name and email -->
                    <td><?php echo $data['rname']; ?></td>
                    <td><?php echo $data['remail']; ?></td>
                <?php } else { ?>
                    <!-- Receiver's view: Show sender's name and email -->
                    <td><?php echo $data['sname']; ?></td>
                    <td><?php echo $data['semail']; ?></td>
                <?php } ?>
                <td>
                    <a href="status.php?sidd=<?php echo $data['c_id']; ?>">Check Status</a>
                    <?php if ($data['role'] === 'Receiving' && $data['status'] !== 'Received') { ?>
                        || <a href="updateStatus.php?sidd=<?php echo $data['c_id']; ?>" style="color: green;">Mark as Received</a>
                    <?php } ?>
                </td>
            </tr>
            <?php
        }
    }
    ?>
</table>
</div>
</body>
</html>