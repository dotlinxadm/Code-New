<?php
    include("import.php");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);

            if(!empty($data->address_id)){
                $address_id = $data->address_id;
        
                $sql = "SELECT * FROM user WHERE user_id='$user_id'";
                $result = $conn->query($sql);
                if($result->num_rows > 0){
                    $sql = "SELECT * FROM user_address WHERE user_address_id='$address_id' AND user_id='$user_id'";
                    $result = $conn->query($sql);
                    if($result->num_rows > 0){
                        $sql = "DELETE FROM user_address WHERE user_address_id='$address_id' AND user_id='$user_id'";
                        if($conn->query($sql) === TRUE){
                            http_response_code(200);
                            $output['status'] = true;
                        } else{
                            http_response_code(500);
                            $output['status'] = false;
                        }
                    } else{
                        http_response_code(404);
                        $output['status'] = false;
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
	}

    echo json_encode($output);
?>