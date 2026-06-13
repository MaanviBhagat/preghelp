<?php
 include("config.php");

 if($_SERVER["REQUEST_METHOD"]=="POST"){
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "INSERT INTO registered (Email,Username,Password) VALUES('$email','$username','$password')";

    $result = $conn->query($query);

    if($result){
       header("Location : index.html");
       echo '<script> alert("Register sucessfull") </script>';
       exit();
    }

    else{
        echo '<script> alert("error") </script>';
         exit();
    }
 }
   $conn->close();
?>