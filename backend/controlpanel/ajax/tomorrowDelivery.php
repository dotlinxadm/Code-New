<?php
    include('../include/connection.php');
    $output = array();
    if(!empty($_POST['product_id'])){
        $product_id = $_POST['product_id'];

        $sql = "SELECT * FROM product WHERE product_id='$product_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        $status = 0;

        if(!$row['tomorrow_delivery_status']){
            $status = 1;
        }
        $sql = "UPDATE product SET tomorrow_delivery_status='$status' WHERE product_id='$product_id'";
        if($conn->query($sql) === TRUE){
            $output['status'] = 'success';
            $output['message'] = 'Status updated';
        }else{
            $output['status'] = 'failed';
            $output['message'] = 'Status updation failed';
        }
    }
    echo json_encode($output);
?>