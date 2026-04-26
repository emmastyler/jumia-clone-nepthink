<?php
include '../backend/conn.php';

//Helper Function
function validator($user_input, $field_name){
    
    if(empty($user_input)){
        
        return  "$field_name field required";
        
    }
}
if($_SERVER["REQUEST_METHOD"] == 'POST'){
    $fullname = $_POST["fullname"] ?? "";
$email = $_POST["email"] ?? "";
$password = $_POST["password"] ?? "";
$confirm_password = $_POST["confirmpassword"] ?? "";
$error="";
$success="";

    
    validator($fullname, "Fullname");
    validator($email, "Email");
    validator($password, "Password");
    validator($confirm_password, "Confirm Password");
    

     if($password !== $confirm_password){
       $error  = 'Passwords do not match';
       
    }else {
        $sql = "INSERT into register_user (fullname, email, password) VALUES ('$fullname', '$email', '$password')";
        $existingUser = "SELECT * FROM register_user WHERE email = '$email'";
        $result = $conn->query($existingUser);
        if($result->num_rows > 0){
            
           
            $error="Email already exists";
             //header("Location: /jumia/public/register.php"); 
            
           
        }
        elseif($conn->query($sql) === TRUE){
            
            $success = "Account Created Successfully";
            
            sleep(5);
            header("Location: /jumia/public/index.php");
            exit;
        }
        else {
            echo 'error:' .$conn->error;
        }
    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jumia</title>
    <link rel="stylesheet" href="assets/css/banner.css">
    <link rel="stylesheet" href="assets/css/index.css">
    <link rel="stylesheet" href="assets/css/sell-jumia.css">
    <link rel="stylesheet" href="assets/css/nav.css">
    <link rel="stylesheet" href="assets/css/dropdown.css">
    <link rel="stylesheet" href="assets/css/login.css">

</head>
<body>
    <header>
        <?php include 'components/top-banner.php'?>
        <?php include 'components/sell-jumia.php'?>
        <?php include 'components/Header/nav.php'?>
        <style>
            #error {
                color: white;
                background-color:rgb(210, 0, 0);
                padding: 10px;
                border-radius: 10px;
            }
        </style>
    </header>
  <!--Main  -->
    <main class="main">
        <div class="login-form-container">
            <h1>Sign Up</h1>
            <form method="post" action="">
                
                <?php if(!empty($error)){
                    ?>
                    <p id="error"><?php echo $error?></p>
                <?php };?>

                

                <?php if(!empty($success)){
                    ?><p id="error"><?php echo $success?></p><?php
                    }?>
                <input type="text" placeholder="Full Name" aria-label="full name" name="fullname"/>
                <input type="email" placeholder="Email" aria-label="Email" name="email"/>
                <input type="password" placeholder="Password" aria-label="Password" name="password"/>
                <input type="password" placeholder="Confirm password" aria-label="Confirm Password" name="confirmpassword"/>
                <?php
                    renderButton("Sign Up", 'register_btn')
                ?>
            </form>
            <div>
                <p>Forgot password?</p>
                <p>Already have an account? <a href="login.php">Sign up</a></p>
            </div>
        </div>
    </main>
    <script src="assets/js/dropdown.js"></script>
    <script>
        const error = document.querySelector('#error');
        if(error.innerHTML){
            setTimeout(() => {
                error.innerHTML=''
                error.style.display='none'
            }, 1000);
        }
    </script>


</body>
</html>