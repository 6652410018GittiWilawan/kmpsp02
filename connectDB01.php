<?php
    // MySQKi (กรณีที WebServe./DB Serve อยู่เครื่องเดียวกัน)
    $host = "localhost";
    $username = "root";
    $password = "";
    $dbname = "test_dti_db";

    $conn = new mysqli($host,$username,$password,$dbname);

        if($conn->connect_error) {
            die("Connection failed :" . $conn->connect_error);
        }

        echo"Connected successfully";
    ?>