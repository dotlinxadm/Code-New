<?php
    include("importer.php");
    include("../onesignalDelivery.php");

    $time = date("H:i:s");

    if(!empty($data->order_id)){
        $order_id = $data->order_id;
        $shop_id = $data->user_id;

        $sql = "SELECT * FROM orders WHERE order_id='$order_id' AND shop_id='$shop_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();

            $delivery_partner_id = $row['delivery_partner_id'];
            $order_status = $row['order_status'];

            $sql1 = "SELECT * FROM delivery_partner WHERE login_id='$delivery_partner_id'";
            $result1 = $conn->query($sql1);
            $row1 = $result1->fetch_assoc();

            $sql2 = "SELECT * FROM login WHERE login_id='$delivery_partner_id'";
            $result2 = $conn->query($sql2);
            $row2 = $result2->fetch_assoc();

            $user_fcm_token = $row1['fcm_key'];
            $delivery_partner_name = $row2['login_name'];

            $title = 'Hi '.$delivery_partner_name;

            $sql = "UPDATE orders SET ready_status=1,ready_time='$time' WHERE order_id='$order_id'";
            $conn->query($sql);

            $res = sendReadyNotification($delivery_partner_id,$title,'Your order has been ready','',$order_id, $order_status,'', 0);

            http_response_code(200);
            $output['status'] = true;
        } else{
            http_response_code(404);
            $output['status'] = false;
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
    }

    if(count($output)){
        echo json_encode($output);
    }
?>