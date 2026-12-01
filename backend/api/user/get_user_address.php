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
                $sql = "SELECT user_address_id,user_address_name,user_address_details,user_address_landmark,user_address_latitude,user_address_longitude,user_mobile,user_alternate_number,city_id FROM user_address WHERE user_id='$user_id'";
                $result = $conn->query($sql);
                if($result->num_rows > 0){
                    $i = 0;
                    while($row = $result->fetch_assoc()){
                        $city_id = $row['city_id'];

                        $sql9 = "SELECT * FROM city WHERE city_id='$city_id'";
                        $result9 = $conn->query($sql9);
                        $row9 = $result9->fetch_assoc();

                        $city_name = $row9['city_name'] ?? null; 
                        $row['city_name'] = $city_name;

                        http_response_code(200);
                        $output['responseData'][$i] = $row;
                        $i++;
                    }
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
        }
    } else{
		http_response_code(401);
		$output['status'] = false;
	}

    echo json_encode($output);
?>