<?php
    include('../include/connection.php');
    include('../../api/fcm.php');
    ini_set('display_errors','off');
    
    if(!empty($_POST['product_id'])){
        $product_id = $_POST['product_id'];

        $sql = "SELECT * FROM product_price WHERE product_id='$product_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();

            $out['price'] =  $row['product_price'];

            echo json_encode($out);
        }
    }
?>