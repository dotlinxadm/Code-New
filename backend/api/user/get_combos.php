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

        // Combos
        $sql = "SELECT * FROM combos WHERE combo_status='1' ORDER BY combo_name ASC";
        $result = $conn->query($sql);
        $i = 0;
        while($row = $result->fetch_assoc()){
            $per = 0;
            $login_id = $row['login_id'];
    
            $sql1 = "SELECT latitude,longitude,city_id,area_id,serviceable_range FROM shop WHERE login_id='$login_id'";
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
                    if($i <=9){
                        $combos[$i]['combos_id'] = (int)$row['combo_id'];
                        $combos[$i]['combos_name'] = $row['combo_name'];
                        $combos[$i]['combos_image'] = $row['combo_image'];
                        $combos[$i]['shop_id'] = (int)$row['login_id'];
                    }
        
                    $i++;
                }
            }
        }

        $output['responseData']['combos'] = $combos;
        $output['status'] = true;
    } else{
        http_response_code(400);
        $output['status'] = false;
    }

    echo json_encode($output);
?>