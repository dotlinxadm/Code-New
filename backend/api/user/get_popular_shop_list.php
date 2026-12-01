<?php
    include("import.php");
    date_default_timezone_set("Asia/Dubai");
    $currentTime = strtotime(date('h:i A'));

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);
        }
    }

    if(!empty($data->latitude) && !empty($data->longitude)){
        $latitude = $data->latitude;
        $longitude = $data->longitude;
        $service_id = $data->service_id;

        $nearby_shops = array();
        $i = 0;

        $sql = "SELECT open_time,close_time,login_id,latitude,longitude,city_id,area_id,serviceable_range FROM shop WHERE service_id='$service_id' AND popular=1 AND shop_status = 1 AND deactivate_status=0";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                $openTime = strtotime($row['open_time']);
                $closeTime = strtotime($row['close_time']);

                $login_id = $row['login_id'];
                $shop_latitude = $row['latitude'];
                $shop_longitude = $row['longitude'];

                $city_id = $row['city_id'];
                $area_id = $row['area_id'];

                $sql1 = "SELECT city_status FROM city WHERE city_id='$city_id'";
                $result1 = $conn->query($sql1);
                $row1 = $result1->fetch_assoc();

                if($row1['city_status']){
                    $sql1 = "SELECT area_status FROM area WHERE login_id='$area_id'";
                    $result1 = $conn->query($sql1);
                    $row1 = $result1->fetch_assoc();

                    if($row1['area_status']){
                        if(($openTime <= $currentTime) && ($closeTime >= $currentTime)){
                            $km = round(getDistance($shop_latitude,$shop_longitude,$latitude,$longitude),2);

                            if($km <= $row['serviceable_range']){
                                $nearby_shops[$login_id] = $km;
                            }
                        }
                    }
                }
            }
        }

        asort($nearby_shops);

        foreach ($nearby_shops as $login_id => $km) {
            $output['responseData'][$i] = getShopHomePage($conn,$login_id,$user_id,$km);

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

    echo json_encode($output);
?>