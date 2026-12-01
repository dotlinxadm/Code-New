<?php
    include("import.php");
    date_default_timezone_set("Asia/Dubai");
    $date = date("Y-m-d");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);

            $sql = "SELECT developer_website FROM app_control";
            $result = $conn->query($sql);
            $controlTable = $result->fetch_assoc();

            $sql = "SELECT user_name,user_phone_number,user_alternate_phone_number,user_email,image,my_referal,wallet,referal,user_redeem_points,version_name,version_code FROM user WHERE user_id='$user_id' AND user_login_status=1";
            $result = $conn->query($sql);
            if($result->num_rows){
                $userTable = $result->fetch_assoc();

                http_response_code(200);
                $output['responseData']['user_id'] = $user_id;
                $output['responseData']['user_name'] = $userTable['user_name'];
                $output['responseData']['user_phone_number'] = $userTable['user_phone_number'];
                $output['responseData']['user_alternate_number'] = $userTable['user_alternate_phone_number'];
                $output['responseData']['developer_website'] = $controlTable['developer_website'];

                $output['status'] = true;
            } else{
                http_response_code(401);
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