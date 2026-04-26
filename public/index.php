
<!DOCTYPE html>

<?php 
    session_start();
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
    <link rel="stylesheet" href="assets/css/hero.css">
    <link rel="stylesheet" href="assets/css/catslider.css">
    <link rel="stylesheet" href="assets/css/flash-sales.css">

</head>
<body>
    <header>
        <?php include 'components/top-banner.php'?>
        <?php include 'components/sell-jumia.php'?>
        <?php include 'components/Header/nav.php'?>
    </header>
  <!--Main  -->
    <main class="main">
    <?php include 'components/Hero/hero.php'?>
    <?php include 'components/cat-slider.php'?>
    <?php include 'components/flash-sales.php'?>
    <?php include 'components/holiday.php'?>

    </main>
    <script src="assets/js/dropdown.js"></script>
    <script src="assets/js/catslider.js"></script>
    <script src="assets/js/flash-sales.js"></script>


</body>
</html>