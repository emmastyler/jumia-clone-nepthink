
<!DOCTYPE html>
<?php 
include '../backend/login.php';
include 'helpers/error.php';

?>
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
    <style>
            .error {
                color: white;
                background-color:rgb(210, 0, 0);
                padding: 20px;
                border-radius: 10px;
                position: absolute;
                top: 170px;
                right: -200px;
                transition: opacity .3s ease-out, right 0.3s ease-in ;
                opacity: 1;
            }
            .error.hide {
            opacity: 0;
            right: -200px;
            }
        </style>
</head>
<body>
    <header>
        <?php include 'components/top-banner.php'?>
        <?php include 'components/sell-jumia.php'?>
        <?php include 'components/Header/nav.php'?>
    </header>
  <!--Main  -->
    <main class="main">
        <div class="login-form-container">
            <h1>Sign In</h1>
            <form method="post" action="">
            <?php showError($errors, 'user_error')?>
            <?php showError($errors, 'user_password_error')?>

                    <?php showError($errors, 'email_error')?>
                <input type="email" placeholder="Email" name="email"/>
                    <?php showError($errors, 'password_error')?>
                <input type="password" placeholder="Password" name="password"/>
                <?php
                    renderButton("Sign In", 'login_btn')
                ?>
            </form>
            <div>
                <p>Forgot password?</p>
                <p>Don't have an account? <a href="register.php">Sign up</a></p>
            </div>
        </div>
    </main>
    <script src="assets/js/dropdown.js"></script>
    <script>
        const errors = document.querySelectorAll('.error');
        if(errors){
            setTimeout(() => {
                
                errors.forEach((error) => {
                    error.style.right='50px';
                    
                })
                
            }, 2000);

            setTimeout(() => {
            errors.forEach(error => {
                error.classList.add('hide');
            });
            }, 3000);
        }
    </script>



</body>
</html>