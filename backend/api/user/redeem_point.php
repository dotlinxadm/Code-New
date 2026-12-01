<?php
    include("import.php");
    date_default_timezone_set("Asia/Dubai");
    $date = date("Y-m-d");
    $time = date("H:i:s");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);

            if(!empty($data->redeem_point)){
                $redeem_point = $data->redeem_point;

                $sql = "SELECT * FROM user WHERE user_id='$user_id' AND user_login_status=1";
                $result = $conn->query($sql);
                if($result->num_rows){
                    $sql1 = "SELECT * FROM redeem_points_offer WHERE '$date' BETWEEN start_date AND end_date AND status=1";
                    $result1 = $conn->query($sql1);
                    if($result1->num_rows){
                        $redeemOfferTable = $result1->fetch_assoc();

                        $redeem_offer_name = $redeemOfferTable['name'];

                        if($redeem_point >= $redeemOfferTable['minimum_redeem_points']){
                            $sql = "INSERT INTO redeem_points_request (user_id,redeem_offer_name,redeem_points,status,date,time) VALUES ('$user_id','$redeem_offer_name','$redeem_point',1,'$date','$time')";
                            if($conn->query($sql)==TRUE){
                                $sql1 = "INSERT INTO redeem_points_request_log (user_id,redeem_offer_name,redeem_points,status,date,time) VALUES ('$user_id','$redeem_offer_name','$redeem_point',1,'$date','$time')";
                                if($conn->query($sql1)==TRUE){
                                    http_response_code(200);
                                    $output['status'] = true;
                                }
                            }
                        } else{
                            http_response_code(406);
                            $output['status'] = false;
                        }
                    }  else{
                        http_response_code(401);
                        $output['status'] = false;    
                    }
                } else{
                    http_response_code(401);
                    $output['status'] = false;
                }
            } else{
                http_response_code(400);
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