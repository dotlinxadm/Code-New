<?php
    include("import.php");
    date_default_timezone_set('Asia/Dubai');
    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);

            $user_name = $data->name;
            $user_phone_number = $data->mobile_number;
            $user_alternate_phone_number = $data->user_alternate_number;
            $referal = $data->referral;

            $sql = "SELECT * FROM user WHERE user_id='$user_id'";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                $sql = "UPDATE user SET user_name='$user_name',user_alternate_phone_number='$user_alternate_phone_number' WHERE user_id='$user_id'";
                if($conn->query($sql) === TRUE){
                    http_response_code(200);
                    $output['status'] = true;
                    $output['message'] = "Ok";
                }
            } else{
                http_response_code(404);
                $output['status'] = false;
                $output['message'] = "User not found";
            }
        } else{
            http_response_code(401);
            $output['status'] = false;
            $output['message'] = "Invalid Authentication";
        }
    } else{
		http_response_code(401);
		$output['status'] = false;
        $output['message'] = "Authentication missing";
	}

    echo json_encode($output);
?>