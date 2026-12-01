<?php
    include("import.php");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);
        }
    }

    if(!empty($data->pre_order_id)){
        $pre_order_id = $data->pre_order_id;

        $sql = "SELECT * FROM pre_orders WHERE pre_order_status='1' AND pre_order_id='$pre_order_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $found_status = $i = 0;
            $row = $result->fetch_assoc();
            $found_status = 1;
            $city_id = $row['city_id'];
            $pre_order_id = $row['pre_order_id'];

            $sql3 = "SELECT * FROM pre_order_delivery_date WHERE pre_order_id='$pre_order_id'";
            $result3 = $conn->query($sql3);
            $delivery_date = array();
            $j = 0;
            while($row3 = $result3->fetch_assoc()){
                $delivery_date[$j]['date'] = $row3['date'];
                $j++;
            }

            $sql3 = "SELECT * FROM pre_order_delivery_time WHERE pre_order_id='$pre_order_id'";
            $result3 = $conn->query($sql3);
            $delivery_time = array();
            $j = 0;
            while($row3 = $result3->fetch_assoc()){
                $delivery_time[$j]['start_time'] = date('h:i:s a', strtotime($row3['start_time']));
                $delivery_time[$j]['end_time'] = date('h:i:s a', strtotime($row3['end_time']));
                $j++;
            }

            $output['responseData']['preorder_id'] = (int)$row['pre_order_id'];
            $output['responseData']['city_id'] = (int)$row['city_id'];
            $output['responseData']['booking_start_date'] = $row['booking_start_date'];
            $output['responseData']['booking_end_date'] = $row['booking_end_date'];
            $output['responseData']['banner_image'] = $row['banner_image'];
            $output['responseData']['service_id'] = (int)$row['service_id'];
            $output['responseData']['delivery_date'] = $delivery_date;
            $output['responseData']['delivery_time'] = $delivery_time;
            
            if($found_status == 1){
                $output['status'] = true;
                $output['message'] = "order found";
            }else{
                $output['status'] = false;
                $output['message'] = "order not in available for this location";
            }
        }else{
            http_response_code(404);
            $output['status'] = false;
            $output['message'] = "no order found";
        }
    }else{
        http_response_code(400);
        $output['status'] = false;
        $output['message'] = "bad request";
    }

    echo json_encode($output);
?>
    