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
                $comment = mysqli_real_escape_string($conn, $data->comment);
        
                $sql = "SELECT * FROM orders WHERE order_id='$order_id'";
                $result = $conn->query($sql);
                if($result->num_rows > 0){
                    $row = $result->fetch_assoc();

                    $shop_id = $row['shop_id'];

                    $sql = "SELECT * FROM shop WHERE login_id='$shop_id'";
                    $result = $conn->query($sql);
                    $shop = $result->fetch_assoc();

                    if($row['user_id'] == $user_id){
                        // Cancellable up to and including Shipped (1-4). Blocked once Out For
                        // Delivery (5), Delivered (6), or already Cancelled (0).
                        $cancellableStatuses = [1, 2, 3, 4];
                        if(in_array((int)$row['order_status'], $cancellableStatuses, true)){
                            $sql1 = "UPDATE orders SET order_status = 0,cancel_comment = '$comment',cancelled_by='Cancelled By User' WHERE order_id='$order_id'";
                            if($conn->query($sql1)==TRUE){
                                $output['status']= TRUE;
                            }
                        } else{
                            $output['status'] = false;
                            $output['message'] = 'This order can no longer be cancelled.';
                            http_response_code(409);
                        }
                    } else{
                        $output['status'] = false;
                        http_response_code(403);
                    }
                } else{
                    $output['status'] = false;
                    http_response_code(404);
                }
            } else{
                $output['status'] = false;
                http_response_code(400);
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