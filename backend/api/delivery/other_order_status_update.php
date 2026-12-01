<?php
    include("importer.php");
    date_default_timezone_set("Asia/Dubai");
    $time = date("H:i:s");

    if(!empty($data->user_id) && !empty($data->order_id)){
        $user_id = $data->user_id;
        $order_id = $data->order_id;
        $status = $data->status;

        if($status == 5 || $status == 6){
            $sql = "SELECT login_id FROM delivery_partner WHERE login_id='$user_id'";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                $row = $result->fetch_assoc();
    
                $sql = "SELECT order_status FROM other_orders WHERE delivery_partner_id='$user_id' AND order_id='$order_id'";
                $result = $conn->query($sql);
                if($result->num_rows > 0){
                    $row = $result->fetch_assoc();

                    if($status == 5){
                        $sql = "UPDATE other_orders SET order_status='$status',pickup_time='$time' WHERE order_id='$order_id'";
                    } else if($status == 6){
                        $sql = "UPDATE other_orders SET order_status='$status',delivery_time='$time' WHERE order_id='$order_id'";
                    }
                    if($conn->query($sql) === TRUE){
                        http_response_code(200);
                        $output['status'] = 'success';
                        $output['message'] = 'Ok';
                    }
                } else{
                    http_response_code(404);
                    $output['status'] = 'fail';
                    $output['message'] = 'Order not found';
                }
            } else{
                http_response_code(403);
                $output['status'] = 'fail';
                $output['message'] = 'Rider not registered';
            }
        } else{
            http_response_code(403);
            $output['status'] = 'fail';
            $output['message'] = 'Status 5,6 only allowed';
        }
    } else{
        http_response_code(400);
        $output['status'] = 'fail';
        $output['message'] = 'Bad Request';
    }

    echo json_encode($output);
?>