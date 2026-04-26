<?php
include 'conn.php';
$fullname = $_POST["fullname"];
$email = $_POST["email"];
$password = $_POST["password"];
$confirm_password = $_POST["confirmpassword"];

//Helper Function
function validator($user_input, $field_name){
    if(empty($user_input)){
        
        echo "$field_name field required";
        
    }
}
if($_SERVER["REQUEST_METHOD"] == 'POST'){
    
    validator($fullname, "Fullname");
    validator($email, "Email");
    validator($password, "Password");
    validator($confirm_password, "Confirm Password");
    

     if($password !== $confirm_password){
       echo 'Password do not match';
       exit;
    }else {
        $sql = "INSERT into register_user (fullname, email, password) VALUES ('$fullname', '$email', '$password')";
        $existingUser = "SELECT * FROM register_user WHERE email = '$email'";
        $result = $conn->query($existingUser);
        if($result->num_rows > 0){
            $response = [
                "error"=> 'Email already exists',
            ];
            echo json_encode($response);
             header("Location: /jumia/public/register.php"); 
            
           
        }
        elseif($conn->query($sql) === TRUE){
            $response = [
                "success"=> 'Created Successfully',
            ];
            echo json_encode($response);
            sleep(5);
            header("Location: /jumia/public/login.php");
            exit;
        }
        else {
            echo 'error:' .$conn->error;
        }
    }

   



}