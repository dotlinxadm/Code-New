<?php
    include("import.php");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);

            if(!empty($data->latitude) && !empty($data->longitude)){
                $latitude = $data->latitude;
                $longitude = $data->longitude;
                
                $sql = "SELECT * FROM area";
                $result = $conn->query($sql);
                $area_array = array();
                while($row = $result->fetch_assoc()){
        
                    $area_latitude = $row['area_latitude'];
                    $area_longitude = $row['area_longitude'];
                    $login_id = $row['login_id'];
                    
                    $km = round(getDistance($area_latitude,$area_longitude,$latitude,$longitude),2);
                    $area_array[$login_id] = $km;
                }
               
                asort($area_array);
        
                foreach ($area_array as $key => $value) {
                    $sql = "UPDATE user SET area_id='$key' WHERE user_id='$user_id'";
                    $conn->query($sql);
                    break;
                }
                http_response_code(200);
                $output['status'] = true;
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