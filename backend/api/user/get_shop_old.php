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

    if(!empty($data->latitude) && !empty($data->longitude) && !empty($data->shop_id)){
        $latitude = $data->latitude;
        $longitude = $data->longitude;
        $login_id = $data->shop_id;

        $sql = "SELECT * FROM login WHERE login_id='$login_id' AND control=2";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $sql = "SELECT latitude,longitude,title_web,keyword_web,tag_web,schema_web,url_web,city_id,area_id FROM shop WHERE login_id='$login_id' AND deactivate_status=0";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                $row = $result->fetch_assoc();

                $shop_latitude = $row['latitude'];
                $shop_longitude = $row['longitude'];
                $city_id = $row['city_id'];
                $area_id = $row['area_id'];

                // $sql1 = "SELECT * FROM shop_timing WHERE shop_id='$login_id'";
                // $result1 = $conn->query($sql1);
                // $timing_array = array();
                // $j = 0;
                // while ($row1 = $result1->fetch_assoc()) {
                //     $timing_array[$j]['timing_id'] = $row1['timing_id'];
                //     $timing_array[$j]['day_name'] = $row1['day_name'];
                //     $timing_array[$j]['opening_time'] = $row1['opening_time'];
                //     $timing_array[$j]['closing_time'] = $row1['closing_time'];
                //     $j++;
                // }

                $km = round(getDistance($shop_latitude,$shop_longitude,$latitude,$longitude),2);

                $output['responseData'] = getShopHomePage($conn,$login_id,$user_id,$km);
                $output['responseData']['area'] = getArea($conn,$area_id);
                $output['responseData']['city'] = getCity($conn,$city_id);
                $output['responseData']['shop_recommended'] = getShopRecommendedHomePage($conn,$login_id);
                $output['responseData']['shop_tomorrow_delivery'] = getTommorrowDeliveryStatus($conn,$login_id);
                $output['responseData']['shop_combo'] = getShopComboHomePage($conn,$login_id);
                // $output['responseData']['timing_array'] = $timing_array;
                $output['responseData']['seo']['title'] = $row['title_web'];
                $output['responseData']['seo']['keyword'] = $row['keyword_web'];
                $output['responseData']['seo']['tag'] = $row['tag_web'];
                $output['responseData']['seo']['schema'] = $row['schema_web'];
                $output['responseData']['seo']['url'] = $row['url_web'];
                $output['status'] = true;
            } else{
                http_response_code(404);
                $output['status'] = false;
            }
        } else{
            http_response_code(404);
            $output['status'] = false;
        }
    } else{
        http_response_code(400);
        $output['status'] = false;
    }

    if(count($output)){
        echo json_encode($output);
    }
?>