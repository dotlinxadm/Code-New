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

        $popular_brands = $popular_cuisines = $popular_top_brands = $coupons = $combos = $nearby_shops = $near = array();

        // Popular Brnands
        $sql = "SELECT login_id FROM login WHERE control='2' AND login_status='1'";
        $result = $conn->query($sql);
        $i = $j = 0;
        while($row = $result->fetch_assoc()){
            $login_id = $row['login_id'];

            $sql1 = "SELECT open_time,close_time,top_brand,latitude,longitude,city_id,area_id,serviceable_range FROM shop WHERE login_id='$login_id' AND service_id=1 AND shop_status = 1 AND deactivate_status=0";
            $result1 = $conn->query($sql1);
            if($result1->num_rows > 0){
                $row1 = $result1->fetch_assoc();

                $openTime = strtotime($row1['open_time']);
                $closeTime = strtotime($row1['close_time']);

                $top_brand = $row1['top_brand'];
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

                if($area_status == 1 && $city_status == 1){
                    if(($openTime <= $currentTime) && ($closeTime >= $currentTime)){
                        $km = getDistance($shop_latitude,$shop_longitude,$latitude,$longitude);

                        if($km <= $row1['serviceable_range']){
                            if($top_brand == 1){
                                $near[$login_id] = $km;
                            }
                            $nearby_shops[$j] = $login_id;
                            $j++;
                        }
                    }
                }
            }
        }

        asort($near);

        foreach ($near as $login_id => $km) {
            if($i <=9){
            $popular_brands[$i] = getShopHomePage($conn,$login_id,$user_id,$km);
            }
            $i++;
        }

        $output['responseData']['popular_brands'] = $popular_brands;
        $output['status'] = true;
    } else{
        http_response_code(400);
        $output['status'] = false;
    }

    echo json_encode($output);
?>