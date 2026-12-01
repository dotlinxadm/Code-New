<?php
    include('../include/connection.php');
    ini_set('display_errors','off');
    
    if(!empty($_POST['product_id'])){
        $product_id = $_POST['product_id'];
        $percentage = $_POST['percentage'];
        $status = 0;

        $sql = "SELECT * FROM product WHERE product_id='$product_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        if($row['product_offer'] == 0){
            $status = 1;
        }

        if($percentage != ''){
            $sql = "UPDATE product SET product_offer='$status',product_percentage='$percentage' WHERE product_id='$product_id'";
        } else{
            $sql = "UPDATE product SET product_offer='$status' WHERE product_id='$product_id'";   
        }
        if($conn->query($sql) === TRUE){
            echo 'true';
        }
    }
?>