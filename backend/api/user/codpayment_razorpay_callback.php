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
        if($result1->num_rows){
            $row1 = $result1->fetch_assoc();

            $branch_id = $row1['shop_id'];
            $order_id = $row1['order_id'];
            $user_id = $row1['user_id'];
            $wallet_amount = $row1['wallet_amount'];
            $payment_method = $row1['payment_method'];
            $product_total = $row1['product_total'];
            $product_purchase_total = $row1['product_purchase_total'];
            $offer_id = $row1['offer_id'];
    
            if($payment_method == 1 || $payment_method == 4){
                $sql = "SELECT * FROM user WHERE user_id='$user_id'";
                $result = $conn->query($sql);
                if($result->num_rows){
                    $sql1 = "UPDATE orders SET razorpay_order_id='$razorpay_order_id',razorpay_payment_id='$razorpay_payment_id',failed_msg='Pay Later Callback Razorpay Sucess',payment_method='6' WHERE user_id='$user_id' AND order_id='$order_id'";
                    if($conn->query($sql1) === TRUE){
                        $output['status'] = true;
                    }
                }
            } else{
                $output['status'] = true;
            }
        } else{
            $output['status'] = true;
        }
	}

    echo json_encode($output);
?>