<?php
    include("import.php");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);

            // $sql = "SELECT user_id,order_id,order_string,order_status FROM orders WHERE(user_id='$user_id' AND delivery_type = 1 AND order_status > 1 AND order_status < 5) OR (user_id='$user_id' AND delivery_type != 1 AND order_status > 1 AND order_status < 9) UNION SELECT user_id,batch_orders_id,batch_order_string,status FROM batch_orders WHERE user_id='$user_id' AND status > 1 AND status < 6";
            $sql = "SELECT user_id,order_id,order_string,order_status FROM orders WHERE(user_id='$user_id' AND delivery_type = 1 AND order_status > 1 AND order_status < 5) OR (user_id='$user_id' AND delivery_type != 1 AND order_status > 1 AND order_status < 9)";
            $result = $conn->query($sql);
            if(!$result->num_rows){
                http_response_code(404);
                $output['status'] = false;
            } else{
                $i = 0;

                while($orderTable = $result->fetch_assoc()){
                    $output['responseData'][$i]['order_id'] = (int)$orderTable['order_id'];
                    $output['responseData'][$i]['order_string'] = $orderTable['order_string'];

                    $i++;
                }
                if($i){
                    http_response_code(200);
                    $output['status'] = true;
                } else{
                    http_response_code(404);
                    $output['status'] = false;
                }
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