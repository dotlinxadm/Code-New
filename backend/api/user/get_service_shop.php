<?php
    include("import.php");

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);
        }
    }

    if(!empty($data->latitude) && !empty($data->longitude) && !empty($data->service_id)){
        $latitude = $data->latitude;
        $longitude = $data->longitude;
        $service_id = $data->service_id;
        $nearby_shops = $near = array();

        $sql = "SELECT * FROM login WHERE control='2' AND login_status='1'";
        $result = $conn->query($sql);
        $i = 0;
        while($row = $result->fetch_assoc()){
            $login_id = $row['login_id'];

            $sql1 = "SELECT * FROM shop WHERE login_id='$login_id' AND service_id='$service_id' AND shop_status = 1 AND deactivate_status=0";
            $result1 = $conn->query($sql1);
            if($result1->num_rows > 0){
                $row1 = $result1->fetch_assoc();

                $area_id = $row1['area_id'];
                $shop_latitude = $row1['latitude'];
                $shop_longitude = $row1['longitude'];

                $city_id = $row1['city_id'];
                $area_id = $row1['area_id'];

                $sql4 = "SELECT city_status FROM city WHERE city_id='$city_id'";
                $result4 = $conn->query($sql4);
                $row4 = $result4->fetch_assoc();

                $city_status = $row4['city_status'];

                $sql4 = "SELECT area_status FROM area WHERE login_id='$area_id'";
                $result4 = $conn->query($sql4);
                $row4 = $result4->fetch_assoc();

                $area_status = $row4['area_status'];

                if($area_status == 1 && $city_status == 1)
                {
                    $km = round(getDistance($shop_latitude,$shop_longitude,$latitude,$longitude),2);

                    $near[$login_id] = $km;
                    if($km <= $row1['serviceable_range']){
                        $nearby_shops[$login_id] = $km;
                    }
                }
            }
        }

        asort($nearby_shops);

        foreach ($nearby_shops as $login_id => $km) {
            $output['responseData'][$i] = getShop($conn,$login_id,$user_id,$km);
            $i++;
        }

        if($i > 0){
            $output['status'] = true;
        } else{
            http_response_code(404);
            $output['status'] = false;
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
    }
    
    if(count($output)){
        echo json_encode($output);
    }
?>