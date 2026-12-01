<?php
    include("import.php");
    // ini_set('display_errors', 'on');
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

        $banner = $service = $top_picks = array();
        $deal_of_the_day = NULL;

        $city_id = getNearbyCity($conn,$latitude,$longitude);

        // Top and Bottom Banners
        $sql = "SELECT * FROM banner WHERE status=1 AND city_id = $city_id";
        $result = $conn->query($sql);
        $i = 0;
        if($result->num_rows){
            while($row = $result->fetch_assoc()){
                $banner_id = $row['banner_id'];
    
                $bannerShopList = array();
    
                $sql1 = "SELECT shop_id FROM banner_shop WHERE banner_id = $banner_id";
                $result1 = $conn->query($sql1);
                while($row1 = $result1->fetch_assoc()){
                    $row1['shop_id'] = (int)$row1['shop_id'];
    
                    array_push($bannerShopList, $row1);
                }
    
                $banner[$i] = $row;
                $banner[$i]['banner_id'] = (int)$row['banner_id'];
                $banner[$i]['banner_location'] = (int)$row['banner_location'];
                $banner[$i]['shop_list'] = $bannerShopList;
                if(count($bannerShopList)){
                    $banner[$i]['shop_id'] = $bannerShopList[0]['shop_id'];
                } else{
                    $banner[$i]['shop_id'] = 0;
                }
    
                $i++;
            }
        }

        // Services
        $sql = "SELECT * FROM service";
        $result = $conn->query($sql);
        $i = 0;
        while($row = $result->fetch_assoc()){
            $service_id = $row['service_id'];

            $sql1 = "SELECT * FROM service_status WHERE city_id='$city_id' AND service_id='$service_id'";
            $result1 = $conn->query($sql1);
            if($result1->num_rows == 0){
                $service[$i]['service_id'] = (int)$row['service_id'];
                $service[$i]['service_name'] = $row['service_name'];
                $service[$i]['service_image'] = $row['service_image'];
                $i++;
            }
        }

        // Top rated shops
        $sql1 = "SELECT * FROM service_status WHERE city_id='$city_id' AND service_id='1'";
        $result1 = $conn->query($sql1);
        if($result1->num_rows == 0){
            $sql = "SELECT * FROM login WHERE city_id='$city_id' AND control='2' AND login_status='1'";
            $result = $conn->query($sql);
            $i = 0;
            $near_by = array();
            while($row = $result->fetch_assoc()){
                $login_id = $row['login_id'];

                $sql1 = "SELECT * FROM shop WHERE login_id='$login_id' AND service_id=1 AND shop_status=1 AND deactivate_status=0";
                $result1 = $conn->query($sql1);
                if($result1->num_rows > 0){
                    $row1 = $result1->fetch_assoc();

                    $openTime = strtotime($row1['open_time']);
                    $closeTime = strtotime($row1['close_time']);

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

                    $rating = 0;

                    if($city_status == 1 && $area_status == 1)
                    {
                        $sql2 = "SELECT * FROM order_rating WHERE shop_id='$login_id'";
                        $result2 = $conn->query($sql2);
                        if($result2->num_rows > 0){
                            while($row2 = $result2->fetch_assoc()){
                                $rating += $row2['rating_value'];
                            }
                        }

                        if(($openTime <= $currentTime) && ($closeTime >= $currentTime)){
                            $km = getDistance($shop_latitude,$shop_longitude,$latitude,$longitude);

                            if($km <= $row1['serviceable_range']){
                                $near_by[$login_id] = $km;
                            }
                        }
                    }
                }
            }
            asort($near_by);

            $i = 0;
            foreach ($near_by as $key => $value) {
                $sql2 = "SELECT * FROM product WHERE login_id='$key'";
                $result2 = $conn->query($sql2);
                if($result2->num_rows > 0){
                    $deal_of_the_day = TRUE;
                }

                if($i <=10){
                    $top_picks[$i] = getShop($conn,$key,$user_id,$value);
                }

                $i++;
            }           

            
        }

        if($deal_of_the_day){
            $sql = "SELECT * FROM app_control WHERE app_control_id='1'";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();

            $deal_of_the_day = $row['deal_of_the_day_banner'];
        }

        $output['responseData']['banner'] = $banner;
        $output['responseData']['service'] = $service;
        $output['responseData']['top_picks'] = $top_picks;
        $output['responseData']['deal_of_the_day'] = $deal_of_the_day;
        $output['status'] = true;
    } else{
        http_response_code(400);
        $output['status'] = false;
    }

    echo json_encode($output);
?>