<?php
    //MySQK ODI
    $host = "82.25.121.181";
    $username = "u231198616_dti268";
    $password = "Dti020074500";
    $dbname = "u231198616_dti268_db";

     $conn = new mysqli($host,$username,$password,$dbname);

        if($conn->connect_error) {
            die("Connection failed :" . $conn->connect_error);
        }

        echo"Connected successfully";
    ?>