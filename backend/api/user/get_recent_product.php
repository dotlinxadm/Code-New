<?php
    include("import.php");
    // ini_set('display_errors', 'on');

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
            $user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);

            // if(!empty($data->shop_id)){
            //     $shop_id = $data->shop_id;

            //     $sql = "SELECT * FROM user WHERE user_id='$user_id'";
            //     $result = $conn->query($sql);
            //     if($result->num_rows){
            //         $sql = "SELECT * FROM orders WHERE user_id='$user_id' AND shop_id='$shop_id' AND ((order_type = 0 AND delivery_type = 0 AND order_status = 9) OR (order_type = 0 AND delivery_type = 2 AND order_status = 9) OR (order_type = 0 AND delivery_type = 1 AND order_status = 5)) ORDER BY order_id DESC LIMIT 1";
            //         $result = $conn->query($sql);
            //         if($result->num_rows){
            //             $row = $result->fetch_assoc();
    
            //             $order_id = $row['order_id'];
    
            //             $sql1 = "SELECT * FROM order_detail WHERE order_id='$order_id'";
            //             $result1 = $conn->query($sql1);
            //             $i = 0;
            //             while($row1 = $result1->fetch_assoc()){
            //                 $product_id = $row1['product_id'];
    
            //                 $sql2 = "SELECT * FROM product WHERE product_id='$product_id'";
            //                 $result2 = $conn->query($sql2);
            //                 $row2 = $result2->fetch_assoc();
    
            //                 $output['responseData'][$i] = getProduct($conn,$row2);
    
            //                 $i++;
            //             }
    
            //             if($i > 0){
            //                 http_response_code(200);
            //                 $output['status'] = true;
            //             }else{
            //                 $output['status'] = false;
            //             }
            //         } else{
            //             http_response_code(404);
            //             $output['status'] = false;
            //         }
            //     } else{
            //         http_response_code(403);
            //         $output['status'] = false;
            //     }
            // } else{
            //     http_response_code(400);
            //     $output['status'] = false;
            // }

            http_response_code(404);
            $output['status'] = false;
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