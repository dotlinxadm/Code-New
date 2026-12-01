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

        // Popular Cuisines
        $sql = "SELECT * FROM cuisine ORDER BY arrange ASC";
        $result = $conn->query($sql);
        if($result->num_rows){
            $i = 0;
            while($row = $result->fetch_assoc()){
                $check = false;
                $cuisine_id = $row['cuisine_id'];

                // $sql1 = "SELECT latitude,longitude,serviceable_range FROM shop WHERE cuisine_id LIKE '%,$cuisine_id,%' AND service_id=1";
                $sql1 = "SELECT 
                        cuisine_shop.login_id,
                        shop.area_id,
                        shop.latitude,
                        shop.longitude,
                        shop.serviceable_range 
                    FROM 
                        cuisine_shop
                    JOIN
                        shop
                    ON
                        cuisine_shop.login_id = shop.login_id
                    WHERE 
                        cuisine_shop.cuisine_id = $cuisine_id
                    AND
                        shop.service_id = 1
                    AND
                        shop.shop_status = 1
                    AND 
                        shop.deactivate_status=0";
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

        $output['responseData']['popular_cuisines'] = $popular_cuisines;
        $output['status'] = true;
    } else{
        http_response_code(400);
        $output['status'] = false;
    }

    echo json_encode($output);
?>