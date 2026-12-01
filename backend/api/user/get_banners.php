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

    $banner = array();

    // Top and Bottom Banners
    $sql = "SELECT * FROM banner WHERE status=1";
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
                $shopId = $row1['shop_id'];

                $sql2 = "SELECT login_id FROM login WHERE login_id='$shopId'";
		        $result2 = $conn->query($sql2);
                if($result2->num_rows){
                    array_push($bannerShopList, $row1);
                }
            }

            $banner[$i]['banner_id'] = (int)$row['banner_id'];
            $banner[$i]['banner_image'] = $row['banner_image'];
            $banner[$i]['banner_location'] = (int)$row['banner_location'];
            $banner[$i]['shop_list'] = $bannerShopList;
            // if(count($bannerShopList)){
            //     $banner[$i]['shop_id'] = $bannerShopList[0]['shop_id'];
            // } else{
            //     $banner[$i]['shop_id'] = 0;
            // }

            $i++;
        }
    }

    $output['responseData']['banner'] = $banner;
    $output['status'] = true;

    echo json_encode($output);
?>