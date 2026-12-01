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

        $output['responseData']['banner'] = $banner;
        $output['status'] = true;
    } else{
        http_response_code(400);
        $output['status'] = false;
    }

    echo json_encode($output);
?>