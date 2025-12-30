<?php

require 'db.php';

try{
    if($_SERVER['REQUEST_METHOD']==="POST"){
    $name = $_POST['name']??'';
    $email = $_POST['email']??'';
    $course = $_POST['course']??'';

    $sql = "INSERT INTO students (name, email,course)
            VALUES (?,?,?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$name,$email,$course]);

    echo "Student successfully added";
 	header("Location:read.php");
}}
catch(PDOException $e){
    die("Failed to add student".$e->getMessage());
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Database</title>
    <style>
        input{
            margin-bottom:2rem;
        }
    </style>
</head>
<body>
    <form method="POST">
        Name:<input type="text" name="name"><br>
        Email:<input type="email" name="email"><br>
        Course:<input type="text" name="course"><br>
        <button type="submit">Add Student</button>
    </form>
</body>
</html>