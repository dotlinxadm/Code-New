<?php
    include("importer.php");
    date_default_timezone_set("Asia/Dubai");
    $date = date("Y-m-d");
    $time = date("H:i:s");

    if(!empty($data->user_id)){
        $user_id = $data->user_id;
        $order_id = $data->order_id;

        $sql = "SELECT login_id FROM delivery_partner WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $sql = "SELECT order_status FROM orders WHERE delivery_partner_id='0' AND order_id='$order_id'";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                $row = $result->fetch_assoc();

                if($row['order_status']!=0){
                    $sql = "INSERT INTO delivery_partner_order_reject_log (delivery_partner_id, order_id, date, time) VALUES ('$user_id', '$order_id', '$date', '$time')";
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