<?php

    include_once("config.php");

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $email = $_POST['email'];
        $password = $_POST['password'];


        $query = "Select * from register where email = '$email' and password = '$password'";

        $result = $conn->query($query);

        if($result->num_rows == 1){
            header("Location: base.html");
            exit();
        }else{
            header("Location: index.html");
            echo"<script> alert('Invalid Credentials') </script>";
            exit();
        }


    }
?>