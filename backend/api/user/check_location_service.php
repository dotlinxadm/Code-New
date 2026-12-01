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

    if(!empty($data->latitude) && !empty($data->longitude)){
        $latitude = $data->latitude;
        $longitude = $data->longitude;

        $city_id = getNearbyCity($conn,$latitude,$longitude);
        
        $sql1 = "SELECT * FROM city WHERE city_id='$city_id'";
        $result1 = $conn->query($sql1);
        $cityTable = $result1->fetch_assoc();

        $sql2 = "SELECT login_id,city_id FROM login WHERE control='2' AND city_id='$city_id'";
        $result2 = $conn->query($sql2);
        $i = $service_status = 0;
        while($row2 = $result2->fetch_assoc()){
            $login_id = $row2['login_id'];
            $city_id = $row2['city_id'];

            $sql3 = "SELECT city_id FROM city WHERE city_id='$city_id' AND city_status='1'";
            $result3 = $conn->query($sql3);
            if($result3->num_rows == 0){
                continue;
            }

            $sql1 = "SELECT area_id,latitude,longitude,serviceable_range FROM shop WHERE login_id='$login_id' AND service_id=1";
            $result1 = $conn->query($sql1);
            if($result1->num_rows > 0){
                $row1 = $result1->fetch_assoc();

                $area_id = $row1['area_id'];
                $shop_latitude = $row1['latitude'];
                $shop_longitude = $row1['longitude'];

                $sql4 = "SELECT login_id FROM area WHERE area_status='1' AND login_id='$area_id'";
                $result4 = $conn->query($sql4);
                if($result4->num_rows == 0){
                    continue;
                }

                $km = round(getDistance($shop_latitude,$shop_longitude,$latitude,$longitude),2);

                if($km <= $row1['serviceable_range']){
                    $service_status = 1;
                    break;
                }
            }
        }
        $output['status'] = (string)$service_status;
        $output['out_of_service_msg'] = $cityTable['out_of_service_msg'];
    }

    echo json_encode($output);
?>