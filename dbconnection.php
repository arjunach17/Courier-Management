<?php

    $dbcon = mysqli_connect('localhost','root','root','courierdb_sql',3307);

    if($dbcon==false)
    {
        echo "Database is not Connected!";
    }
   
?>