<?php
	include("import.php");

	$order_date = date('Y-m-d');
	$order_time = date('H:i:s');

	$date = date('Y-m-d');
	$time = date('H:i:s');

    if(!empty($data->order_id)){
        $order_string = $data->order_id;
        $user_id = $data->user_id;
        $payment_status = $data->payment_status;
        $message = $data->message;

        $sql1 = "UPDATE orders SET payment_method='6' WHERE order_string='$order_string'";
        if($conn->query($sql1) == TRUE){
            $output['status'] = true;
        }
    }

    echo json_encode($output);
?>