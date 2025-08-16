<?php
session_start();
if (!isset($_SESSION['uid'])) {
    header('location: adminlogin.php');
    exit;
}

include('../dbconnection.php');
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
    <h1 align='center' style="text-shadow: 0.1em 0.1em 0.15em #f9829b;">User Messages</h1>
</div>

<div style="overflow-x:auto;">
    <table width='80%' border="1px solid" style="margin: 30px auto; font-weight:bold; border-spacing: 5px 5px;">
        <tr style="background-color: purple; color: white;">
            <th>No.</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Action</th>
        </tr>

        <?php
        $qry = "SELECT * FROM `contacts`";
        $run = mysqli_query($dbcon, $qry);

        if (mysqli_num_rows($run) < 1) {
            echo "<tr><td colspan='5'>No messages found.</td></tr>";
        } else {
            $count = 0;
            while ($data = mysqli_fetch_assoc($run)) {
                $count++;
                ?>
                <tr align="center" style="background-color: grey;">
                    <td><?php echo $count; ?></td>
                    <td><?php echo !empty($data['email']) ? $data['email'] : 'N/A'; ?></td>
                    <td><?php echo !empty($data['subject']) ? $data['subject'] : 'N/A'; ?></td>
                    <td><?php echo !empty($data['msg']) ? $data['msg'] : 'N/A'; ?></td>
                    <td><a href="deleteMessage.php?id=<?php echo $data['id']; ?>" style="color: red;">Delete</a></td>
                </tr>
                <?php
            }
        }
        ?>
    </table>
</div>
