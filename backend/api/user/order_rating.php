<?php
    include("import.php");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);

            if(!empty($data->order_id) && !empty($data->rating_value)){
                $order_id = $data->order_id;
                $rating_value = $data->rating_value;
                $comment = mysqli_real_escape_string($conn, $data->comment);

                $sql = "SELECT * FROM orders WHERE order_id='$order_id'";
                $result = $conn->query($sql);
                if($result->num_rows > 0)
                {
                    $row = $result->fetch_assoc();

                    $shop_id = $row['shop_id'];

                    $sql1 = "INSERT INTO order_rating (user_id,order_id,shop_id,rating_value,comment) VALUES ('$user_id','$order_id','$shop_id','$rating_value','$comment')";
                    if($conn->query($sql1)==TRUE)
                    {
                        http_response_code(200);
                        $output['status'] = true;
                    }else{
                        http_response_code(404);
                        $output['status'] = false;
                    }
                    
                }else{
                    http_response_code(404);
                    $output['status'] = false;
                }

            }else{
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