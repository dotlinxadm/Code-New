<?php
    include("importer.php");
    date_default_timezone_set("Asia/Dubai");
    $time = date("H:i:s");

    if(!empty($data->user_id)){
        $user_id = $data->user_id;
        $order_id = $data->order_id;

        $sql = "SELECT * FROM delivery_partner WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();

            $delivery_partner_latitude = $row['delivery_partner_latitude'];
            $delivery_partner_longitude = $row['delivery_partner_longitude'];

            $sql = "SELECT * FROM orders WHERE delivery_partner_id='0' AND order_id='$order_id'";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                $row = $result->fetch_assoc();

                if($row['order_status']!=0){
                    $user_latitude = $row['user_latitude'];
                    $user_longitude = $row['user_longitude'];
                    $shop_id = $row['shop_id'];
    
                    $sql1 = "SELECT * FROM shop WHERE login_id='$shop_id'";
                    $result1 = $conn->query($sql1);
                    $row1 = $result1->fetch_assoc();
    
                    $shop_latitude = $row1['latitude'];
                    $shop_longitude = $row1['longitude'];
    
                    $km = round(getDistance($user_latitude,$user_longitude,$shop_latitude,$shop_longitude), 2);
                    if($delivery_partner_latitude && $delivery_partner_longitude){
                        $km2 = round(getDistance($delivery_partner_latitude,$delivery_partner_longitude,$shop_latitude,$shop_longitude), 2);
                    } else{
                        $km2 = 0;
                    }
    
                    $sql = "UPDATE orders SET delivery_partner_id='$user_id',delivery_distance='$km',shop_distance='$km2',order_status=4,rider_assigned_time='$time' WHERE order_id='$order_id'";
                    if($conn->query($sql) === TRUE){
                        http_response_code(200);
                        $output['status'] = 'success';
                        $output['message'] = 'Ok';
                    }
                } else{
                    http_response_code(404);
                    $output['status'] = 'fail';
                    $output['message'] = 'Order cancelled';    
                }
            } else{
                http_response_code(404);
                $output['status'] = 'fail';
                $output['message'] = 'Delivery partner already assigned';
            }
        } else{
            http_response_code(403);
            $output['status'] = 'fail';
            $output['message'] = 'User not registered';
        }
    } else{
        http_response_code(400);
        $output['status'] = 'fail';
        $output['message'] = 'Bad Request';
    }

    echo json_encode($output);
?>