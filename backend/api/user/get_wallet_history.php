<?php
    include("import.php");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);

            $sql = "SELECT * FROM user WHERE user_id='$user_id'";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                $sql = "SELECT * FROM wallet_history WHERE user_id='$user_id' AND amount!=0 ORDER BY time DESC";
                $result = $conn->query($sql);
                if($result->num_rows > 0){
                    $i = 0;
                    while($row = $result->fetch_assoc()){
                        $order_id = $row['order_id'];
                        $comment = $row['comment'];

                        $sql1 = "SELECT * FROM orders WHERE order_id='$order_id'";
                        $result1 = $conn->query($sql1);
                        $row1 = $result1->fetch_assoc();

                        $order_string = $row1['order_string'];

                       
                        $output['responseData'][$i]['id'] = $row['wallet_history_id'];
                        $output['responseData'][$i]['amount'] = $row['amount'];
                        $output['responseData'][$i]['commend'] = $row['commend'];
                        $output['responseData'][$i]['date'] = date('d-m-Y', strtotime($row['date']));
                        $output['responseData'][$i]['time'] = date('h:i A', strtotime($row['time']));
                        $output['responseData'][$i]['order_id'] = $row['order_id'];
                        $output['responseData'][$i]['order_string'] = $order_string;
                        $i++;
                    }
                    http_response_code(200);
                    $output['status'] = true;
                } else{
                    http_response_code(404);
                    $output['status'] = false;
                }
            } else{
                http_response_code(404);
                $output['status'] = false;
            }
        } else{
            http_response_code(401);
            $output['status'] = false;
            $output['message'] = "Authorization failed";
        }
    } else{
        http_response_code(401);
        $output['status'] = false;
        $output['message'] = "Authorization missing";
    }

    if(count($output)){
        echo json_encode($output);
    }
?>