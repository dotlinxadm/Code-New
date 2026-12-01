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

        // Popular Top Brands
        $sql = "SELECT * FROM top_brands";
        $result = $conn->query($sql);
        if($result->num_rows){
            $i = 0;
            while($row = $result->fetch_assoc()){
                $check = false;
                $brand_id = $row['brand_id'];

                $sql1 = "SELECT latitude,longitude,serviceable_range FROM shop WHERE top_brand_id='$brand_id' AND service_id=1 AND deactivate_status=0";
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

        $output['responseData']['popular_top_brands'] = $popular_top_brands;
        $output['status'] = true;
    } else{
        http_response_code(400);
        $output['status'] = false;
    }

    echo json_encode($output);
?>