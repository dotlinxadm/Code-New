<?php
    ini_set('display_errors','off');
    include('../include/connection.php');
    
    if(!empty($_POST['product_name'])){
        $product_name = $_POST['product_name'];
        $id = $_POST['id'];

        if($id != 0){
            $sql = "SELECT * FROM stock_product WHERE product_name='$product_name' AND stock_product_id!='$id'";
        } else{
            $sql = "SELECT * FROM stock_product WHERE product_name='$product_name'";
        }
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            echo 'true';
        }
    }
?>