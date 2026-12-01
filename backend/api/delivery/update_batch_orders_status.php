<?php
    include("importer.php");

    if(!empty($data->batch_order_id) && !empty($data->batch_order_status)){
        $batch_order_id = $data->batch_order_id;
        $batch_order_status = $data->batch_order_status;

        $sql = "SELECT trip_type,pickup_location_latitude,pickup_location_longitude FROM batch_orders WHERE batch_orders_id='$batch_order_id'";
        $result = $conn->query($sql);
        if($result->num_rows){
            $row = $result->fetch_assoc();

            $delivery_partner_id = $row['delivery_partner_id'];
            $pickup_location_latitude = $row['pickup_location_latitude'];
            $pickup_location_longitude = $row['pickup_location_longitude'];
            $trip_type = $row['trip_type'];

            $sql4 = "SELECT batch_task_id FROM batch_task WHERE batch_orders_id='$batch_orders_id'";
            $result4 = $conn->query($sql4);
            $total_task = $result4->num_rows;

            $sql5 = "SELECT batch_task_id FROM batch_task WHERE batch_orders_id='$batch_orders_id' AND status=3";
            $result5 = $conn->query($sql5);
            $total_delivered_task = $result5->num_rows;

            $sql = "SELECT delivery_partner_latitude,delivery_partner_longitude FROM delivery_partner WHERE login_id='$delivery_partner_id'";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();

            $delivery_partner_latitude = $row['delivery_partner_latitude'];
            $delivery_partner_longitude = $row['delivery_partner_longitude'];

            if($batch_order_status != 6){
                $sql = "UPDATE batch_orders SET status='$batch_order_status' WHERE batch_orders_id='$batch_order_id'";
                $conn->query($sql);

                if($user_id){
                    $sql5 = "SELECT * FROM user WHERE user_id='$user_id'";
                    $result5 = $conn->query($sql5);
                    $row5 = $result5->fetch_assoc();
        
                    $user_name = $row5['user_name'];
                    $fcm_key = $row5['user_fcm_token'];
        
                    switch($batch_order_status){
                        case 4:
                            $msg = 'Pickup location reached!';
                            break;
                        case 5:
                            $msg = 'Your order has been pickedup!';
                            break;
                    }
                    $title = 'Hi '.$user_name;
                    $res = sendnotificationToUser($user_id, $title, $msg, '', $batch_orders_id, $batch_order_status, '', 1);
                }
                http_response_code(200);
                $output['status'] = true;
                $output['message'] = 'Ok';
            } else{
                if($total_task == $total_delivered_task){
                    if($trip_type == 0){
                        $sql = "UPDATE batch_orders SET status='$batch_order_status' WHERE batch_orders_id='$batch_order_id'";
                        $conn->query($sql);
    
                        if($user_id){
                            $sql5 = "SELECT * FROM user WHERE user_id='$user_id'";
                            $result5 = $conn->query($sql5);
                            $row5 = $result5->fetch_assoc();
                
                            $user_name = $row5['user_name'];
                            $fcm_key = $row5['user_fcm_token'];
    
                            $title = 'Hi '.$user_name;
                            $res = sendnotificationToUser($user_id, $title, "Your order has been delivered!", '', $batch_orders_id, $batch_order_status, '', 1);
                        }
                        http_response_code(200);
                        $output['status'] = true;
                        $output['message'] = 'Ok';
                    } else{
                        $km = getDistance($delivery_partner_latitude,$delivery_partner_longitude,$pickup_location_latitude,$pickup_location_longitude);
    
                        if($km <= 0.1){
                            $sql = "UPDATE batch_orders SET status='$batch_order_status' WHERE batch_orders_id='$batch_order_id'";
                            $conn->query($sql);
    
                            if($user_id){
                                $sql5 = "SELECT * FROM user WHERE user_id='$user_id'";
                                $result5 = $conn->query($sql5);
                                $row5 = $result5->fetch_assoc();
                    
                                $user_name = $row5['user_name'];
                                $fcm_key = $row5['user_fcm_token'];
        
                                $title = 'Hi '.$user_name;
                                $res = sendnotificationToUser($user_id, $title, "Your order has been delivered!", '', $batch_orders_id, $batch_order_status, '', 1);
                            }
                            http_response_code(200);
                            $output['status'] = true;
                            $output['message'] = 'Ok';
                        } else{
                            http_response_code(403);
                            $output['status'] = false;
                            $output['message'] = 'Not In Pickup Location';
                        }
                    }
                } else{
                    http_response_code(403);
                    $output['status'] = false;
                    $output['message'] = 'Not all task completed';
                }
            }
        } else{
            http_response_code(404);
            $output['status'] = false;
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
    }

    echo json_encode($output);
?>