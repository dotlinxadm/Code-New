<?php
    include("importer.php");
    include("../onesignalDelivery.php");
    include("../onesignalUser.php");

    $date = date('Y-m-d');
    $time = date("H:i:s");

    if(!empty($data->order_id)){
        $order_id = $data->order_id;
        $order_status = $data->order_status;

        $sql = "SELECT * FROM orders WHERE order_id='$order_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();

            $orderStatus = $row['order_status'];
            $order_string = $row['order_string'];
            $order_wallet = $row['wallet_amount'];
            $payment_method = $row['payment_method'];
            $total_amount = $row['total_amount'];
            
            if($row['order_type']){
                $pickup_location_latitude = $row['pickup_location_latitude'];
                $pickup_location_longitude = $row['pickup_location_longitude'];
            } else{
                $shop_id = $row['shop_id'];
    
                $sql1 = "SELECT * FROM shop WHERE login_id='$shop_id'";
                $result1 = $conn->query($sql1);
                $row1 = $result1->fetch_assoc();
    
                $pickup_location_latitude = $row['latitude'];
                $pickup_location_longitude = $row['longitude'];
            }
            $city_id = $row['city_id'];
            $user_id = $row['user_id'];

            if($order_status){
                if($order_status == 1){
                    $sql1 = "SELECT * FROM delivery_partner WHERE city_id = $city_id AND delivery_partner_online_status='1'";
                    $result1 = $conn->query($sql1);
                    $near_delivery_partners = array();
                    $i = 0;
                    while($row1 = $result1->fetch_assoc()){
                        $latitude = $row1['delivery_partner_latitude'];
                        $longitude = $row1['delivery_partner_longitude'];

                        $km = round(getDistance($pickup_location_latitude,$pickup_location_longitude,$latitude,$longitude),2);

                        $near_delivery_partners[$row1['delivery_partner_id']] = (int)$km;

                        $i++;
                    }

                    asort($near_delivery_partners);

                    $i = 0;
                    $nearby_delivery_partners='';
                    foreach ($near_delivery_partners as $delivery_partner_id => $value) {
                        if($i < 5){
                            $nearby_delivery_partners.= $delivery_partner_id.',';
                        }
                        $i++;
                    }
                    $sql = "UPDATE orders SET order_status=3,accepted_time='$time',delivery_notification_count=0,nearby_delivery_partners='$nearby_delivery_partners' WHERE order_id='$order_id'";
                } else{
                    if($row['delivery_type'] == 1){
                        if($order_status == 4){
                            $sql = "UPDATE orders SET order_status=4 WHERE order_id='$order_id'";
                        } else{
                            if($orderStatus == 6){
                                $sql = "UPDATE orders SET ready_time='$time',ready_status='1' WHERE order_id='$order_id'";
                            } else{
                                $sql = "UPDATE orders SET order_status='5',ready_time='$time',ready_status='1' WHERE order_id='$order_id'";
                            }
                        }
                    } else{
                        if($row['delivery_partner_id']){
                            $delivery_partner_id = $row['delivery_partner_id'];

                            $sql2 = "SELECT * FROM delivery_partner WHERE login_id='$delivery_partner_id'";
                            $result2 = $conn->query($sql2);
                            $row2 = $result2->fetch_assoc();

                            $login_id = $row2['login_id'];

                            $sql3 = "SELECT * FROM login WHERE login_id='$login_id'";
                            $result3 = $conn->query($sql3);
                            $row3 = $result3->fetch_assoc();

                            $user_fcm_token = $row2['fcm_key'];
                            $delivery_partner_name = $row3['login_name'];

                            $title = 'Hi '.$delivery_partner_name;
                            
                            $res = sendReadyNotification($login_id,$title, 'Your order is ready to be picked up','',$order_id, "5",'',0);

                            if($orderStatus == 6){
                                $sql = "UPDATE orders SET ready_time='$time',ready_status='1' WHERE order_id='$order_id'";
                            } else{
                                $sql = "UPDATE orders SET order_status='5',ready_time='$time',ready_status='1' WHERE order_id='$order_id'";
                            }
                        } else{
                            $sql = false;
                        }
                    }
                }
            } else{
                $sql = "UPDATE orders SET order_status=0,cancelled_by='Cancelled By Merchant' WHERE order_id='$order_id'";
            }
            if($sql){
                if($conn->query($sql) === TRUE){
                    $sql5 = "SELECT * FROM user WHERE user_id='$user_id'";
                    $result5 = $conn->query($sql5);
                    $row5 = $result5->fetch_assoc();

                    $user_name = $row5['user_name'];
                    $user_wallet = $row5['wallet'];

                    if($order_status == 0){
                        // if($payment_method == 2 || $payment_method == 5 || $payment_method == 6){
                        //     $razorpay_refund = $total_amount + $user_wallet;
                        //     $sql = "INSERT INTO wallet_history (user_id,amount,date,time,order_id,commend) VALUES ('$user_id','$total_amount','$date','$time','$order_id','Refund for $order_string')";
                        //     if($conn->query($sql) === TRUE){
                        //         $sql = "UPDATE user SET wallet='$razorpay_refund' WHERE user_id='$user_id'";
                        //         $conn->query($sql);
                        //     }
                        // }

                        if($order_wallet){
                            $sql = "SELECT wallet FROM user WHERE user_id='$user_id'";
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();
            
                            $user_wallet1 = $row['wallet'];
                            $new_wallet = $order_wallet + $user_wallet1;
                            $sql = "INSERT INTO wallet_history (user_id,amount,date,time,order_id,commend) VALUES ('$user_id','$order_wallet','$date','$time','$order_id','Wallet amount refund for $order_string')";
                            if($conn->query($sql) === TRUE){
                                $sql = "UPDATE user SET wallet='$new_wallet' WHERE user_id='$user_id'";
                                $conn->query($sql);
                            }
                        }
                    }

                    if($order_status == 1){
                        $title = 'Hi '.$user_name;
                        $res = sendnotificationToUser($user_id, $title, "Your order has been accepted", '', $order_id, $order_status, '', 1);
                    }
                    http_response_code(200);
                    $output['status'] = true;
                    $output['message'] = 'Status updated';
                }
            } else{
                http_response_code(403);
                $output['status'] = false;
                $output['message'] = 'Invalid';
                $output['query'] = $sql;
            }
        } else{
            http_response_code(404);
            $output['status'] = false;
            $output['message'] = 'No order found';
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
        $output['message'] = 'Bad Request';
    }
    echo json_encode($output);
?>