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
		$coupon_id = $data->coupon_id;

		$nearby_shops = array();

		$sql = "SELECT * FROM offer_details WHERE offer_id='$coupon_id'";
		$result = $conn->query($sql);
		$i = 0;
		while($row = $result->fetch_assoc()){
			$login_id = $row['login_id'];
			$city_id = $row['city_id'];
			$per = 0;

			if($login_id == 0){
				$sql1 = "SELECT * FROM shop WHERE city_id='$city_id' AND shop_status = 1 AND deactivate_status=0";
			} else{
				$sql1 = "SELECT * FROM shop WHERE login_id='$login_id' AND shop_status = 1 AND deactivate_status=0";
			}
			$result1 = $conn->query($sql1);
			if($result1->num_rows > 0){
				while($row1 = $result1->fetch_assoc())
				{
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

					if($city_status == 1 && $area_status == 1)
					{
						$sql2 = "SELECT * FROM login WHERE login_id='$login_id' AND login_status='1'";
						$result2 = $conn->query($sql2);
						if($conn->query($sql2)==TRUE)
						{
							$login_id = $row1['login_id'];
							$area_id = $row1['area_id'];
							$shop_latitude = $row1['latitude'];
							$shop_longitude = $row1['longitude'];
	
							$km = round(getDistance($shop_latitude,$shop_longitude,$latitude,$longitude),2);
	
							if($km <= $row1['serviceable_range']){
								$nearby_shops[$login_id] = $km;
							}
						}
					}
				}
			}
		}

		asort($nearby_shops);

		foreach ($nearby_shops as $login_id => $km) {
			$output['responseData'][$i] = getShop($conn,$login_id,$user_id,$km);

			$i++;
		}

		if($i > 0){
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