<?php
session_start();
if (!isset($_SESSION['uid'])) {
    header('location: ../login.php');
    exit;
}

include('head.php');
include('../dbconnection.php');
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
    <h1 align='center' style="text-shadow: 0.1em 0.1em 0.15em #f9829b;">Manage Courier Records</h1>
</div>

<div style="overflow-x:auto;">
    <table width='90%' border="1px solid" style="margin: 30px auto; font-weight:bold; border-spacing: 5px 5px;">
        <tr style="background-color: purple; color: white;">
            <th>No.</th>
            <th>Items Image</th>
            <th>Sender Name</th>
            <th>Receiver Name</th>
            <th>Sender Email</th>
            <th>Receiver Email</th>
            <th>Weight</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php
        $qryd = "SELECT * FROM `courier`";
        $run = mysqli_query($dbcon, $qryd);

        if (mysqli_num_rows($run) < 1) {
            echo "<tr><td colspan='9'>No record found..</td></tr>";
        } else {
            $count = 0;
            while ($data = mysqli_fetch_assoc($run)) {
                $count++;
                ?>
                <tr align="center" style="background-color: grey;">
                    <td><?php echo $count; ?></td>
                    <td><img src="../dbimages/<?php echo $data['image']; ?>" alt="pic" style="max-width: 100px;" /></td>
                    <td><?php echo $data['sname']; ?></td>
                    <td><?php echo $data['rname']; ?></td>
                    <td><?php echo $data['semail']; ?></td>
                    <td><?php echo $data['remail']; ?></td>
                    <td><?php echo $data['weight']; ?> kg</td>
                    <td>
                        <?php
                        if ($data['status'] === 'Received') {
                            echo "<span style='color: green; font-weight: bold;'>Successfully Received</span>";
                        } elseif ($data['status'] === 'On The Way') {
                            echo "<span style='color: orange; font-weight: bold;'>On The Way</span>";
                        } else {
                            echo "<span style='color: red; font-weight: bold;'>Pending</span>";
                        }
                        ?>
                    </td>
                    <td><a href="datadeleted.php?bb=<?php echo $data['billno']; ?>" style="color: red;">Delete</a></td>
                </tr>
                <?php
            }
        }
        ?>
    </table>
</div>