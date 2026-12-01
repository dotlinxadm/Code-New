<?php
    include("import.php");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);

            if(!empty($data->order_id)){
                $order_id = $data->order_id;
                $status = $data->status;
                $failed_msg = $data->message;
        
                $order_date = date('Y-m-d');
                $order_time = date('H:i:s');
        
                $order_status = 0;
        
                if($status == 1){
                    $order_status = 2;
                }
                $sql1 = "SELECT * FROM orders WHERE order_id='$order_id'";
                $result1 = $conn->query($sql1);
                $row1 = $result1->fetch_assoc();

                $branch_id = $row1['shop_id'];
                $total_amount = $row1['total_amount'];
                $wallet_amount = $row1['wallet_amount'];
                $tip_amt = $row1['tip_amt'];
                $payment_method = $row1['payment_method'];
                $user = $row1['user_id'];
                $product_total = $row1['product_total'];
                $product_purchase_total = $row1['product_purchase_total'];
                $offer_id = $row1['offer_id'];

                $pack = $tax = $coupon = 0;

                $sql = "SELECT * FROM shop WHERE login_id='$branch_id'";
                $result = $conn->query($sql);
                $shop = $result->fetch_assoc();

                if(!$shop['packing_check']){
                    $pack = $row1['packing_charge'];
                }

                if(!$shop['tax_check']){
                    $tax = $row1['tax_amount'];
                }

                if($offer_id){
                    $sql1 = "SELECT * FROM offer WHERE offer_id=$offer_id";
                    $result1 = $conn->query($sql1);
                    $offerTable = $result1->fetch_assoc();

                    if($offerTable['for_shop']){
                        $coupon = $row1['offer_amount'];
                    }
                }

                $shopWallet = $product_purchase_total + $pack + $tax - $coupon;

                $sql2 = "SELECT * FROM login WHERE login_id='$branch_id'";
                $result2 = $conn->query($sql2);
                $row2 = $result2->fetch_assoc();

                $branch_name = $row2['login_name'];

                $sql3 = "SELECT * FROM shop WHERE login_id='$branch_id'";
                $result3 = $conn->query($sql3);
                $row3 = $result3->fetch_assoc();

                $sql = "SELECT * FROM user WHERE user_id='$user_id'";
                $result = $conn->query($sql);
                if($result->num_rows){
                    $row = $result->fetch_assoc();
        
                    $user_fcm_token = $row['user_fcm_token'];
                    $user_name = $row['user_name'];
                    $my_wallet_amount = $row['wallet'];

                    $msg = "Hi ".$branch_name;
                    $sql1 = "UPDATE orders SET order_status='$order_status',payment_status='$status',failed_msg='$failed_msg',order_date='$order_date',order_time='$order_time',overall_earn='$shopWallet' WHERE user_id='$user_id' AND order_id='$order_id'";
                    if($conn->query($sql1) == TRUE){

                        if($order_status){
                            $res = sendnotificationToManager($branch_id, $msg, "Order has been arrived!", '', $order_id, $order_status, '', 0);

                            $title = 'Hi '.$user_name;
                            $res = sendnotificationToUser($user_id, $title, "Your order has been placed", '', $order_id, $order_status, '', 1);

                            if($wallet_amount != 0){
                                $my_wallet_amount -= $wallet_amount;

                                $sql4 = "UPDATE user SET wallet='$my_wallet_amount' WHERE user_id='$user_id'";
                                $result4 = $conn->query($sql4);

                                $date = date("Y-m-d");
                                $time = date("H:i:s");

                                $sql5 = "INSERT INTO wallet_history (user_id,amount,order_id,commend,date,time) VALUES ('$user_id','$wallet_amount','$order_id','Pay from wallet','$date','$time')";
                                $conn->query($sql5);
                            }
                        } else{
                            $sql1 = "UPDATE orders SET order_status='$order_status',cancelled_by='Cancelled By User' WHERE user_id='$user_id' AND order_id='$order_id'";
                            $conn->query($sql1);
                        }
        
                        $output['status'] = true;
                    } else{
                        $output['status'] = false;
                        http_response_code(500);
                    }
                } else{
                    $output['status'] = false;
                    http_response_code(404);
                }
                
            } else{
                http_response_code(404);
            }
        } else{
            http_response_code(401);
            $output['status'] = false;
        }
    } else{
		http_response_code(401);
		$output['status'] = false;
	}

    echo json_encode($output);
?>