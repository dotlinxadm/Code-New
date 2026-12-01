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
        
                $sql = "SELECT * FROM user WHERE user_id='$user_id'";
                $result = $conn->query($sql);
                if($result->num_rows > 0){
                    $sql = "SELECT * FROM orders WHERE order_id='$order_id'";
                    $result = $conn->query($sql);
                    if($result->num_rows > 0){
                        $user = $shop = $delivery_partner = NULL;
                        $row = $result->fetch_assoc();
                        
                        $shop_id = $row['shop_id'];
                        $order_type = $row['order_type'];
        
                        $sql1 = "SELECT * FROM shop WHERE login_id='$shop_id'";
                        $result1 = $conn->query($sql1);
                        $row1 = $result1->fetch_assoc();
        
                        if($order_type == 0)
                        {
                            $picup_latitude = (float)$row1['latitude'];
                            $picup_longitude = (float)$row1['longitude'];
                        }else{
                            $picup_latitude = (float)$row['pickup_location_latitude'];
                            $picup_longitude = (float)$row['pickup_location_longitude'];
                        }
        
                        $shop['latitude'] = (float)$picup_latitude;
                        $shop['longitude'] = (float)$picup_longitude;
        
                        if($row['delivery_type'] != 1){
                            $user['latitude'] = (float)$row['user_latitude'];
                            $user['longitude'] = (float)$row['user_longitude'];
                        }
        
                        if($row['delivery_partner_id']){
                            $delivery_partner_id = $row['delivery_partner_id'];
        
                            $sql1 = "SELECT * FROM delivery_partner WHERE login_id='$delivery_partner_id'";
                            $result1 = $conn->query($sql1);
                            $row1 = $result1->fetch_assoc();
        
                            $delivery_partner['latitude'] = (float)$row1['delivery_partner_latitude'];
                            $delivery_partner['longitude'] = (float)$row1['delivery_partner_longitude'];
                        }
        
                        $output['user'] = $user;
                        $output['shop'] = $shop;
                        $output['order_status'] = (int)$row['order_status'];
                        $output['delivery_type'] = (int)$row['delivery_type'];
                        $output['delivery_partner'] = $delivery_partner;
                        $output['order_type'] = (int)$row['order_type'];
                        $output['status'] = true;
                    } else{
                        http_response_code(404);
                        $output['status'] = false;
                    }
                } else{
                    http_response_code(403);
                    $output['status'] = false;
                }
            } else{
                http_response_code(400);
                $output['status'] = false;
            }
        } else{
            http_response_code(401);
            $output['status'] = false;
        }
    } else{
		http_response_code(401);
		$output['status'] = false;
	}

    if(count($output)){
        echo json_encode($output);
    }
?>