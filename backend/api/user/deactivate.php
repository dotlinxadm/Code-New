<?php
    include("import.php");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);

            $sql = "UPDATE user SET user_login_status=0,user_fcm_token='' WHERE user_id='$user_id'";
            if($conn->query($sql) === TRUE){
                http_response_code(200);
                $output['status'] = true;
            } else{
                http_response_code(404);
                $output['status'] = false;
            }
        } else{
            http_response_code(401);
            $output['status'] = false;
            $output['message'] = $responceData['msg'];
            $output['check'] = $responceData['check'];
        }
    } else{
		http_response_code(401);
		$output['status'] = false;
	}
    
    echo json_encode($output);
?>