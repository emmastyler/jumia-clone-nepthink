<?php 
include 'conn.php';
session_start();
$errors = [];
$success="";
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = $_POST["email"];
    $password = $_POST["password"];
   
   
    if(empty($email)){
        $errors["email_error"] = "Input Email";
    }
    if(empty($password)){
        $errors["password_error"] = "Input Password";
    }
    else {
        $existingUser = "SELECT password,email FROM register_user WHERE email = '$email'";

        $result = $conn->query($existingUser);
        $user = $result->fetch_assoc();
        if($result->num_rows == 0){
            $errors["user_error"] = "User not found";
        }
        elseif($user['password'] != $password) {
            $errors["user_password_error"] = "Incorrect Password";
        }
        else{
            
            header('Location: /jumia/public/index.php ');
        }
    }
}
