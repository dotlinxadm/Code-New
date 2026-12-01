<?php
	include("import.php");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);

			if(!empty($data->otp)){
				$otp = $data->otp;
				$from = $data->from;
				$device = $data->device;

				if(!$from){
					$from = 0;
				}
		
				$sql = "SELECT * FROM user WHERE user_id='$user_id'";
				$result = $conn->query($sql);
				if($result->num_rows > 0){
					$row = $result->fetch_assoc();
					$user_otp = $row['user_otp'];
		
					if ($user_otp == $otp) {
						http_response_code(200);
						$output['status'] = true;
					} else {
						http_response_code(403);
						$output['status'] = false;
					}

					if($output['status']){
						$sql = "UPDATE user SET device='$device',os='$from' WHERE user_id='$user_id'";
						$conn->query($sql);
					}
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
		$output['q'] = 1;
	}

	echo json_encode($output);
?>