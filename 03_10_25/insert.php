<?php
    $server="localhost";
    $user="root";
    $pass="";
    $database='registration_03_10_25';
    $conn=new mysqli($server,$user,$pass,$database);

    if($conn->connect_error){
        die("Connection Failed.".$conn->connect_error);
    }else{
        //echo"Connection Successful.";
    }

    $fname=""; $lname=""; $eml=""; $pass=""; $cont=""; $gen_id="";
    if($_SERVER["REQUEST_METHOD"]=="POST"){
        if($_POST["first_name"]!=""){
            $fname=$_POST["first_name"];
        }
        if($_POST["last_name"]!=""){
            $lname=$_POST["last_name"];
        }
        if($_POST["email"]!=""){
            $eml=$_POST["email"];
        }
        if($_POST["password"]!=""){
            $pass=$_POST["password"];
        }
        if($_POST["contact"]!=""){
            $cont=$_POST["contact"];
        }
        if($_POST["gender_id"]!=""){
            $gen_id=$_POST["gender_id"];
        }
    }

    $data="insert into registration_form(first_name, last_name, email, password, contact, gender_id)
            value('$fname', '$lname', '$eml', '$pass', '$cont', '$gen_id')";
    
    if($conn->query($data)==1){
        echo"Data Insert Successfully.";
    }else{
        echo"Error.".$data."</br>".$conn->error;
    }
?>
