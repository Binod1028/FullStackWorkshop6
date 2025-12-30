<?php
    
    $server = "localhost";
    $database = "school_db";
    $username = "root";
    $password ="";

    try{
    $pdo = new PDO("mysql:host=$server;dbname=$database;",$username, $password);
    echo "<h3>Successfully Connected!</h3>";
    }catch(PDOException $e){
        die("Unable to connect to the database".$e->getMessage());
    }
?>