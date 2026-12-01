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
        $page = $data->page;

        $end = ($page + 1) * 10;
        $start = $end - 10;

		$nearby_shops = array();

		$sql = "SELECT * FROM login WHERE control='2' AND login_status='1'";
		$result = $conn->query($sql);
		if($result->num_rows > 0)
		{
			$i = 0;
            $k = 1;
			while($row = $result->fetch_assoc()){
				$login_id = $row['login_id'];

                $sql1 = "SELECT * FROM shop WHERE login_id='$login_id' AND service_id=1 AND deactivate_status=0";
                $result1 = $conn->query($sql1);
                if($result1->num_rows > 0){
                    $row1 = $result1->fetch_assoc();

                    $openTime = strtotime($row1['open_time']);
                    $closeTime = strtotime($row1['close_time']);
                    $shop_status = $row1['shop_status'];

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
                        if($shop_status == 1){
                            // if(($openTime > $currentTime) && ($closeTime < $currentTime)){
                            if(($openTime <= $currentTime) && ($closeTime >= $currentTime)){
                            } else{
                                $km = round(getDistance($shop_latitude,$shop_longitude,$latitude,$longitude),2);

                                if($km <= $row1['serviceable_range']){
                                    $nearby_shops[$login_id] = $km;
                                }
                            }
                        } else{
                            $km = round(getDistance($shop_latitude,$shop_longitude,$latitude,$longitude),2);

                            if($km <= $row1['serviceable_range']){
                                $nearby_shops[$login_id] = $km;
                            }
                        }
                    }
                }
			}

			asort($nearby_shops);

			foreach ($nearby_shops as $login_id => $km) {

                if($k > $start && $k <= $end){
                    $output['responseData'][$i] = getShopHomePage($conn,$login_id,$user_id,$km);
                    $i++;
                }
                $k++;
			}

            if($i <= $k){
                $count = FALSE;
            } else{
                $count = TRUE;
            }
            
			if($i > 0){
				$output['status'] = true;
                $output['count'] = $count;
			} else{
				http_response_code(404);
				$output['status'] = false;
			}
		}else{
			http_response_code(404);
			$output['status'] = false;
		}
	} else{
		http_response_code(400);
		$output['status'] = false;
	}

	echo json_encode($output);
?>