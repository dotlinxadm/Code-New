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
        $sql = "SELECT * FROM login WHERE control='2' AND login_status='1'";
        $result = $conn->query($sql);
        $i = $j = 0;
        while($row = $result->fetch_assoc()){
            $login_id = $row['login_id'];

            $sql1 = "SELECT * FROM shop WHERE login_id='$login_id' AND service_id=1 AND shop_status = 1 AND deactivate_status=0";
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
            if($i <=10){
            $popular_brands[$i] = getShop($conn,$login_id,$user_id,$km);
            }
            $i++;
        }

        // Popular Cuisines
        $sql = "SELECT * FROM cuisine ORDER BY arrange ASC";
        $result = $conn->query($sql);
        if($result->num_rows){
            $i = 0;
            while($row = $result->fetch_assoc()){
                $check = false;
                $cuisine_id = $row['cuisine_id'];

                $sql1 = "SELECT * FROM shop WHERE cuisine_id LIKE '%,$cuisine_id,%' AND service_id=1 AND deactivate_status=0";
                $result1 = $conn->query($sql1);
                if($result1->num_rows){
                    while($row1 = $result1->fetch_assoc()){
                        if(!$check){
                            $shop_latitude = $row1['latitude'];
                            $shop_longitude = $row1['longitude'];
                
                            $km = round(getDistance($shop_latitude,$shop_longitude,$latitude,$longitude),2);
                
                            if($km <= $row1['serviceable_range']){
                                $check = true;
                            }
                        }
                    }
                }

                if($check){
                    $popular_cuisines[$i]['cuisine_id'] = $row['cuisine_id'];
                    $popular_cuisines[$i]['cuisine_name'] = $row['cuisine_name'];
                    $popular_cuisines[$i]['cuisine_image'] = $row['cuisine_image'];

                    $i++;
                }
            }
        }

        // Popular Top Brands
        $sql = "SELECT * FROM top_brands";
        $result = $conn->query($sql);
        if($result->num_rows){
            $i = 0;
            while($row = $result->fetch_assoc()){
                $check = false;
                $brand_id = $row['brand_id'];

                $sql1 = "SELECT * FROM shop WHERE top_brand_id='$brand_id' AND service_id=1 AND deactivate_status=0";
                $result1 = $conn->query($sql1);
                if($result1->num_rows){
                    while($row1 = $result1->fetch_assoc()){
                        if(!$check){
                            $shop_latitude = $row1['latitude'];
                            $shop_longitude = $row1['longitude'];
                
                            $km = round(getDistance($shop_latitude,$shop_longitude,$latitude,$longitude),2);
                
                            if($km <= $row1['serviceable_range']){
                                $check = true;
                            }
                        }
                    }
                }

                if($check){
                    $popular_top_brands[$i]['brand_id'] = $row['brand_id'];
                    $popular_top_brands[$i]['brand_name'] = $row['brand_name'];
                    $popular_top_brands[$i]['brand_image'] = $row['brand_image'];

                    $i++;
                }
            }
        }

        // Offers
        $sql3 ="SELECT * FROM offer WHERE offer_status='1'";
        $result3 = $conn->query($sql3);
        $i = 0;
        $coupons = array();
        while($row3 = $result3->fetch_assoc()){
            $first_order_limit = $row3['first_order_limit'];
            $offer_id = $row3['offer_id'];

            if($first_order_limit == 0){
                $per = 1;
            } else{
                if($user_id !=""){
                    $sql4 = "SELECT * FROM orders WHERE user_id='$user_id' AND order_status!='0' AND order_status!='1'";
                    $result4 = $conn->query($sql4);
                    $row4 = $result4->num_rows;
    
                    if($first_order_limit < $row4){
                        $per = 1;
                    }
                }
            }

            if($per == 1){
                $conditions = 0;

                $sql5 = "SELECT * FROM offer_details WHERE offer_id='$offer_id'";
                $result4 = $conn->query($sql5);
                while($row4 = $result4->fetch_assoc()){
                    $city_id = $row4['city_id'];

                    if($row4['city_id'] == 1 && $row4['login_id'] == 0){
                        $sql6 = "SELECT * FROM shop WHERE city_id='$city_id' AND deactivate_status=0";
                        $result6 = $conn->query($sql6);
                        while($row6 = $result6->fetch_assoc()){
                            if(in_array($row6['login_id'], $nearby_shops)){
                                $conditions = 1;
                                break;
                            }
                        }
                    } else{
                        if(in_array($row4['login_id'], $nearby_shops)){
                            $conditions = 1;
                        }
                    }
                    if($conditions){
                        break;
                    }
                }

                if($conditions){
                    $coupons[$i] = getCoupon($conn,$row3);

                    $i++;
                }
            }
        }

        // Combos
        $sql = "SELECT * FROM combos WHERE combo_status='1' ORDER BY combo_name ASC";
        $result = $conn->query($sql);
        $i = 0;
        while($row = $result->fetch_assoc()){
            $per = 0;
            $login_id = $row['login_id'];
    
            $sql1 = "SELECT * FROM shop WHERE login_id='$login_id' AND deactivate_status=0";
            $result1 = $conn->query($sql1);
            if($result1->num_rows > 0){
                $row1 = $result1->fetch_assoc();

                $city_id = $row1['city_id'];
                $area_id = $row1['area_id'];

                $shop_latitude2 = $row1['latitude'];
                $shop_longitude2 = $row1['longitude'];

                $sql4 = "SELECT city_status FROM city WHERE city_id='$city_id'";
                $result4 = $conn->query($sql4);
                $row4 = $result4->fetch_assoc();

                $city_status = $row4['city_status'];

                $sql4 = "SELECT area_status FROM area WHERE login_id='$area_id'";
                $result4 = $conn->query($sql4);
                $row4 = $result4->fetch_assoc();

                $area_status = $row4['area_status'];
                
                $km2 = round(getDistance($shop_latitude2,$shop_longitude2,$latitude,$longitude),2);

                if($km2 <= $row1['serviceable_range']){
                    $per = 1;
                }

                if($area_status == 1 && $city_status == 1 && $per == 1)
                {
                    $combos[$i]['combos_id'] = (int)$row['combo_id'];
                    $combos[$i]['combos_name'] = $row['combo_name'];
                    $combos[$i]['combos_image'] = $row['combo_image'];
                    $combos[$i]['shop_id'] = (int)$row['login_id'];
        
                    $i++;
                }
            }
        }

        $output['responseData']['popular_brands'] = $popular_brands;
        $output['responseData']['popular_cuisines'] = $popular_cuisines;
        $output['responseData']['popular_top_brands'] = $popular_top_brands;
        $output['responseData']['coupons'] = $coupons;
        $output['responseData']['combos'] = $combos;
        $output['status'] = true;
    } else{
        http_response_code(400);
        $output['status'] = false;
    }

    echo json_encode($output);
?>