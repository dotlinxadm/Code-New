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

    if(!empty($data->order_id)){
        $order_id = $data->order_id;

        $sql = "SELECT * FROM orders WHERE order_id='$order_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0)
        {
            $row = $result->fetch_assoc();

            $output['status'] = TRUE;
            $output['order_status'] = $row['order_status'];
        }else{
            http_response_code(404);  
            $output['status'] = false;  
        }        

    }else{
        http_response_code(400);
        $output['status'] = false;
    }
    echo json_encode($output);
?>