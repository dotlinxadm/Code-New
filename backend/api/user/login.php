<?php
	include("import.php");

	if(!empty($data->mobile)){
		$phone = $data->mobile;
		$name = $data->name;
		$user_alternate_phone_number = $data->alt_mobile;
		$fcm = $data->fcm;
		$from = $data->from; // 0 - IOS, 1 - Android, 2 - Website
		$permission = 1;
		$referal_wallet_amount = $referal_check = 0;

		// if (strpos($phone, '+91') !== false) {
            // if(strlen(substr($phone, 3)) == 10){
            //     if(preg_match('/^[0-9]{10}+$/', substr($phone, 3))) {
					$sql = "SELECT notification_type FROM app_control";
					$result = $conn->query($sql);
					$row = $result->fetch_assoc();

					$notification_type = $row['notification_type'];

					// TEMP QA bypass: fixed OTP for a test phone number, so testers don't need a real SMS each time.
					// Matches regardless of a +971/971 country-code prefix. Remove this if-block once QA no longer needs it.
					if (preg_match('/566102629$/', $phone)) {
						$randomid = 8372;
					} else {
						$randomid = mt_rand(1000,9999);
					}

					$msg = "Your login OTP for Moving Bazaar Account is ".$randomid.".";
					$msg = urlencode($msg);

					$sql = "SELECT * FROM user WHERE user_phone_number='$phone' AND user_login_status='0'";
					$result = $conn->query($sql);
					if($result->num_rows > 0){
						$permission = 0;
					}

					if($permission == 1){
						$sql = "SELECT * FROM user WHERE user_phone_number='$phone'";
						$result = $conn->query($sql);
						if($result->num_rows > 0){
							if($from == 2){
								$sql = "UPDATE user SET user_otp='$randomid' WHERE user_phone_number='$phone'";
							} else{
								$sql = "UPDATE user SET user_fcm_token='$fcm',user_otp='$randomid' WHERE user_phone_number='$phone'";
							}
						} else{
							$date = date('Y-m-d');
							if($from == 2){
								$sql = "INSERT INTO user (user_name,user_phone_number,user_registration_date,user_otp,user_alternate_phone_number) VALUES ('$name','$phone','$date','$randomid','$user_alternate_phone_number')";
							} else{
								$sql = "INSERT INTO user (user_phone_number,user_registration_date,user_fcm_token,user_otp) VALUES ('$phone','$date','$fcm','$randomid')";
							}
						}
						$smsResponse = null;
						if($conn->query($sql) === TRUE){
							$response = Send_OTP($phone,$msg,$randomid);
							$smsResponse = $response;
							if (isset($response['Status']) && $response['Status'] === "OK") {
								$check = 1;
							} else{
								// If notification_type is 1, we ignore the failure but still capture the response
								$check = $notification_type ? 1 : 0;
							}

							if($check){
								$sql = "SELECT * FROM user WHERE user_phone_number='$phone'";
								$result = $conn->query($sql);
								$row = $result->fetch_assoc();
		
								$user_id = $row["user_id"];
		
								if($row['my_referal'] == ""){
									$my_referal_code = "MOVINGBAZAAR".$randomid.$user_id;
								}else{
									$my_referal_code = $row['my_referal'];
								}
		
								$responce = createToken($conn,$user_id);
								if($responce['current_token']){
									$token = $responce['current_token'];
									$refresh_token = $responce['refresh_token'];
		
									$sql = "UPDATE user SET refresh_token='$refresh_token',my_referal='$my_referal_code' WHERE user_id='$user_id'";
									if($conn->query($sql) === TRUE){
										http_response_code(200);
										header('authorization: ' . $token);
		
										$output['token'] = $token;
										$output['sms_option'] = (int)$notification_type;
										$output['status'] = true;
										$output['sms_response'] = $smsResponse;
									}
								}
							} else{
								http_response_code(402);
								$output['status'] = false;
								$output['message'] = 'OTP Fails';
							}
						} else{
							http_response_code(500);
							$output['status'] = false;
							$output['message'] = 'Fails';
						}
					} else{
						http_response_code(404);
						$output['status'] = false;
						$output['message'] = 'Your account has been deactivated.';
					}
				// } else{
				// 	http_response_code(401);
				// 	$output['status'] = false;
				// 	$output['message'] = 'Invalid Mobile Number';
				// }
			// } else{
			// 	http_response_code(401);
			// 	$output['status'] = false;
			// 	$output['message'] = 'Invalid Mobile Number';
			// }
		// } else{
		// 	http_response_code(401);
		// 	$output['status'] = false;
		// 	$output['message'] = 'Invalid Mobile Number';
		// }
	} else{
		http_response_code(400);
		$output['status'] = false;
		$output['message'] = 'Bad Request';
	}

	if(count($output)){
		echo json_encode($output);
	}
?>