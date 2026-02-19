<?php
    //MySQK ODI
    $host = "82.25.121.181";
    $username = "u231198616_dti268";
    $password = "Dti020074500";
    $dbname = "u231198616_dti268_db";

    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8";

     try{
        $conn= new PDO($dsn,$username,$password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
     }catch(PDOException $e){
        echo"Connection failed: " . $e->getMessage();
     }