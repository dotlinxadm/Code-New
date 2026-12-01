<?php
	include("import.php");

	$order_date = date('Y-m-d');
	$order_time = date('H:i:s');

	$date = date('Y-m-d');
	$time = date('H:i:s');
	
	$sql = "INSERT INTO webhook_log (date,time,data,header) VALUES ('$date','$time','$generatedData','$header')";
	$conn->query($sql);

    $order_string = $data->payload->payment->entity->notes->order_id;
    $razorpay_order_id = $data->payload->payment->entity->order_id;
    $razorpay_payment_id = $data->payload->payment->entity->id;

    if($order_string){
        $sql1 = "SELECT * FROM orders WHERE order_string='$order_string'";
        $result1 = $conn->query($sql1);
        if($result1->num_rows){
            $row1 = $result1->fetch_assoc();

            if($data->event === 'refund.created'){
                $sql2 = "UPDATE orders SET razorpay_refund_status = 'Razorpay refund processing' WHERE order_string='$order_string'";
                $conn->query($sql2);
            }

            if($data->event === 'refund.processed'){
                $sql2 = "UPDATE orders SET razorpay_refund_status = 'Razorpay refund completed' WHERE order_string='$order_string'";
                $conn->query($sql2);
            }

            if($data->event === 'refund.failed'){
                $sql2 = "UPDATE orders SET razorpay_refund_status = 'Razorpay refund failed' WHERE order_string='$order_string'";
                $conn->query($sql2);
            }
        }
    }
    $output['status'] = true;

    echo json_encode($output);
?>