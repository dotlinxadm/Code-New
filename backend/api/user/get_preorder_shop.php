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

    if(!empty($data->preorder_id) && !empty($data->latitude) && !empty($data->longitude)){
        $preorder_id = $data->preorder_id;
        $latitude = $data->latitude;
        $longitude = $data->longitude;

        $sql ="SELECT * FROM preorder_shop WHERE pre_order_id='$preorder_id'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $i = 0;
            while($row = $result->fetch_assoc()){
                $login_id = $row['shop_id'];

                $sql3 = "SELECT latitude,longitude,city_id,area_id,serviceable_range FROM shop WHERE login_id='$login_id' AND deactivate_status = 0";
                $result3 = $conn->query($sql3);
                if($result3->num_rows){
                    $row3 = $result3->fetch_assoc();

                    $shop_latitude = $row3['latitude'];
                    $shop_longitude = $row3['longitude'];
                    $city_id = $row3['city_id'];
                    $area_id = $row3['area_id'];

                    $sql4 = "SELECT city_status FROM city WHERE city_id='$city_id'";
                    $result4 = $conn->query($sql4);
                    $row4 = $result4->fetch_assoc();

                    $city_status = $row4['city_status'];

                    $sql4 = "SELECT area_status FROM area WHERE login_id='$area_id'";
                    $result4 = $conn->query($sql4);
                    $row4 = $result4->fetch_assoc();

                    $area_status = $row4['area_status'];

                    if($city_status == 1 && $area_status == 1) {
                        $km = round(getDistance($shop_latitude, $shop_longitude, $latitude, $longitude),2);

                        if($km <= $row3['serviceable_range']){
                            $output['responseData'][$i] = getShop($conn, $login_id, $user_id, $km);
                            $output["responseData"][$i]['preorder_shop_id'] = $row['preorder_shop_id'];

                            $i++;
                        }
                    }
                }
            }

            if($i){
				$output['status'] = true;
			} else{
				http_response_code(404);
				$output['status'] = false;
                $output['message'] = "No shop found";
			}
        }else{
            http_response_code(404);
            $output['status'] = false;
            $output['message'] = "No order found";
        }
    }else{
        http_response_code(400);
        $output['status'] = false;
        $output['message'] = "Bad Request";
    }
    echo json_encode($output);
?>