<?php
include "connection.php";
if(isset($_POST['login_btn'])){
    $names= $_POST['names'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    if($password !== $cpassword){
        echo "Password Doesn't match";
    }

    $hashedPassword = md5($password."dvdvvddv");

    $sql = "INSERT INTO `users` (names,email,password) VALUES('$names','$email','$hashedPassword')";
    $result = mysqli_query($con,$sql);

    if($result){
        echo "Registered successfully";
    }else{
        echo "registration fails";
    }
    

}

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $newPassword = md5($password."dvdvvddv");

    // echo $newPassword;

    $sql = "SELECT * FROM `users` WHERE email='$email' AND password='$newPassword'";
    $result = mysqli_query($con, $sql);

    // echo mysqli_num_rows($result);

   if(mysqli_num_rows($result) == 1){
    $row = mysqli_fetch_assoc($result);

    $_SESSION['id'] = $row['id'];
    $_SESSION['name'] = $row['names'];

    header('location: welcome.php?link=table');
    

   }

}

if(isset($_POST['add_product'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $unit = $_POST['unit'];

    $new_quantity = $quantity.$unit; 
    
    $sql = "INSERT INTO `products` (name,price,category,quantity) VALUES('$name','$price','$category','$new_quantity')";
    $result = mysqli_query($con, $sql);

    if($result){
    header('location: welcome.php?link=table');
    }

}

?>