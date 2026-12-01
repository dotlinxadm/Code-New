<?php
	include("import.php");

	$order_date = date('Y-m-d');
	$order_time = date('H:i:s');

	$date = date('Y-m-d');
	$time = date('H:i:s');
	
	$sql = "INSERT INTO webhook_log (date,time,data,header) VALUES ('$date','$time','$generatedData','$header')";
	$conn->query($sql);

	if($data->event === 'payment.captured'){
		$order_string = $data->payload->payment->entity->notes->order_id;
		$razorpay_order_id = $data->payload->payment->entity->order_id;
		$razorpay_payment_id = $data->payload->payment->entity->id;

		$sql1 = "SELECT * FROM orders WHERE order_string='$order_string'";
		$result1 = $conn->query($sql1);
		$row1 = $result1->fetch_assoc();

		if($row1['order_status'] == 1){
			$branch_id = $row1['shop_id'];
			$order_id = $row1['order_id'];
			$user_id = $row1['user_id'];
			$wallet_amount = $row1['wallet_amount'];
			$payment_method = $row1['payment_method'];
			$product_total = $row1['product_total'];
			$product_purchase_total = $row1['product_purchase_total'];
			$offer_id = $row1['offer_id'];

			if($payment_method == 2 || $payment_method == 5){
				$sql2 = "SELECT login_name FROM login WHERE login_id='$branch_id'";
				$result2 = $conn->query($sql2);
				$row2 = $result2->fetch_assoc();
		
				$branch_name = $row2['login_name'];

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
		
				$sql = "SELECT * FROM user WHERE user_id='$user_id'";
				$result = $conn->query($sql);
				if($result->num_rows){
					$row = $result->fetch_assoc();
		
					$user_fcm_token = $row['user_fcm_token'];
					$user_name = $row['user_name'];
		
					$msg = "Hi ".$branch_name;
					$sql1 = "UPDATE orders SET razorpay_order_id='$razorpay_order_id',razorpay_payment_id='$razorpay_payment_id',order_status='2',payment_status='1',failed_msg='Callback Razorpay Sucess',order_date='$order_date',order_time='$order_time',overall_earn='$shopWallet' WHERE user_id='$user_id' AND order_id='$order_id'";
					if($conn->query($sql1) == TRUE){

						$sql3 = "SELECT wallet FROM user WHERE user_id='$user_id'";
						$result3 = $conn->query($sql3);
						$row3 = $result3->fetch_assoc();

						if($wallet_amount != 0){
							$my_wallet_amount = $row3['wallet'];

							$my_wallet_amount -= $wallet_amount;

							$sql4 = "UPDATE user SET wallet='$my_wallet_amount' WHERE user_id='$user_id'";
							$result4 = $conn->query($sql4);

							$sql5 = "INSERT INTO wallet_history (user_id,amount,order_id,data,time) VALUES ('$user_id','$wallet_amount','$order_id','$date','$time')";
							$conn->query($sql5);
						}

						$res = sendnotificationToManager($branch_id, $msg, "Order has been arrived!", '', $order_id, '2', '', 0);

						$title = 'Hi '.$user_name;
                		$res = sendnotificationToUser($user_id, $title, "Your order has been placed", '', $order_id, '2', '', 1);

						$output['status'] = true;
					}
				}
			}else{
				$output['status'] = true;
			}
		} else{
			$output['status'] = true;
		}
	}
?>