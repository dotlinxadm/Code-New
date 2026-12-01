<?php
    include("import.php");

    $user_id = 0;

    if(!empty($header['authorization'])){
		$token = $header['authorization'];

		$responceData = checkAndGenerateToken($conn,$token);

		if($responceData['status']){
			$user_id = $responceData['user_id'];
			$responceToken = $responceData['token'];

			header('authorization: ' . $responceToken);
        }
    }

    if(!empty($data->cuisine_id) && !empty($data->latitude) && !empty($data->longitude)){
        $latitude = $data->latitude;
        $longitude = $data->longitude;
        $cuisine_id = $data->cuisine_id;

        $nearby_shops = array();

        $i = 0;

        // $sql1 = "SELECT * FROM shop WHERE cuisine_id LIKE '%$cuisine_id%' AND service_id=1 AND shop_status = 1";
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
        while($row1 = $result1->fetch_assoc()){
            $login_id = $row1['login_id'];

            $area_id = $row1['area_id'];
            $shop_latitude = $row1['latitude'];
            $shop_longitude = $row1['longitude'];

            $km = round(getDistance($shop_latitude,$shop_longitude,$latitude,$longitude),2);

            if($km <= $row1['serviceable_range']){
                $nearby_shops[$login_id] = $km;
            }
        }

        asort($nearby_shops);

        foreach ($nearby_shops as $login_id => $km) {
            $output['responseData'][$i] = getShopHomePage($conn,$login_id,$user_id,$km);

            $i++;
        }

        if($i){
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