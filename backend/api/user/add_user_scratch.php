<?php
    include("import.php");

    $date = date("Y-m-d");
    $time = date("H:i:s");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);
        }
    }
    
    if(!empty($data->scratch_cards_id)){
        $scratch_cards_id = $data->scratch_cards_id;
        $order_id = $data->order_id;

        $sql = "INSERT INTO user_scratch_list (user_id,scratch_cards_id,delivered_order_id,date,time) VALUES ('$user_id','$scratch_cards_id','1','$date','$time')";
        if($conn->query($sql)==TRUE){
            http_response_code(200);
		    $output['status'] = true;
        }else{
            http_response_code(500);
		    $output['status'] = $sql;
        }
    }else{
        http_response_code(401);
		$output['status'] = false;
    }
    
    if(count($output)){
        echo json_encode($output);
    }
?>