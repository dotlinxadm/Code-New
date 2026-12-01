<?php
    include("importer.php");

    date_default_timezone_set("Asia/Dubai");
    $date = date("Y-m-d");
    $time = date("H:i:s");

    if(!empty($data->user_id) && !empty($data->order_id) && !empty($data->order_status)){
        $user_id = $data->user_id;
        $order_id = $data->order_id;
        $order_status = $data->order_status;
        $payment_type = $data->payment_type; // 1 - Cash In Hand, 2 - QR Code, 3 - Online Payment

        $sql1 = "SELECT minimum_amount_to_convert_redeem_points,redeem_points,deliver_referral_amount,deliver_referred_amount FROM app_control";
        $result1 = $conn->query($sql1);
        $controlTable = $result1->fetch_assoc();

        $deliver_referral_amount = $controlTable['deliver_referral_amount'];
        $deliver_referred_amount = $controlTable['deliver_referred_amount'];

        $sql = "SELECT * FROM delivery_partner WHERE login_id='$user_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $sql = "SELECT * FROM orders WHERE delivery_partner_id='$user_id' AND order_id='$order_id'";
            $result = $conn->query($sql);
            if($result->num_rows > 0){

                $row = $result->fetch_assoc();
                $total_amount = $row['total_amount'];
                $tip_amt = $row['tip_amt'];
                $payment_method = $row['payment_method'];
                $user = $row['user_id'];
                $product_total = $row['product_total'];
                $product_purchase_total = $row['product_purchase_total'];
                $shop_id = $row['shop_id'];
                $offer_id = $row['offer_id'];

                $pack = $tax = $coupon = 0;

                $sql = "SELECT * FROM shop WHERE login_id='$shop_id'";
                $result = $conn->query($sql);
                $shop = $result->fetch_assoc();

                if(!$shop['packing_check']){
                    $pack = $row['packing_charge'];
                }

                if(!$shop['tax_check']){
                    $tax = $row['tax_amount'];
                }

                if($offer_id){
                    $sql1 = "SELECT * FROM offer WHERE offer_id=$offer_id";
                    $result1 = $conn->query($sql1);
                    $offerTable = $result1->fetch_assoc();

                    if($offerTable['for_shop']){
                        $coupon = $row['offer_amount'];
                    }
                }

                $shopWallet = $row['product_purchase_total'] + $pack + $tax - $coupon;

                $sql1 = "SELECT * FROM user WHERE user_id='$user'";
                $result1 = $conn->query($sql1);
                $row1 = $result1->fetch_assoc();
        
                $user_fcm_token = $row1['user_fcm_token'];
                $user_name = $row1['user_name'];
                $usedReferal = $row1['referal'];

                $sql4 = "SELECT user_id FROM user WHERE my_referal='$usedReferal'";
                $result4 = $conn->query($sql4);
                $row4 = $result4->fetch_assoc();

                $referredUserId = $row4['user_id'];

                switch($order_status){
                    case 6:
                        $msg = 'Your order is ready to pickup!';
                        $sql = "UPDATE orders SET order_status='$order_status',pickup_shop_reached_time='$time' WHERE order_id='$order_id'";
                        break;
                    case 7:
                        $msg = 'Your order has been picked up!';
                        $sql = "UPDATE orders SET order_status='$order_status',pickup_time='$time' WHERE order_id='$order_id'";
                        break;
                    case 8:
                        $msg = 'Your order has been reached the delivery location!';
                        $sql = "UPDATE orders SET order_status='$order_status',delivery_location_reached_time='$time' WHERE order_id='$order_id'";
                        break;
                    case 9:
                        $msg = 'Your order has been delivered!';
                        $sql = "UPDATE orders SET order_status='$order_status',delivery_date='$date',delivery_time='$time' WHERE order_id='$order_id'";
                        break;
                }

                $title = 'Hi '.$user_name;
                $res = sendnotificationToUser($user, $title, $msg, '', $order_id, $order_status, '', 1);

                if($conn->query($sql) === TRUE){
                    if($usedReferal){
                        $sql = "SELECT * FROM orders WHERE order_status=9 AND user_id='$user'";
                        $result = $conn->query($sql);
                        if($result->num_rows == 1){
                            $sql1 = "UPDATE user SET wallet=wallet+$deliver_referral_amount WHERE user_id='$user'";
                            if($conn->query($sql1) === TRUE){
                                $sql1 = "UPDATE user SET wallet=wallet+$deliver_referred_amount WHERE user_id='$referredUserId'";
                                if($conn->query($sql1) === TRUE){
                                    $sql2 = "INSERT INTO wallet_history (user_id,amount,commend,date,time) VALUES ('$user','$deliver_referral_amount','1st Referral Order','$date','$time')";
                                    $conn->query($sql2);
            
                                    $sql2 = "INSERT INTO wallet_history (user_id,amount,commend,date,time) VALUES ('$referredUserId','$deliver_referred_amount','Referred Order','$date','$time')";
                                    $conn->query($sql2);
                                }
                            }
                        }
                    }

                    if($payment_type){
                        $sql = "UPDATE orders SET payment_type='$payment_type' WHERE order_id='$order_id'";
                        $conn->query($sql);
                    }

                    if($order_status == 9){
                        // $sql2 = "SELECT * FROM redeem_points_offer WHERE '$date' BETWEEN start_date AND end_date AND status=1";
                        // $result2 = $conn->query($sql2);
                        // if($result2->num_rows){
                        //     if($product_total >= $controlTable['minimum_amount_to_convert_redeem_points']){
                        //         $no_of_times = floor($product_total / $controlTable['minimum_amount_to_convert_redeem_points']);

                        //         $points = ($no_of_times * $controlTable['redeem_points']);

                        //         $sql3 = "UPDATE user SET user_redeem_points=user_redeem_points+$points WHERE user_id='$user'";
                        //         $conn->query($sql3);
                        //     }
                        // }

                        if($shop_id){
                            if($row['order_type'] == 0 && $row['delivery_type'] != 2){
                                $sql = "UPDATE shop SET wallet=wallet+$shopWallet,total_wallet_earn=total_wallet_earn+$shopWallet WHERE login_id='$shop_id'";
                                $conn->query($sql);

                                $sql = "INSERT INTO cash_in_hand_history_shop (order_id,order_amount,date,time,shop_id) VALUES ('$order_id','$shopWallet','$date','$time','$shop_id')";
                                $conn->query($sql);
                            }
                        }
                    }

                    if($order_status == 9 && $payment_method == 1 && $payment_type == 1){
                        $sql = "SELECT * FROM delivery_partner WHERE login_id='$user_id'";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();

                        $my_wallet_amt = $row['wallet'];
                        $my_tip_amt = $row['tip_amt'];

                        $my_wallet_amt += $total_amount;
                        $my_tip_amt += $tip_amt;
                        
                        $sql = "UPDATE delivery_partner SET wallet='$my_wallet_amt',tip_amt='$my_tip_amt' WHERE login_id='$user_id'";
                        if($conn->query($sql)==TRUE)
                        {
                            $sql = "INSERT INTO cash_in_hand_history (order_id,order_amount,date,time,user_id) VALUES ('$order_id','$total_amount','$date','$time','$user_id')";
                            if($conn->query($sql)==TRUE)
                            {
                                http_response_code(200);
                                $output['status'] = 'success';
                                $output['message'] = 'Ok';
                            }
                        }
                    }else{
                        http_response_code(200);
                        $output['status'] = 'success';
                        $output['message'] = 'Ok';
                    }
                }
            } else{
                http_response_code(404);
                $output['status'] = 'fail';
                $output['message'] = 'No orders found';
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