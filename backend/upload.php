<?php
    include 'conn.php';
    
    
    $productName = $_POST['productName'];


    
    echo json_encode(["productName" => $productName]);
    
        

