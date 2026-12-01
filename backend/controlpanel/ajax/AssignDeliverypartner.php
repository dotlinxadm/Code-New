<?php
    include('../include/connection.php');
    date_default_timezone_set("Asia/Dubai");

    $time = date("H:i:s");
    
    $output = array();
    if(!empty($_POST['delivery_partner_id'])){
        $delivery_partner_id = $_POST['delivery_partner_id'];
        $order_id = $_POST['order_id'];

        $sql2 = "SELECT order_status FROM orders WHERE order_id='$order_id'";
        $result2 = $conn->query($sql2);
        $row2 = $result2->fetch_assoc();

        $order_status = $row2['order_status'];

        $sql = "UPDATE orders SET delivery_partner_id='$delivery_partner_id',order_status='3' WHERE order_id='$order_id'";
        if($conn->query($sql) === TRUE){
            $output['status'] = 'success';
            $output['message'] = 'Deliver Partner Assigned';
        }else{
            $output['status'] = 'failed';
            $output['message'] = 'Deliver Partner failed';
        }
    }

    echo json_encode($output);
?>