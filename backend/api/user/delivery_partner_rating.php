<?php
    include("import.php");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);

            if(!empty($data->delivery_partner_id) && !empty($data->order_id) && !empty($data->rating_value)){
                $delivery_partner_id = $data->delivery_partner_id;
                $order_id = $data->order_id;
                $rating_value = $data->rating_value;
                $comment = $data->comment;

                $sql1 = "INSERT INTO delivery_partner_rating (user_id,delivery_partner_id,order_id,rating_value,comment) VALUES ('$user_id','$delivery_partner_id','$order_id','$rating_value','$comment')";
                if($conn->query($sql1)==TRUE){
                    http_response_code(200);
                    $output['status'] = true;
                } else{
                    http_response_code(404);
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

    echo json_encode($output);
?>