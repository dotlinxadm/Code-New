<?php
    include("import.php");
    $date = date('Y-m-d');
    $time = date('H:i:s');

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);
        }
    }
    
    $output = array();
    if(!empty($user_id)){
        $batch_orders_id = $data->batch_orders_id;

        $sql = "SELECT * FROM batch_orders WHERE user_id='$user_id' ORDER BY batch_orders_id DESC";
        if($batch_orders_id !=""){
            $sql .= " AND batch_orders_id='$batch_orders_id'";
        }
        $result = $conn->query($sql);
        $i = 0;
        while ($row = $result->fetch_assoc()) {
            $batch_orders_id = $row['batch_orders_id'];

            $sql1 = "SELECT * FROM batch_task WHERE batch_orders_id='$batch_orders_id'";
            $result1 = $conn->query($sql1);
            $orders = array();
            $j = 0;
            while ($row1 = $result1->fetch_assoc()) {
                $orders[$j]['item'] = $row1['item'];
                $orders[$j]['delivery_location_id'] = $row1['delivery_location_id'];
                $orders[$j]['delivery_location_name'] = $row1['delivery_location_name'];
                $orders[$j]['delivery_location_address'] = $row1['delivery_location_address'];
                $orders[$j]['delivery_location_mobile_number'] = $row1['delivery_location_mobile_number'];
                $orders[$j]['delivery_location_latitude'] = $row1['delivery_location_latitude'];
                $orders[$j]['delivery_location_longitude'] = $row1['delivery_location_longitude'];
                $orders[$j]['status'] = (int)$row1['status'];
                $j++;
            }

            $output['responseData'][$i]['batch_order_string'] = $row['batch_order_string'];
            $output['responseData'][$i]['delivery_partner_id'] = $row['delivery_partner_id'];
            $output['responseData'][$i]['delivery_type'] = $row['delivery_type'];
            $output['responseData'][$i]['category_id'] = $row['category_id'];
            $output['responseData'][$i]['froms'] = $row['froms'];
            $output['responseData'][$i]['no_contact_delivery'] = $row['no_contact_delivery'];
            $output['responseData'][$i]['payment_method'] = $row['payment_method'];
            $output['responseData'][$i]['delivery_tip'] = $row['delivery_tip'];
            $output['responseData'][$i]['peak_charges'] = $row['peak_charges'];
            $output['responseData'][$i]['delivery_charge'] = $row['delivery_charge'];
            $output['responseData'][$i]['total_amount'] = $row['total_amount'];
            $output['responseData'][$i]['wallet_status'] = $row['wallet_status'];
            $output['responseData'][$i]['wallet_amount'] = $row['wallet_amount'];
            $output['responseData'][$i]['delivery_instructions'] = $row['delivery_instructions'];
            $output['responseData'][$i]['pickup_location_id'] = $row['pickup_location_id'];
            $output['responseData'][$i]['pickup_location_name'] = $row['pickup_location_name'];
            $output['responseData'][$i]['pickup_location_address'] = $row['pickup_location_address'];
            $output['responseData'][$i]['pickup_mobile_number'] = $row['pickup_mobile_number'];
            $output['responseData'][$i]['pickup_location_latitude'] = $row['pickup_location_latitude'];
            $output['responseData'][$i]['pickup_location_longitude'] = $row['pickup_location_longitude'];
            $output['responseData'][$i]['date'] = date('d-m-Y', strtotime($row['date']));
            $output['responseData'][$i]['time'] = date('h:i:s', strtotime($row['time']));
            $output['responseData'][$i]['accepted_time'] = date('h:i:s', strtotime($row['accepted_time']));
            $output['responseData'][$i]['status'] = (int)$row['status'];
            $output['responseData'][$i]['orders'] = $orders;
            $i++;
        }
    }
    echo json_encode($output);
?>